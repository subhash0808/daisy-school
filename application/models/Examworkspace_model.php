<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examworkspace_model extends MY_Model
{
    public function __construct()
    {
        if (function_exists('get_instance')) {
            $CI =& get_instance();
            $CI->load->model('examroster_model');
            $CI->load->model('examstream_model');
        }
    }

    public function getSessions()
    {
        return $this->db->order_by('id', 'DESC')->get('sessions')->result_array();
    }

    public function getClasses()
    {
        return $this->db->order_by('id', 'ASC')->get('classes')->result_array();
    }

    public function getSections($class_id)
    {
        return $this->db
            ->select('sections.id, sections.section')
            ->from('class_sections')
            ->join('sections', 'sections.id = class_sections.section_id')
            ->where('class_sections.class_id', (int) $class_id)
            ->order_by('sections.section', 'ASC')
            ->get()->result_array();
    }

    public function getExamGroups()
    {
        return $this->db
            ->where('is_deleted', 0)
            ->order_by('display_order', 'ASC')
            ->order_by('name', 'ASC')
            ->get('exam_groups')->result_array();
    }

    public function getExams($session_id, $exam_group_id = 0)
    {
        $this->db->select('e.id, e.exam, e.exam_group_id, e.session_id, e.display_order, g.name AS group_name')
            ->from('exam_group_class_batch_exams e')
            ->join('exam_groups g', 'g.id = e.exam_group_id')
            ->where('e.session_id', (int) $session_id)
            ->where('e.is_deleted', 0)
            ->where('g.is_deleted', 0);
        if ((int) $exam_group_id > 0) {
            $this->db->where('e.exam_group_id', (int) $exam_group_id);
        }
        return $this->db->order_by('e.display_order', 'ASC')->order_by('e.id', 'ASC')->get()->result_array();
    }

    public function getComponents()
    {
        return $this->db->where('is_active', 1)->order_by('display_order', 'ASC')->order_by('id', 'ASC')->get('exam_cce_components')->result_array();
    }

    public function addComponent($name, $code, $display_order)
    {
        $code = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '_', $code !== '' ? $code : $name), '_'));
        if ($name === '' || $code === '') {
            return array('status' => false, 'message' => 'Component name and code are required.');
        }
        if ($this->db->where('code', $code)->count_all_results('exam_cce_components') > 0) {
            return array('status' => false, 'message' => 'This component code already exists.');
        }
        $this->db->insert('exam_cce_components', array(
            'name' => trim($name),
            'code' => $code,
            'display_order' => (int) $display_order,
            'is_active' => 1,
        ));
        return array('status' => $this->db->affected_rows() === 1, 'message' => '');
    }

    public function getCceConfiguration($session_id, $group_id = 0)
    {
        $groups = $this->db->where('session_id', (int) $session_id)->where('is_active', 1)->order_by('name', 'ASC')->get('exam_cce_groups')->result_array();
        if ((int) $group_id <= 0 && !empty($groups)) {
            $group_id = (int) $groups[0]['id'];
        }

        $class_ids = array();
        $weightages = array();
        if ((int) $group_id > 0) {
            $class_rows = $this->db->select('class_id')->where('session_id', (int) $session_id)->where('group_id', (int) $group_id)->get('exam_cce_group_classes')->result_array();
            $class_ids = array_map('intval', array_column($class_rows, 'class_id'));
            $weight_rows = $this->db->where('session_id', (int) $session_id)->where('group_id', (int) $group_id)->get('exam_cce_weightages')->result_array();
            foreach ($weight_rows as $row) {
                $weightages[(int) $row['component_id']] = (float) $row['weightage'];
            }
        }

        $exam_maps = array();
        $map_rows = $this->db->where('session_id', (int) $session_id)->get('exam_cce_exam_maps')->result_array();
        foreach ($map_rows as $row) {
            $exam_maps[(int) $row['exam_id']] = (int) $row['component_id'];
        }

        $component_exam_ids = array();
        foreach ($exam_maps as $exam_id => $component_id) {
            if (!isset($component_exam_ids[$component_id])) {
                $component_exam_ids[$component_id] = (int) $exam_id;
            }
        }
        if (empty($component_exam_ids)) {
            $available_exams = $this->getExams($session_id);
            foreach ($this->getComponents() as $component) {
                $keywords = array();
                if ($component['code'] === 'periodic') $keywords = array('monthly', 'periodic');
                if ($component['code'] === 'half_yearly') $keywords = array('half');
                if ($component['code'] === 'annual') $keywords = array('annual', 'yearly');
                if ($component['code'] === 'project') $keywords = array('project');
                foreach ($available_exams as $exam) {
                    foreach ($keywords as $keyword) {
                        if (stripos($exam['exam'], $keyword) !== false) {
                            $component_exam_ids[(int) $component['id']] = (int) $exam['id'];
                            break 2;
                        }
                    }
                }
            }
        }

        return array(
            'groups' => $groups,
            'group_id' => (int) $group_id,
            'class_ids' => $class_ids,
            'weightages' => $weightages,
            'exam_maps' => $exam_maps,
            'component_exam_ids' => $component_exam_ids,
        );
    }

    public function getCceClassGroups($session_id)
    {
        $groups = $this->db
            ->where('session_id', (int) $session_id)
            ->where('is_active', 1)
            ->order_by('name', 'ASC')
            ->get('exam_cce_groups')->result_array();
        if (empty($groups)) {
            return array();
        }

        $group_ids = array_map('intval', array_column($groups, 'id'));
        $class_rows = $this->db
            ->select('gc.group_id, c.class')
            ->from('exam_cce_group_classes gc')
            ->join('classes c', 'c.id = gc.class_id')
            ->where('gc.session_id', (int) $session_id)
            ->where_in('gc.group_id', $group_ids)
            ->order_by('c.id', 'ASC')
            ->get()->result_array();
        $classes_by_group = array();
        foreach ($class_rows as $row) {
            $classes_by_group[(int) $row['group_id']][] = $row['class'];
        }
        foreach ($groups as &$group) {
            $group['class_names'] = isset($classes_by_group[(int) $group['id']]) ? $classes_by_group[(int) $group['id']] : array();
        }
        unset($group);
        return $groups;
    }

    public function getCceClassGroup($session_id, $group_id)
    {
        $group_id = (int) $group_id;
        if ($group_id <= 0) {
            return array('id' => 0, 'name' => '', 'class_ids' => array());
        }
        $group = $this->db
            ->where('id', $group_id)
            ->where('session_id', (int) $session_id)
            ->where('is_active', 1)
            ->get('exam_cce_groups')->row_array();
        if (empty($group)) {
            return array('id' => 0, 'name' => '', 'class_ids' => array());
        }
        $class_rows = $this->db
            ->select('class_id')
            ->where('session_id', (int) $session_id)
            ->where('group_id', $group_id)
            ->get('exam_cce_group_classes')->result_array();
        $group['class_ids'] = array_map('intval', array_column($class_rows, 'class_id'));
        return $group;
    }

    public function saveCceClassGroup($session_id, $group_id, $group_name, $class_ids)
    {
        $session_id = (int) $session_id;
        $group_id = (int) $group_id;
        $group_name = trim((string) $group_name);
        $class_ids = array_values(array_unique(array_filter(array_map('intval', (array) $class_ids))));
        if ($session_id <= 0 || $group_name === '' || empty($class_ids)) {
            return array('status' => false, 'message' => 'Class group name and at least one class are required.');
        }

        $this->db->trans_begin();
        if ($group_id > 0) {
            $existing = $this->db->where('id', $group_id)->where('session_id', $session_id)->get('exam_cce_groups')->row_array();
            if (empty($existing)) {
                $this->db->trans_rollback();
                return array('status' => false, 'message' => 'The selected class group is invalid.');
            }
            $this->db->where('id', $group_id)->update('exam_cce_groups', array('name' => $group_name));
        } else {
            $duplicate = $this->db->where('session_id', $session_id)->where('name', $group_name)->get('exam_cce_groups')->row_array();
            if (!empty($duplicate)) {
                $this->db->trans_rollback();
                return array('status' => false, 'message' => 'A class group with this name already exists. Select it to edit.');
            }
            $this->db->insert('exam_cce_groups', array('session_id' => $session_id, 'name' => $group_name, 'is_active' => 1));
            $group_id = (int) $this->db->insert_id();
        }

        $this->db->where('session_id', $session_id)->where('group_id', $group_id)->delete('exam_cce_group_classes');
        $this->db->where('session_id', $session_id)->where_in('class_id', $class_ids)->where('group_id !=', $group_id)->delete('exam_cce_group_classes');
        $rows = array();
        foreach ($class_ids as $class_id) {
            $rows[] = array('session_id' => $session_id, 'group_id' => $group_id, 'class_id' => $class_id);
        }
        $this->db->insert_batch('exam_cce_group_classes', $rows);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Class group could not be saved.');
        }
        $this->db->trans_commit();
        return array('status' => true, 'message' => '', 'group_id' => $group_id);
    }

    public function getCceExamWeightageConfiguration($session_id, $group_id, $exam_group_id)
    {
        $session_id = (int) $session_id;
        $group_id = (int) $group_id;
        $exam_group_id = (int) $exam_group_id;
        $saved_rows = array();
        if ($group_id > 0 && $exam_group_id > 0 && $this->db->table_exists('exam_cce_group_exam_weights')) {
            $saved_rows = $this->db
                ->select('w.exam_id AS id, w.weightage, w.calculation_mode, e.exam, e.display_order')
                ->from('exam_cce_group_exam_weights w')
                ->join('exam_group_class_batch_exams e', 'e.id = w.exam_id')
                ->where('w.session_id', $session_id)
                ->where('w.group_id', $group_id)
                ->where('w.exam_group_id', $exam_group_id)
                ->where('e.is_deleted', 0)
                ->order_by('e.display_order', 'ASC')->order_by('e.id', 'ASC')
                ->get()->result_array();
        }
        $is_saved = !empty($saved_rows);
        $rows = $is_saved ? $saved_rows : $this->getExams($session_id, $exam_group_id);
        $weightages = array();
        foreach ($saved_rows as $row) {
            $weightages[(int) $row['id']] = (float) $row['weightage'];
        }
        $calculation_mode = $is_saved && isset($saved_rows[0]['calculation_mode'])
            ? strtolower((string) $saved_rows[0]['calculation_mode']) : 'percentage';
        if (!in_array($calculation_mode, array('percentage', 'marks'), true)) {
            $calculation_mode = 'percentage';
        }
        return array(
            'is_saved' => $is_saved,
            'exams' => $rows,
            'weightages' => $weightages,
            'calculation_mode' => $calculation_mode,
        );
    }

    public function saveCceExamWeightages($session_id, $group_id, $exam_group_id, $weightages, $calculation_mode = 'percentage')
    {
        $session_id = (int) $session_id;
        $group_id = (int) $group_id;
        $exam_group_id = (int) $exam_group_id;
        if ($session_id <= 0 || $group_id <= 0 || $exam_group_id <= 0) {
            return array('status' => false, 'message' => 'Select a class group and an exam group first.');
        }
        if (!$this->db->table_exists('exam_cce_group_exam_weights')) {
            return array('status' => false, 'message' => 'Run the CCE class group migration before saving weightage.');
        }
        if (!$this->db->field_exists('calculation_mode', 'exam_cce_group_exam_weights')) {
            return array('status' => false, 'message' => 'Run the latest CCE calculation mode migration before saving.');
        }
        $calculation_mode = strtolower(trim((string) $calculation_mode));
        if (!in_array($calculation_mode, array('percentage', 'marks'), true)) {
            return array('status' => false, 'message' => 'Select a valid calculation mode.');
        }
        $valid_group = $this->getCceClassGroup($session_id, $group_id);
        if (empty($valid_group['id'])) {
            return array('status' => false, 'message' => 'The selected class group is invalid.');
        }
        $valid_exams = $this->getExams($session_id, $exam_group_id);
        $valid_exam_ids = array_map('intval', array_column($valid_exams, 'id'));
        $rows = array();
        $total = 0.0;
        foreach ((array) $weightages as $exam_id => $weightage) {
            $exam_id = (int) $exam_id;
            $weightage = (float) $weightage;
            $maximum_contribution = $calculation_mode === 'percentage' ? 100 : 1000;
            if (!in_array($exam_id, $valid_exam_ids, true) || $weightage < 0 || $weightage > $maximum_contribution) {
                continue;
            }
            if ($weightage <= 0) {
                continue;
            }
            $total += $weightage;
            $rows[] = array(
                'session_id' => $session_id,
                'group_id' => $group_id,
                'exam_group_id' => $exam_group_id,
                'exam_id' => $exam_id,
                'weightage' => $weightage,
                'calculation_mode' => $calculation_mode,
            );
        }
        if (empty($rows)) {
            return array('status' => false, 'message' => 'Enter a weightage for at least one exam.');
        }
        if ($calculation_mode === 'percentage' && abs($total - 100.0) > 0.001) {
            return array('status' => false, 'message' => 'Total weightage must be exactly 100. Current total is ' . number_format($total, 2) . '.');
        }
        $this->db->trans_begin();
        $this->db->where('session_id', $session_id)->where('group_id', $group_id)->where('exam_group_id', $exam_group_id)->delete('exam_cce_group_exam_weights');
        $this->db->insert_batch('exam_cce_group_exam_weights', $rows);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Exam weightage could not be saved.');
        }
        $this->db->trans_commit();
        return array('status' => true, 'message' => '');
    }

    public function resetCceExamWeightages($session_id, $group_id, $exam_group_id)
    {
        if ((int) $session_id <= 0 || (int) $group_id <= 0 || (int) $exam_group_id <= 0) {
            return array('status' => false, 'message' => 'Select a class group and an exam group first.');
        }
        if (!$this->db->table_exists('exam_cce_group_exam_weights')) {
            return array('status' => false, 'message' => 'Run the CCE class group migration before resetting weightage.');
        }
        $this->db->where('session_id', (int) $session_id)->where('group_id', (int) $group_id)->where('exam_group_id', (int) $exam_group_id)->delete('exam_cce_group_exam_weights');
        return array('status' => true, 'message' => '');
    }

    private function getCceExamWeightages($session_id, $group_id, $exam_group_id)
    {
        if (!$this->db->table_exists('exam_cce_group_exam_weights')) {
            return array();
        }
        $rows = $this->db
            ->select('exam_id, weightage')
            ->where('session_id', (int) $session_id)
            ->where('group_id', (int) $group_id)
            ->where('exam_group_id', (int) $exam_group_id)
            ->get('exam_cce_group_exam_weights')->result_array();
        $weightages = array();
        foreach ($rows as $row) {
            $weightages[(int) $row['exam_id']] = (float) $row['weightage'];
        }
        return $weightages;
    }

    private function getCceExamCalculationMode($session_id, $group_id, $exam_group_id)
    {
        if (!$this->db->table_exists('exam_cce_group_exam_weights')
            || !$this->db->field_exists('calculation_mode', 'exam_cce_group_exam_weights')) {
            return 'percentage';
        }
        $row = $this->db
            ->select('calculation_mode')
            ->where('session_id', (int) $session_id)
            ->where('group_id', (int) $group_id)
            ->where('exam_group_id', (int) $exam_group_id)
            ->limit(1)
            ->get('exam_cce_group_exam_weights')->row_array();
        $mode = isset($row['calculation_mode']) ? strtolower((string) $row['calculation_mode']) : 'percentage';
        return in_array($mode, array('percentage', 'marks'), true) ? $mode : 'percentage';
    }

    public function saveCceConfiguration($session_id, $group_id, $group_name, $class_ids, $weightages, $exam_maps)
    {
        $session_id = (int) $session_id;
        $group_id = (int) $group_id;
        $class_ids = array_values(array_unique(array_filter(array_map('intval', (array) $class_ids))));
        $this->db->trans_begin();

        if ($group_id > 0) {
            $existing = $this->db->where('id', $group_id)->where('session_id', $session_id)->get('exam_cce_groups')->row_array();
            if (empty($existing)) {
                $this->db->trans_rollback();
                return array('status' => false, 'message' => 'The selected CCE class group is invalid.');
            }
            $this->db->where('id', $group_id)->update('exam_cce_groups', array('name' => trim($group_name)));
        } else {
            $this->db->insert('exam_cce_groups', array('session_id' => $session_id, 'name' => trim($group_name), 'is_active' => 1));
            $group_id = (int) $this->db->insert_id();
        }

        $this->db->where('session_id', $session_id)->where('group_id', $group_id)->delete('exam_cce_group_classes');
        if (!empty($class_ids)) {
            $this->db->where('session_id', $session_id)->where_in('class_id', $class_ids)->delete('exam_cce_group_classes');
            $class_rows = array();
            foreach ($class_ids as $class_id) {
                $class_rows[] = array('session_id' => $session_id, 'group_id' => $group_id, 'class_id' => $class_id);
            }
            $this->db->insert_batch('exam_cce_group_classes', $class_rows);
        }

        $this->db->where('session_id', $session_id)->where('group_id', $group_id)->delete('exam_cce_weightages');
        $weight_rows = array();
        foreach ((array) $weightages as $component_id => $weightage) {
            if ((int) $component_id > 0) {
                $weight_rows[] = array(
                    'session_id' => $session_id,
                    'group_id' => $group_id,
                    'component_id' => (int) $component_id,
                    'weightage' => (float) $weightage,
                );
            }
        }
        if (!empty($weight_rows)) {
            $this->db->insert_batch('exam_cce_weightages', $weight_rows);
        }

        $valid_exam_ids = array_map('intval', array_column($this->getExams($session_id), 'id'));
        foreach ((array) $exam_maps as $exam_id => $component_id) {
            $exam_id = (int) $exam_id;
            $component_id = (int) $component_id;
            if (!in_array($exam_id, $valid_exam_ids, true)) {
                continue;
            }
            $this->db->where('session_id', $session_id)->where('exam_id', $exam_id)->delete('exam_cce_exam_maps');
            if ($component_id > 0) {
                $this->db->insert('exam_cce_exam_maps', array(
                    'session_id' => $session_id,
                    'exam_id' => $exam_id,
                    'component_id' => $component_id,
                ));
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'CCE configuration could not be saved.');
        }
        $this->db->trans_commit();
        return array('status' => true, 'message' => '', 'group_id' => $group_id);
    }

    public function getReportTemplatePresets()
    {
        return array(
            'patrak' => array(
                'middle' => 'Middle School (Nursery to 8)',
                'high_school' => 'High School (9 to 10)',
                'higher_secondary' => 'Higher Secondary (11 to 12)',
            ),
            'marksheet' => array(
                'school_classic' => 'School Classic',
                'cbse_term_grid' => 'CBSE Term Grid',
                'mp_board_classic' => 'MP Board Classic',
            ),
        );
    }

    public function getMarksheetPlanEditorData($session_id, $cce_group_id, $exam_group_id)
    {
        $session_id = (int) $session_id;
        $cce_group_id = (int) $cce_group_id;
        $exam_group_id = (int) $exam_group_id;
        $defaults = array(
            'layout_mode' => 'no_terms',
            'template_key' => 'school_classic',
            'page_orientation' => 'portrait',
            'score_display' => 'auto',
            'max_marks_display' => 'column',
            'background_image' => '',
            'background_opacity' => 20,
            'accent_color' => '#2444a5',
            'exam_mappings' => array(),
        );
        if ($session_id <= 0 || $cce_group_id <= 0 || $exam_group_id <= 0) {
            return array('plan' => $defaults, 'exams' => array());
        }

        $exams = $this->getExams($session_id, $exam_group_id);
        if (!$this->db->table_exists('exam_report_template_assignments')) {
            return array('plan' => $defaults, 'exams' => $exams);
        }
        $saved = $this->db
            ->where('session_id', $session_id)
            ->where('cce_group_id', $cce_group_id)
            ->get('exam_report_template_assignments')->row_array();
        if (empty($saved)) {
            return array('plan' => $defaults, 'exams' => $exams);
        }
        if (preg_match('/^#[0-9a-fA-F]{6}$/', (string) $saved['accent_color'])) {
            $defaults['accent_color'] = strtolower($saved['accent_color']);
        }
        $settings = json_decode((string) $saved['settings_json'], true);
        $plans = is_array($settings) && isset($settings['marksheet_plans']) && is_array($settings['marksheet_plans'])
            ? $settings['marksheet_plans'] : array();
        if (isset($plans[$exam_group_id]) && is_array($plans[$exam_group_id])) {
            $defaults = array_merge($defaults, $plans[$exam_group_id]);
        }
        $defaults['template_key'] = $this->normalizeMarksheetTemplateKey($defaults['template_key']);
        return array('plan' => $defaults, 'exams' => $exams);
    }

    public function saveMarksheetPlan($session_id, $cce_group_id, $exam_group_id, $input, $user_id)
    {
        $session_id = (int) $session_id;
        $cce_group_id = (int) $cce_group_id;
        $exam_group_id = (int) $exam_group_id;
        if (!$this->db->table_exists('exam_report_template_assignments')) {
            return array('status' => false, 'message' => 'Run the exam report template migration before saving marksheet design.');
        }
        $group_exists = $this->db->where('id', $cce_group_id)->where('session_id', $session_id)->where('is_active', 1)->count_all_results('exam_cce_groups') > 0;
        $exam_group_exists = $this->db->where('id', $exam_group_id)->where('is_deleted', 0)->count_all_results('exam_groups') > 0;
        if (!$group_exists || !$exam_group_exists) {
            return array('status' => false, 'message' => 'Select a valid class group and exam group.');
        }

        $layout_mode = isset($input['layout_mode']) ? trim((string) $input['layout_mode']) : 'no_terms';
        $template_key = $this->normalizeMarksheetTemplateKey(isset($input['template_key']) ? trim((string) $input['template_key']) : 'school_classic');
        $page_orientation = isset($input['page_orientation']) ? trim((string) $input['page_orientation']) : 'portrait';
        $score_display = isset($input['score_display']) ? trim((string) $input['score_display']) : 'auto';
        $max_marks_display = isset($input['max_marks_display']) ? trim((string) $input['max_marks_display']) : 'column';
        $background_image = isset($input['background_image']) ? trim((string) $input['background_image']) : '';
        $background_opacity = isset($input['background_opacity']) ? (int) $input['background_opacity'] : 20;
        $accent_color = isset($input['accent_color']) ? trim((string) $input['accent_color']) : '#2444a5';
        $presets = $this->getReportTemplatePresets();
        if (!in_array($layout_mode, array('no_terms', 'terms'), true)
            || !isset($presets['marksheet'][$template_key])
            || !in_array($page_orientation, array('portrait', 'landscape'), true)
            || !in_array($score_display, array('auto', 'marks', 'grade', 'both'), true)
            || !in_array($max_marks_display, array('column', 'header'), true)
            || $background_opacity < 5 || $background_opacity > 100) {
            return array('status' => false, 'message' => 'Invalid marksheet design option.');
        }
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $accent_color)) {
            return array('status' => false, 'message' => 'Accent color must use the #RRGGBB format.');
        }
        if ($background_image !== '' && (preg_match('#^(?:https?:)?//#i', $background_image) || strpos($background_image, '..') !== false)) {
            return array('status' => false, 'message' => 'Background image must be a local project asset path.');
        }

        $valid_exams = $this->getExams($session_id, $exam_group_id);
        $valid_exam_ids = array_map('intval', array_column($valid_exams, 'id'));
        $exam_mappings = array();
        foreach (isset($input['exam_mappings']) ? (array) $input['exam_mappings'] : array() as $exam_id => $mapping) {
            $exam_id = (int) $exam_id;
            if (!in_array($exam_id, $valid_exam_ids, true)) {
                continue;
            }
            $term_name = isset($mapping['term_name']) ? trim(strip_tags((string) $mapping['term_name'])) : '';
            if (strlen($term_name) > 60) {
                $term_name = substr($term_name, 0, 60);
            }
            if ($layout_mode === 'terms' && $term_name === '') {
                return array('status' => false, 'message' => 'Enter a term name for every exam, or select No Terms.');
            }
            $exam_mappings[$exam_id] = array(
                'term_name' => $layout_mode === 'terms' ? $term_name : '',
                'term_order' => max(1, (int) (isset($mapping['term_order']) ? $mapping['term_order'] : 1)),
                'exam_order' => max(1, (int) (isset($mapping['exam_order']) ? $mapping['exam_order'] : 1)),
                'include_in_total' => !empty($mapping['include_in_total']) ? 1 : 0,
            );
        }
        if (count($exam_mappings) !== count($valid_exam_ids)) {
            return array('status' => false, 'message' => 'Every exam must be included in the marksheet plan.');
        }

        $this->db->trans_begin();
        $saved = $this->db->where('session_id', $session_id)->where('cce_group_id', $cce_group_id)->get('exam_report_template_assignments')->row_array();
        $settings = empty($saved) ? array() : json_decode((string) $saved['settings_json'], true);
        if (!is_array($settings)) {
            $settings = array();
        }
        if (!isset($settings['marksheet_plans']) || !is_array($settings['marksheet_plans'])) {
            $settings['marksheet_plans'] = array();
        }
        $settings['marksheet_plans'][$exam_group_id] = array(
            'layout_mode' => $layout_mode,
            'template_key' => $template_key,
            'page_orientation' => $page_orientation,
            'score_display' => $score_display,
            'max_marks_display' => $max_marks_display,
            'background_image' => $background_image,
            'background_opacity' => $background_opacity,
            'accent_color' => strtolower($accent_color),
            'exam_mappings' => $exam_mappings,
        );
        $row = array(
            'marksheet_template_key' => $template_key,
            'accent_color' => strtolower($accent_color),
            'settings_json' => json_encode($settings),
            'updated_by' => (int) $user_id,
        );
        if (empty($saved)) {
            $row['session_id'] = $session_id;
            $row['cce_group_id'] = $cce_group_id;
            $row['patrak_template_key'] = 'middle';
            $row['created_by'] = (int) $user_id;
            $this->db->insert('exam_report_template_assignments', $row);
        } else {
            $row['template_version'] = (int) $saved['template_version'] + 1;
            $this->db->where('id', (int) $saved['id'])->update('exam_report_template_assignments', $row);
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Marksheet design could not be saved.');
        }
        $this->db->trans_commit();
        return array('status' => true, 'message' => '');
    }

    public function getReportTemplateAssignments($session_id)
    {
        $session_id = (int) $session_id;
        $groups = $this->db
            ->where('session_id', $session_id)
            ->where('is_active', 1)
            ->order_by('name', 'ASC')
            ->get('exam_cce_groups')->result_array();
        if (empty($groups)) {
            return array();
        }

        $group_ids = array_map('intval', array_column($groups, 'id'));
        $class_rows = $this->db
            ->select('gc.group_id, c.id AS class_id, c.class AS class_name')
            ->from('exam_cce_group_classes gc')
            ->join('classes c', 'c.id = gc.class_id')
            ->where('gc.session_id', $session_id)
            ->where_in('gc.group_id', $group_ids)
            ->order_by('c.id', 'ASC')
            ->get()->result_array();
        $classes_by_group = array();
        foreach ($class_rows as $row) {
            $classes_by_group[(int) $row['group_id']][] = $row['class_name'];
        }

        $saved = array();
        if ($this->db->table_exists('exam_report_template_assignments')) {
            $rows = $this->db
                ->where('session_id', $session_id)
                ->where_in('cce_group_id', $group_ids)
                ->get('exam_report_template_assignments')->result_array();
            foreach ($rows as $row) {
                $saved[(int) $row['cce_group_id']] = $row;
            }
        }

        foreach ($groups as &$group) {
            $group_id = (int) $group['id'];
            $class_names = isset($classes_by_group[$group_id]) ? $classes_by_group[$group_id] : array();
            $inferred = $this->inferPatrakTemplate($group['name'], implode(' ', $class_names));
            $assignment = isset($saved[$group_id]) ? $saved[$group_id] : array();
            $group['class_names'] = $class_names;
            $group['patrak_template_key'] = isset($assignment['patrak_template_key']) ? $assignment['patrak_template_key'] : $inferred;
            $group['marksheet_template_key'] = $this->normalizeMarksheetTemplateKey(isset($assignment['marksheet_template_key']) ? $assignment['marksheet_template_key'] : 'school_classic');
            $group['accent_color'] = isset($assignment['accent_color']) && $assignment['accent_color'] !== null ? $assignment['accent_color'] : '#2444a5';
            $group['template_version'] = isset($assignment['template_version']) ? (int) $assignment['template_version'] : 1;
        }
        unset($group);
        return $groups;
    }

    public function saveReportTemplateAssignments($session_id, $assignments, $user_id)
    {
        $session_id = (int) $session_id;
        if (!$this->db->table_exists('exam_report_template_assignments')) {
            return array('status' => false, 'message' => 'Run the exam report template migration before saving template assignments.');
        }
        $presets = $this->getReportTemplatePresets();
        $valid_groups = $this->db
            ->select('id')
            ->where('session_id', $session_id)
            ->where('is_active', 1)
            ->get('exam_cce_groups')->result_array();
        $valid_group_ids = array_map('intval', array_column($valid_groups, 'id'));
        $this->db->trans_begin();
        foreach ((array) $assignments as $group_id => $assignment) {
            $group_id = (int) $group_id;
            if (!in_array($group_id, $valid_group_ids, true)) {
                continue;
            }
            $patrak_key = isset($assignment['patrak_template_key']) ? trim((string) $assignment['patrak_template_key']) : '';
            $marksheet_key = $this->normalizeMarksheetTemplateKey(isset($assignment['marksheet_template_key']) ? trim((string) $assignment['marksheet_template_key']) : '');
            $accent_color = isset($assignment['accent_color']) ? trim((string) $assignment['accent_color']) : '#2444a5';
            if (!isset($presets['patrak'][$patrak_key]) || !isset($presets['marksheet'][$marksheet_key])) {
                $this->db->trans_rollback();
                return array('status' => false, 'message' => 'An invalid report template was selected.');
            }
            if (!preg_match('/^#[0-9a-fA-F]{6}$/', $accent_color)) {
                $this->db->trans_rollback();
                return array('status' => false, 'message' => 'Accent colors must use the #RRGGBB format.');
            }
            $existing = $this->db
                ->where('session_id', $session_id)
                ->where('cce_group_id', $group_id)
                ->get('exam_report_template_assignments')->row_array();
            $row = array(
                'patrak_template_key' => $patrak_key,
                'marksheet_template_key' => $marksheet_key,
                'accent_color' => strtolower($accent_color),
                'updated_by' => (int) $user_id,
            );
            if (empty($existing)) {
                $row['session_id'] = $session_id;
                $row['cce_group_id'] = $group_id;
                $row['created_by'] = (int) $user_id;
                $this->db->insert('exam_report_template_assignments', $row);
            } else {
                $row['template_version'] = (int) $existing['template_version'] + 1;
                $this->db->where('id', (int) $existing['id'])->update('exam_report_template_assignments', $row);
            }
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Report template assignments could not be saved.');
        }
        $this->db->trans_commit();
        return array('status' => true, 'message' => '');
    }

    public function getReportTemplateForClass($session_id, $class_id, $exam_group_id = 0)
    {
        $session_id = (int) $session_id;
        $class_id = (int) $class_id;
        $class = $this->db->where('id', $class_id)->get('classes')->row_array();
        $mapping = $this->db
            ->select('g.id AS group_id, g.name AS group_name')
            ->from('exam_cce_group_classes gc')
            ->join('exam_cce_groups g', 'g.id = gc.group_id AND g.session_id = gc.session_id')
            ->where('gc.session_id', $session_id)
            ->where('gc.class_id', $class_id)
            ->where('g.is_active', 1)
            ->get()->row_array();
        $class_name = empty($class) ? '' : $class['class'];
        $patrak_key = $this->inferPatrakTemplate(empty($mapping) ? '' : $mapping['group_name'], $class_name);
        $result = array(
            'group_id' => empty($mapping) ? 0 : (int) $mapping['group_id'],
            'group_name' => empty($mapping) ? '' : $mapping['group_name'],
            'patrak_template_key' => $patrak_key,
            'marksheet_template_key' => 'school_classic',
            'accent_color' => '#2444a5',
            'settings' => array(),
            'marksheet_plan' => array(),
            'template_version' => 1,
        );
        if (!empty($mapping) && $this->db->table_exists('exam_report_template_assignments')) {
            $saved = $this->db
                ->where('session_id', $session_id)
                ->where('cce_group_id', (int) $mapping['group_id'])
                ->get('exam_report_template_assignments')->row_array();
            if (!empty($saved)) {
                $presets = $this->getReportTemplatePresets();
                if (isset($presets['patrak'][$saved['patrak_template_key']])) {
                    $result['patrak_template_key'] = $saved['patrak_template_key'];
                }
                $saved_marksheet_key = $this->normalizeMarksheetTemplateKey($saved['marksheet_template_key']);
                if (isset($presets['marksheet'][$saved_marksheet_key])) {
                    $result['marksheet_template_key'] = $saved_marksheet_key;
                }
                if (preg_match('/^#[0-9a-fA-F]{6}$/', (string) $saved['accent_color'])) {
                    $result['accent_color'] = strtolower($saved['accent_color']);
                }
                $settings = json_decode((string) $saved['settings_json'], true);
                $result['settings'] = is_array($settings) ? $settings : array();
                if ((int) $exam_group_id > 0
                    && isset($result['settings']['marksheet_plans'][(int) $exam_group_id])
                    && is_array($result['settings']['marksheet_plans'][(int) $exam_group_id])) {
                    $result['marksheet_plan'] = $result['settings']['marksheet_plans'][(int) $exam_group_id];
                    $result['marksheet_plan']['template_key'] = $this->normalizeMarksheetTemplateKey(isset($result['marksheet_plan']['template_key']) ? $result['marksheet_plan']['template_key'] : 'school_classic');
                    $plan = $result['marksheet_plan'];
                    if (isset($presets['marksheet'][$plan['template_key']])) {
                        $result['marksheet_template_key'] = $plan['template_key'];
                    }
                    if (isset($plan['accent_color']) && preg_match('/^#[0-9a-fA-F]{6}$/', (string) $plan['accent_color'])) {
                        $result['accent_color'] = strtolower($plan['accent_color']);
                    }
                }
                $result['template_version'] = (int) $saved['template_version'];
            }
        }
        return $result;
    }

    private function normalizeMarksheetTemplateKey($template_key)
    {
        return $template_key === 'cbse_split_terms' ? 'cbse_term_grid' : $template_key;
    }

    private function inferPatrakTemplate($group_name, $class_name)
    {
        $label = strtoupper(trim((string) $group_name . ' ' . (string) $class_name));
        if (preg_match('/(?:^|[^A-Z0-9])(11|12|XI|XII)(?:[^A-Z0-9]|$)/', $label) || strpos($label, 'HIGHER') !== false || strpos($label, 'HR SEC') !== false) {
            return 'higher_secondary';
        }
        if (preg_match('/(?:^|[^A-Z0-9])(9|10|IX|X)(?:[^A-Z0-9]|$)/', $label) || strpos($label, 'HIGH SCHOOL') !== false) {
            return 'high_school';
        }
        return 'middle';
    }

    public function getGradeEntryData($session_id, $exam_group_id, $exam_id, $class_id, $section_id, $stream_id = 0)
    {
        $eligible_subject_ids = $this->eligibleExamSubjectIds($exam_id, $class_id, $section_id, $stream_id);
        $this->db
            ->select('es.id AS exam_subject_id, es.subject_id, s.name AS subject_name, s.code AS subject_code, s.result_category, es.is_grade_only')
            ->from('exam_group_class_batch_exam_subjects es')
            ->join('exam_group_class_batch_exams e', 'e.id = es.exam_group_class_batch_exams_id')
            ->join('subjects s', 's.id = es.subject_id')
            ->where('e.id', (int) $exam_id)
            ->where('e.exam_group_id', (int) $exam_group_id)
            ->where('e.session_id', (int) $session_id)
            ->where('es.class_id', (int) $class_id)
            ->where('es.section_id', (int) $section_id)
            ->group_start()->where('es.is_grade_only', 1)->or_where('s.result_category', 'elective')->group_end();
        if ((int) $stream_id > 0) {
            $this->db->where_in('es.id', empty($eligible_subject_ids) ? array(-1) : $eligible_subject_ids);
        }
        $configs = $this->db
            ->order_by('es.subject_order', 'ASC')
            ->order_by('es.id', 'ASC')
            ->get()->result_array();

        $students = $this->getScopeStudents($session_id, $class_id, $section_id, $exam_group_id, $exam_id, $stream_id);
        $grades = array();
        if (!empty($configs) && !empty($students)) {
            $config_ids = array_map('intval', array_column($configs, 'exam_subject_id'));
            $student_session_ids = array_map('intval', array_column($students, 'student_session_id'));
            $rows = $this->db
                ->select('est.student_session_id, r.exam_group_class_batch_exam_subject_id AS exam_subject_id, r.grade_value, r.note')
                ->from('exam_group_exam_results r')
                ->join('exam_group_class_batch_exam_students est', 'est.id = r.exam_group_class_batch_exam_student_id')
                ->where_in('r.exam_group_class_batch_exam_subject_id', $config_ids)
                ->where('est.exam_group_class_batch_exam_id', (int) $exam_id)
                ->where_in('est.student_session_id', $student_session_ids)
                ->get()->result_array();
            foreach ($rows as $row) {
                $grades[(int) $row['student_session_id']][(int) $row['exam_subject_id']] = $row;
            }
        }
        return array('configs' => $configs, 'students' => $students, 'grades' => $grades);
    }

    public function getMarksEntryData($session_id, $exam_group_id, $exam_id, $class_id, $section_id, $stream_id = 0)
    {
        $eligible_subject_ids = $this->eligibleExamSubjectIds($exam_id, $class_id, $section_id, $stream_id);
        $this->db
            ->select('es.id AS exam_subject_id, es.subject_id, es.max_marks, es.min_marks, es.theory_max_marks, es.theory_min_marks, es.practical_max_marks, es.practical_min_marks, es.subject_order, s.name AS subject_name, s.code AS subject_code, s.result_category')
            ->from('exam_group_class_batch_exam_subjects es')
            ->join('exam_group_class_batch_exams e', 'e.id = es.exam_group_class_batch_exams_id')
            ->join('subjects s', 's.id = es.subject_id')
            ->where('e.id', (int) $exam_id)
            ->where('e.exam_group_id', (int) $exam_group_id)
            ->where('e.session_id', (int) $session_id)
            ->where('es.class_id', (int) $class_id)
            ->where('es.section_id', (int) $section_id)
            ->where('es.is_grade_only', 0)
            ->where('s.result_category !=', 'elective');
        if ((int) $stream_id > 0) {
            $this->db->where_in('es.id', empty($eligible_subject_ids) ? array(-1) : $eligible_subject_ids);
        }
        $configs = $this->db
            ->order_by('es.subject_order', 'ASC')
            ->order_by('es.id', 'ASC')
            ->get()->result_array();

        $students = $this->getScopeStudents($session_id, $class_id, $section_id, $exam_group_id, $exam_id, $stream_id);
        $saved = array();
        if (!empty($configs) && !empty($students)) {
            $rows = $this->db
                ->select('est.student_session_id, r.exam_group_class_batch_exam_subject_id AS exam_subject_id, r.attendence, r.theory_marks, r.practical_marks, r.get_marks, r.note')
                ->from('exam_group_exam_results r')
                ->join('exam_group_class_batch_exam_students est', 'est.id = r.exam_group_class_batch_exam_student_id')
                ->where_in('r.exam_group_class_batch_exam_subject_id', array_map('intval', array_column($configs, 'exam_subject_id')))
                ->where('est.exam_group_class_batch_exam_id', (int) $exam_id)
                ->where_in('est.student_session_id', array_map('intval', array_column($students, 'student_session_id')))
                ->get()->result_array();
            foreach ($rows as $row) {
                $saved[(int) $row['student_session_id']][(int) $row['exam_subject_id']] = $row;
            }
        }
        return array('configs' => $configs, 'students' => $students, 'saved_marks' => $saved);
    }

    public function saveMarks($session_id, $exam_group_id, $exam_id, $class_id, $section_id, $posted_marks, $stream_id, $user_id)
    {
        $roster = $this->examroster_model->openMarksEntry($exam_id, $class_id, $section_id, $user_id);
        if (!$roster['status']) {
            return array('status' => false, 'message' => $roster['message']);
        }
        $data = $this->getMarksEntryData($session_id, $exam_group_id, $exam_id, $class_id, $section_id, $stream_id);
        $config_map = array();
        foreach ($data['configs'] as $config) $config_map[(int) $config['exam_subject_id']] = $config;
        $student_map = array();
        foreach ($data['students'] as $student) $student_map[(int) $student['student_session_id']] = $student;
        if (empty($config_map) || empty($student_map)) {
            return array('status' => false, 'message' => 'No configured subjects or active students were found for this scope.');
        }

        $this->db->trans_begin();
        foreach ((array) $posted_marks as $student_session_id => $subject_marks) {
            $student_session_id = (int) $student_session_id;
            if (!isset($student_map[$student_session_id])) continue;
            $student = $student_map[$student_session_id];
            $exam_student = $this->db->where('exam_group_class_batch_exam_id', (int) $exam_id)->where('student_session_id', $student_session_id)->get('exam_group_class_batch_exam_students')->row_array();
            $exam_student_id = empty($exam_student) ? 0 : (int) $exam_student['id'];

            foreach ((array) $subject_marks as $exam_subject_id => $mark) {
                $exam_subject_id = (int) $exam_subject_id;
                if (!isset($config_map[$exam_subject_id])) continue;
                $config = $config_map[$exam_subject_id];
                $attendance = strtolower(trim((string) (isset($mark['attendance']) ? $mark['attendance'] : 'present')));
                $is_absent = $attendance === 'absent';
                $theory_max = (float) $config['theory_max_marks'];
                $practical_max = (float) $config['practical_max_marks'];
                if ($theory_max <= 0 && $practical_max <= 0) $theory_max = (float) $config['max_marks'];
                $theory_raw = isset($mark['theory']) ? trim((string) $mark['theory']) : '';
                $practical_raw = isset($mark['practical']) ? trim((string) $mark['practical']) : '';
                if (!$is_absent && $theory_raw === '' && $practical_raw === '') {
                    continue;
                }
                if (!$is_absent && $theory_raw !== '' && !is_numeric($theory_raw)) {
                    $this->db->trans_rollback();
                    return array('status' => false, 'message' => $student['student_name'] . ' - ' . $config['subject_name'] . ': theory marks must be a valid number.');
                }
                if (!$is_absent && $practical_max > 0 && $practical_raw !== '' && !is_numeric($practical_raw)) {
                    $this->db->trans_rollback();
                    return array('status' => false, 'message' => $student['student_name'] . ' - ' . $config['subject_name'] . ': practical marks must be a valid number.');
                }
                $theory = $theory_raw !== '' ? (float) $theory_raw : null;
                $practical = $practical_raw !== '' ? (float) $practical_raw : null;
                if (!$is_absent && ($theory === null || $theory < 0 || $theory > $theory_max)) {
                    $this->db->trans_rollback();
                    return array('status' => false, 'message' => $student['student_name'] . ' - ' . $config['subject_name'] . ': theory marks must be between 0 and ' . number_format($theory_max, 2) . '.');
                }
                if (!$is_absent && $practical_max > 0 && ($practical === null || $practical < 0 || $practical > $practical_max)) {
                    $this->db->trans_rollback();
                    return array('status' => false, 'message' => $student['student_name'] . ' - ' . $config['subject_name'] . ': practical marks must be between 0 and ' . number_format($practical_max, 2) . '.');
                }
                $row = array(
                    'attendence' => $is_absent ? 'absent' : 'present',
                    'theory_marks' => $is_absent ? null : $theory,
                    'practical_marks' => $is_absent ? null : ($practical_max > 0 ? $practical : null),
                    'get_marks' => $is_absent ? null : $theory + ($practical_max > 0 ? $practical : 0),
                    'note' => isset($mark['note']) && trim($mark['note']) !== '' ? trim($mark['note']) : null,
                    'entered_by' => (int) $user_id,
                    'marks_updated_at' => date('Y-m-d H:i:s'),
                    'is_active' => 1,
                );
                if ($exam_student_id <= 0) {
                    $this->db->insert('exam_group_class_batch_exam_students', array(
                        'exam_group_class_batch_exam_id' => (int) $exam_id,
                        'student_id' => (int) $student['student_id'],
                        'student_session_id' => $student_session_id,
                        'stream_id' => (int) $student['stream_id'],
                        'roll_no' => (int) $student['roll_no'],
                        'is_active' => 1,
                    ));
                    $exam_student_id = (int) $this->db->insert_id();
                }
                $existing = $this->db->where('exam_group_class_batch_exam_subject_id', $exam_subject_id)->where('exam_group_class_batch_exam_student_id', $exam_student_id)->get('exam_group_exam_results')->row_array();
                if (empty($existing)) {
                    $row['exam_group_class_batch_exam_student_id'] = $exam_student_id;
                    $row['exam_group_class_batch_exam_subject_id'] = $exam_subject_id;
                    $this->db->insert('exam_group_exam_results', $row);
                } else {
                    $this->db->where('id', (int) $existing['id'])->update('exam_group_exam_results', $row);
                }
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Marks could not be saved.');
        }
        $this->db->trans_commit();
        return array('status' => true, 'message' => '');
    }

    public function saveGrades($session_id, $exam_group_id, $exam_id, $class_id, $section_id, $grades, $stream_id, $user_id)
    {
        $roster = $this->examroster_model->openMarksEntry($exam_id, $class_id, $section_id, $user_id);
        if (!$roster['status']) {
            return array('status' => false, 'message' => $roster['message']);
        }
        $data = $this->getGradeEntryData($session_id, $exam_group_id, $exam_id, $class_id, $section_id, $stream_id);
        $valid_configs = array_map('intval', array_column($data['configs'], 'exam_subject_id'));
        $students = $this->getScopeStudents($session_id, $class_id, $section_id, $exam_group_id, $exam_id, $stream_id);
        $student_map = array();
        foreach ($students as $student) {
            $student_map[(int) $student['student_session_id']] = $student;
        }

        $this->db->trans_begin();
        foreach ((array) $grades as $student_session_id => $subject_grades) {
            $student_session_id = (int) $student_session_id;
            if (!isset($student_map[$student_session_id])) {
                continue;
            }
            $student = $student_map[$student_session_id];
            $exam_student = $this->db->where('exam_group_class_batch_exam_id', (int) $exam_id)->where('student_session_id', $student_session_id)->get('exam_group_class_batch_exam_students')->row_array();
            if (empty($exam_student)) {
                $this->db->insert('exam_group_class_batch_exam_students', array(
                    'exam_group_class_batch_exam_id' => (int) $exam_id,
                    'student_id' => (int) $student['student_id'],
                    'student_session_id' => $student_session_id,
                    'stream_id' => (int) $student['stream_id'],
                    'roll_no' => (int) $student['roll_no'],
                    'is_active' => 1,
                ));
                $exam_student_id = (int) $this->db->insert_id();
            } else {
                $exam_student_id = (int) $exam_student['id'];
            }
            foreach ((array) $subject_grades as $exam_subject_id => $grade_row) {
                $exam_subject_id = (int) $exam_subject_id;
                if (!in_array($exam_subject_id, $valid_configs, true)) {
                    continue;
                }
                $grade_value = strtoupper(trim((string) (isset($grade_row['grade']) ? $grade_row['grade'] : '')));
                $remark = trim((string) (isset($grade_row['remark']) ? $grade_row['remark'] : ''));
                if ($grade_value !== '' && !preg_match('/^[A-Z0-9+\-]{1,10}$/', $grade_value)) {
                    $this->db->trans_rollback();
                    return array('status' => false, 'message' => 'Grade values may contain only letters, numbers, + and -.');
                }
                $existing = $this->db->where('exam_group_class_batch_exam_subject_id', $exam_subject_id)->where('exam_group_class_batch_exam_student_id', $exam_student_id)->get('exam_group_exam_results')->row_array();
                if ($grade_value === '' && $remark === '' && empty($existing)) {
                    continue;
                }
                $row = array(
                    'attendence' => 'present',
                    'grade_value' => $grade_value === '' ? null : $grade_value,
                    'note' => $remark === '' ? null : $remark,
                    'entered_by' => (int) $user_id,
                    'marks_updated_at' => date('Y-m-d H:i:s'),
                    'is_active' => 1,
                );
                if (empty($existing)) {
                    $row['exam_group_class_batch_exam_student_id'] = $exam_student_id;
                    $row['exam_group_class_batch_exam_subject_id'] = $exam_subject_id;
                    $this->db->insert('exam_group_exam_results', $row);
                } else {
                    $this->db->where('id', (int) $existing['id'])->update('exam_group_exam_results', $row);
                }
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false, 'message' => 'Grades could not be saved.');
        }
        $this->db->trans_commit();
        return array('status' => true, 'message' => '');
    }

    public function buildCalculationScope($session_id, $exam_group_id, $class_id, $section_id, $stream_id = 0)
    {
        $group_class = $this->db
            ->select('gc.group_id, g.name AS group_name')
            ->from('exam_cce_group_classes gc')
            ->join('exam_cce_groups g', 'g.id = gc.group_id')
            ->where('gc.session_id', (int) $session_id)
            ->where('gc.class_id', (int) $class_id)
            ->where('g.is_active', 1)
            ->get()->row_array();
        if (empty($group_class)) {
            return array('status' => false, 'errors' => array('The selected class is not assigned to a CCE class group.'));
        }

        $components = array();
        foreach ($this->getComponents() as $row) {
            $components[(int) $row['id']] = $row['name'];
        }
        // A saved class-group/exam-group plan maps each exam directly to its weight.
        // The calculation engine treats the exam ID as its component key, which keeps
        // the result math independent of technical CCE component names.
        $weightages = $this->getCceExamWeightages($session_id, (int) $group_class['group_id'], $exam_group_id);
        $calculation_mode = $this->getCceExamCalculationMode($session_id, (int) $group_class['group_id'], $exam_group_id);
        $component_map = array();
        foreach ($weightages as $exam_id => $weightage) {
            $component_map[(int) $exam_id] = (int) $exam_id;
        }
        if (empty($weightages)) {
            // Backward-compatible fallback for old configurations created before
            // class-group-specific exam weights were introduced.
            $weight_rows = $this->db->where('session_id', (int) $session_id)->where('group_id', (int) $group_class['group_id'])->get('exam_cce_weightages')->result_array();
            foreach ($weight_rows as $row) {
                $weightages[(int) $row['component_id']] = (float) $row['weightage'];
            }
            $map_rows = $this->db->where('session_id', (int) $session_id)->get('exam_cce_exam_maps')->result_array();
            foreach ($map_rows as $row) {
                $component_map[(int) $row['exam_id']] = (int) $row['component_id'];
            }
            $calculation_mode = 'percentage';
        }

        $eligible_ids = array();
        if ((int) $stream_id > 0) {
            $exam_rows = $this->db->select('id')->where('session_id', (int) $session_id)
                ->where('exam_group_id', (int) $exam_group_id)->where('is_deleted', 0)
                ->get('exam_group_class_batch_exams')->result_array();
            foreach ($exam_rows as $exam_row) {
                $eligible_ids = array_merge($eligible_ids, $this->eligibleExamSubjectIds($exam_row['id'], $class_id, $section_id, $stream_id));
            }
        }
        $this->db
            ->select('es.id AS exam_subject_id, es.subject_id, es.max_marks, es.min_marks, es.theory_max_marks, es.theory_min_marks, es.practical_max_marks, es.practical_min_marks, es.is_grade_only, es.subject_order, e.id AS exam_id, e.exam AS exam_name, e.display_order AS exam_order, s.name AS subject_name, s.code AS subject_code, s.result_category')
            ->from('exam_group_class_batch_exam_subjects es')
            ->join('exam_group_class_batch_exams e', 'e.id = es.exam_group_class_batch_exams_id')
            ->join('subjects s', 's.id = es.subject_id')
            ->where('e.session_id', (int) $session_id)
            ->where('e.exam_group_id', (int) $exam_group_id)
            ->where('e.is_deleted', 0)
            ->where('es.class_id', (int) $class_id)
            ->where('es.section_id', (int) $section_id);
        if ((int) $stream_id > 0) {
            $this->db->where_in('es.id', empty($eligible_ids) ? array(-1) : array_values(array_unique($eligible_ids)));
        }
        $configs = $this->db
            ->order_by('e.display_order', 'ASC')->order_by('es.subject_order', 'ASC')->order_by('es.id', 'ASC')
            ->get()->result_array();

        $students = $this->getScopeStudents($session_id, $class_id, $section_id, $exam_group_id, 0, $stream_id);
        $marks = array();
        if (!empty($configs) && !empty($students)) {
            $config_ids = array_map('intval', array_column($configs, 'exam_subject_id'));
            $student_session_ids = array_map('intval', array_column($students, 'student_session_id'));
            $marks = $this->db
                ->select('est.student_session_id, r.exam_group_class_batch_exam_subject_id AS exam_subject_id, r.attendence, r.get_marks, r.theory_marks, r.practical_marks, r.grade_value')
                ->from('exam_group_exam_results r')
                ->join('exam_group_class_batch_exam_students est', 'est.id = r.exam_group_class_batch_exam_student_id')
                ->where_in('r.exam_group_class_batch_exam_subject_id', $config_ids)
                ->where_in('est.student_session_id', $student_session_ids)
                ->get()->result_array();
        }
        $class = $this->db->where('id', (int) $class_id)->get('classes')->row_array();
        $exam_group = $this->db
            ->select('exam_type')
            ->where('id', (int) $exam_group_id)
            ->where('is_deleted', 0)
            ->get('exam_groups')->row_array();
        $exam_type = isset($exam_group['exam_type']) ? (string) $exam_group['exam_type'] : 'basic_system';
        $grade_ranges = $this->db
            ->select('exam_type, name, mark_from, mark_upto, point')
            ->where('exam_type', $exam_type)
            ->order_by('mark_upto', 'DESC')
            ->get('grades')->result_array();

        return array(
            'status' => true,
            'students' => $students,
            'configs' => $configs,
            'marks' => $marks,
            'components' => $components,
            'component_map' => $component_map,
            'weightages' => $weightages,
            'calculation_mode' => $calculation_mode,
            'exam_type' => $exam_type,
            'grade_ranges' => $grade_ranges,
            'class_name' => empty($class) ? '' : $class['class'],
            'cce_group_id' => (int) $group_class['group_id'],
            'stream_id' => (int) $stream_id,
        );
    }

    public function saveGeneratedResults($scope_ids, $calculated, $user_id)
    {
        if (empty($calculated['status']) || empty($calculated['student_results'])) {
            return false;
        }
        $base = array(
            'session_id' => (int) $scope_ids['session_id'],
            'exam_group_id' => (int) $scope_ids['exam_group_id'],
            'class_id' => (int) $scope_ids['class_id'],
            'section_id' => (int) $scope_ids['section_id'],
        );
        if ($this->db->field_exists('stream_id', 'exam_cce_student_results')) {
            $base['stream_id'] = isset($scope_ids['stream_id']) ? (int) $scope_ids['stream_id'] : 0;
        }
        $this->db->trans_begin();
        foreach (array('exam_cce_component_results', 'exam_cce_subject_results', 'exam_cce_student_results') as $table) {
            $this->db->where($base)->delete($table);
        }

        $now = date('Y-m-d H:i:s');
        $component_rows = array();
        foreach ($calculated['component_results'] as $row) {
            $component_rows[] = array_merge($base, $row, array('generated_at' => $now));
        }
        if (!empty($component_rows)) {
            $this->db->insert_batch('exam_cce_component_results', $component_rows);
        }
        $subject_rows = array();
        foreach ($calculated['subject_results'] as $row) {
            unset($row['subject_name']);
            $subject_rows[] = array_merge($base, $row, array('generated_at' => $now));
        }
        if (!empty($subject_rows)) {
            $this->db->insert_batch('exam_cce_subject_results', $subject_rows);
        }
        $student_rows = array();
        foreach ($calculated['student_results'] as $row) {
            $student_rows[] = array_merge($base, $row, array(
                'source_hash' => hash('sha256', json_encode($row)),
                'generated_by' => (int) $user_id,
                'generated_at' => $now,
            ));
        }
        if (!empty($student_rows)) {
            $this->db->insert_batch('exam_cce_student_results', $student_rows);
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return true;
    }

    public function getGeneratedReport($session_id, $exam_group_id, $class_id, $section_id, $student_session_id = 0, $stream_id = 0)
    {
        $this->db
            ->select("fr.*, ss.student_id, ss.roll_no, ss.total_lecture, ss.total_attendant_lecture, COALESCE(ss.StreamId, 0) AS student_stream_id, st.stream AS stream_name, s.admission_no, CONCAT_WS(' ', s.firstname, s.lastname) AS student_name, s.father_name, s.mother_name, s.dob, s.image, s.mobileno, s.adhar_no, s.samagra_id, s.apaar_id, s.pen_no, s.Medium AS medium, COALESCE(cat.category, s.cast, '-') AS category_name, c.class AS class_name, sec.section AS section_name, sess.session AS session_name", false)
            ->from('exam_cce_student_results fr')
            ->join('student_session ss', 'ss.id = fr.student_session_id')
            ->join('students s', 's.id = ss.student_id')
            ->join('streams st', 'st.id = ss.StreamId', 'left')
            ->join('categories cat', 'cat.id = s.category_id', 'left')
            ->join('classes c', 'c.id = fr.class_id')
            ->join('sections sec', 'sec.id = fr.section_id')
            ->join('sessions sess', 'sess.id = fr.session_id')
            ->where('fr.session_id', (int) $session_id)
            ->where('fr.exam_group_id', (int) $exam_group_id)
            ->where('fr.class_id', (int) $class_id)
            ->where('fr.section_id', (int) $section_id);
        if ((int) $stream_id > 0) {
            $this->db->where('ss.StreamId', (int) $stream_id);
        }
        if ((int) $student_session_id > 0) {
            $this->db->where('fr.student_session_id', (int) $student_session_id);
        }
        $students = $this->db->order_by('ss.roll_no', 'ASC')->order_by('s.firstname', 'ASC')->get()->result_array();
        $exam_group = $this->db->select('exam_type')->where('id', (int) $exam_group_id)->get('exam_groups')->row_array();
        $exam_type = isset($exam_group['exam_type']) ? (string) $exam_group['exam_type'] : 'basic_system';
        $grade_ranges = $this->db
            ->select('exam_type, name, mark_from, mark_upto, point')
            ->where('exam_type', $exam_type)
            ->get('grades')->result_array();
        if (!empty($grade_ranges)) {
            foreach ($students as &$student) {
                $live_grade = $this->findGradeName((float) $student['percentage'], $grade_ranges);
                if ($live_grade !== null) {
                    $student['grade_name'] = $live_grade;
                }
            }
            unset($student);
        }

        $subject_rows = array();
        $component_rows = array();
        $exam_rows = array();
        $grade_rows = array();
        if (!empty($students)) {
            $student_session_ids = array_map('intval', array_column($students, 'student_session_id'));
            $subject_order_sql = '(SELECT MIN(es2.subject_order) FROM exam_group_class_batch_exam_subjects es2 '
                . 'JOIN exam_group_class_batch_exams e2 ON e2.id = es2.exam_group_class_batch_exams_id '
                . 'WHERE es2.subject_id = sr.subject_id AND es2.class_id = sr.class_id AND es2.section_id = sr.section_id '
                . 'AND e2.session_id = ' . (int) $session_id . ' AND e2.exam_group_id = ' . (int) $exam_group_id . ')';
            $rows = $this->db
                ->select('sr.*, s.name AS subject_name, s.code AS subject_code, ' . $subject_order_sql . ' AS subject_order', false)
                ->from('exam_cce_subject_results sr')
                ->join('subjects s', 's.id = sr.subject_id')
                ->where('sr.session_id', (int) $session_id)->where('sr.exam_group_id', (int) $exam_group_id)
                ->where('sr.class_id', (int) $class_id)->where('sr.section_id', (int) $section_id)
                ->where_in('sr.student_session_id', $student_session_ids)
                ->order_by('subject_order', 'ASC')->order_by('s.name', 'ASC')->get()->result_array();
            foreach ($rows as $row) {
                $subject_rows[(int) $row['student_session_id']][] = $row;
            }

            $rows = $this->db
                ->select('cr.*, COALESCE(e.exam, cc.name) AS component_name, COALESCE(e.display_order, cc.display_order) AS display_order', false)
                ->from('exam_cce_component_results cr')
                ->join('exam_group_class_batch_exams e', 'e.id = cr.component_id AND e.session_id = cr.session_id AND e.exam_group_id = cr.exam_group_id', 'left')
                ->join('exam_cce_components cc', 'cc.id = cr.component_id', 'left')
                ->where('cr.session_id', (int) $session_id)->where('cr.exam_group_id', (int) $exam_group_id)
                ->where('cr.class_id', (int) $class_id)->where('cr.section_id', (int) $section_id)
                ->where_in('cr.student_session_id', $student_session_ids)
                ->order_by('display_order', 'ASC')->get()->result_array();
            foreach ($rows as $row) {
                $component_rows[(int) $row['student_session_id']][(int) $row['subject_id']][] = $row;
            }

            $rows = $this->db
                ->select('est.student_session_id, e.id AS exam_id, e.exam AS exam_name, e.display_order AS exam_order, e.id AS component_id, es.subject_id, r.attendence, r.theory_marks, r.practical_marks, r.get_marks, es.theory_max_marks, es.practical_max_marks, es.max_marks')
                ->from('exam_group_exam_results r')
                ->join('exam_group_class_batch_exam_students est', 'est.id = r.exam_group_class_batch_exam_student_id')
                ->join('exam_group_class_batch_exam_subjects es', 'es.id = r.exam_group_class_batch_exam_subject_id')
                ->join('exam_group_class_batch_exams e', 'e.id = es.exam_group_class_batch_exams_id')
                ->where('e.session_id', (int) $session_id)->where('e.exam_group_id', (int) $exam_group_id)
                ->where('es.class_id', (int) $class_id)->where('es.section_id', (int) $section_id)
                ->where_in('est.student_session_id', $student_session_ids)
                ->order_by('e.display_order', 'ASC')->get()->result_array();
            foreach ($rows as $row) {
                $exam_rows[(int) $row['student_session_id']][(int) $row['subject_id']][] = $row;
            }

            $rows = $this->db
                ->select('est.student_session_id, e.exam AS exam_name, s.name AS subject_name, r.grade_value, r.note')
                ->from('exam_group_exam_results r')
                ->join('exam_group_class_batch_exam_students est', 'est.id = r.exam_group_class_batch_exam_student_id')
                ->join('exam_group_class_batch_exam_subjects es', 'es.id = r.exam_group_class_batch_exam_subject_id')
                ->join('exam_group_class_batch_exams e', 'e.id = es.exam_group_class_batch_exams_id')
                ->join('subjects s', 's.id = es.subject_id')
                ->where('e.session_id', (int) $session_id)->where('e.exam_group_id', (int) $exam_group_id)
                ->where('es.class_id', (int) $class_id)->where('es.section_id', (int) $section_id)
                ->where_in('est.student_session_id', $student_session_ids)
                ->where('r.grade_value IS NOT NULL', null, false)
                ->order_by('e.display_order', 'ASC')->order_by('es.subject_order', 'ASC')->order_by('es.id', 'ASC')->get()->result_array();
            foreach ($rows as $row) {
                $grade_rows[(int) $row['student_session_id']][$row['subject_name']] = $row;
            }
            foreach ($grade_rows as $student_session_id => $rows) {
                $grade_rows[$student_session_id] = array_values($rows);
            }
        }

        return array('students' => $students, 'subjects' => $subject_rows, 'components' => $component_rows, 'exam_rows' => $exam_rows, 'grades' => $grade_rows);
    }

    private function findGradeName($percentage, $grade_ranges)
    {
        foreach ((array) $grade_ranges as $range) {
            if (!isset($range['mark_from'], $range['mark_upto'])
                || !is_numeric($range['mark_from']) || !is_numeric($range['mark_upto'])) {
                continue;
            }
            $lower = min((float) $range['mark_from'], (float) $range['mark_upto']);
            $upper = max((float) $range['mark_from'], (float) $range['mark_upto']);
            if ((float) $percentage >= $lower && (float) $percentage <= $upper) {
                $name = isset($range['name']) ? trim((string) $range['name']) : '';
                return $name === '' ? null : $name;
            }
        }
        return null;
    }

    public function getMarksheetReport($session_id, $exam_group_id, $class_id, $section_id, $student_session_id = 0, $stream_id = 0)
    {
        $session_id = (int) $session_id;
        $exam_group_id = (int) $exam_group_id;
        $class_id = (int) $class_id;
        $section_id = (int) $section_id;
        $student_session_id = (int) $student_session_id;
        $exam_group = $this->db->select('exam_type')->where('id', $exam_group_id)->get('exam_groups')->row_array();
        $exam_type = isset($exam_group['exam_type']) ? (string) $exam_group['exam_type'] : 'basic_system';
        $grade_ranges = $this->db
            ->select('exam_type, name, mark_from, mark_upto, point')
            ->where('exam_type', $exam_type)
            ->order_by('mark_upto', 'DESC')
            ->get('grades')->result_array();
        $meaningful_mark = "(LOWER(COALESCE(r.attendence, '')) IN ('absent','abs','a')"
            . " OR r.theory_marks IS NOT NULL OR r.practical_marks IS NOT NULL OR r.get_marks IS NOT NULL)";

        $this->db
            ->distinct()
            ->select('est.student_session_id')
            ->from('exam_group_exam_results r')
            ->join('exam_group_class_batch_exam_students est', 'est.id = r.exam_group_class_batch_exam_student_id')
            ->join('exam_group_class_batch_exam_subjects es', 'es.id = r.exam_group_class_batch_exam_subject_id')
            ->join('exam_group_class_batch_exams e', 'e.id = es.exam_group_class_batch_exams_id')
            ->join('subjects s', 's.id = es.subject_id')
            ->where('e.session_id', $session_id)
            ->where('e.exam_group_id', $exam_group_id)
            ->where('es.class_id', $class_id)
            ->where('es.section_id', $section_id)
            ->where('es.is_grade_only', 0)
            ->where('s.result_category !=', 'elective')
            ->where('COALESCE(r.is_active, 1) = 1', null, false)
            ->where($meaningful_mark, null, false);
        if ($student_session_id > 0) {
            $this->db->where('est.student_session_id', $student_session_id);
        }
        if ((int) $stream_id > 0 && $this->db->field_exists('stream_id', 'exam_group_class_batch_exam_students')) {
            $this->db->where('est.stream_id', (int) $stream_id);
        }
        $entered_rows = $this->db->get()->result_array();
        $student_session_ids = array_map('intval', array_column($entered_rows, 'student_session_id'));
        if (empty($student_session_ids)) {
            return array('students' => array(), 'subjects' => array(), 'components' => array(), 'exam_rows' => array(), 'grades' => array(), 'exam_type' => $exam_type, 'grade_ranges' => $grade_ranges);
        }

        $result_join = 'fr.student_session_id = ss.id'
            . ' AND fr.session_id = ' . $session_id
            . ' AND fr.exam_group_id = ' . $exam_group_id
            . ' AND fr.class_id = ' . $class_id
            . ' AND fr.section_id = ' . $section_id;
        $students = $this->db
            ->select("ss.id AS student_session_id, ss.student_id, ss.roll_no, ss.total_lecture, ss.total_attendant_lecture, COALESCE(ss.StreamId, 0) AS stream_id, st.stream AS stream_name,"
                . " s.admission_no, CONCAT_WS(' ', s.firstname, s.lastname) AS student_name, s.father_name, s.mother_name,"
                . " s.dob, s.image, s.mobileno, s.adhar_no, s.samagra_id, s.apaar_id, s.pen_no, s.Medium AS medium,"
                . " COALESCE(cat.category, s.cast, '-') AS category_name, c.class AS class_name, sec.section AS section_name, sess.session AS session_name,"
                . " fr.id AS generated_result_id, fr.core_obtained, fr.core_maximum, fr.percentage, fr.result_status,"
                . " fr.division_name, fr.grade_name, fr.supplementary_subjects, fr.promoted_to, fr.generated_at", false)
            ->from('student_session ss')
            ->join('students s', 's.id = ss.student_id')
            ->join('streams st', 'st.id = ss.StreamId', 'left')
            ->join('categories cat', 'cat.id = s.category_id', 'left')
            ->join('classes c', 'c.id = ss.class_id')
            ->join('sections sec', 'sec.id = ss.section_id')
            ->join('sessions sess', 'sess.id = ss.session_id')
            ->join('exam_cce_student_results fr', $result_join, 'left', false)
            ->where_in('ss.id', $student_session_ids)
            ->where('ss.session_id', $session_id)
            ->where('ss.class_id', $class_id)
            ->where('ss.section_id', $section_id);
        if ((int) $stream_id > 0) {
            $this->db->where('ss.StreamId', (int) $stream_id);
        }
        $students = $this->db
            ->order_by('ss.roll_no', 'ASC')
            ->order_by('s.firstname', 'ASC')
            ->get()->result_array();

        $subject_rows = array();
        $component_rows = array();
        $exam_rows = array();
        $grade_rows = array();
        $subject_result_join = 'sr.student_session_id = est.student_session_id'
            . ' AND sr.subject_id = es.subject_id'
            . ' AND sr.session_id = ' . $session_id
            . ' AND sr.exam_group_id = ' . $exam_group_id
            . ' AND sr.class_id = ' . $class_id
            . ' AND sr.section_id = ' . $section_id;
        $rows = $this->db
            ->select('est.student_session_id, es.subject_id, s.name AS subject_name, s.code AS subject_code, s.result_category, es.subject_order,'
                . ' sr.theory_obtained, sr.theory_maximum, sr.practical_obtained, sr.practical_maximum, sr.final_obtained, sr.final_maximum,'
                . ' sr.is_absent, sr.is_failed, sr.fail_reason')
            ->from('exam_group_exam_results r')
            ->join('exam_group_class_batch_exam_students est', 'est.id = r.exam_group_class_batch_exam_student_id')
            ->join('exam_group_class_batch_exam_subjects es', 'es.id = r.exam_group_class_batch_exam_subject_id')
            ->join('exam_group_class_batch_exams e', 'e.id = es.exam_group_class_batch_exams_id')
            ->join('subjects s', 's.id = es.subject_id')
            ->join('exam_cce_subject_results sr', $subject_result_join, 'left', false)
            ->where('e.session_id', $session_id)
            ->where('e.exam_group_id', $exam_group_id)
            ->where('es.class_id', $class_id)
            ->where('es.section_id', $section_id)
            ->where('es.is_grade_only', 0)
            ->where('s.result_category !=', 'elective')
            ->where('COALESCE(r.is_active, 1) = 1', null, false)
            ->where($meaningful_mark, null, false)
            ->where_in('est.student_session_id', $student_session_ids)
            ->order_by('es.subject_order', 'ASC')
            ->order_by('es.id', 'ASC')
            ->get()->result_array();
        foreach ($rows as $row) {
            $sid = (int) $row['student_session_id'];
            $subject_id = (int) $row['subject_id'];
            if (!isset($subject_rows[$sid][$subject_id])) {
                $subject_rows[$sid][$subject_id] = $row;
            }
        }
        foreach ($subject_rows as $sid => $rows) {
            $subject_rows[$sid] = array_values($rows);
        }

        $rows = $this->db
            ->select('est.student_session_id, e.id AS exam_id, e.exam AS exam_name, e.display_order AS exam_order, e.id AS component_id,'
                . ' es.subject_id, r.attendence, r.theory_marks, r.practical_marks, r.get_marks, r.grade_value, r.note,'
                . ' es.theory_max_marks, es.practical_max_marks, es.max_marks')
            ->from('exam_group_exam_results r')
            ->join('exam_group_class_batch_exam_students est', 'est.id = r.exam_group_class_batch_exam_student_id')
            ->join('exam_group_class_batch_exam_subjects es', 'es.id = r.exam_group_class_batch_exam_subject_id')
            ->join('exam_group_class_batch_exams e', 'e.id = es.exam_group_class_batch_exams_id')
            ->join('subjects s', 's.id = es.subject_id')
            ->where('e.session_id', $session_id)
            ->where('e.exam_group_id', $exam_group_id)
            ->where('es.class_id', $class_id)
            ->where('es.section_id', $section_id)
            ->where('es.is_grade_only', 0)
            ->where('s.result_category !=', 'elective')
            ->where('COALESCE(r.is_active, 1) = 1', null, false)
            ->where($meaningful_mark, null, false)
            ->where_in('est.student_session_id', $student_session_ids)
            ->order_by('e.display_order', 'ASC')
            ->order_by('es.subject_order', 'ASC')
            ->order_by('es.id', 'ASC')
            ->get()->result_array();
        foreach ($rows as $row) {
            $exam_rows[(int) $row['student_session_id']][(int) $row['subject_id']][] = $row;
        }

        $grade_config_rows = $this->db
            ->select('est.student_session_id, e.exam AS exam_name, s.name AS subject_name, r.grade_value, r.note')
            ->from('exam_group_exam_results r')
            ->join('exam_group_class_batch_exam_students est', 'est.id = r.exam_group_class_batch_exam_student_id')
            ->join('exam_group_class_batch_exam_subjects es', 'es.id = r.exam_group_class_batch_exam_subject_id')
            ->join('exam_group_class_batch_exams e', 'e.id = es.exam_group_class_batch_exams_id')
            ->join('subjects s', 's.id = es.subject_id')
            ->where('e.session_id', $session_id)
            ->where('e.exam_group_id', $exam_group_id)
            ->where('es.class_id', $class_id)
            ->where('es.section_id', $section_id)
            ->where('COALESCE(r.is_active, 1) = 1', null, false)
            ->where('r.grade_value IS NOT NULL', null, false)
            ->where_in('est.student_session_id', $student_session_ids)
            ->order_by('e.display_order', 'ASC')
            ->order_by('es.subject_order', 'ASC')
            ->order_by('es.id', 'ASC')
            ->get()->result_array();
        foreach ($grade_config_rows as $row) {
            $grade_rows[(int) $row['student_session_id']][$row['subject_name']] = $row;
        }
        foreach ($grade_rows as $sid => $rows) {
            $grade_rows[$sid] = array_values($rows);
        }

        if ($this->db->table_exists('exam_cce_component_results')) {
            $rows = $this->db
                ->select('cr.*, cc.name AS component_name, cc.display_order')
                ->from('exam_cce_component_results cr')
                ->join('exam_cce_components cc', 'cc.id = cr.component_id')
                ->where('cr.session_id', $session_id)
                ->where('cr.exam_group_id', $exam_group_id)
                ->where('cr.class_id', $class_id)
                ->where('cr.section_id', $section_id)
                ->where_in('cr.student_session_id', $student_session_ids)
                ->order_by('cc.display_order', 'ASC')->get()->result_array();
            foreach ($rows as $row) {
                $component_rows[(int) $row['student_session_id']][(int) $row['subject_id']][] = $row;
            }
        }
        return array('students' => $students, 'subjects' => $subject_rows, 'components' => $component_rows, 'exam_rows' => $exam_rows, 'grades' => $grade_rows, 'exam_type' => $exam_type, 'grade_ranges' => $grade_ranges);
    }

    public function getClassSummary($session_id, $exam_group_id, $class_id, $section_id, $stream_id = 0)
    {
        $this->db
            ->select('result_status, percentage')
            ->where('session_id', (int) $session_id)
            ->where('exam_group_id', (int) $exam_group_id)
            ->where('class_id', (int) $class_id)
            ->where('section_id', (int) $section_id);
        if ((int) $stream_id > 0 && $this->db->field_exists('stream_id', 'exam_cce_student_results')) {
            $this->db->where('stream_id', (int) $stream_id);
        }
        $rows = $this->db
            ->get('exam_cce_student_results')->result_array();
        $this->db
            ->from('student_session ss')
            ->join('students s', 's.id = ss.student_id')
            ->where('ss.session_id', (int) $session_id)
            ->where('ss.class_id', (int) $class_id)
            ->where('ss.section_id', (int) $section_id)->where('ss.is_active', 'yes');
        if ((int) $stream_id > 0) {
            $this->db->where('ss.StreamId', (int) $stream_id);
        }
        $total_enrolled = $this->db
            ->count_all_results();
        $summary = array(
            'total_enrolled' => $total_enrolled,
            'total_present' => count($rows), 'pass' => 0, 'supplementary' => 0, 'fail' => 0,
            '85_plus' => 0, '76_85' => 0, '66_75' => 0, '56_65' => 0,
            '51_55' => 0, '46_50' => 0, '33_45' => 0, 'below_33' => 0,
        );
        foreach ($rows as $row) {
            $status_key = strtolower($row['result_status']);
            if (isset($summary[$status_key])) {
                $summary[$status_key]++;
            }
            $p = (float) $row['percentage'];
            if ($p >= 85) $summary['85_plus']++;
            elseif ($p >= 76) $summary['76_85']++;
            elseif ($p >= 66) $summary['66_75']++;
            elseif ($p >= 56) $summary['56_65']++;
            elseif ($p >= 51) $summary['51_55']++;
            elseif ($p >= 46) $summary['46_50']++;
            elseif ($p >= 33) $summary['33_45']++;
            else $summary['below_33']++;
        }
        return $summary;
    }

    public function getSchoolHeader($session_id)
    {
        return $this->db->where('session_id', (int) $session_id)->get('exam_school_report_headers')->row_array();
    }

    public function saveSchoolHeader($session_id, $data)
    {
        $existing = $this->getSchoolHeader($session_id);
        if (empty($existing)) {
            $data['session_id'] = (int) $session_id;
            return $this->db->insert('exam_school_report_headers', $data);
        }
        return $this->db->where('id', (int) $existing['id'])->update('exam_school_report_headers', $data);
    }

    private function getScopeStudents($session_id, $class_id, $section_id, $exam_group_id = 0, $exam_id = 0, $stream_id = 0)
    {
        $roster_status = (int) $exam_id > 0 && $this->examroster_model->isReady()
            ? $this->examroster_model->getScopeStatus($exam_id, $class_id, $section_id) : 'draft';
        if (in_array($roster_status, array('marks_entry_open', 'locked', 'published'), true)) {
            $this->db
                ->select("ss.id AS student_session_id, ss.student_id, ss.roll_no, COALESCE(est.stream_id, ss.StreamId, 0) AS stream_id, st.stream AS stream_name, s.admission_no, CONCAT_WS(' ', s.firstname, s.lastname) AS student_name, s.father_name", false)
                ->from('exam_group_class_batch_exam_students est')
                ->join('student_session ss', 'ss.id = est.student_session_id')
                ->join('students s', 's.id = ss.student_id')
                ->join('streams st', 'st.id = COALESCE(NULLIF(est.stream_id, 0), ss.StreamId)', 'left', false)
                ->where('est.exam_group_class_batch_exam_id', (int) $exam_id)
                ->where('est.is_active', 1)
                ->where('ss.session_id', (int) $session_id)
                ->where('ss.class_id', (int) $class_id)
                ->where('ss.section_id', (int) $section_id);
            if ((int) $stream_id > 0) {
                $this->db->where('COALESCE(NULLIF(est.stream_id, 0), ss.StreamId) = ' . (int) $stream_id, null, false);
            }
            return $this->db
                ->order_by('ss.roll_no', 'ASC')->order_by('s.firstname', 'ASC')
                ->get()->result_array();
        }
        $this->db
            ->select("ss.id AS student_session_id, ss.student_id, ss.roll_no, COALESCE(ss.StreamId, 0) AS stream_id, st.stream AS stream_name, s.admission_no, CONCAT_WS(' ', s.firstname, s.lastname) AS student_name, s.father_name", false)
            ->from('student_session ss')
            ->join('students s', 's.id = ss.student_id')
            ->join('streams st', 'st.id = ss.StreamId', 'left')
            ->where('ss.session_id', (int) $session_id)
            ->where('ss.class_id', (int) $class_id)
            ->where('ss.section_id', (int) $section_id)
            ->where('ss.is_active', 'yes');
        if ((int) $stream_id > 0) {
            $this->db->where('ss.StreamId', (int) $stream_id);
        }
        if ((int) $exam_group_id > 0 && $this->db->table_exists('exam_roster_exclusions')) {
            $condition = 'erx.student_session_id = ss.id AND erx.session_id = ' . (int) $session_id
                . ' AND erx.exam_group_id = ' . (int) $exam_group_id
                . ' AND erx.class_id = ' . (int) $class_id . ' AND erx.section_id = ' . (int) $section_id . ' AND erx.is_active = 1';
            $this->db->join('exam_roster_exclusions erx', $condition, 'left', false)->where('erx.id IS NULL', null, false);
        }
        return $this->db->order_by('ss.roll_no', 'ASC')->order_by('s.firstname', 'ASC')->get()->result_array();
    }

    private function eligibleExamSubjectIds($exam_id, $class_id, $section_id, $stream_id)
    {
        if ((int) $stream_id <= 0 || !isset($this->examstream_model)) return array();
        return $this->examstream_model->getEligibleExamSubjectIds($exam_id, $class_id, $section_id, $stream_id);
    }
}
