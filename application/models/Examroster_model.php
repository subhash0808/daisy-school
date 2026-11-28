<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examroster_model extends CI_Model
{
    private $tables_ready = null;

    public function isReady()
    {
        if ($this->tables_ready === null) {
            $this->tables_ready = $this->db->table_exists('exam_roster_scopes')
                && $this->db->table_exists('exam_roster_exclusions');
        }
        return $this->tables_ready;
    }

    public function getScopeStatus($exam_id, $class_id, $section_id)
    {
        if (!$this->isReady()) {
            return 'draft';
        }
        $scope = $this->db->where('exam_group_class_batch_exam_id', (int) $exam_id)
            ->where('class_id', (int) $class_id)
            ->where('section_id', (int) $section_id)
            ->get('exam_roster_scopes')->row_array();
        return empty($scope) ? 'draft' : $scope['roster_status'];
    }

    public function sync($exam_id, $class_id, $section_id, $user_id = 0)
    {
        if (!$this->isReady()) {
            return array('status' => false, 'message' => 'Exam roster migration has not been run.');
        }

        $exam = $this->getExam($exam_id);
        if (empty($exam)) {
            return array('status' => false, 'message' => 'Selected exam was not found.');
        }

        $class_id = (int) $class_id;
        $section_id = (int) $section_id;
        if (!$this->hasScheduledScope($exam_id, $class_id, $section_id)) {
            return array('status' => false, 'message' => 'Add subjects for this class and section before syncing students.');
        }

        $status = $this->getScopeStatus($exam_id, $class_id, $section_id);
        $students = $this->getLiveStudents($exam->session_id, $class_id, $section_id, false);
        $excluded = $this->getExcludedSessionIds($exam->exam_group_id, $exam->session_id, $class_id, $section_id);
        $eligible = array();
        foreach ($students as $student) {
            if (!isset($excluded[(int) $student['student_session_id']])) {
                $eligible[] = $student;
            }
        }

        $this->db->trans_begin();
        foreach ($eligible as $student) {
            $existing = $this->db->where('exam_group_class_batch_exam_id', (int) $exam_id)
                ->where('student_session_id', (int) $student['student_session_id'])
                ->get('exam_group_class_batch_exam_students')->row_array();
            $row = array(
                'student_id' => (int) $student['student_id'],
                'roll_no' => (string) $student['roll_no'],
                'stream_id' => isset($student['stream_id']) ? (int) $student['stream_id'] : 0,
                'is_active' => 1,
            );
            if (empty($existing)) {
                $row['exam_group_class_batch_exam_id'] = (int) $exam_id;
                $row['student_session_id'] = (int) $student['student_session_id'];
                $this->db->insert('exam_group_class_batch_exam_students', $row);
            } elseif (in_array($status, array('draft', 'schedule_ready'), true)) {
                $this->db->where('id', (int) $existing['id'])->update('exam_group_class_batch_exam_students', $row);
            }
        }

        $this->upsertScope($exam, $class_id, $section_id, $status, $user_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Student roster could not be synced.');
        }
        $this->db->trans_commit();

        return array('status' => true, 'message' => '', 'eligible_count' => count($eligible), 'status_name' => $status);
    }

    public function openMarksEntry($exam_id, $class_id, $section_id, $user_id = 0)
    {
        $sync = $this->sync($exam_id, $class_id, $section_id, $user_id);
        if (!$sync['status']) {
            return $sync;
        }
        $exam = $this->getExam($exam_id);
        $this->db->where('exam_group_class_batch_exam_id', (int) $exam_id)
            ->where('class_id', (int) $class_id)
            ->where('section_id', (int) $section_id)
            ->update('exam_roster_scopes', array(
                'roster_status' => 'marks_entry_open',
                'snapshot_at' => date('Y-m-d H:i:s'),
                'snapshot_by' => (int) $user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ));
        return array('status' => true, 'message' => '', 'eligible_count' => $sync['eligible_count'], 'status_name' => 'marks_entry_open');
    }

    public function markScheduleReady($exam_id, $class_id, $section_id, $user_id = 0)
    {
        $sync = $this->sync($exam_id, $class_id, $section_id, $user_id);
        if (!$sync['status']) {
            return $sync;
        }
        if ($this->getScopeStatus($exam_id, $class_id, $section_id) === 'draft') {
            $this->db->where('exam_group_class_batch_exam_id', (int) $exam_id)
                ->where('class_id', (int) $class_id)->where('section_id', (int) $section_id)
                ->update('exam_roster_scopes', array('roster_status' => 'schedule_ready', 'updated_at' => date('Y-m-d H:i:s')));
        }
        $sync['status_name'] = $this->getScopeStatus($exam_id, $class_id, $section_id);
        return $sync;
    }

    public function changeLifecycleState($exam_id, $class_id, $section_id, $target_status, $user_id = 0)
    {
        $allowed = array('locked' => array('marks_entry_open'), 'published' => array('locked'));
        if (!isset($allowed[$target_status])) {
            return array('status' => false, 'message' => 'Invalid roster lifecycle action.');
        }
        $current = $this->getScopeStatus($exam_id, $class_id, $section_id);
        if (!in_array($current, $allowed[$target_status], true)) {
            return array('status' => false, 'message' => 'This lifecycle action is not available for the current roster state.');
        }
        $this->db->where('exam_group_class_batch_exam_id', (int) $exam_id)
            ->where('class_id', (int) $class_id)->where('section_id', (int) $section_id)
            ->update('exam_roster_scopes', array(
                'roster_status' => $target_status,
                'updated_at' => date('Y-m-d H:i:s'),
                'snapshot_by' => (int) $user_id,
            ));
        return $this->db->affected_rows() >= 0
            ? array('status' => true, 'message' => 'Roster marked ' . str_replace('_', ' ', $target_status) . '.')
            : array('status' => false, 'message' => 'Roster lifecycle state could not be updated.');
    }

    public function getRoster($exam_id, $class_id, $section_id)
    {
        $exam = $this->getExam($exam_id);
        if (empty($exam)) {
            return array('exam' => null, 'students' => array(), 'status_name' => 'draft', 'eligible_count' => 0, 'excluded_count' => 0);
        }
        $students = $this->getLiveStudents($exam->session_id, $class_id, $section_id, true);
        $excluded = $this->getExcludedSessionIds($exam->exam_group_id, $exam->session_id, $class_id, $section_id, true);
        $eligible_count = 0;
        foreach ($students as &$student) {
            $student['is_excluded'] = isset($excluded[(int) $student['student_session_id']]);
            $student['exclusion_reason'] = $student['is_excluded'] ? $excluded[(int) $student['student_session_id']]['reason'] : '';
            if (!$student['is_excluded']) {
                $eligible_count++;
            }
        }
        unset($student);
        return array(
            'exam' => $exam,
            'students' => $students,
            'status_name' => $this->getScopeStatus($exam_id, $class_id, $section_id),
            'eligible_count' => $eligible_count,
            'excluded_count' => count($students) - $eligible_count,
        );
    }

    public function saveExclusions($exam_id, $class_id, $section_id, $excluded_session_ids, $reasons, $user_id = 0)
    {
        if (!$this->isReady()) {
            return array('status' => false, 'message' => 'Exam roster migration has not been run.');
        }
        $exam = $this->getExam($exam_id);
        if (empty($exam)) {
            return array('status' => false, 'message' => 'Selected exam was not found.');
        }
        $scope_status = $this->getScopeStatus($exam_id, $class_id, $section_id);
        if (!in_array($scope_status, array('draft', 'schedule_ready'), true) || $this->groupHasFixedRoster($exam, $class_id, $section_id)) {
            return array('status' => false, 'message' => 'Roster is already fixed for marks entry. New active students can be synced, but exclusions cannot be changed.');
        }

        $live = $this->getLiveStudents($exam->session_id, $class_id, $section_id, false);
        $live_ids = array_fill_keys(array_map(function ($row) { return (int) $row['student_session_id']; }, $live), true);
        $excluded_session_ids = array_values(array_unique(array_map('intval', (array) $excluded_session_ids)));
        foreach ($excluded_session_ids as $student_session_id) {
            if (!isset($live_ids[$student_session_id])) {
                return array('status' => false, 'message' => 'Only active students from the selected class and section can be excluded.');
            }
        }

        $this->db->trans_begin();
        $existing = $this->getExcludedSessionIds($exam->exam_group_id, $exam->session_id, $class_id, $section_id, true);
        foreach ($live_ids as $student_session_id => $unused) {
            $should_exclude = in_array((int) $student_session_id, $excluded_session_ids, true);
            $old = isset($existing[$student_session_id]) ? $existing[$student_session_id] : null;
            if ($should_exclude) {
                $reason = trim((string) (isset($reasons[$student_session_id]) ? $reasons[$student_session_id] : ''));
                if ($reason === '') {
                    $this->db->trans_rollback();
                    return array('status' => false, 'message' => 'Enter an exclusion reason for every excluded student.');
                }
                $data = array(
                    'session_id' => (int) $exam->session_id,
                    'exam_group_id' => (int) $exam->exam_group_id,
                    'class_id' => (int) $class_id,
                    'section_id' => (int) $section_id,
                    'student_session_id' => (int) $student_session_id,
                    'reason' => $reason,
                    'is_active' => 1,
                    'excluded_by' => (int) $user_id,
                    'excluded_at' => date('Y-m-d H:i:s'),
                    'restored_by' => null,
                    'restored_at' => null,
                    'updated_at' => date('Y-m-d H:i:s'),
                );
                if ($old) {
                    $this->db->where('id', (int) $old['id'])->update('exam_roster_exclusions', $data);
                } else {
                    $data['created_at'] = date('Y-m-d H:i:s');
                    $this->db->insert('exam_roster_exclusions', $data);
                }
                $this->setGroupStudentMappingActive($exam, $class_id, $section_id, $student_session_id, 0);
            } elseif ($old && (int) $old['is_active'] === 1) {
                $this->db->where('id', (int) $old['id'])->update('exam_roster_exclusions', array(
                    'is_active' => 0,
                    'restored_by' => (int) $user_id,
                    'restored_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ));
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Roster exclusions could not be saved.');
        }
        $this->db->trans_commit();
        $sync_result = array('status' => true, 'message' => '');
        foreach ($this->getScheduledExamIds($exam, $class_id, $section_id) as $scope_exam_id) {
            $sync_result = $this->sync($scope_exam_id, $class_id, $section_id, $user_id);
            if (!$sync_result['status']) {
                return $sync_result;
            }
        }
        return $sync_result;
    }

    public function getEligibleStudentIds($exam_id, $class_id, $section_id, $session_id)
    {
        $exam = $this->getExam($exam_id);
        if (empty($exam) || (int) $exam->session_id !== (int) $session_id) {
            return array();
        }
        $students = $this->getLiveStudents($session_id, $class_id, $section_id, false);
        $excluded = $this->getExcludedSessionIds($exam->exam_group_id, $session_id, $class_id, $section_id);
        $ids = array();
        foreach ($students as $student) {
            if (!isset($excluded[(int) $student['student_session_id']])) {
                $ids[] = (int) $student['student_id'];
            }
        }
        return $ids;
    }

    private function getExam($exam_id)
    {
        return $this->db->where('id', (int) $exam_id)->where('is_deleted', 0)->get('exam_group_class_batch_exams')->row();
    }

    private function hasScheduledScope($exam_id, $class_id, $section_id)
    {
        return $this->db->where('exam_group_class_batch_exams_id', (int) $exam_id)
            ->where('class_id', (int) $class_id)->where('section_id', (int) $section_id)
            ->count_all_results('exam_group_class_batch_exam_subjects') > 0;
    }

    private function getLiveStudents($session_id, $class_id, $section_id, $with_details)
    {
        $stream_column_ready = $this->db->field_exists('StreamId', 'student_session');
        $stream_table_ready = $this->db->table_exists('streams');
        $stream_schema_ready = $stream_column_ready && $stream_table_ready;
        $stream_id_select = $stream_column_ready ? 'COALESCE(ss.StreamId, 0)' : '0';
        $this->db->select('ss.id AS student_session_id, ss.student_id, ss.roll_no, ' . $stream_id_select . ' AS stream_id', false);
        if ($with_details) {
            $stream_name_select = $stream_schema_ready ? 'st.stream' : "''";
            $this->db->select("s.admission_no, s.firstname, s.lastname, s.father_name, c.class AS class_name, sec.section AS section_name, " . $stream_name_select . " AS stream_name", false);
        }
        $this->db->from('student_session ss')
            ->join('students s', 's.id = ss.student_id')
            ->join('classes c', 'c.id = ss.class_id', 'left')
            ->join('sections sec', 'sec.id = ss.section_id', 'left');
        if ($stream_schema_ready) {
            $this->db->join('streams st', 'st.id = ss.StreamId', 'left');
        }
        $this->db
            ->where('ss.session_id', (int) $session_id)
            ->where('ss.class_id', (int) $class_id)
            ->where('ss.section_id', (int) $section_id)
            ->where('ss.is_active', 'yes')
            ->order_by('CASE WHEN CAST(ss.roll_no AS UNSIGNED) > 0 THEN 0 ELSE 1 END', '', false)
            ->order_by('CAST(ss.roll_no AS UNSIGNED)', 'ASC', false)
            ->order_by('s.firstname', 'ASC')->order_by('s.lastname', 'ASC');
        return $this->db->get()->result_array();
    }

    private function getExcludedSessionIds($exam_group_id, $session_id, $class_id, $section_id, $include_inactive = false)
    {
        if (!$this->isReady()) {
            return array();
        }
        $this->db->where('exam_group_id', (int) $exam_group_id)->where('session_id', (int) $session_id)
            ->where('class_id', (int) $class_id)->where('section_id', (int) $section_id);
        if (!$include_inactive) {
            $this->db->where('is_active', 1);
        }
        $rows = $this->db->get('exam_roster_exclusions')->result_array();
        $indexed = array();
        foreach ($rows as $row) {
            $indexed[(int) $row['student_session_id']] = $row;
        }
        return $indexed;
    }

    private function upsertScope($exam, $class_id, $section_id, $status, $user_id)
    {
        $scope = $this->db->where('exam_group_class_batch_exam_id', (int) $exam->id)
            ->where('class_id', (int) $class_id)->where('section_id', (int) $section_id)
            ->get('exam_roster_scopes')->row_array();
        $data = array(
            'session_id' => (int) $exam->session_id,
            'exam_group_id' => (int) $exam->exam_group_id,
            'roster_status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        );
        if (empty($scope)) {
            $data['exam_group_class_batch_exam_id'] = (int) $exam->id;
            $data['class_id'] = (int) $class_id;
            $data['section_id'] = (int) $section_id;
            $data['created_by'] = (int) $user_id;
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('exam_roster_scopes', $data);
        } else {
            $this->db->where('id', (int) $scope['id'])->update('exam_roster_scopes', $data);
        }
    }

    private function groupHasFixedRoster($exam, $class_id, $section_id)
    {
        if (!$this->isReady()) {
            return false;
        }
        return $this->db->where('session_id', (int) $exam->session_id)
            ->where('exam_group_id', (int) $exam->exam_group_id)
            ->where('class_id', (int) $class_id)->where('section_id', (int) $section_id)
            ->where_in('roster_status', array('marks_entry_open', 'locked', 'published'))
            ->count_all_results('exam_roster_scopes') > 0;
    }

    private function getScheduledExamIds($exam, $class_id, $section_id)
    {
        $rows = $this->db->distinct()->select('e.id')
            ->from('exam_group_class_batch_exams e')
            ->join('exam_group_class_batch_exam_subjects es', 'es.exam_group_class_batch_exams_id = e.id')
            ->where('e.exam_group_id', (int) $exam->exam_group_id)
            ->where('e.session_id', (int) $exam->session_id)
            ->where('e.is_deleted', 0)
            ->where('es.class_id', (int) $class_id)->where('es.section_id', (int) $section_id)
            ->get()->result_array();
        return array_map(function ($row) { return (int) $row['id']; }, $rows);
    }

    private function setGroupStudentMappingActive($exam, $class_id, $section_id, $student_session_id, $is_active)
    {
        $rows = $this->db->select('est.id')
            ->from('exam_group_class_batch_exam_students est')
            ->join('exam_group_class_batch_exams e', 'e.id = est.exam_group_class_batch_exam_id')
            ->join('student_session ss', 'ss.id = est.student_session_id')
            ->where('e.exam_group_id', (int) $exam->exam_group_id)
            ->where('e.session_id', (int) $exam->session_id)
            ->where('ss.class_id', (int) $class_id)->where('ss.section_id', (int) $section_id)
            ->where('est.student_session_id', (int) $student_session_id)
            ->get()->result_array();
        if (!empty($rows)) {
            $this->db->where_in('id', array_map(function ($row) { return (int) $row['id']; }, $rows))
                ->update('exam_group_class_batch_exam_students', array('is_active' => (int) $is_active));
        }
    }
}
