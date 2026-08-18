<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Readingperformance extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->load->model('readingperformance_model');
        $this->load->model('class_model');
        $this->load->model('section_model');
        $this->load->model('subject_model');
        $this->load->model('staff_model');
    }

    public function index()
    {
        redirect('readingperformance/assignment');
    }

    public function mapping()
    {
        if (!$this->rbac->hasPrivilege('reading_teacher_subject_setup', 'can_view')) {
            access_denied();
        }

        $this->setMenu('readingperformance/mapping');
        $edit_id = $this->input->get('edit');
        $data = $this->baseData('Teacher Subject Mapping');
        $data['edit'] = !empty($edit_id) ? $this->readingperformance_model->getMapping($edit_id) : array();
        $data['mappings'] = $this->readingperformance_model->getMappings();
        $this->render('readingperformance/mapping', $data);
    }

    public function mapping_save()
    {
        if (!$this->rbac->hasPrivilege('reading_teacher_subject_setup', 'can_add')) {
            access_denied();
        }

        $staff_id = $this->input->post('staff_id', true);
        $subject_ids = $this->input->post('subject_ids');
        if (empty($staff_id) || empty($subject_ids) || !is_array($subject_ids)) {
            $this->flash('danger', 'Teacher and at least one subject are required.');
            redirect('readingperformance/mapping');
        }

        $count = $this->readingperformance_model->syncTeacherSubjects($staff_id, $subject_ids, $this->currentStaffId());
        if ($count === false) {
            $this->flash('danger', 'Teacher subject mapping could not be saved.');
        } else {
            $this->flash('success', $count . ' subject(s) associated with the teacher.');
        }
        redirect('readingperformance/mapping');
    }

    public function mapping_toggle($id)
    {
        if (!$this->rbac->hasPrivilege('reading_teacher_subject_setup', 'can_edit')) {
            access_denied();
        }
        $this->readingperformance_model->toggleMapping($id, $this->currentStaffId());
        $this->flash('success', 'Mapping status updated.');
        redirect('readingperformance/mapping');
    }

    public function teacher_subjects()
    {
        if (!$this->canAccess() && !$this->canManage()) {
            access_denied();
        }
        $staff_id = (int) $this->input->get('staff_id');
        if (!$this->canManage()) {
            $staff_id = $this->currentStaffId();
        }
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($this->readingperformance_model->getTeacherSubjects($staff_id)));
    }

    public function assignment()
    {
        if (!$this->rbac->hasPrivilege('reading_student_assignment', 'can_view')) {
            access_denied();
        }

        $this->setMenu('readingperformance/assignment');
        $filters = $this->assignmentFilters();
        $data = $this->baseData('Assign Reading Students');
        $data['filters'] = $filters;
        $data['assignment_overview'] = $this->readingperformance_model->getAssignmentOverview();
        $data['assignment_overview_totals'] = array(
            'teachers' => count(array_unique(array_column($data['assignment_overview'], 'staff_id'))),
            'subjects' => count($data['assignment_overview']),
            'students' => array_sum(array_column($data['assignment_overview'], 'student_count')),
        );
        $data['searched'] = !empty($filters['staff_id']) && !empty($filters['subject_id']);
        $data['available_students'] = array();
        if ($data['searched'] && $this->allowedMapping($filters['staff_id'], $filters['subject_id'])) {
            $data['available_students'] = $this->readingperformance_model->getAvailableStudents($filters['class_id'], $filters['section_id']);
        }
        $data['current_students'] = !empty($filters['staff_id'])
            ? $this->readingperformance_model->getCurrentAssignments($filters)
            : array();

        $this->render('readingperformance/assignment', $data);
    }

    public function assignment_save()
    {
        if (!$this->rbac->hasPrivilege('reading_student_assignment', 'can_add')) {
            access_denied();
        }

        $filters = $this->assignmentFilters(true);
        $student_ids = $this->input->post('student_ids');
        $student_remarks = $this->input->post('student_remarks', true);
        if (!is_array($student_remarks)) {
            $student_remarks = array();
        }
        if (!$this->allowedMapping($filters['staff_id'], $filters['subject_id'])) {
            $this->flash('danger', 'Selected subject is not associated with this teacher.');
            redirect('readingperformance/assignment?' . http_build_query($filters));
        }
        if (empty($student_ids)) {
            $this->flash('danger', 'Select at least one available student.');
            redirect('readingperformance/assignment?' . http_build_query($filters));
        }

        $result = $this->readingperformance_model->assignStudents(array(
            'staff_id'          => $filters['staff_id'],
            'subject_id'        => $filters['subject_id'],
            'assigned_date'     => $filters['assigned_date'],
            'assignment_remark' => $filters['assignment_remark'],
            'user_id'           => $this->currentStaffId(),
        ), $student_ids, $student_remarks);

        if ($result === false) {
            $this->flash('danger', 'Student assignment failed. No records were changed.');
        } else {
            $this->flash('success', $result['assigned'] . ' student(s) assigned. ' . $result['skipped'] . ' already assigned/invalid student(s) skipped.');
        }
        redirect('readingperformance/assignment?' . http_build_query($filters));
    }

    public function entry()
    {
        if (!$this->rbac->hasPrivilege('reading_performance_entry', 'can_view')) {
            access_denied();
        }

        $this->setMenu('readingperformance/entry');
        $filters = $this->entryFilters();
        $data = $this->baseData('Reading Performance Entry');
        $data['filters'] = $filters;
        $data['statuses'] = $this->readingperformance_model->getStatusList();
        $data['reading_levels'] = $this->readingperformance_model->getReadingLevelList();
        $data['assessment_types'] = $this->readingperformance_model->getAssessmentTypeList();
        $data['students'] = array();
        $data['performance_map'] = array();
        $data['evidence_map'] = array();
        $data['searched'] = !empty($filters['staff_id']) && !empty($filters['subject_id']) && !empty($filters['test_date']);

        if ($data['searched'] && $this->allowedMapping($filters['staff_id'], $filters['subject_id'])) {
            $data['students'] = $this->readingperformance_model->getCurrentAssignments($filters);
            $assignment_ids = array_column($data['students'], 'id');
            $data['performance_map'] = $this->readingperformance_model->getPerformanceMap($assignment_ids, $filters['test_date']);
            $data['evidence_map'] = $this->readingperformance_model->getEvidenceMap(array_column($data['performance_map'], 'id'));
        } elseif ($data['searched']) {
            $this->flash('danger', 'Selected subject is not associated with this teacher.');
        }

        $this->render('readingperformance/entry', $data);
    }

    public function entry_save()
    {
        if (!$this->rbac->hasPrivilege('reading_performance_entry', 'can_add')) {
            access_denied();
        }

        $filters = $this->entryFilters(true);
        if (!$this->allowedMapping($filters['staff_id'], $filters['subject_id'])) {
            $this->flash('danger', 'Selected teacher-subject mapping is not allowed.');
            redirect('readingperformance/entry');
        }

        $updated = $this->readingperformance_model->savePerformance(array(
            'staff_id'   => $filters['staff_id'],
            'subject_id' => $filters['subject_id'],
            'test_date'  => $filters['test_date'],
            'user_id'    => $this->currentStaffId(),
        ), $this->input->post('assignments'));

        $evidence_count = $updated === false ? 0 : $this->saveEvidenceUploads($filters, $this->input->post('assignments'));
        if ($updated === false) {
            $this->flash('danger', 'Performance save failed. No records were changed.');
        } else {
            $message = 'Performance saved for ' . $updated . ' student(s).';
            if ($evidence_count > 0) {
                $message .= ' ' . $evidence_count . ' evidence file(s) uploaded.';
            }
            $this->flash('success', $message);
        }
        redirect('readingperformance/entry?' . http_build_query($filters));
    }

    public function progress()
    {
        if (!$this->rbac->hasPrivilege('reading_progress_dashboard', 'can_view')) {
            access_denied();
        }

        $this->setMenu('readingperformance/progress');
        $filters = $this->progressFilters();
        $data = $this->baseData('Reading Progress Dashboard');
        $data['filters'] = $filters;
        $data['reading_levels'] = $this->readingperformance_model->getReadingLevelList();
        $data['rows'] = $this->readingperformance_model->getProgressRows($filters);
        if (!empty($filters['risk_level'])) {
            $data['rows'] = array_values(array_filter($data['rows'], function ($row) use ($filters) {
                return $row['risk_level'] === $filters['risk_level'];
            }));
        }
        $data['summary'] = $this->readingperformance_model->getProgressSummary($data['rows']);
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->render('readingperformance/progress', $data);
    }

    public function goal_save()
    {
        if (!$this->rbac->hasPrivilege('reading_progress_dashboard', 'can_edit')) {
            access_denied();
        }

        $assignment_id = (int) $this->input->post('assignment_id');
        if (!$this->canManage() && !$this->readingperformance_model->canStaffAccessAssignment($assignment_id, $this->currentStaffId())) {
            access_denied();
        }
        $goal_id = $this->readingperformance_model->saveGoal(array(
            'assignment_id'     => $assignment_id,
            'baseline_level'    => trim((string) $this->input->post('baseline_level', true)),
            'target_level'      => trim((string) $this->input->post('target_level', true)),
            'baseline_wpm'      => $this->input->post('baseline_wpm', true),
            'target_wpm'        => $this->input->post('target_wpm', true),
            'baseline_accuracy' => $this->input->post('baseline_accuracy', true),
            'target_accuracy'   => $this->input->post('target_accuracy', true),
            'start_date'        => $this->normalizeDate($this->input->post('start_date', true), date('Y-m-d')),
            'target_date'       => $this->normalizeDate($this->input->post('target_date', true), null),
            'intervention_plan' => $this->input->post('intervention_plan', true),
            'review_frequency'  => $this->input->post('review_frequency', true),
            'goal_status'       => $this->input->post('goal_status', true),
            'notes'             => $this->input->post('notes', true),
            'user_id'           => $this->currentStaffId(),
        ));
        $this->flash($goal_id ? 'success' : 'danger', $goal_id ? 'Student goal and intervention plan saved.' : 'Goal could not be saved.');
        redirect('readingperformance/progress?' . http_build_query($this->progressFilters(true)));
    }

    public function promotion()
    {
        if (!$this->rbac->hasPrivilege('reading_transfer_release', 'can_view')) {
            access_denied();
        }

        $this->setMenu('readingperformance/promotion');
        $filters = $this->promotionFilters();
        $data = $this->baseData('Student Transfer / Release');
        $data['filters'] = $filters;
        $data['searched'] = !empty($filters['from_staff_id']);
        $data['students'] = $data['searched']
            ? $this->readingperformance_model->getCurrentAssignments(array(
                'staff_id'   => $filters['from_staff_id'],
                'subject_id' => $filters['from_subject_id'],
                'class_id'   => $filters['class_id'],
                'section_id' => $filters['section_id'],
            ))
            : array();
        $this->render('readingperformance/promotion', $data);
    }

    public function promotion_save()
    {
        if (!$this->rbac->hasPrivilege('reading_transfer_release', 'can_edit')) {
            access_denied();
        }

        $filters = $this->promotionFilters(true);
        $assignment_ids = $this->input->post('assignment_ids');
        $student_remarks = $this->input->post('student_remarks', true);
        if (!is_array($student_remarks)) {
            $student_remarks = array();
        }
        if (empty($assignment_ids)) {
            $this->flash('danger', 'Select at least one current student.');
            redirect('readingperformance/promotion?' . http_build_query($filters));
        }
        if ($filters['action_type'] === 'transfer') {
            if (empty($filters['to_staff_id']) || empty($filters['to_subject_id'])) {
                $this->flash('danger', 'Destination teacher and subject are required for transfer.');
                redirect('readingperformance/promotion?' . http_build_query($filters));
            }
            if (!$this->allowedMapping($filters['to_staff_id'], $filters['to_subject_id'])) {
                $this->flash('danger', 'Destination subject is not associated with selected teacher.');
                redirect('readingperformance/promotion?' . http_build_query($filters));
            }
        }

        $result = $this->readingperformance_model->transferOrRelease(array(
            'from_staff_id' => $filters['from_staff_id'],
            'to_staff_id'   => $filters['to_staff_id'],
            'to_subject_id' => $filters['to_subject_id'],
            'action_type'   => $filters['action_type'],
            'event_date'    => $filters['event_date'],
            'remark'        => $filters['remark'],
            'user_id'       => $this->currentStaffId(),
        ), $assignment_ids, $student_remarks);

        if ($result === false) {
            $this->flash('danger', 'Transfer/release failed. No records were changed.');
        } else {
            $verb = $filters['action_type'] === 'transfer' ? 'transferred' : 'released';
            $this->flash('success', $result['updated'] . ' student(s) ' . $verb . '. ' . $result['skipped'] . ' invalid record(s) skipped.');
        }
        redirect('readingperformance/promotion?' . http_build_query(array(
            'from_staff_id' => $filters['from_staff_id'],
            'from_subject_id' => $filters['from_subject_id'],
            'class_id' => $filters['class_id'],
            'section_id' => $filters['section_id'],
        )));
    }

    public function reports()
    {
        if (!$this->rbac->hasPrivilege('reading_reports_history', 'can_view')) {
            access_denied();
        }

        $this->setMenu('readingperformance/reports');
        $filters = $this->reportFilters();
        $data = $this->baseData('Reading Performance Reports');
        $data['filters'] = $filters;
        $data['statuses'] = $this->readingperformance_model->getStatusList();
        $data['students_list'] = $this->readingperformance_model->getStudentOptions();
        $data['current_rows'] = $this->readingperformance_model->getCurrentAssignments($filters);
        $history_filters = $filters;
        $history_filters['is_active'] = $filters['report_type'] === 'current' ? 1 : ($filters['report_type'] === 'past' ? 0 : '');
        $data['assignment_rows'] = $this->readingperformance_model->getAssignmentHistory($history_filters);
        $data['performance_rows'] = $this->readingperformance_model->getReportRows($filters);
        $data['evidence_map'] = $this->readingperformance_model->getEvidenceMap(array_column($data['performance_rows'], 'id'));
        $data['event_rows'] = $this->readingperformance_model->getPromotionRows($filters);
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->render('readingperformance/reports', $data);
    }

    public function ai_summary()
    {
        if (!$this->rbac->hasPrivilege('reading_reports_history', 'can_view')) {
            access_denied();
        }

        $filters = $this->reportFilters();
        $rows = $this->readingperformance_model->getReportRows($filters);
        $current = $this->readingperformance_model->getCurrentAssignments($filters);
        $summary = $this->buildLocalSummary($rows, $current);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('summary' => $summary)));
    }

    private function assignmentFilters($post = false)
    {
        $source = $post ? 'post' : 'get';
        return array(
            'staff_id'          => $this->input->{$source}('staff_id', true),
            'subject_id'        => $this->input->{$source}('subject_id', true),
            'class_id'          => $this->input->{$source}('class_id', true),
            'section_id'        => $this->input->{$source}('section_id', true),
            'assigned_date'     => $this->normalizeDate($this->input->{$source}('assigned_date', true), date('Y-m-d')),
            'assignment_remark' => trim((string) $this->input->{$source}('assignment_remark', true)),
        );
    }

    private function entryFilters($post = false)
    {
        $source = $post ? 'post' : 'get';
        $staff_id = $this->input->{$source}('staff_id', true);
        if (!$this->canManage()) {
            $staff_id = $this->currentStaffId();
        }
        return array(
            'staff_id'   => $staff_id,
            'subject_id' => $this->input->{$source}('subject_id', true),
            'class_id'   => $this->input->{$source}('class_id', true),
            'section_id' => $this->input->{$source}('section_id', true),
            'test_date'  => $this->normalizeDate($this->input->{$source}('test_date', true), date('Y-m-d')),
        );
    }

    private function promotionFilters($post = false)
    {
        $source = $post ? 'post' : 'get';
        $from_staff_id = $this->input->{$source}('from_staff_id', true);
        if (!$this->canManage()) {
            $from_staff_id = $this->currentStaffId();
        }
        $action = strtolower((string) $this->input->{$source}('action_type', true));
        return array(
            'from_staff_id'   => $from_staff_id,
            'from_subject_id' => $this->input->{$source}('from_subject_id', true),
            'class_id'        => $this->input->{$source}('class_id', true),
            'section_id'      => $this->input->{$source}('section_id', true),
            'action_type'     => $action === 'release' ? 'release' : 'transfer',
            'to_staff_id'     => $this->input->{$source}('to_staff_id', true),
            'to_subject_id'   => $this->input->{$source}('to_subject_id', true),
            'event_date'      => $this->normalizeDate($this->input->{$source}('event_date', true), date('Y-m-d')),
            'remark'          => trim((string) $this->input->{$source}('remark', true)),
        );
    }

    private function reportFilters()
    {
        $staff_id = $this->input->get('staff_id', true);
        if (!$this->canManage()) {
            $staff_id = $this->currentStaffId();
        }
        $type = strtolower((string) $this->input->get('report_type', true));
        if (!in_array($type, array('current', 'past', 'student'), true)) {
            $type = 'current';
        }
        return array(
            'report_type' => $type,
            'class_id'    => $this->input->get('class_id', true),
            'section_id'  => $this->input->get('section_id', true),
            'subject_id'  => $this->input->get('subject_id', true),
            'staff_id'    => $staff_id,
            'student_id'  => $this->input->get('student_id', true),
            'status'      => $this->input->get('status', true),
            'from_date'   => $this->normalizeDate($this->input->get('from_date', true), ''),
            'to_date'     => $this->normalizeDate($this->input->get('to_date', true), ''),
        );
    }

    private function progressFilters($post = false)
    {
        $source = $post ? 'post' : 'get';
        $staff_id = $this->input->{$source}('staff_id', true);
        if (!$this->canManage()) {
            $staff_id = $this->currentStaffId();
        }
        $risk_level = trim((string) $this->input->{$source}('risk_level', true));
        if (!in_array($risk_level, array('Not Assessed', 'High', 'Watch', 'On Track'), true)) {
            $risk_level = '';
        }
        return array(
            'staff_id'   => $staff_id,
            'subject_id' => $this->input->{$source}('subject_id', true),
            'class_id'   => $this->input->{$source}('class_id', true),
            'section_id' => $this->input->{$source}('section_id', true),
            'risk_level' => $risk_level,
        );
    }

    private function baseData($title)
    {
        $staff_list = $this->staff_model->getAll(null, 1);
        $unique_staff = array();
        foreach ($staff_list as $staff) {
            $key = strtoupper(trim(preg_replace('/\s+/', ' ', $staff['name'] . ' ' . $staff['surname'])));
            if (!isset($unique_staff[$key]) || (int) $staff['id'] < (int) $unique_staff[$key]['id']) {
                $unique_staff[$key] = $staff;
            }
        }
        return array(
            'title'       => $title,
            'classlist'   => $this->class_model->get(),
            'sectionlist' => $this->section_model->get(),
            'subjectlist' => $this->subject_model->get(),
            'stafflist'   => array_values($unique_staff),
            'can_manage'  => $this->canManage(),
        );
    }

    private function render($view, $data)
    {
        $this->load->view('layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('layout/footer', $data);
    }

    private function setMenu($submenu)
    {
        $this->session->set_userdata('top_menu', 'Reading Performance');
        $this->session->set_userdata('sub_menu', $submenu);
    }

    private function allowedMapping($staff_id, $subject_id)
    {
        if (empty($staff_id) || empty($subject_id)) {
            return false;
        }
        if (!$this->canManage() && (int) $staff_id !== $this->currentStaffId()) {
            return false;
        }
        return $this->readingperformance_model->teacherHasSubject($staff_id, $subject_id);
    }

    private function normalizeDate($date, $default)
    {
        if (empty($date)) {
            return $default;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $date;
        }
        $converted = $this->customlib->dateFormatToYYYYMMDD($date);
        return !empty($converted) ? $converted : $default;
    }

    private function canAccess()
    {
        return $this->rbac->hasPrivilege('reading_teacher_subject_setup', 'can_view')
            || $this->rbac->hasPrivilege('reading_student_assignment', 'can_view')
            || $this->rbac->hasPrivilege('reading_performance_entry', 'can_view')
            || $this->rbac->hasPrivilege('reading_progress_dashboard', 'can_view')
            || $this->rbac->hasPrivilege('reading_transfer_release', 'can_view')
            || $this->rbac->hasPrivilege('reading_reports_history', 'can_view');
    }

    private function canManage()
    {
        return $this->rbac->hasPrivilege('reading_teacher_subject_setup', 'can_edit')
            || $this->rbac->hasPrivilege('reading_student_assignment', 'can_edit')
            || $this->rbac->hasPrivilege('reading_transfer_release', 'can_edit')
            || $this->rbac->hasPrivilege('reading_progress_dashboard', 'can_edit');
    }

    private function currentStaffId()
    {
        return (int) $this->customlib->getStaffID();
    }

    private function flash($type, $message)
    {
        $this->session->set_flashdata('msg', '<div class="alert alert-' . $type . '">' . html_escape($message) . '</div>');
    }

    private function buildLocalSummary($rows, $current)
    {
        if (empty($rows) && empty($current)) {
            return 'No assignment or performance records found for selected filters.';
        }

        $weak = 0;
        $strong = 0;
        $absent = 0;
        foreach ($rows as $row) {
            if ($row['status'] === 'Weak' || $row['status'] === 'Fail') {
                $weak++;
            } elseif (in_array($row['status'], array('Good', 'Excellent', 'Improved', 'Improving', 'Pass'), true)) {
                $strong++;
            } elseif ($row['status'] === 'Absent') {
                $absent++;
            }
        }

        return 'Current assigned students: ' . count($current)
            . '. Performance records reviewed: ' . count($rows)
            . '. Strong/improving: ' . $strong
            . '. Weak/fail: ' . $weak
            . '. Absent: ' . $absent
            . '. Priority action: provide short daily practice to weak/failing students and monitor progress through weekly reassessment and dated teacher remarks.';
    }

    private function saveEvidenceUploads($filters, $assignments)
    {
        if (empty($assignments) || !is_array($assignments) || empty($_FILES)) {
            return 0;
        }
        $allowed_types = array(
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf',
            'audio/mpeg' => 'mp3',
            'audio/wav' => 'wav',
            'audio/x-wav' => 'wav',
            'audio/mp4' => 'm4a',
            'audio/x-m4a' => 'm4a',
        );
        $relative_dir = 'uploads/reading_evidence/' . date('Y/m');
        $absolute_dir = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relative_dir);
        if (!is_dir($absolute_dir) && !mkdir($absolute_dir, 0755, true)) {
            return 0;
        }

        $saved_count = 0;
        foreach (array_keys($assignments) as $assignment_id) {
            $field = 'evidence_' . (int) $assignment_id;
            if (empty($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
                continue;
            }
            $file = $_FILES[$field];
            if ((int) $file['size'] <= 0 || (int) $file['size'] > 10 * 1024 * 1024) {
                continue;
            }
            $mime = $file['type'];
            if (function_exists('finfo_open')) {
                $file_info = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($file_info, $file['tmp_name']);
                finfo_close($file_info);
            }
            if (!isset($allowed_types[$mime])) {
                continue;
            }
            $performance = $this->readingperformance_model->getPerformanceByAssignmentDate($assignment_id, $filters['test_date']);
            if (empty($performance) || (int) $performance['subject_id'] !== (int) $filters['subject_id']) {
                continue;
            }
            $safe_name = date('YmdHis') . '_' . (int) $assignment_id . '_' . bin2hex(random_bytes(4)) . '.' . $allowed_types[$mime];
            $relative_path = $relative_dir . '/' . $safe_name;
            $absolute_path = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relative_path);
            if (!move_uploaded_file($file['tmp_name'], $absolute_path)) {
                continue;
            }
            $this->readingperformance_model->addEvidence(array(
                'performance_id' => (int) $performance['id'],
                'assignment_id'  => (int) $assignment_id,
                'student_id'     => (int) $performance['student_id'],
                'file_name'      => basename($file['name']),
                'file_path'      => $relative_path,
                'file_type'      => $mime,
                'file_size'      => (int) $file['size'],
                'created_by'     => $this->currentStaffId(),
            ));
            $saved_count++;
        }
        return $saved_count;
    }
}
