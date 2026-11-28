<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Classsubjectorder_model extends CI_Model
{
    public function isReady()
    {
        return $this->db->table_exists('academic_class_subject_orders');
    }

    public function getSubjects($session_id, $class_id, $section_id)
    {
        if (!$this->isReady()) {
            return array();
        }

        $sql = "SELECT s.id AS subject_id, s.name AS subject_name, s.code AS subject_code,
                       COALESCE(acso.display_order, 0) AS display_order,
                       MIN(sgs.id) AS fallback_order
                FROM subject_group_class_sections sgcs
                INNER JOIN class_sections cs ON cs.id = sgcs.class_section_id
                INNER JOIN subject_group_subjects sgs
                    ON sgs.subject_group_id = sgcs.subject_group_id
                   AND sgs.session_id = sgcs.session_id
                INNER JOIN subjects s ON s.id = sgs.subject_id
                LEFT JOIN academic_class_subject_orders acso
                    ON acso.class_section_id = cs.id AND acso.subject_id = s.id
                WHERE sgcs.session_id = ? AND cs.class_id = ? AND cs.section_id = ?
                GROUP BY s.id, s.name, s.code, acso.display_order
                ORDER BY CASE WHEN COALESCE(acso.display_order, 0) > 0
                              THEN acso.display_order ELSE 2147483647 END,
                         fallback_order, s.id";
        $rows = $this->db->query($sql, array((int) $session_id, (int) $class_id, (int) $section_id))->result_array();
        $next_order = 1;
        foreach ($rows as &$row) {
            if ((int) $row['display_order'] <= 0) {
                $row['display_order'] = $next_order;
            }
            $next_order = max($next_order, (int) $row['display_order'] + 1);
        }
        unset($row);
        return $rows;
    }

    public function saveOrder($session_id, $class_id, $section_id, $posted_orders, $user_id)
    {
        if (!$this->isReady()) {
            return array('status' => false, 'message' => 'Run the latest exam subject order migration first.');
        }

        $class_section = $this->db->select('id')->where('class_id', (int) $class_id)
            ->where('section_id', (int) $section_id)->get('class_sections')->row_array();
        if (empty($class_section)) {
            return array('status' => false, 'message' => 'Invalid class and section.');
        }

        $subjects = $this->getSubjects($session_id, $class_id, $section_id);
        if (empty($subjects)) {
            return array('status' => false, 'message' => 'No subjects are assigned to this class and section.');
        }

        $allowed = array_map('intval', array_column($subjects, 'subject_id'));
        $orders = array();
        foreach ($allowed as $subject_id) {
            $raw = isset($posted_orders[$subject_id]) ? trim((string) $posted_orders[$subject_id]) : '';
            if (!preg_match('/^[0-9]+$/', $raw) || (int) $raw <= 0) {
                return array('status' => false, 'message' => 'Every subject must have a valid positive order.');
            }
            $orders[$subject_id] = (int) $raw;
        }
        if (count(array_unique(array_values($orders))) !== count($orders)) {
            return array('status' => false, 'message' => 'Every subject must have a unique order.');
        }
        $expected = range(1, count($orders));
        $actual = array_values($orders);
        sort($actual, SORT_NUMERIC);
        if ($actual !== $expected) {
            return array('status' => false, 'message' => 'Subject order must be a continuous sequence from 1 to ' . count($orders) . '.');
        }

        $class_section_id = (int) $class_section['id'];
        $this->db->trans_begin();
        foreach ($orders as $subject_id => $display_order) {
            $existing = $this->db->select('id')->where('class_section_id', $class_section_id)
                ->where('subject_id', $subject_id)->get('academic_class_subject_orders')->row_array();
            $row = array(
                'display_order' => $display_order,
                'updated_by' => (int) $user_id,
            );
            if (empty($existing)) {
                $row['class_section_id'] = $class_section_id;
                $row['subject_id'] = $subject_id;
                $row['created_by'] = (int) $user_id;
                $this->db->insert('academic_class_subject_orders', $row);
            } else {
                $this->db->where('id', (int) $existing['id'])->update('academic_class_subject_orders', $row);
            }

            $this->db->where('class_id', (int) $class_id)
                ->where('section_id', (int) $section_id)
                ->where('subject_id', $subject_id)
                ->update('exam_group_class_batch_exam_subjects', array('subject_order' => $display_order));
        }

        $remaining_orders = $this->db->select('id, subject_id')
            ->where('class_section_id', $class_section_id)
            ->where_not_in('subject_id', $allowed)
            ->order_by('display_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('academic_class_subject_orders')->result_array();
        $next_order = count($orders) + 1;
        foreach ($remaining_orders as $remaining_order) {
            $subject_id = (int) $remaining_order['subject_id'];
            $this->db->where('id', (int) $remaining_order['id'])
                ->update('academic_class_subject_orders', array(
                    'display_order' => $next_order,
                    'updated_by' => (int) $user_id,
                ));
            $this->db->where('class_id', (int) $class_id)
                ->where('section_id', (int) $section_id)
                ->where('subject_id', $subject_id)
                ->update('exam_group_class_batch_exam_subjects', array('subject_order' => $next_order));
            $next_order++;
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Subject order could not be saved.');
        }
        $this->db->trans_commit();
        return array('status' => true, 'message' => 'Class subject order saved and applied to all exams.');
    }
}
