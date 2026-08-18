<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Readingperformance_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function getStatusList()
    {
        return array('Pass', 'Fail', 'Weak', 'Improving', 'Improved', 'Good', 'Excellent', 'Absent');
    }

    public function getReadingLevelList()
    {
        return array('Emergent', 'Letter', 'Word', 'Sentence', 'Paragraph', 'Fluent', 'Advanced');
    }

    public function getAssessmentTypeList()
    {
        return array('Baseline', 'Routine', 'Reassessment');
    }

    public function getMappings($filters = array())
    {
        $this->db->select('rtm.*,staff.name,staff.surname,staff.employee_id,subjects.name as subject_name,subjects.code as subject_code');
        $this->db->from('reading_teacher_mappings rtm');
        $this->db->join('staff', 'staff.id = rtm.staff_id', 'left');
        $this->db->join('subjects', 'subjects.id = rtm.subject_id', 'left');

        foreach (array('staff_id', 'subject_id') as $key) {
            if (!empty($filters[$key])) {
                $this->db->where('rtm.' . $key, (int) $filters[$key]);
            }
        }
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $this->db->where('rtm.is_active', (int) $filters['is_active']);
        }

        $this->db->order_by('staff.name', 'asc');
        $this->db->order_by('subjects.name', 'asc');
        return $this->db->get()->result_array();
    }

    public function getMapping($id)
    {
        return $this->db->get_where('reading_teacher_mappings', array('id' => (int) $id))->row_array();
    }

    public function getTeacherSubjects($staff_id)
    {
        $staff_ids = $this->getEquivalentStaffIds($staff_id);
        $this->db->select('subjects.id,subjects.name,subjects.code');
        $this->db->from('reading_teacher_mappings rtm');
        $this->db->join('subjects', 'subjects.id = rtm.subject_id');
        $this->db->where_in('rtm.staff_id', $staff_ids);
        $this->db->where('rtm.is_active', 1);
        $this->db->group_by(array('subjects.id', 'subjects.name', 'subjects.code'));
        $this->db->order_by('subjects.name', 'asc');
        return $this->db->get()->result_array();
    }

    public function getAssignmentOverview()
    {
        $mappings = $this->getMappings(array('is_active' => 1));
        if (empty($mappings)) {
            return array();
        }

        $staff_rows = $this->db
            ->select('id,name,surname,employee_id')
            ->where('is_active', 1)
            ->order_by('id', 'asc')
            ->get('staff')
            ->result_array();

        $staff_by_id = array();
        $canonical_staff = array();
        foreach ($staff_rows as $staff) {
            $name_key = $this->normalizedStaffName($staff['name'], $staff['surname']);
            $staff['_name_key'] = $name_key;
            $staff_by_id[(int) $staff['id']] = $staff;
            if (!isset($canonical_staff[$name_key])) {
                $canonical_staff[$name_key] = $staff;
            }
        }

        $overview = array();
        foreach ($mappings as $mapping) {
            $mapping_staff_id = (int) $mapping['staff_id'];
            $subject_id = (int) $mapping['subject_id'];
            if ($subject_id <= 0 || !isset($staff_by_id[$mapping_staff_id])) {
                continue;
            }

            $name_key = $staff_by_id[$mapping_staff_id]['_name_key'];
            $overview_key = $name_key . '|' . $subject_id;
            if (isset($overview[$overview_key])) {
                continue;
            }

            $staff = $canonical_staff[$name_key];
            $overview[$overview_key] = array(
                'staff_id'     => (int) $staff['id'],
                'teacher_name' => trim($staff['name'] . ' ' . $staff['surname']),
                'employee_id'  => $staff['employee_id'],
                'subject_id'   => $subject_id,
                'subject_name' => $mapping['subject_name'],
                'subject_code' => $mapping['subject_code'],
                'student_count'=> 0,
            );
        }

        $assignment_counts = $this->db
            ->select('assignment.staff_id,assignment.subject_id,COUNT(DISTINCT assignment.student_id) AS student_count', false)
            ->from('student_reading_assignments assignment')
            ->join('student_session current_student_session', 'current_student_session.id = assignment.student_session_id')
            ->join('students', 'students.id = assignment.student_id')
            ->where('assignment.is_active', 1)
            ->where('current_student_session.session_id', $this->current_session)
            ->where('students.is_active', 'yes')
            ->group_by(array('assignment.staff_id', 'assignment.subject_id'))
            ->get()
            ->result_array();

        foreach ($assignment_counts as $count_row) {
            $staff_id = (int) $count_row['staff_id'];
            if (!isset($staff_by_id[$staff_id])) {
                continue;
            }
            $overview_key = $staff_by_id[$staff_id]['_name_key'] . '|' . (int) $count_row['subject_id'];
            if (isset($overview[$overview_key])) {
                $overview[$overview_key]['student_count'] += (int) $count_row['student_count'];
            }
        }

        $rows = array_values($overview);
        usort($rows, function ($left, $right) {
            $teacher_compare = strcasecmp($left['teacher_name'], $right['teacher_name']);
            return $teacher_compare !== 0
                ? $teacher_compare
                : strcasecmp($left['subject_name'], $right['subject_name']);
        });
        return $rows;
    }

    private function normalizedStaffName($name, $surname)
    {
        return strtoupper(trim(preg_replace('/\s+/', ' ', $name . ' ' . $surname)));
    }

    public function teacherHasSubject($staff_id, $subject_id)
    {
        return $this->db->where_in('staff_id', $this->getEquivalentStaffIds($staff_id))->where(array(
            'subject_id' => (int) $subject_id,
            'is_active'  => 1,
        ))->count_all_results('reading_teacher_mappings') > 0;
    }

    public function getCanonicalStaffId($staff_id)
    {
        $staff_ids = $this->getEquivalentStaffIds($staff_id);
        return !empty($staff_ids) ? min($staff_ids) : (int) $staff_id;
    }

    private function getEquivalentStaffIds($staff_id)
    {
        $staff_id = (int) $staff_id;
        if ($staff_id <= 0) {
            return array(0);
        }

        $staff = $this->db->select('name,surname')->get_where('staff', array('id' => $staff_id))->row_array();
        if (empty($staff)) {
            return array($staff_id);
        }

        $normalized_name = strtoupper(trim(preg_replace('/\s+/', ' ', $staff['name'] . ' ' . $staff['surname'])));
        $rows = $this->db->query(
            "SELECT id
             FROM staff
             WHERE is_active = 1
               AND UPPER(TRIM(CONCAT(name, ' ', IFNULL(surname, '')))) = ?
             ORDER BY id ASC",
            array($normalized_name)
        )->result_array();

        $ids = array_map('intval', array_column($rows, 'id'));
        return !empty($ids) ? $ids : array($staff_id);
    }

    public function syncTeacherSubjects($staff_id, $subject_ids, $user_id)
    {
        $staff_id = $this->getCanonicalStaffId($staff_id);
        $subject_ids = array_values(array_unique(array_filter(array_map('intval', (array) $subject_ids))));
        $existing = $this->db->get_where('reading_teacher_mappings', array('staff_id' => $staff_id))->result_array();
        $existing_by_subject = array();
        foreach ($existing as $row) {
            $existing_by_subject[(int) $row['subject_id']] = $row;
        }

        $this->db->trans_begin();
        $now = date('Y-m-d H:i:s');
        foreach ($existing_by_subject as $subject_id => $row) {
            $this->db->where('id', $row['id'])->update('reading_teacher_mappings', array(
                'is_active'  => in_array($subject_id, $subject_ids, true) ? 1 : 0,
                'updated_by' => (int) $user_id,
                'updated_at' => $now,
            ));
        }
        foreach ($subject_ids as $subject_id) {
            if (isset($existing_by_subject[$subject_id])) {
                continue;
            }
            $this->db->insert('reading_teacher_mappings', array(
                'staff_id'   => $staff_id,
                'class_id'   => 0,
                'section_id' => 0,
                'subject_id' => $subject_id,
                'is_active'  => 1,
                'created_by' => (int) $user_id,
                'created_at' => $now,
                'updated_by' => (int) $user_id,
                'updated_at' => $now,
            ));
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return count($subject_ids);
    }

    public function saveMapping($data)
    {
        $now = date('Y-m-d H:i:s');
        $existing = $this->db->get_where('reading_teacher_mappings', array(
            'staff_id'   => (int) $data['staff_id'],
            'subject_id' => (int) $data['subject_id'],
        ))->row_array();

        $save = array(
            'staff_id'   => (int) $data['staff_id'],
            'class_id'   => 0,
            'section_id' => 0,
            'subject_id' => (int) $data['subject_id'],
            'is_active'  => !empty($data['is_active']) ? 1 : 0,
            'updated_by' => (int) $data['updated_by'],
            'updated_at' => $now,
        );

        if (!empty($data['id'])) {
            $id = (int) $data['id'];
            $this->db->where('id', $id)->update('reading_teacher_mappings', $save);
            return $id;
        }
        if (!empty($existing)) {
            $this->db->where('id', $existing['id'])->update('reading_teacher_mappings', $save);
            return (int) $existing['id'];
        }

        $save['created_by'] = (int) $data['created_by'];
        $save['created_at'] = $now;
        $this->db->insert('reading_teacher_mappings', $save);
        return $this->db->insert_id();
    }

    public function toggleMapping($id, $updated_by)
    {
        $mapping = $this->getMapping($id);
        if (empty($mapping)) {
            return false;
        }
        $this->db->where('id', (int) $id)->update('reading_teacher_mappings', array(
            'is_active'  => $mapping['is_active'] ? 0 : 1,
            'updated_by' => (int) $updated_by,
            'updated_at' => date('Y-m-d H:i:s'),
        ));
        return true;
    }

    private function studentBaseQuery()
    {
        $this->db->select('student_session.id as student_session_id,students.id as student_id,students.admission_no,students.firstname,students.lastname,students.father_name,student_session.class_id,student_session.section_id,classes.class,sections.section');
        $this->db->from('students');
        $this->db->join('student_session', 'student_session.student_id = students.id');
        $this->db->join('classes', 'classes.id = student_session.class_id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
    }

    public function getAvailableStudents($class_id = '', $section_id = '')
    {
        $this->studentBaseQuery();
        $this->db->join('student_reading_assignments active_assignment', 'active_assignment.student_id = students.id AND active_assignment.is_active = 1', 'left');
        $this->db->where('active_assignment.id IS NULL', null, false);
        if (!empty($class_id)) {
            $this->db->where('student_session.class_id', (int) $class_id);
        }
        if (!empty($section_id)) {
            $this->db->where('student_session.section_id', (int) $section_id);
        }
        $this->db->order_by('classes.id', 'asc');
        $this->db->order_by('sections.section', 'asc');
        $this->db->order_by('students.firstname', 'asc');
        return $this->db->get()->result_array();
    }

    public function getStudentOptions()
    {
        $this->db->select('students.id as student_id,students.admission_no,students.firstname,students.lastname');
        $this->db->from('student_reading_assignments assignment');
        $this->db->join('students', 'students.id = assignment.student_id');
        $this->db->group_by(array('students.id', 'students.admission_no', 'students.firstname', 'students.lastname'));
        $this->db->order_by('students.firstname', 'asc');
        return $this->db->get()->result_array();
    }

    public function getCurrentAssignments($filters = array())
    {
        if (!empty($filters['staff_id'])) {
            $filters['_staff_ids'] = $this->getEquivalentStaffIds($filters['staff_id']);
        }
        $this->assignmentQuery();
        $this->db->where('assignment.is_active', 1);
        $this->applyAssignmentFilters($filters);
        $this->db->order_by('classes.id', 'asc');
        $this->db->order_by('sections.section', 'asc');
        $this->db->order_by('students.firstname', 'asc');
        return $this->db->get()->result_array();
    }

    public function getAssignmentHistory($filters = array())
    {
        if (!empty($filters['staff_id'])) {
            $filters['_staff_ids'] = $this->getEquivalentStaffIds($filters['staff_id']);
        }
        $this->assignmentQuery();
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $this->db->where('assignment.is_active', (int) $filters['is_active']);
        }
        $this->applyAssignmentFilters($filters);
        $this->db->order_by('assignment.assigned_date', 'asc');
        $this->db->order_by('assignment.id', 'asc');
        return $this->db->get()->result_array();
    }

    public function canStaffAccessAssignment($assignment_id, $staff_id)
    {
        return $this->db
            ->where('id', (int) $assignment_id)
            ->where_in('staff_id', $this->getEquivalentStaffIds($staff_id))
            ->count_all_results('student_reading_assignments') > 0;
    }

    private function assignmentQuery()
    {
        $this->db->select('assignment.*,students.admission_no,students.firstname,students.lastname,students.father_name,classes.class,sections.section,subjects.name as subject_name,staff.name as staff_name,staff.surname as staff_surname,destination_staff.name as destination_staff_name,destination_staff.surname as destination_staff_surname,destination_subject.name as destination_subject_name,latest_perf.test_date as latest_test_date,latest_perf.status as latest_status,latest_perf.remark as latest_remark,latest_perf.reading_level as latest_reading_level,latest_perf.overall_score as latest_overall_score,latest_perf.words_per_minute as latest_wpm,latest_perf.accuracy_percentage as latest_accuracy,latest_perf.intervention_required as latest_intervention_required,latest_perf.next_review_date as latest_next_review_date');
        $this->db->from('student_reading_assignments assignment');
        $this->db->join('students', 'students.id = assignment.student_id');
        $this->db->join('classes', 'classes.id = assignment.class_id');
        $this->db->join('sections', 'sections.id = assignment.section_id');
        $this->db->join('subjects', 'subjects.id = assignment.subject_id');
        $this->db->join('staff', 'staff.id = assignment.staff_id');
        $this->db->join('staff destination_staff', 'destination_staff.id = assignment.transferred_to_staff_id', 'left');
        $this->db->join('subjects destination_subject', 'destination_subject.id = assignment.transferred_to_subject_id', 'left');
        $this->db->join(
            'student_reading_performance latest_perf',
            'latest_perf.id = (SELECT perf_lookup.id FROM student_reading_performance perf_lookup WHERE perf_lookup.assignment_id = assignment.id ORDER BY perf_lookup.test_date DESC, perf_lookup.id DESC LIMIT 1)',
            'left',
            false
        );
    }

    private function applyAssignmentFilters($filters)
    {
        if (!empty($filters['_staff_ids'])) {
            $this->db->where_in('assignment.staff_id', $filters['_staff_ids']);
        } elseif (!empty($filters['staff_id'])) {
            $this->db->where('assignment.staff_id', (int) $filters['staff_id']);
        }
        foreach (array('subject_id', 'class_id', 'section_id', 'student_id') as $key) {
            if (!empty($filters[$key])) {
                $this->db->where('assignment.' . $key, (int) $filters[$key]);
            }
        }
    }

    public function assignStudents($header, $student_ids, $student_remarks = array())
    {
        $result = array('assigned' => 0, 'skipped' => 0);
        if (empty($student_ids) || !is_array($student_ids)) {
            return $result;
        }
        $header['staff_id'] = $this->getCanonicalStaffId($header['staff_id']);

        $this->db->trans_begin();
        foreach (array_unique($student_ids) as $student_id) {
            $student_id = (int) $student_id;
            $student_remark = isset($student_remarks[$student_id])
                ? trim((string) $student_remarks[$student_id])
                : trim((string) $header['assignment_remark']);
            $student = $this->getCurrentStudentSession($student_id);
            if (empty($student)) {
                $result['skipped']++;
                continue;
            }

            $active = $this->db->query(
                'SELECT id FROM student_reading_assignments WHERE student_id = ? AND is_active = 1 FOR UPDATE',
                array($student_id)
            )->row_array();
            if (!empty($active)) {
                $result['skipped']++;
                continue;
            }

            $this->db->insert('student_reading_assignments', array(
                'student_id'         => $student_id,
                'student_session_id' => (int) $student['student_session_id'],
                'class_id'           => (int) $student['class_id'],
                'section_id'         => (int) $student['section_id'],
                'staff_id'           => (int) $header['staff_id'],
                'subject_id'         => (int) $header['subject_id'],
                'assigned_date'      => $header['assigned_date'],
                'assignment_remark'  => $student_remark,
                'is_active'          => 1,
                'created_by'         => (int) $header['user_id'],
                'created_at'         => date('Y-m-d H:i:s'),
            ));
            $result['assigned']++;
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return $result;
    }

    private function getCurrentStudentSession($student_id)
    {
        $this->db->select('student_session.id as student_session_id,student_session.class_id,student_session.section_id');
        $this->db->from('student_session');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->where('student_session.student_id', (int) $student_id);
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');
        return $this->db->get()->row_array();
    }

    public function transferOrRelease($header, $assignment_ids, $student_remarks = array())
    {
        $result = array('updated' => 0, 'skipped' => 0);
        if (empty($assignment_ids) || !is_array($assignment_ids)) {
            return $result;
        }

        $from_staff_ids = !empty($header['from_staff_id']) ? $this->getEquivalentStaffIds($header['from_staff_id']) : array();
        if (!empty($header['to_staff_id'])) {
            $header['to_staff_id'] = $this->getCanonicalStaffId($header['to_staff_id']);
        }
        $this->db->trans_begin();
        foreach (array_unique($assignment_ids) as $assignment_id) {
            $assignment_id = (int) $assignment_id;
            $student_remark = isset($student_remarks[$assignment_id])
                ? trim((string) $student_remarks[$assignment_id])
                : trim((string) $header['remark']);
            $assignment = $this->db->query(
                'SELECT * FROM student_reading_assignments WHERE id = ? AND is_active = 1 FOR UPDATE',
                array($assignment_id)
            )->row_array();

            if (empty($assignment) || (!empty($from_staff_ids) && !in_array((int) $assignment['staff_id'], $from_staff_ids, true))) {
                $result['skipped']++;
                continue;
            }
            if ($header['event_date'] < $assignment['assigned_date']) {
                $result['skipped']++;
                continue;
            }

            $is_transfer = $header['action_type'] === 'transfer';
            $this->db->where('id', $assignment['id'])->update('student_reading_assignments', array(
                'ended_date'                 => $header['event_date'],
                'end_type'                   => $is_transfer ? 'Transferred' : 'Released',
                'end_remark'                 => $student_remark,
                'transferred_to_staff_id'    => $is_transfer ? (int) $header['to_staff_id'] : null,
                'transferred_to_subject_id'  => $is_transfer ? (int) $header['to_subject_id'] : null,
                'is_active'                  => 0,
                'ended_by'                   => (int) $header['user_id'],
                'updated_at'                 => date('Y-m-d H:i:s'),
            ));

            $to_assignment_id = null;
            if ($is_transfer) {
                $this->db->insert('student_reading_assignments', array(
                    'student_id'          => (int) $assignment['student_id'],
                    'student_session_id'  => (int) $assignment['student_session_id'],
                    'class_id'            => (int) $assignment['class_id'],
                    'section_id'          => (int) $assignment['section_id'],
                    'staff_id'            => (int) $header['to_staff_id'],
                    'subject_id'          => (int) $header['to_subject_id'],
                    'assigned_date'       => $header['event_date'],
                    'assignment_remark'   => $student_remark,
                    'is_active'           => 1,
                    'created_by'          => (int) $header['user_id'],
                    'created_at'          => date('Y-m-d H:i:s'),
                ));
                $to_assignment_id = $this->db->insert_id();
            }

            $this->db->insert('student_reading_promotions', array(
                'student_id'          => (int) $assignment['student_id'],
                'student_session_id'  => (int) $assignment['student_session_id'],
                'class_id'            => (int) $assignment['class_id'],
                'section_id'          => (int) $assignment['section_id'],
                'from_staff_id'       => (int) $assignment['staff_id'],
                'to_staff_id'         => $is_transfer ? (int) $header['to_staff_id'] : null,
                'from_subject_id'     => (int) $assignment['subject_id'],
                'to_subject_id'       => $is_transfer ? (int) $header['to_subject_id'] : null,
                'event_type'          => $is_transfer ? 'Transfer' : 'Release',
                'from_assignment_id'  => (int) $assignment['id'],
                'to_assignment_id'    => $to_assignment_id,
                'promotion_date'      => $header['event_date'],
                'promotion_remark'    => $student_remark,
                'created_by'          => (int) $header['user_id'],
                'created_at'          => date('Y-m-d H:i:s'),
            ));
            $result['updated']++;
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return $result;
    }

    public function getPerformanceMap($assignment_ids, $test_date)
    {
        if (empty($assignment_ids)) {
            return array();
        }
        $this->db->where_in('assignment_id', array_map('intval', $assignment_ids));
        $this->db->where('test_date', $test_date);
        $rows = $this->db->get('student_reading_performance')->result_array();
        $map = array();
        foreach ($rows as $row) {
            $map[$row['assignment_id']] = $row;
        }
        return $map;
    }

    public function savePerformance($header, $assignments)
    {
        if (empty($assignments) || !is_array($assignments)) {
            return 0;
        }

        $updated = 0;
        $now = date('Y-m-d H:i:s');
        $this->db->trans_begin();

        $staff_ids = $this->getEquivalentStaffIds($header['staff_id']);
        foreach ($assignments as $assignment_id => $row) {
            $assignment = $this->db
                ->where('id', (int) $assignment_id)
                ->where_in('staff_id', $staff_ids)
                ->where('subject_id', (int) $header['subject_id'])
                ->where('is_active', 1)
                ->get('student_reading_assignments')
                ->row_array();
            if (empty($assignment)) {
                continue;
            }

            $status = isset($row['status']) ? trim($row['status']) : '';
            $remark = isset($row['remark']) ? trim($row['remark']) : '';
            $assessment_type = isset($row['assessment_type']) && in_array($row['assessment_type'], $this->getAssessmentTypeList(), true)
                ? $row['assessment_type']
                : 'Routine';
            $reading_level = isset($row['reading_level']) && in_array($row['reading_level'], $this->getReadingLevelList(), true)
                ? $row['reading_level']
                : null;
            $score_fields = array(
                'letter_score', 'word_score', 'sentence_score', 'paragraph_score',
                'fluency_score', 'comprehension_score', 'pronunciation_score', 'confidence_score',
            );
            $scores = array();
            foreach ($score_fields as $score_field) {
                $scores[$score_field] = $this->nullableNumber(isset($row[$score_field]) ? $row[$score_field] : null, 0, 100);
            }
            $wpm = $this->nullableNumber(isset($row['words_per_minute']) ? $row['words_per_minute'] : null, 0, 1000);
            $accuracy = $this->nullableNumber(isset($row['accuracy_percentage']) ? $row['accuracy_percentage'] : null, 0, 100);
            $error_count = $this->nullableInteger(isset($row['error_count']) ? $row['error_count'] : null, 0, 10000);
            $score_values = array_values(array_filter($scores, function ($value) {
                return $value !== null;
            }));
            $overall_score = !empty($score_values) ? round(array_sum($score_values) / count($score_values), 2) : null;
            $intervention_required = !empty($row['intervention_required']) ? 1 : 0;
            $next_review_date = !empty($row['next_review_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $row['next_review_date'])
                ? $row['next_review_date']
                : null;
            $has_advanced = $reading_level !== null || !empty($score_values) || $wpm !== null
                || $accuracy !== null || $error_count !== null || $intervention_required || $next_review_date !== null;
            if ($status === '' && $remark === '' && !$has_advanced) {
                continue;
            }

            $data = array(
                'student_id'         => (int) $assignment['student_id'],
                'student_session_id' => (int) $assignment['student_session_id'],
                'class_id'           => (int) $assignment['class_id'],
                'section_id'         => (int) $assignment['section_id'],
                'subject_id'         => (int) $assignment['subject_id'],
                'staff_id'           => (int) $assignment['staff_id'],
                'assignment_id'      => (int) $assignment['id'],
                'test_date'          => $header['test_date'],
                'assessment_type'    => $assessment_type,
                'status'             => $status,
                'reading_level'      => $reading_level,
                'words_per_minute'   => $wpm,
                'accuracy_percentage'=> $accuracy,
                'error_count'        => $error_count,
                'overall_score'      => $overall_score,
                'intervention_required' => $intervention_required,
                'next_review_date'   => $next_review_date,
                'remark'             => $remark,
                'updated_by'         => (int) $header['user_id'],
                'updated_at'         => $now,
            );
            $data = array_merge($data, $scores);

            $existing = $this->db->get_where('student_reading_performance', array(
                'assignment_id' => (int) $assignment['id'],
                'test_date'     => $header['test_date'],
            ))->row_array();
            if (!empty($existing)) {
                $this->db->where('id', $existing['id'])->update('student_reading_performance', $data);
            } else {
                $data['created_by'] = (int) $header['user_id'];
                $data['created_at'] = $now;
                $this->db->insert('student_reading_performance', $data);
            }
            $updated++;
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return $updated;
    }

    public function getPerformanceByAssignmentDate($assignment_id, $test_date)
    {
        return $this->db->get_where('student_reading_performance', array(
            'assignment_id' => (int) $assignment_id,
            'test_date'     => $test_date,
        ))->row_array();
    }

    public function addEvidence($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('student_reading_evidence', $data);
        return $this->db->insert_id();
    }

    public function getEvidenceMap($performance_ids)
    {
        if (empty($performance_ids)) {
            return array();
        }
        $this->db->where_in('performance_id', array_map('intval', $performance_ids));
        $this->db->order_by('created_at', 'desc');
        $rows = $this->db->get('student_reading_evidence')->result_array();
        $map = array();
        foreach ($rows as $row) {
            $map[$row['performance_id']][] = $row;
        }
        return $map;
    }

    public function saveGoal($data)
    {
        $assignment = $this->db->get_where('student_reading_assignments', array(
            'id'        => (int) $data['assignment_id'],
            'is_active' => 1,
        ))->row_array();
        if (empty($assignment)) {
            return false;
        }

        $save = array(
            'assignment_id'     => (int) $assignment['id'],
            'student_id'        => (int) $assignment['student_id'],
            'baseline_level'    => in_array($data['baseline_level'], $this->getReadingLevelList(), true) ? $data['baseline_level'] : null,
            'target_level'      => in_array($data['target_level'], $this->getReadingLevelList(), true) ? $data['target_level'] : null,
            'baseline_wpm'      => $this->nullableNumber($data['baseline_wpm'], 0, 1000),
            'target_wpm'        => $this->nullableNumber($data['target_wpm'], 0, 1000),
            'baseline_accuracy' => $this->nullableNumber($data['baseline_accuracy'], 0, 100),
            'target_accuracy'   => $this->nullableNumber($data['target_accuracy'], 0, 100),
            'start_date'        => $data['start_date'],
            'target_date'       => $data['target_date'],
            'intervention_plan' => trim((string) $data['intervention_plan']),
            'review_frequency'  => in_array($data['review_frequency'], array('Daily', 'Weekly', 'Fortnightly', 'Monthly'), true) ? $data['review_frequency'] : 'Weekly',
            'goal_status'       => in_array($data['goal_status'], array('Active', 'Achieved', 'Paused', 'Closed'), true) ? $data['goal_status'] : 'Active',
            'notes'             => trim((string) $data['notes']),
            'updated_by'        => (int) $data['user_id'],
            'updated_at'        => date('Y-m-d H:i:s'),
        );
        $existing = $this->db->get_where('student_reading_goals', array('assignment_id' => (int) $assignment['id']))->row_array();
        if (!empty($existing)) {
            $this->db->where('id', $existing['id'])->update('student_reading_goals', $save);
            return (int) $existing['id'];
        }
        $save['created_by'] = (int) $data['user_id'];
        $save['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('student_reading_goals', $save);
        return $this->db->insert_id();
    }

    public function getGoalMap($assignment_ids)
    {
        if (empty($assignment_ids)) {
            return array();
        }
        $this->db->where_in('assignment_id', array_map('intval', $assignment_ids));
        $rows = $this->db->get('student_reading_goals')->result_array();
        $map = array();
        foreach ($rows as $row) {
            $map[$row['assignment_id']] = $row;
        }
        return $map;
    }

    public function getProgressRows($filters = array())
    {
        $rows = $this->getCurrentAssignments($filters);
        if (empty($rows)) {
            return array();
        }

        $assignment_ids = array_map('intval', array_column($rows, 'id'));
        $goal_map = $this->getGoalMap($assignment_ids);
        $this->db->where_in('assignment_id', $assignment_ids);
        $this->db->order_by('test_date', 'asc');
        $this->db->order_by('id', 'asc');
        $performance_rows = $this->db->get('student_reading_performance')->result_array();
        $performance_map = array();
        foreach ($performance_rows as $performance) {
            $performance_map[$performance['assignment_id']][] = $performance;
        }

        foreach ($rows as &$row) {
            $tests = isset($performance_map[$row['id']]) ? $performance_map[$row['id']] : array();
            $baseline = !empty($tests) ? reset($tests) : array();
            $latest = !empty($tests) ? end($tests) : array();
            $goal = isset($goal_map[$row['id']]) ? $goal_map[$row['id']] : array();
            $row['test_count'] = count($tests);
            $row['baseline'] = $baseline;
            $row['latest'] = $latest;
            $row['goal'] = $goal;
            $row['wpm_growth'] = $this->growthValue($baseline, $latest, 'words_per_minute');
            $row['accuracy_growth'] = $this->growthValue($baseline, $latest, 'accuracy_percentage');
            $row['score_growth'] = $this->growthValue($baseline, $latest, 'overall_score');
            $row['progress_percent'] = $this->goalProgress($goal, $latest);
            $row['risk_level'] = $this->riskLevel($latest, $goal);
            $row['review_due'] = !empty($latest['next_review_date']) && $latest['next_review_date'] <= date('Y-m-d');
        }
        unset($row);
        return $rows;
    }

    public function getProgressSummary($rows)
    {
        $summary = array(
            'students' => count($rows),
            'assessed' => 0,
            'on_track' => 0,
            'needs_support' => 0,
            'review_due' => 0,
            'average_score' => 0,
            'average_wpm' => 0,
        );
        $score_total = 0;
        $score_count = 0;
        $wpm_total = 0;
        $wpm_count = 0;
        foreach ($rows as $row) {
            if (!empty($row['test_count'])) {
                $summary['assessed']++;
            }
            if ($row['risk_level'] === 'High') {
                $summary['needs_support']++;
            } elseif ($row['risk_level'] === 'On Track') {
                $summary['on_track']++;
            }
            if ($row['review_due']) {
                $summary['review_due']++;
            }
            if (isset($row['latest']['overall_score']) && $row['latest']['overall_score'] !== null) {
                $score_total += (float) $row['latest']['overall_score'];
                $score_count++;
            }
            if (isset($row['latest']['words_per_minute']) && $row['latest']['words_per_minute'] !== null) {
                $wpm_total += (float) $row['latest']['words_per_minute'];
                $wpm_count++;
            }
        }
        $summary['average_score'] = $score_count ? round($score_total / $score_count, 1) : 0;
        $summary['average_wpm'] = $wpm_count ? round($wpm_total / $wpm_count, 1) : 0;
        return $summary;
    }

    public function getReportRows($filters = array())
    {
        $this->db->select('performance.*,students.admission_no,students.firstname,students.lastname,students.father_name,classes.class,sections.section,subjects.name as subject_name,staff.name as staff_name,staff.surname as staff_surname');
        $this->db->from('student_reading_performance performance');
        $this->db->join('students', 'students.id = performance.student_id');
        $this->db->join('classes', 'classes.id = performance.class_id');
        $this->db->join('sections', 'sections.id = performance.section_id');
        $this->db->join('subjects', 'subjects.id = performance.subject_id');
        $this->db->join('staff', 'staff.id = performance.staff_id');
        foreach (array('class_id', 'section_id', 'subject_id', 'staff_id', 'status', 'student_id') as $key) {
            if (!empty($filters[$key])) {
                $this->db->where('performance.' . $key, $filters[$key]);
            }
        }
        if (!empty($filters['from_date'])) {
            $this->db->where('performance.test_date >=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('performance.test_date <=', $filters['to_date']);
        }
        $this->db->order_by('performance.test_date', 'desc');
        $this->db->order_by('students.firstname', 'asc');
        return $this->db->get()->result_array();
    }

    public function getPromotionRows($filters = array())
    {
        $this->db->select('event_row.*,students.admission_no,students.firstname,students.lastname,classes.class,sections.section,from_staff.name as from_staff_name,from_staff.surname as from_staff_surname,to_staff.name as to_staff_name,to_staff.surname as to_staff_surname,from_subject.name as from_subject_name,to_subject.name as to_subject_name');
        $this->db->from('student_reading_promotions event_row');
        $this->db->join('students', 'students.id = event_row.student_id');
        $this->db->join('classes', 'classes.id = event_row.class_id');
        $this->db->join('sections', 'sections.id = event_row.section_id');
        $this->db->join('staff from_staff', 'from_staff.id = event_row.from_staff_id');
        $this->db->join('staff to_staff', 'to_staff.id = event_row.to_staff_id', 'left');
        $this->db->join('subjects from_subject', 'from_subject.id = event_row.from_subject_id');
        $this->db->join('subjects to_subject', 'to_subject.id = event_row.to_subject_id', 'left');
        foreach (array('class_id', 'section_id', 'student_id') as $key) {
            if (!empty($filters[$key])) {
                $this->db->where('event_row.' . $key, $filters[$key]);
            }
        }
        if (!empty($filters['staff_id'])) {
            $this->db->group_start();
            $this->db->where('event_row.from_staff_id', (int) $filters['staff_id']);
            $this->db->or_where('event_row.to_staff_id', (int) $filters['staff_id']);
            $this->db->group_end();
        }
        if (!empty($filters['subject_id'])) {
            $this->db->group_start();
            $this->db->where('event_row.from_subject_id', (int) $filters['subject_id']);
            $this->db->or_where('event_row.to_subject_id', (int) $filters['subject_id']);
            $this->db->group_end();
        }
        if (!empty($filters['from_date'])) {
            $this->db->where('event_row.promotion_date >=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('event_row.promotion_date <=', $filters['to_date']);
        }
        $this->db->order_by('event_row.promotion_date', 'desc');
        return $this->db->get()->result_array();
    }

    private function nullableNumber($value, $min, $max)
    {
        if ($value === '' || $value === null || !is_numeric($value)) {
            return null;
        }
        return round(max($min, min($max, (float) $value)), 2);
    }

    private function nullableInteger($value, $min, $max)
    {
        if ($value === '' || $value === null || !is_numeric($value)) {
            return null;
        }
        return max($min, min($max, (int) $value));
    }

    private function growthValue($baseline, $latest, $field)
    {
        if (!isset($baseline[$field], $latest[$field]) || $baseline[$field] === null || $latest[$field] === null) {
            return null;
        }
        return round((float) $latest[$field] - (float) $baseline[$field], 2);
    }

    private function goalProgress($goal, $latest)
    {
        $parts = array();
        foreach (array(
            array('baseline_wpm', 'target_wpm', 'words_per_minute'),
            array('baseline_accuracy', 'target_accuracy', 'accuracy_percentage'),
        ) as $fields) {
            list($baseline_field, $target_field, $latest_field) = $fields;
            if (isset($goal[$baseline_field], $goal[$target_field], $latest[$latest_field])
                && $goal[$baseline_field] !== null && $goal[$target_field] !== null && $latest[$latest_field] !== null
                && (float) $goal[$target_field] > (float) $goal[$baseline_field]) {
                $parts[] = max(0, min(100, (
                    ((float) $latest[$latest_field] - (float) $goal[$baseline_field])
                    / ((float) $goal[$target_field] - (float) $goal[$baseline_field])
                ) * 100));
            }
        }
        return empty($parts) ? null : round(array_sum($parts) / count($parts), 1);
    }

    private function riskLevel($latest, $goal)
    {
        if (empty($latest)) {
            return 'Not Assessed';
        }
        if (!empty($latest['intervention_required'])
            || in_array($latest['status'], array('Fail', 'Weak'), true)
            || ($latest['overall_score'] !== null && (float) $latest['overall_score'] < 50)
            || ($latest['accuracy_percentage'] !== null && (float) $latest['accuracy_percentage'] < 70)) {
            return 'High';
        }
        if ((!empty($goal['target_date']) && $goal['target_date'] < date('Y-m-d') && $goal['goal_status'] === 'Active')
            || in_array($latest['status'], array('Improving', 'Pass'), true)) {
            return 'Watch';
        }
        return 'On Track';
    }
}
