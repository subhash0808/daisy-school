<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examworkspace extends Admin_Controller
{
    private $current_session;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('examworkspace_model');
        $this->load->model('examroster_model');
        $this->load->model('examstream_model');
        $this->load->library('exam_result_engine');
        $this->current_session = (int) $this->setting_model->getCurrentSession();
    }

    public function sections()
    {
        $class_id = (int) $this->input->get_post('class_id');
        $this->output->set_content_type('application/json')->set_output(json_encode($this->examworkspace_model->getSections($class_id)));
    }

    public function exams()
    {
        $session_id = (int) $this->input->get_post('session_id');
        $exam_group_id = (int) $this->input->get_post('exam_group_id');
        $this->output->set_content_type('application/json')->set_output(json_encode($this->examworkspace_model->getExams($session_id, $exam_group_id)));
    }

    public function classstreams()
    {
        $session_id = (int) $this->input->get_post('session_id');
        $class_id = (int) $this->input->get_post('class_id');
        $section_id = (int) $this->input->get_post('section_id');
        $this->output->set_content_type('application/json')->set_output(json_encode($this->examstream_model->getClassStreams($session_id, $class_id, $section_id)));
    }

    public function streams()
    {
        $query = $this->input->get();
        redirect('admin/academicstream' . (!empty($query) ? '?' . http_build_query($query) : ''));
    }

    public function cce()
    {
        $this->requirePrivilege('exam_cce_setup', 'can_view');
        $this->setMenu('Examinations/examworkspace/cce');
        $session_id = (int) ($this->input->get_post('session_id') ?: $this->current_session);
        $class_group_id = (int) ($this->input->get_post('class_group_id') ?: $this->input->get_post('group_id'));
        $exam_group_id = (int) $this->input->get_post('exam_group_id');
        $page_error = '';

        if ($this->input->post('save_class_group')) {
            $this->requireAnyPrivilege('exam_cce_setup', array('can_add', 'can_edit'));
            $group_name = trim((string) $this->input->post('group_name'));
            $class_ids = (array) $this->input->post('class_ids');
            if ($session_id <= 0 || $group_name === '' || empty($class_ids)) {
                $page_error = 'Class group name and at least one class are required.';
            } else {
                $result = $this->examworkspace_model->saveCceClassGroup($session_id, $class_group_id, $group_name, $class_ids);
                if ($result['status']) {
                    $this->session->set_flashdata('msg', '<div class="alert alert-success">Class group saved successfully.</div>');
                    redirect('admin/examworkspace/cce?session_id=' . $session_id . '&class_group_id=' . (int) $result['group_id']);
                }
                $page_error = $result['message'];
            }
        }

        if ($this->input->post('save_weightage')) {
            $this->requireAnyPrivilege('exam_cce_setup', array('can_add', 'can_edit'));
            $weightages = (array) $this->input->post('weightages');
            $calculation_mode = (string) $this->input->post('calculation_mode');
            $result = $this->examworkspace_model->saveCceExamWeightages(
                $session_id, $class_group_id, $exam_group_id, $weightages, $calculation_mode
            );
            if ($result['status']) {
                $this->session->set_flashdata('msg', '<div class="alert alert-success">Exam weightage saved successfully.</div>');
                redirect('admin/examworkspace/cce?session_id=' . $session_id . '&class_group_id=' . $class_group_id . '&exam_group_id=' . $exam_group_id);
            }
            $page_error = $result['message'];
        }

        if ($this->input->post('reset_weightage')) {
            $this->requireAnyPrivilege('exam_cce_setup', array('can_add', 'can_edit'));
            $result = $this->examworkspace_model->resetCceExamWeightages($session_id, $class_group_id, $exam_group_id);
            if ($result['status']) {
                $this->session->set_flashdata('msg', '<div class="alert alert-info">Saved exam weightage was reset. Enter the new values and save.</div>');
                redirect('admin/examworkspace/cce?session_id=' . $session_id . '&class_group_id=' . $class_group_id . '&exam_group_id=' . $exam_group_id);
            }
            $page_error = $result['message'];
        }

        $data = $this->baseData();
        $data['session_id'] = $session_id;
        $data['class_group_id'] = $class_group_id;
        $data['exam_group_id'] = $exam_group_id;
        $data['class_groups'] = $this->examworkspace_model->getCceClassGroups($session_id);
        $data['class_group'] = $this->examworkspace_model->getCceClassGroup($session_id, $class_group_id);
        $data['weightage_configuration'] = $this->examworkspace_model->getCceExamWeightageConfiguration($session_id, $class_group_id, $exam_group_id);
        $data['page_error'] = $page_error;
        $this->render('admin/examworkspace/cce', $data);
    }

    public function grades()
    {
        $this->requirePrivilege('exam_grade_entry', 'can_view');
        $this->setMenu('Examinations/examworkspace/grades');
        $filters = $this->filters();
        $page_error = '';
        $matrix = array('configs' => array(), 'students' => array(), 'grades' => array());
        $filters_complete = $this->completeFilters($filters, true);

        if ($this->input->post('save_grades')) {
            $this->requireAnyPrivilege('exam_grade_entry', array('can_add', 'can_edit'));
            if (!$filters_complete) {
                $page_error = 'Select all required criteria, including Stream where applicable.';
            } else {
                $result = $this->examworkspace_model->saveGrades(
                    $filters['session_id'], $filters['exam_group_id'], $filters['exam_id'],
                    $filters['class_id'], $filters['section_id'], (array) $this->input->post('grades'),
                    $filters['stream_id'],
                    (int) $this->customlib->getStaffID()
                );
                if ($result['status']) {
                    $this->session->set_flashdata('msg', '<div class="alert alert-success">Student grades saved successfully.</div>');
                    redirect('admin/examworkspace/grades?' . http_build_query($filters));
                }
                $page_error = $result['message'];
            }
        }

        if ($filters_complete) {
            $roster = $this->examroster_model->openMarksEntry(
                $filters['exam_id'], $filters['class_id'], $filters['section_id'], (int) $this->customlib->getStaffID()
            );
            if (!$roster['status']) {
                $page_error = $roster['message'];
            }
            $matrix = $this->examworkspace_model->getGradeEntryData(
                $filters['session_id'], $filters['exam_group_id'], $filters['exam_id'], $filters['class_id'], $filters['section_id'], $filters['stream_id']
            );
        }
        $data = array_merge($this->baseData(), $filters, $matrix, array('page_error' => $page_error, 'filters_complete' => $filters_complete));
        $this->render('admin/examworkspace/grades', $data);
    }

    public function marks()
    {
        $this->requirePrivilege('exam_marks', 'can_view');
        $this->setMenu('Examinations/examworkspace/marks');
        $filters = $this->filters();
        $page_error = '';
        $matrix = array('configs' => array(), 'students' => array(), 'saved_marks' => array());
        $filters_complete = $this->completeFilters($filters, true);

        if ($this->input->post('save_marks')) {
            $this->requireAnyPrivilege('exam_marks', array('can_add', 'can_edit'));
            if (!$filters_complete) {
                $page_error = 'Select all required criteria, including Stream where applicable.';
            } else {
                $result = $this->examworkspace_model->saveMarks(
                    $filters['session_id'], $filters['exam_group_id'], $filters['exam_id'],
                    $filters['class_id'], $filters['section_id'], (array) $this->input->post('marks'),
                    $filters['stream_id'],
                    (int) $this->customlib->getStaffID()
                );
                if ($result['status']) {
                    $this->session->set_flashdata('msg', '<div class="alert alert-success">Student marks saved successfully.</div>');
                    redirect('admin/examworkspace/marks?' . http_build_query($filters));
                }
                $page_error = $result['message'];
            }
        }

        if ($filters_complete) {
            $roster = $this->examroster_model->openMarksEntry(
                $filters['exam_id'], $filters['class_id'], $filters['section_id'], (int) $this->customlib->getStaffID()
            );
            if (!$roster['status']) {
                $page_error = $roster['message'];
            }
            $matrix = $this->examworkspace_model->getMarksEntryData(
                $filters['session_id'], $filters['exam_group_id'], $filters['exam_id'], $filters['class_id'], $filters['section_id'], $filters['stream_id']
            );
        }
        $data = array_merge($this->baseData(), $filters, $matrix, array('page_error' => $page_error, 'filters_complete' => $filters_complete));
        $this->render('admin/examworkspace/marks', $data);
    }

    public function generate()
    {
        $this->requirePrivilege('exam_result_generate', 'can_view');
        $this->setMenu('Examinations/examworkspace/generate');
        $filters = $this->filters(false);
        $page_error = '';
        $generated_count = null;
        $skipped_students = array();

        if ($this->input->post('generate_result')) {
            $this->requireAnyPrivilege('exam_result_generate', array('can_add', 'can_edit'));
            if (!$this->completeFilters($filters, false)) {
                $page_error = 'Session, exam group, class and section are required.';
            } else {
                $scope = $this->examworkspace_model->buildCalculationScope(
                    $filters['session_id'], $filters['exam_group_id'], $filters['class_id'], $filters['section_id'], $filters['stream_id']
                );
                if (empty($scope['status'])) {
                    $page_error = implode(' ', $scope['errors']);
                } else {
                    $calculated = $this->exam_result_engine->calculateScope($scope);
                    $skipped_students = isset($calculated['skipped_students']) ? $calculated['skipped_students'] : array();
                    if (empty($calculated['status'])) {
                        $page_error = implode('<br>', array_map('html_escape', $calculated['errors']));
                    } elseif (!$this->examworkspace_model->saveGeneratedResults($filters, $calculated, (int) $this->customlib->getStaffID())) {
                        $page_error = 'Result generation failed while saving calculated data.';
                    } else {
                        $generated_count = count($calculated['student_results']);
                    }
                }
            }
        }

        $data = array_merge($this->baseData(), $filters, array(
            'page_error' => $page_error, 'generated_count' => $generated_count, 'skipped_students' => $skipped_students,
        ));
        $this->render('admin/examworkspace/generate', $data);
    }

    public function marksheet()
    {
        $this->requirePrivilege('print_marksheet', 'can_view');
        $this->setMenu('Examinations/examworkspace/marksheet');
        $filters = $this->filters(false);
        $student_session_id = (int) $this->input->get_post('student_session_id');
        $report = array('students' => array(), 'subjects' => array(), 'components' => array(), 'exam_rows' => array(), 'grades' => array(), 'exam_type' => 'basic_system', 'grade_ranges' => array());
        if ($this->completeFilters($filters, false)) {
            $report = $this->examworkspace_model->getMarksheetReport(
                $filters['session_id'], $filters['exam_group_id'], $filters['class_id'], $filters['section_id'], $student_session_id, $filters['stream_id']
            );
        }
        $data = array_merge($this->baseData(), $filters, $report, array(
            'student_session_id' => $student_session_id,
            'school_header' => $this->schoolHeader($filters['session_id']),
            'report_template' => $this->examworkspace_model->getReportTemplateForClass($filters['session_id'], $filters['class_id'], $filters['exam_group_id']),
        ));
        $this->render('admin/examworkspace/marksheet', $data);
    }

    public function patrak()
    {
        $this->requirePrivilege('exam_patrak', 'can_view');
        $this->setMenu('Examinations/examworkspace/patrak');
        $filters = $this->filters(false);
        $report = array('students' => array(), 'subjects' => array(), 'components' => array(), 'exam_rows' => array(), 'grades' => array());
        if ($this->completeFilters($filters, false)) {
            $report = $this->examworkspace_model->getGeneratedReport(
                $filters['session_id'], $filters['exam_group_id'], $filters['class_id'], $filters['section_id'], 0, $filters['stream_id']
            );
        }
        $data = array_merge($this->baseData(), $filters, $report, array(
            'school_header' => $this->schoolHeader($filters['session_id']),
            'report_template' => $this->examworkspace_model->getReportTemplateForClass($filters['session_id'], $filters['class_id']),
        ));
        $this->render('admin/examworkspace/patrak', $data);
    }

    public function summary()
    {
        $this->requirePrivilege('exam_result_summary', 'can_view');
        $this->setMenu('Examinations/examworkspace/summary');
        $filters = $this->filters(false);
        $summary = null;
        if ($this->completeFilters($filters, false)) {
            $summary = $this->examworkspace_model->getClassSummary(
                $filters['session_id'], $filters['exam_group_id'], $filters['class_id'], $filters['section_id'], $filters['stream_id']
            );
        }
        $data = array_merge($this->baseData(), $filters, array('summary' => $summary));
        $this->render('admin/examworkspace/summary', $data);
    }

    public function header()
    {
        $this->requirePrivilege('exam_report_header', 'can_view');
        $this->setMenu('Examinations/examworkspace/header');
        $session_id = (int) ($this->input->get_post('session_id') ?: $this->current_session);
        $design_cce_group_id = (int) $this->input->get_post('design_cce_group_id');
        $design_exam_group_id = (int) $this->input->get_post('design_exam_group_id');
        $page_error = '';
        if ($this->input->post('save_marksheet_plan')) {
            $this->requireAnyPrivilege('exam_report_header', array('can_add', 'can_edit'));
            $plan_input = (array) $this->input->post('marksheet_plan');
            if (!empty($plan_input['remove_background'])) {
                $plan_input['background_image'] = '';
            }
            $upload_error = '';
            if (isset($_FILES['marksheet_background']) && is_uploaded_file($_FILES['marksheet_background']['tmp_name'])) {
                $image_info = @getimagesize($_FILES['marksheet_background']['tmp_name']);
                $allowed_types = array(IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png');
                if ($image_info === false || !isset($allowed_types[$image_info[2]])) {
                    $upload_error = 'Background must be a JPG or PNG image.';
                } elseif ((int) $_FILES['marksheet_background']['size'] > 5 * 1024 * 1024) {
                    $upload_error = 'Background image must be 5 MB or smaller.';
                } else {
                    $upload_directory = FCPATH . 'uploads/marksheet/';
                    if ((!is_dir($upload_directory) && !@mkdir($upload_directory, 0755, true)) || !is_writable($upload_directory)) {
                        $upload_error = 'Marksheet upload directory is not writable.';
                    } else {
                        $file_name = 'workspace_bg_' . $session_id . '_' . $design_cce_group_id . '_' . $design_exam_group_id . '_' . time() . '.' . $allowed_types[$image_info[2]];
                        if (!move_uploaded_file($_FILES['marksheet_background']['tmp_name'], $upload_directory . $file_name)) {
                            $upload_error = 'Background image could not be uploaded.';
                        } else {
                            $plan_input['background_image'] = 'uploads/marksheet/' . $file_name;
                        }
                    }
                }
            }
            $result = $upload_error === ''
                ? $this->examworkspace_model->saveMarksheetPlan(
                    $session_id,
                    $design_cce_group_id,
                    $design_exam_group_id,
                    $plan_input,
                    (int) $this->customlib->getStaffID()
                )
                : array('status' => false, 'message' => $upload_error);
            if ($result['status']) {
                $this->session->set_flashdata('msg', '<div class="alert alert-success">Marksheet term and design plan saved successfully.</div>');
                redirect('admin/examworkspace/header?' . http_build_query(array(
                    'session_id' => $session_id,
                    'design_cce_group_id' => $design_cce_group_id,
                    'design_exam_group_id' => $design_exam_group_id,
                )));
            }
            $page_error = $result['message'];
        }
        if ($this->input->post('save_templates')) {
            $this->requireAnyPrivilege('exam_report_header', array('can_add', 'can_edit'));
            $result = $this->examworkspace_model->saveReportTemplateAssignments(
                $session_id,
                (array) $this->input->post('template_assignments'),
                (int) $this->customlib->getStaffID()
            );
            if ($result['status']) {
                $this->session->set_flashdata('msg', '<div class="alert alert-success">Session report templates saved successfully.</div>');
                redirect('admin/examworkspace/header?session_id=' . $session_id);
            }
            $page_error = $result['message'];
        }
        if ($this->input->post('save_header')) {
            $this->requireAnyPrivilege('exam_report_header', array('can_add', 'can_edit'));
            $school_name = trim((string) $this->input->post('school_name'));
            if ($session_id <= 0 || $school_name === '') {
                $page_error = 'Session and school name are required.';
            } else {
                $fields = array('school_code', 'dise_code', 'school_level', 'school_address', 'district_name', 'block_name', 'assembly_name', 'jan_shiksha_kendra', 'village_ward', 'phone', 'email', 'logo_path', 'session_label');
                $row = array('school_name' => $school_name, 'updated_by' => (int) $this->customlib->getStaffID());
                foreach ($fields as $field) {
                    $value = trim((string) $this->input->post($field));
                    $row[$field] = $value === '' ? null : $value;
                }
                if (!filter_var($row['email'], FILTER_VALIDATE_EMAIL) && $row['email'] !== null) {
                    $page_error = 'Enter a valid school email address.';
                } elseif ($row['logo_path'] !== null && preg_match('#^(?:https?:)?//#i', $row['logo_path'])) {
                    $page_error = 'Logo path must be a local project asset path, not an external URL.';
                } else {
                    $existing = $this->examworkspace_model->getSchoolHeader($session_id);
                    if (empty($existing)) {
                        $row['created_by'] = (int) $this->customlib->getStaffID();
                    }
                    if ($this->examworkspace_model->saveSchoolHeader($session_id, $row)) {
                        $this->session->set_flashdata('msg', '<div class="alert alert-success">School report header saved successfully.</div>');
                        redirect('admin/examworkspace/header?session_id=' . $session_id);
                    }
                    $page_error = 'School report header could not be saved.';
                }
            }
        }

        $header = $this->schoolHeader($session_id);
        $template_assignments = $this->examworkspace_model->getReportTemplateAssignments($session_id);
        if ($design_cce_group_id <= 0 && !empty($template_assignments)) {
            $design_cce_group_id = (int) $template_assignments[0]['id'];
        }
        if ($design_exam_group_id <= 0) {
            $session_exams = $this->examworkspace_model->getExams($session_id);
            if (!empty($session_exams)) {
                $design_exam_group_id = (int) $session_exams[0]['exam_group_id'];
            }
        }
        $marksheet_plan_editor = $this->examworkspace_model->getMarksheetPlanEditorData($session_id, $design_cce_group_id, $design_exam_group_id);
        $data = array_merge($this->baseData(), array(
            'session_id' => $session_id,
            'school_header' => $header,
            'page_error' => $page_error,
            'report_template_presets' => $this->examworkspace_model->getReportTemplatePresets(),
            'report_template_assignments' => $template_assignments,
            'design_cce_group_id' => $design_cce_group_id,
            'design_exam_group_id' => $design_exam_group_id,
            'marksheet_plan' => $marksheet_plan_editor['plan'],
            'marksheet_plan_exams' => $marksheet_plan_editor['exams'],
        ));
        $this->render('admin/examworkspace/header', $data);
    }

    private function baseData()
    {
        return array(
            'sessionlist' => $this->examworkspace_model->getSessions(),
            'classlist' => $this->examworkspace_model->getClasses(),
            'examgrouplist' => $this->examworkspace_model->getExamGroups(),
            'current_session' => $this->current_session,
        );
    }

    private function filters($with_exam = true)
    {
        $filters = array(
            'session_id' => (int) ($this->input->get_post('session_id') ?: $this->current_session),
            'exam_group_id' => (int) $this->input->get_post('exam_group_id'),
            'class_id' => (int) $this->input->get_post('class_id'),
            'section_id' => (int) $this->input->get_post('section_id'),
            'stream_id' => (int) $this->input->get_post('stream_id'),
        );
        if ($with_exam) {
            $filters['exam_id'] = (int) $this->input->get_post('exam_id');
        }
        return $filters;
    }

    private function completeFilters($filters, $with_exam)
    {
        foreach (array('session_id', 'exam_group_id', 'class_id', 'section_id') as $field) {
            if (empty($filters[$field])) return false;
        }
        if ($this->examstream_model->classRequiresStream($filters['session_id'], $filters['class_id'], $filters['section_id']) && empty($filters['stream_id'])) {
            return false;
        }
        return !$with_exam || !empty($filters['exam_id']);
    }

    private function schoolHeader($session_id)
    {
        $header = $this->examworkspace_model->getSchoolHeader($session_id);
        if (!empty($header)) return $header;
        $setting = (array) $this->setting_model->getSetting();
        $session = $this->db->where('id', (int) $session_id)->get('sessions')->row_array();
        return array(
            'school_name' => isset($setting['name']) ? $setting['name'] : '',
            'school_address' => isset($setting['address']) ? $setting['address'] : '',
            'phone' => isset($setting['phone']) ? $setting['phone'] : '',
            'email' => isset($setting['email']) ? $setting['email'] : '',
            'logo_path' => isset($setting['image']) ? 'uploads/school_content/logo/' . $setting['image'] : '',
            'session_label' => empty($session) ? '' : $session['session'],
        );
    }

    private function setMenu($submenu)
    {
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', $submenu);
    }

    private function render($view, $data)
    {
        $this->load->view('layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('layout/footer', $data);
    }

    private function requirePrivilege($code, $action)
    {
        if (!$this->rbac->hasPrivilege($code, $action)) {
            access_denied();
        }
    }

    private function requireAnyPrivilege($code, $actions)
    {
        foreach ($actions as $action) {
            if ($this->rbac->hasPrivilege($code, $action)) return;
        }
        access_denied();
    }
}
