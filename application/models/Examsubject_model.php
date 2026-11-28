<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examsubject_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();

    }

    public function add($insert_array, $update_array, $not_be_del, $exam_id, $class_id = null, $section_id = null)
    {
        if (empty($insert_array) && empty($update_array)) {
            return array('status' => false, 'message' => 'No subjects were submitted. Existing subjects have not been changed.');
        }
        if ((int) $exam_id <= 0 || (int) $class_id <= 0 || (int) $section_id <= 0) {
            return array('status' => false, 'message' => 'Exam, class and section are required.');
        }

        $db_debug = $this->db->db_debug;
        $this->db->db_debug = false;
        $stage = 'begin';
        $transaction_started = false;
        try {
            if ($this->db->trans_begin() === false) {
                throw new RuntimeException('begin');
            }
            $transaction_started = true;
            $stage = 'insert';
            foreach ((array) $insert_array as $insert_value) {
                if ($this->db->insert('exam_group_class_batch_exam_subjects', $insert_value) === false) {
                    throw new RuntimeException('insert');
                }
                $not_be_del[] = $this->db->insert_id();
            }

            $stage = 'update';
            if (!empty($update_array)) {
                $updated = $this->db->update_batch('exam_group_class_batch_exam_subjects', $update_array, 'id');
                if ($updated === false) {
                    throw new RuntimeException('update');
                }
            }

            $stage = 'select_removals';
            $this->db->select('id')->where('exam_group_class_batch_exams_id', (int) $exam_id);
            if (!empty($class_id) && !empty($section_id)) {
                $this->db->where('class_id', (int) $class_id)->where('section_id', (int) $section_id);
            }
            if (!empty($not_be_del)) {
                $this->db->where_not_in('id', array_map('intval', $not_be_del));
            }
            $delete_query = $this->db->get('exam_group_class_batch_exam_subjects');
            if ($delete_query === false) {
                throw new RuntimeException('select_removals');
            }
            $delete_rows = $delete_query->result_array();
            $delete_ids  = array_column($delete_rows, 'id');

            if (!empty($delete_ids)) {
                $stage = 'check_saved_marks';
                $used_count = $this->db
                    ->where_in('exam_group_class_batch_exam_subject_id', $delete_ids)
                    ->count_all_results('exam_group_exam_results');
                if ($used_count > 0) {
                    $this->db->trans_rollback();
                    return array('status' => false, 'message' => 'A subject with saved marks cannot be removed from the exam.');
                }
                $stage = 'remove';
                if ($this->db->where_in('id', $delete_ids)->delete('exam_group_class_batch_exam_subjects') === false) {
                    throw new RuntimeException('remove');
                }
            }

            // Verify retained rows in this exact scope before reporting success.
            $stage = 'verify';
            $expected_ids = array_values(array_unique(array_map('intval', (array) $not_be_del)));
            if (empty($expected_ids)) {
                throw new RuntimeException('verify_empty');
            }
            $verify = $this->db->select('id')
                ->where('exam_group_class_batch_exams_id', (int) $exam_id)
                ->where('class_id', (int) $class_id)->where('section_id', (int) $section_id)
                ->where_in('id', $expected_ids)->get('exam_group_class_batch_exam_subjects');
            if ($verify === false) {
                throw new RuntimeException('verify_query');
            }
            $stored_count = $verify->num_rows();
            if ($stored_count !== count($expected_ids)) {
                throw new RuntimeException('verify_count');
            }
            if ($this->db->trans_status() === false) {
                throw new RuntimeException('transaction_failed');
            }

            $stage = 'commit';
            if ($this->db->trans_commit() === false) {
                throw new RuntimeException('commit');
            }
            $transaction_started = false;
            return array('status' => true, 'message' => '');
        } catch (Throwable $error) {
            $db_error = $this->db->error();
            $rolled_back = $transaction_started ? $this->db->trans_rollback() : false;
            log_message('error', '[EXAM_SUBJECT_SAVE] ' . json_encode(array(
                'exam_id' => (int) $exam_id, 'class_id' => (int) $class_id, 'section_id' => (int) $section_id, 'stage' => $stage,
                'db_error_code' => isset($db_error['code']) ? (int) $db_error['code'] : 0,
                'rollback_ok' => (bool) $rolled_back, 'exception_type' => get_class($error))));
            return array('status' => false, 'message' => 'Exam subjects could not be saved. Please contact the administrator.');
        } finally {
            $this->db->db_debug = $db_debug;
        }
    }

    public function saveClassSchedule($templates, $exam_id, $class_id, $section_subjects, $managed_subject_ids)
    {
        $exam_id = (int) $exam_id;
        $class_id = (int) $class_id;
        if ($exam_id <= 0 || $class_id <= 0 || empty($templates) || empty($section_subjects)) {
            return array('status' => false, 'message' => 'Select a class, sections and at least one subject.');
        }
        if (!$this->db->table_exists('exam_roster_scopes')) {
            return array('status' => false, 'message' => 'Run the exam roster migration before saving a class schedule.');
        }

        $templates_by_subject = array();
        foreach ($templates as $template) {
            $subject_id = (int) $template['subject_id'];
            if ($subject_id <= 0 || isset($templates_by_subject[$subject_id])) {
                return array('status' => false, 'message' => 'Each selected subject must be unique.');
            }
            $templates_by_subject[$subject_id] = $template;
        }
        $section_ids = array_values(array_unique(array_map('intval', array_keys($section_subjects))));
        $managed_subjects = array_fill_keys(array_map('intval', (array) $managed_subject_ids), true);
        foreach ($section_subjects as $section_id => $allowed) {
            if ((int) $section_id <= 0 || empty(array_intersect_key($templates_by_subject, $allowed))) {
                return array('status' => false, 'message' => 'At least one selected subject must apply to every selected section.');
            }
        }

        $db_debug = $this->db->db_debug;
        $this->db->db_debug = false;
        $started = false;
        try {
            if ($this->db->trans_begin() === false) {
                throw new RuntimeException('begin');
            }
            $started = true;
            $placeholders = implode(',', array_fill(0, count($section_ids), '?'));
            $params = array_merge(array($exam_id, $class_id), $section_ids);
            $scope_rows = $this->db->query(
                'SELECT section_id, roster_status FROM exam_roster_scopes WHERE exam_group_class_batch_exam_id = ? AND class_id = ? AND section_id IN (' . $placeholders . ') FOR UPDATE',
                $params
            );
            if ($scope_rows === false) {
                throw new RuntimeException('scope_query');
            }
            foreach ($scope_rows->result_array() as $scope) {
                if (!in_array($scope['roster_status'], array('draft', 'schedule_ready'), true)) {
                    $this->db->trans_rollback();
                    return array('status' => false, 'message' => 'Marks entry is open or the roster is locked for a selected section. Edit it individually.');
                }
            }

            $existing_query = $this->db->query(
                'SELECT id, section_id, subject_id, room_no FROM exam_group_class_batch_exam_subjects WHERE exam_group_class_batch_exams_id = ? AND class_id = ? AND section_id IN (' . $placeholders . ') FOR UPDATE',
                $params
            );
            if ($existing_query === false) {
                throw new RuntimeException('existing_query');
            }
            $existing = array();
            $existing_ids = array();
            foreach ($existing_query->result_array() as $row) {
                $section_id = (int) $row['section_id'];
                $subject_id = (int) $row['subject_id'];
                if (isset($existing[$section_id][$subject_id])) {
                    $this->db->trans_rollback();
                    return array('status' => false, 'message' => 'Duplicate scheduled subjects exist in a selected section. Review that section first.');
                }
                $existing[$section_id][$subject_id] = $row;
                $existing_ids[] = (int) $row['id'];
            }
            if (!empty($existing_ids)) {
                $saved_marks = $this->db->where_in('exam_group_class_batch_exam_subject_id', $existing_ids)
                    ->count_all_results('exam_group_exam_results');
                if ($saved_marks === false) {
                    throw new RuntimeException('marks_query');
                }
                if ($saved_marks > 0) {
                    $this->db->trans_rollback();
                    return array('status' => false, 'message' => 'A selected section already has saved marks. Use its section-specific editor; class-wide changes were not saved.');
                }
            }

            $keep_ids = array();
            foreach ($section_subjects as $section_id => $allowed) {
                $section_id = (int) $section_id;
                foreach ($templates_by_subject as $subject_id => $template) {
                    if (!isset($allowed[$subject_id])) {
                        continue;
                    }
                    $row = $template;
                    $row['exam_group_class_batch_exams_id'] = $exam_id;
                    $row['class_id'] = $class_id;
                    $row['section_id'] = $section_id;
                    $row['subject_id'] = $subject_id;
                    $row['subject_order'] = (int) $allowed[$subject_id];
                    $old = isset($existing[$section_id][$subject_id]) ? $existing[$section_id][$subject_id] : null;
                    $row['room_no'] = $old ? $old['room_no'] : '';
                    if ($old) {
                        if ($this->db->where('id', (int) $old['id'])->update('exam_group_class_batch_exam_subjects', $row) === false) {
                            throw new RuntimeException('update');
                        }
                        $keep_ids[] = (int) $old['id'];
                    } else {
                        if ($this->db->insert('exam_group_class_batch_exam_subjects', $row) === false) {
                            throw new RuntimeException('insert');
                        }
                        $keep_ids[] = (int) $this->db->insert_id();
                    }
                }
            }

            $remove_ids = array();
            foreach ($existing as $section_id => $section_rows) {
                foreach ($section_rows as $subject_id => $old) {
                    if (isset($managed_subjects[$subject_id], $section_subjects[$section_id][$subject_id])
                        && !in_array((int) $old['id'], $keep_ids, true)) {
                        $remove_ids[] = (int) $old['id'];
                    }
                }
            }
            if (!empty($remove_ids) && $this->db->where_in('id', $remove_ids)->delete('exam_group_class_batch_exam_subjects') === false) {
                throw new RuntimeException('remove');
            }
            $stored = $this->db->where('exam_group_class_batch_exams_id', $exam_id)
                ->where('class_id', $class_id)->where_in('section_id', $section_ids)
                ->where_in('id', $keep_ids)->count_all_results('exam_group_class_batch_exam_subjects');
            if ($stored === false || (int) $stored !== count($keep_ids) || $this->db->trans_status() === false) {
                throw new RuntimeException('verify');
            }
            if ($this->db->trans_commit() === false) {
                throw new RuntimeException('commit');
            }
            $started = false;
            return array('status' => true, 'message' => '');
        } catch (Throwable $error) {
            if ($started) {
                $this->db->trans_rollback();
            }
            log_message('error', '[EXAM_CLASS_SCHEDULE] ' . json_encode(array(
                'exam_id' => $exam_id, 'class_id' => $class_id, 'stage' => $error->getMessage(),
            )));
            return array('status' => false, 'message' => 'Class schedule could not be saved. Please try again.');
        } finally {
            $this->db->db_debug = $db_debug;
        }
    }

}
