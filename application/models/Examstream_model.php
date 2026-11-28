<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examstream_model extends CI_Model
{
    private $ready = null;

    public function isReady()
    {
        if ($this->ready === null) {
            $this->ready = $this->db->field_exists('StreamId', 'student_session')
                && $this->db->table_exists('streams')
                && $this->db->table_exists('exam_class_streams')
                && $this->db->table_exists('exam_subject_group_streams')
                && $this->db->table_exists('exam_subject_streams');
        }
        return $this->ready;
    }

    public function getStreams()
    {
        if (!$this->db->table_exists('streams')) {
            return array();
        }
        return $this->db->select('id, stream, is_active')
            ->where("LOWER(TRIM(COALESCE(stream, ''))) !=", 'common')
            ->order_by('stream', 'ASC')->get('streams')->result_array();
    }

    public function getClassStreams($session_id, $class_id, $section_id = 0)
    {
        if (!$this->isReady() || (int) $class_id <= 0) {
            return array();
        }

        if ($this->db->table_exists('academic_stream_class_sections')) {
            $this->db
                ->distinct()->select('ascs.stream_id AS id, st.stream, st.is_active')
                ->from('academic_stream_class_sections ascs')
                ->join('class_sections cs', 'cs.id = ascs.class_section_id')
                ->join('streams st', 'st.id = ascs.stream_id')
                ->where("LOWER(TRIM(COALESCE(st.stream, ''))) !=", 'common')
                ->where('cs.class_id', (int) $class_id);
            if ((int) $section_id > 0) {
                $this->db->where('cs.section_id', (int) $section_id);
            }
            return $this->db->order_by('st.stream', 'ASC')->get()->result_array();
        }

        return $this->db
            ->select('ecs.stream_id AS id, st.stream, st.is_active')
            ->from('exam_class_streams ecs')
            ->join('streams st', 'st.id = ecs.stream_id')
            ->where("LOWER(TRIM(COALESCE(st.stream, ''))) !=", 'common')
            ->where('ecs.session_id', (int) $session_id)
            ->where('ecs.class_id', (int) $class_id)
            ->where('ecs.is_active', 1)
            ->order_by('st.stream', 'ASC')->get()->result_array();
    }

    public function getClassStreamMap($session_id)
    {
        $map = array();
        if (!$this->isReady()) {
            return $map;
        }
        if ($this->db->table_exists('academic_stream_class_sections')) {
            $rows = $this->db
                ->select('cs.class_id, cs.section_id, ascs.stream_id AS id, st.stream')
                ->from('academic_stream_class_sections ascs')
                ->join('class_sections cs', 'cs.id = ascs.class_section_id')
                ->join('streams st', 'st.id = ascs.stream_id')
                ->where("LOWER(TRIM(COALESCE(st.stream, ''))) !=", 'common')
                ->order_by('st.stream', 'ASC')->get()->result_array();
            $class_seen = array();
            foreach ($rows as $row) {
                $stream = array('id' => (int) $row['id'], 'stream' => $row['stream']);
                $class_key = (int) $row['class_id'];
                $section_key = $class_key . ':' . (int) $row['section_id'];
                $map[$section_key][] = $stream;
                if (!isset($class_seen[$class_key][(int) $row['id']])) {
                    $map[$class_key][] = $stream;
                    $class_seen[$class_key][(int) $row['id']] = true;
                }
            }
            return $map;
        }
        $rows = $this->db
            ->select('ecs.class_id, ecs.stream_id AS id, st.stream')
            ->from('exam_class_streams ecs')
            ->join('streams st', 'st.id = ecs.stream_id')
            ->where("LOWER(TRIM(COALESCE(st.stream, ''))) !=", 'common')
            ->where('ecs.session_id', (int) $session_id)->where('ecs.is_active', 1)
            ->order_by('st.stream', 'ASC')->get()->result_array();
        foreach ($rows as $row) {
            $map[(int) $row['class_id']][] = array('id' => (int) $row['id'], 'stream' => $row['stream']);
        }

        return $map;
    }

    public function classRequiresStream($session_id, $class_id, $section_id = 0)
    {
        return count($this->getClassStreams($session_id, $class_id, $section_id)) > 0;
    }

    public function isValidClassStream($session_id, $class_id, $stream_id, $section_id = 0)
    {
        if (!$this->classRequiresStream($session_id, $class_id, $section_id)) {
            return (int) $stream_id === 0;
        }
        $allowed = array_map('intval', array_column($this->getClassStreams($session_id, $class_id, $section_id), 'id'));
        return in_array((int) $stream_id, $allowed, true);
    }

    public function getAcademicClassSections()
    {
        return $this->db
            ->select('cs.id AS class_section_id, cs.class_id, c.class, cs.section_id, s.section')
            ->from('class_sections cs')
            ->join('classes c', 'c.id = cs.class_id')
            ->join('sections s', 's.id = cs.section_id')
            ->order_by('c.id', 'ASC')->order_by('cs.id', 'ASC')->get()->result_array();
    }

    public function getStreamClassSectionIds($stream_id)
    {
        if (!$this->db->table_exists('academic_stream_class_sections') || (int) $stream_id <= 0) {
            return array();
        }
        return array_map('intval', array_column($this->db->select('class_section_id')
            ->where('stream_id', (int) $stream_id)
            ->get('academic_stream_class_sections')->result_array(), 'class_section_id'));
    }

    public function getStreamMasterList()
    {
        $streams = $this->getStreams();
        if (empty($streams) || !$this->db->table_exists('academic_stream_class_sections')) {
            return $streams;
        }
        $maps = $this->db
            ->select('ascs.stream_id, c.class, s.section')
            ->from('academic_stream_class_sections ascs')
            ->join('class_sections cs', 'cs.id = ascs.class_section_id')
            ->join('classes c', 'c.id = cs.class_id')
            ->join('sections s', 's.id = cs.section_id')
            ->order_by('c.id', 'ASC')->order_by('cs.id', 'ASC')->get()->result_array();
        $labels = array();
        foreach ($maps as $map) {
            $labels[(int) $map['stream_id']][] = $map['class'] . '-' . $map['section'];
        }
        foreach ($streams as &$stream) {
            $stream['scope_labels'] = isset($labels[(int) $stream['id']]) ? $labels[(int) $stream['id']] : array();
        }
        unset($stream);
        return $streams;
    }

    public function saveStreamMaster($stream_id, $name, $class_section_ids, $user_id, $sync_session_id = 0)
    {
        if (!$this->db->table_exists('academic_stream_class_sections')) {
            return array('status' => false, 'message' => 'Run the latest stream migration before saving Stream Master.');
        }
        $stream_id = (int) $stream_id;
        $name = trim((string) $name);
        $class_section_ids = array_values(array_unique(array_filter(array_map('intval', (array) $class_section_ids))));
        if (strtolower($name) === 'common') {
            return array('status' => false, 'message' => 'Common is automatic and cannot be created as a stream.');
        }
        if ($name === '' || empty($class_section_ids)) {
            return array('status' => false, 'message' => 'Stream name and at least one class-section are required.');
        }
        $this->db->where('LOWER(stream)', strtolower($name));
        if ($stream_id > 0) {
            $this->db->where('id !=', $stream_id);
        }
        if ($this->db->count_all_results('streams') > 0) {
            return array('status' => false, 'message' => 'This stream name already exists.');
        }
        $valid_ids = array_map('intval', array_column($this->db->select('id')->where_in('id', $class_section_ids)
            ->get('class_sections')->result_array(), 'id'));
        if (count($valid_ids) !== count($class_section_ids)) {
            return array('status' => false, 'message' => 'One or more class-section selections are invalid.');
        }

        if ($stream_id > 0) {
            $removed_ids = array_values(array_diff($this->getStreamClassSectionIds($stream_id), $class_section_ids));
            if (!empty($removed_ids)) {
                $assigned = $this->db->from('student_session ss')->join('class_sections cs', 'cs.class_id = ss.class_id AND cs.section_id = ss.section_id')
                    ->where('ss.StreamId', $stream_id)->where_in('cs.id', $removed_ids)
                    ->count_all_results();
                if ($assigned > 0) {
                    return array('status' => false, 'message' => 'This mapping is assigned to students. Move those students before removing it.');
                }
            }
        }

        $this->db->trans_begin();
        if ($stream_id > 0) {
            $this->db->where('id', $stream_id)->update('streams', array('stream' => $name, 'updated_at' => date('Y-m-d')));
        } else {
            $this->db->insert('streams', array('stream' => $name, 'is_active' => 'yes', 'updated_at' => date('Y-m-d')));
            $stream_id = (int) $this->db->insert_id();
        }
        $this->db->where('stream_id', $stream_id)->delete('academic_stream_class_sections');
        $now = date('Y-m-d H:i:s');
        foreach ($class_section_ids as $class_section_id) {
            $this->db->insert('academic_stream_class_sections', array(
                'session_id' => 0, 'stream_id' => $stream_id, 'class_section_id' => $class_section_id,
                'created_by' => (int) $user_id, 'created_at' => $now,
            ));
        }
        if ((int) $sync_session_id > 0) {
            $this->syncAcademicStreamProjection((int) $sync_session_id, $stream_id, $user_id);
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Stream Master could not be saved.');
        }
        $this->db->trans_commit();
        foreach (array_unique(array_column($this->getAcademicClassSections(), 'class_id')) as $class_id) {
            $this->syncScopeExamSubjectStreams((int) $sync_session_id, (int) $class_id);
        }
        return array('status' => true, 'message' => '', 'stream_id' => $stream_id);
    }

    private function syncAcademicStreamProjection($session_id, $stream_id, $user_id)
    {
        $this->db->where('session_id', (int) $session_id)->where('stream_id', (int) $stream_id)->delete('exam_class_streams');
        $classes = $this->db->distinct()->select('cs.class_id')
            ->from('academic_stream_class_sections ascs')->join('class_sections cs', 'cs.id = ascs.class_section_id')
            ->where('ascs.stream_id', (int) $stream_id)
            ->get()->result_array();
        $now = date('Y-m-d H:i:s');
        foreach ($classes as $class) {
            $this->db->insert('exam_class_streams', array(
                'session_id' => (int) $session_id, 'class_id' => (int) $class['class_id'], 'stream_id' => (int) $stream_id,
                'is_active' => 1, 'created_by' => (int) $user_id, 'created_at' => $now, 'updated_at' => $now,
            ));
        }
    }

    public function saveClassStreams($session_id, $class_id, $stream_ids, $user_id)
    {
        if (!$this->isReady()) {
            return array('status' => false, 'message' => 'Run the exam stream migration before saving stream setup.');
        }
        $stream_ids = array_values(array_unique(array_filter(array_map('intval', (array) $stream_ids))));
        if (!empty($stream_ids)) {
            $valid = $this->db->select('id')->where_in('id', $stream_ids)
                ->where("LOWER(TRIM(COALESCE(stream, ''))) !=", 'common')->get('streams')->result_array();
            $valid_ids = array_map('intval', array_column($valid, 'id'));
            if (count($valid_ids) !== count($stream_ids)) {
                return array('status' => false, 'message' => 'One or more selected streams are invalid.');
            }
        }
        $existing_ids = array_map('intval', array_column($this->getClassStreams($session_id, $class_id), 'id'));
        $removed_ids  = array_values(array_diff($existing_ids, $stream_ids));
        if (!empty($removed_ids)) {
            $assigned_count = $this->db->where('session_id', (int) $session_id)->where('class_id', (int) $class_id)
                ->where_in('StreamId', $removed_ids)->count_all_results('student_session');
            if ($assigned_count > 0) {
                return array('status' => false, 'message' => 'A selected stream is assigned to students and cannot be removed from this class.');
            }
        }
        $this->db->trans_begin();
        $this->db->where('session_id', (int) $session_id)->where('class_id', (int) $class_id)->delete('exam_class_streams');
        $now = date('Y-m-d H:i:s');
        foreach ($stream_ids as $stream_id) {
            $this->db->insert('exam_class_streams', array(
                'session_id' => (int) $session_id, 'class_id' => (int) $class_id, 'stream_id' => $stream_id,
                'is_active' => 1, 'created_by' => (int) $user_id, 'created_at' => $now, 'updated_at' => $now,
            ));
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Class stream setup could not be saved.');
        }
        $this->db->trans_commit();
        $this->syncScopeExamSubjectStreams($session_id, $class_id);
        return array('status' => true, 'message' => '');
    }

    public function getSubjectGroupAssignments($session_id, $class_id, $section_id)
    {
        if (!$this->isReady() || (int) $section_id <= 0) {
            return array();
        }
        $rows = $this->db
            ->select('sgcs.id, sgcs.subject_group_id, sg.name')
            ->from('subject_group_class_sections sgcs')
            ->join('class_sections cs', 'cs.id = sgcs.class_section_id')
            ->join('subject_groups sg', 'sg.id = sgcs.subject_group_id')
            ->where('sgcs.session_id', (int) $session_id)
            ->where('cs.class_id', (int) $class_id)->where('cs.section_id', (int) $section_id)
            ->order_by('sg.name', 'ASC')->get()->result_array();
        if (empty($rows)) {
            return array();
        }
        $ids = array_map('intval', array_column($rows, 'id'));
        $maps = $this->db->select('subject_group_class_section_id, stream_id')
            ->where_in('subject_group_class_section_id', $ids)->get('exam_subject_group_streams')->result_array();
        $by_assignment = array();
        foreach ($maps as $map) {
            $by_assignment[(int) $map['subject_group_class_section_id']][] = (int) $map['stream_id'];
        }
        foreach ($rows as &$row) {
            $row['stream_ids'] = isset($by_assignment[(int) $row['id']]) ? $by_assignment[(int) $row['id']] : array();
        }
        unset($row);
        return $rows;
    }

    public function saveSubjectGroupStreams($session_id, $class_id, $section_id, $posted, $user_id)
    {
        $assignments = $this->getSubjectGroupAssignments($session_id, $class_id, $section_id);
        $valid_assignments = array_fill_keys(array_map('intval', array_column($assignments, 'id')), true);
        $class_streams = $this->getClassStreams($session_id, $class_id, $section_id);
        $valid_streams = array_fill_keys(array_map('intval', array_column($class_streams, 'id')), true);
        $this->db->trans_begin();
        foreach ($valid_assignments as $assignment_id => $unused) {
            $this->db->where('subject_group_class_section_id', $assignment_id)->delete('exam_subject_group_streams');
            $stream_ids = array_values(array_unique(array_filter(array_map('intval', isset($posted[$assignment_id]) ? (array) $posted[$assignment_id] : array()))));
            foreach ($stream_ids as $stream_id) {
                if (!isset($valid_streams[$stream_id])) {
                    $this->db->trans_rollback();
                    return array('status' => false, 'message' => 'A subject group contains an invalid stream selection.');
                }
                $this->db->insert('exam_subject_group_streams', array(
                    'subject_group_class_section_id' => $assignment_id, 'stream_id' => $stream_id,
                    'created_by' => (int) $user_id, 'created_at' => date('Y-m-d H:i:s'),
                ));
            }
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Subject stream mapping could not be saved.');
        }
        $this->db->trans_commit();
        $this->syncScopeExamSubjectStreams($session_id, $class_id, $section_id);
        return array('status' => true, 'message' => '');
    }

    public function studentStreamChangeError($student_session_id, $new_stream_id)
    {
        $row = $this->db->select('StreamId')->where('id', (int) $student_session_id)->get('student_session')->row_array();
        $old_stream_id = empty($row) ? 0 : (int) $row['StreamId'];
        $new_stream_id = (int) $new_stream_id;
        if (empty($row) || $old_stream_id === $new_stream_id) {
            return '';
        }
        $marks_count = $this->db->from('exam_group_exam_results r')
            ->join('exam_group_class_batch_exam_students est', 'est.id = r.exam_group_class_batch_exam_student_id')
            ->where('est.student_session_id', (int) $student_session_id)->count_all_results();
        if ($marks_count <= 0) {
            return '';
        }

        if ($old_stream_id > 0 || $new_stream_id <= 0) {
            return 'Stream cannot be changed after exam marks or grades have been saved.';
        }
        if (!$this->db->table_exists('exam_subject_streams')) {
            return 'Run the latest stream migration before assigning a stream to this student.';
        }

        $sql = "SELECT COUNT(DISTINCT r.exam_group_class_batch_exam_subject_id) AS incompatible_count
            FROM exam_group_exam_results r
            INNER JOIN exam_group_class_batch_exam_students est
                ON est.id = r.exam_group_class_batch_exam_student_id
            WHERE est.student_session_id = ?
              AND EXISTS (
                  SELECT 1 FROM exam_subject_streams any_map
                  WHERE any_map.exam_subject_id = r.exam_group_class_batch_exam_subject_id
              )
              AND NOT EXISTS (
                  SELECT 1 FROM exam_subject_streams selected_map
                  WHERE selected_map.exam_subject_id = r.exam_group_class_batch_exam_subject_id
                    AND selected_map.stream_id = ?
              )";
        $incompatible = $this->db->query($sql, array((int) $student_session_id, $new_stream_id))->row_array();
        return !empty($incompatible['incompatible_count'])
            ? 'Initial stream assignment conflicts with saved exam subjects. Review the student marks before assigning this stream.'
            : '';
    }

    private function syncStudentStreamProjection($student_session_id, $stream_id)
    {
        $student_session_id = (int) $student_session_id;
        $stream_id = (int) $stream_id;
        if ($student_session_id <= 0) {
            return;
        }
        foreach (array('exam_group_class_batch_exam_students', 'exam_cce_component_results', 'exam_cce_subject_results', 'exam_cce_student_results') as $table) {
            if ($this->db->table_exists($table) && $this->db->field_exists('stream_id', $table)) {
                $this->db->where('student_session_id', $student_session_id)->update($table, array('stream_id' => $stream_id));
            }
        }
    }

    public function recordStudentStreamAssignment($student_session_id, $session_id, $class_id, $section_id, $old_stream_id, $new_stream_id, $user_id, $source)
    {
        if ((int) $student_session_id <= 0) {
            return;
        }
        $this->syncStudentStreamProjection($student_session_id, $new_stream_id);
        if (!$this->db->table_exists('exam_student_stream_history') || (int) $old_stream_id === (int) $new_stream_id) {
            return;
        }
        $this->db->insert('exam_student_stream_history', array(
            'student_session_id' => (int) $student_session_id,
            'session_id' => (int) $session_id,
            'class_id' => (int) $class_id,
            'section_id' => (int) $section_id,
            'old_stream_id' => (int) $old_stream_id > 0 ? (int) $old_stream_id : null,
            'new_stream_id' => (int) $new_stream_id > 0 ? (int) $new_stream_id : null,
            'changed_by' => (int) $user_id,
            'change_source' => substr((string) $source, 0, 30),
            'changed_at' => date('Y-m-d H:i:s'),
        ));
    }

    public function getSectionStudents($session_id, $class_id, $section_id)
    {
        if (!$this->db->field_exists('StreamId', 'student_session')) {
            return array();
        }
        return $this->db
            ->select("ss.id AS student_session_id, ss.student_id, ss.roll_no, COALESCE(ss.StreamId, 0) AS stream_id, CONCAT_WS(' ', s.firstname, s.lastname) AS student_name, s.admission_no, st.stream AS stream_name", false)
            ->from('student_session ss')->join('students s', 's.id = ss.student_id')
            ->join('streams st', 'st.id = ss.StreamId', 'left')
            ->where('ss.session_id', (int) $session_id)->where('ss.class_id', (int) $class_id)
            ->where('ss.section_id', (int) $section_id)->where('ss.is_active', 'yes')
            ->order_by('ss.roll_no', 'ASC')->order_by('s.firstname', 'ASC')->get()->result_array();
    }

    public function saveStudentStreams($session_id, $class_id, $section_id, $posted, $user_id, $source = 'stream_setup')
    {
        $allowed_streams = array_fill_keys(array_map('intval', array_column($this->getClassStreams($session_id, $class_id, $section_id), 'id')), true);
        if (empty($allowed_streams)) {
            return array('status' => false, 'message' => 'Configure streams for this class first.');
        }
        $students = $this->getSectionStudents($session_id, $class_id, $section_id);
        $student_map = array();
        foreach ($students as $student) $student_map[(int) $student['student_session_id']] = $student;

        $this->db->trans_begin();
        $updated_count = 0;
        foreach ((array) $posted as $student_session_id => $stream_id) {
            $student_session_id = (int) $student_session_id;
            $stream_id = (int) $stream_id;
            if (!isset($student_map[$student_session_id])) {
                $this->db->trans_rollback();
                return array('status' => false, 'message' => 'A submitted student does not belong to the selected class and section.');
            }
            if (!isset($allowed_streams[$stream_id])) {
                $this->db->trans_rollback();
                return array('status' => false, 'message' => 'Select a valid stream for every student being changed.');
            }
            $old_stream_id = (int) $student_map[$student_session_id]['stream_id'];
            if ($old_stream_id === $stream_id) continue;
            $change_error = $this->studentStreamChangeError($student_session_id, $stream_id);
            if ($change_error !== '') {
                $this->db->trans_rollback();
                return array('status' => false, 'message' => $student_map[$student_session_id]['student_name'] . ': ' . $change_error);
            }
            $this->db->where('id', $student_session_id)->update('student_session', array('StreamId' => $stream_id));
            $this->recordStudentStreamAssignment($student_session_id, $session_id, $class_id, $section_id, $old_stream_id, $stream_id, $user_id, $source);
            $updated_count++;
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Student stream assignments could not be saved.');
        }
        $this->db->trans_commit();
        return array('status' => true, 'message' => '', 'updated_count' => $updated_count);
    }

    public function syncExamSubjectStreams($exam_id, $class_id, $section_id)
    {
        if (!$this->isReady()) return;
        $exam = $this->db->select('session_id')->where('id', (int) $exam_id)->get('exam_group_class_batch_exams')->row_array();
        if (empty($exam)) return;
        $subjects = $this->db->select('id, subject_id')->where('exam_group_class_batch_exams_id', (int) $exam_id)
            ->where('class_id', (int) $class_id)->where('section_id', (int) $section_id)
            ->get('exam_group_class_batch_exam_subjects')->result_array();
        foreach ($subjects as $subject) {
            $this->db->where('exam_subject_id', (int) $subject['id'])->delete('exam_subject_streams');
            if (!$this->classRequiresStream($exam['session_id'], $class_id)) continue;
            $assignments = $this->db->select('sgcs.id')
                ->from('subject_group_class_sections sgcs')
                ->join('class_sections cs', 'cs.id = sgcs.class_section_id')
                ->join('subject_group_subjects sgs', 'sgs.subject_group_id = sgcs.subject_group_id AND sgs.session_id = sgcs.session_id')
                ->where('sgcs.session_id', (int) $exam['session_id'])->where('cs.class_id', (int) $class_id)
                ->where('cs.section_id', (int) $section_id)->where('sgs.subject_id', (int) $subject['subject_id'])
                ->get()->result_array();
            if (empty($assignments)) continue;
            $stream_ids = array();
            $applies_to_all = false;
            foreach ($assignments as $assignment) {
                $maps = $this->db->select('stream_id')->where('subject_group_class_section_id', (int) $assignment['id'])
                    ->get('exam_subject_group_streams')->result_array();
                if (empty($maps)) {
                    $applies_to_all = true;
                    break;
                }
                $stream_ids = array_merge($stream_ids, array_map('intval', array_column($maps, 'stream_id')));
            }
            if ($applies_to_all) continue;
            foreach (array_values(array_unique($stream_ids)) as $stream_id) {
                $this->db->insert('exam_subject_streams', array(
                    'exam_subject_id' => (int) $subject['id'], 'stream_id' => $stream_id, 'created_at' => date('Y-m-d H:i:s'),
                ));
            }
        }
    }

    public function syncScopeExamSubjectStreams($session_id, $class_id, $section_id = 0)
    {
        if (!$this->isReady()) return;
        $this->db->distinct()->select('es.exam_group_class_batch_exams_id AS exam_id, es.section_id')
            ->from('exam_group_class_batch_exam_subjects es')
            ->join('exam_group_class_batch_exams e', 'e.id = es.exam_group_class_batch_exams_id')
            ->where('e.session_id', (int) $session_id)->where('es.class_id', (int) $class_id);
        if ((int) $section_id > 0) $this->db->where('es.section_id', (int) $section_id);
        $scopes = $this->db->get()->result_array();
        foreach ($scopes as $scope) {
            $this->syncExamSubjectStreams((int) $scope['exam_id'], (int) $class_id, (int) $scope['section_id']);
        }
    }

    public function getEligibleExamSubjectIds($exam_id, $class_id, $section_id, $stream_id)
    {
        if (!$this->isReady() || (int) $stream_id <= 0) return array();
        $sql = 'SELECT es.id FROM exam_group_class_batch_exam_subjects es '
            . 'LEFT JOIN exam_subject_streams ess ON ess.exam_subject_id = es.id '
            . 'WHERE es.exam_group_class_batch_exams_id = ? AND es.class_id = ? AND es.section_id = ? '
            . 'GROUP BY es.id HAVING COUNT(ess.id) = 0 OR SUM(ess.stream_id = ?) > 0';
        return array_map('intval', array_column($this->db->query($sql, array((int) $exam_id, (int) $class_id, (int) $section_id, (int) $stream_id))->result_array(), 'id'));
    }
}
