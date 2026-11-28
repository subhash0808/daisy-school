<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Single calculation source for exam results, marksheets and marks registers.
 * This class is intentionally database-free so the same inputs always produce
 * the same result and the rules can be tested independently.
 */
class Exam_result_engine
{
    private $defaults = array(
        'periodic_weight'          => 10,
        'notebook_weight'          => 20,
        'annual_weight'            => 60,
        'enrichment_weight'        => 10,
        'pass_percentage'          => 33,
        'supplementary_max_subjects' => 2,
        'division_first_min'       => 60,
        'division_second_min'      => 45,
        'division_third_min'       => 33,
    );

    public function calculate($subjects, $results, $settings = array())
    {
        $settings   = array_merge($this->defaults, is_array($settings) ? $settings : array());
        $result_map = array();

        foreach ((array) $results as $result) {
            $row = $this->row($result);
            if (isset($row['exam_group_class_batch_exam_subject_id'])) {
                $result_map[(int) $row['exam_group_class_batch_exam_subject_id']] = $row;
            }
        }

        $summary = array(
            'component_type'      => $this->componentType($settings),
            'component_weight'    => $this->componentWeight($settings),
            'subjects'            => array(),
            'obtained_marks'      => 0.0,
            'maximum_marks'       => 0.0,
            'percentage'          => 0.0,
            'failed_subjects'     => 0,
            'pending_subjects'    => 0,
            'status'              => 'Pending',
            'division'            => null,
            'is_complete'         => true,
        );

        foreach ((array) $subjects as $subject) {
            $config     = $this->row($subject);
            $mapping_id = isset($config['id']) ? (int) $config['id'] : 0;
            $result     = isset($result_map[$mapping_id]) ? $result_map[$mapping_id] : null;
            $calculated = $this->calculateSubject($config, $result, $settings);

            $summary['subjects'][] = $calculated;

            if (!$calculated['counts_in_result']) {
                continue;
            }

            $summary['maximum_marks'] += $calculated['maximum_marks'];
            if ($calculated['is_entered'] && !$calculated['is_absent']) {
                $summary['obtained_marks'] += $calculated['obtained_marks'];
            }

            if (!$calculated['is_entered']) {
                $summary['pending_subjects']++;
                $summary['is_complete'] = false;
            } elseif (!$calculated['is_pass']) {
                $summary['failed_subjects']++;
            }
        }

        if ($summary['maximum_marks'] > 0) {
            $summary['percentage'] = round(($summary['obtained_marks'] * 100) / $summary['maximum_marks'], 2);
        }

        if ($summary['is_complete'] && $summary['maximum_marks'] > 0) {
            if ($summary['failed_subjects'] === 0) {
                $summary['status']   = 'Pass';
                $summary['division'] = $this->division($summary['percentage'], $settings);
            } elseif ($summary['failed_subjects'] <= (int) $settings['supplementary_max_subjects']) {
                $summary['status'] = 'Supplementary';
            } else {
                $summary['status'] = 'Fail';
            }
        }

        $summary['obtained_marks'] = round($summary['obtained_marks'], 2);
        $summary['maximum_marks']  = round($summary['maximum_marks'], 2);

        return $summary;
    }

    public function calculateSubject($config, $result, $settings = array())
    {
        $config   = $this->row($config);
        $result   = $result === null ? null : $this->row($result);
        $settings = array_merge($this->defaults, is_array($settings) ? $settings : array());

        $category = strtolower(isset($config['result_category']) ? $config['result_category'] : 'core');
        if (!in_array($category, array('core', 'additional', 'elective'), true)) {
            $category = 'core';
        }

        $grade_only = !empty($config['is_grade_only']);
        $attendance = $result === null ? null : strtolower(trim((string) $this->value($result, 'attendence', 'present')));
        $is_absent  = in_array($attendance, array('absent', 'abs', 'a'), true);
        $is_entered = $result !== null && ($is_absent || $grade_only || $this->hasNumericMarks($result));

        $theory_max    = $this->number($config, 'theory_max_marks');
        $practical_max = $this->number($config, 'practical_max_marks');
        $legacy_max    = $this->number($config, 'max_marks');
        $component_mode = ($theory_max > 0 || $practical_max > 0);

        if (!$component_mode) {
            $subject_type = strtolower((string) $this->value($config, 'subject_type', $this->value($config, 'type', 'theory')));
            if ($subject_type === 'practical') {
                $practical_max = $legacy_max;
            } else {
                $theory_max = $legacy_max;
            }
        }

        $theory_marks    = $this->nullableNumber($result, 'theory_marks');
        $practical_marks = $this->nullableNumber($result, 'practical_marks');
        $legacy_marks    = $this->nullableNumber($result, 'get_marks');

        if (!$component_mode && $legacy_marks !== null) {
            if ($practical_max > 0 && $theory_max <= 0) {
                $practical_marks = $legacy_marks;
            } else {
                $theory_marks = $legacy_marks;
            }
        }

        $theory_min = $this->componentMinimum($config, 'theory_min_marks', $theory_max, $settings);
        $practical_min = $this->componentMinimum($config, 'practical_min_marks', $practical_max, $settings);
        if (!$component_mode && $legacy_max > 0 && $this->number($config, 'min_marks') > 0) {
            if ($practical_max > 0 && $theory_max <= 0) {
                $practical_min = $this->number($config, 'min_marks');
            } else {
                $theory_min = $this->number($config, 'min_marks');
            }
        }

        $obtained = ($theory_marks === null ? 0 : $theory_marks) + ($practical_marks === null ? 0 : $practical_marks);
        $maximum  = $theory_max + $practical_max;
        $is_pass  = $is_entered && !$is_absent;

        if ($is_pass && !$grade_only) {
            if ($theory_max > 0 && ($theory_marks === null || $theory_marks < $theory_min)) {
                $is_pass = false;
            }
            if ($practical_max > 0 && ($practical_marks === null || $practical_marks < $practical_min)) {
                $is_pass = false;
            }
        }

        return array(
            'mapping_id'          => isset($config['id']) ? (int) $config['id'] : 0,
            'subject_id'          => isset($config['subject_id']) ? (int) $config['subject_id'] : 0,
            'subject_name'        => (string) $this->value($config, 'subject_name', $this->value($config, 'name', '')),
            'subject_code'        => (string) $this->value($config, 'subject_code', $this->value($config, 'code', '')),
            'result_category'     => $category,
            'counts_in_result'    => $category === 'core' && !$grade_only,
            'is_grade_only'       => $grade_only,
            'grade_value'         => $result === null ? null : $this->value($result, 'grade_value', null),
            'attendance'          => $attendance,
            'is_absent'           => $is_absent,
            'is_entered'          => $is_entered,
            'theory_marks'        => $theory_marks,
            'theory_max_marks'    => $theory_max,
            'theory_min_marks'    => $theory_min,
            'practical_marks'     => $practical_marks,
            'practical_max_marks' => $practical_max,
            'practical_min_marks' => $practical_min,
            'obtained_marks'      => round($obtained, 2),
            'maximum_marks'       => round($maximum, 2),
            'is_pass'             => $is_pass,
        );
    }

    public function aggregate($summaries, $settings = array())
    {
        if ($this->hasWeightedComponents($summaries, $settings)) {
            return $this->aggregateWeighted($summaries, $settings);
        }

        $grouped = array();
        foreach ((array) $summaries as $summary) {
            foreach ((array) $this->value($summary, 'subjects', array()) as $subject) {
                $subject_id = (int) $this->value($subject, 'subject_id', 0);
                if (!isset($grouped[$subject_id])) {
                    $grouped[$subject_id] = array(
                        'config' => array(
                            'id' => $subject_id,
                            'subject_id' => $subject_id,
                            'subject_name' => $this->value($subject, 'subject_name', ''),
                            'subject_code' => $this->value($subject, 'subject_code', ''),
                            'result_category' => $this->value($subject, 'result_category', 'core'),
                            'is_grade_only' => $this->value($subject, 'is_grade_only', 0),
                            'theory_max_marks' => 0,
                            'practical_max_marks' => 0,
                        ),
                        'theory_marks' => 0,
                        'practical_marks' => 0,
                        'is_entered' => true,
                        'is_absent' => false,
                        'grade_value' => null,
                    );
                }

                $grouped[$subject_id]['config']['theory_max_marks'] += (float) $this->value($subject, 'theory_max_marks', 0);
                $grouped[$subject_id]['config']['practical_max_marks'] += (float) $this->value($subject, 'practical_max_marks', 0);
                $grouped[$subject_id]['theory_marks'] += (float) $this->value($subject, 'theory_marks', 0);
                $grouped[$subject_id]['practical_marks'] += (float) $this->value($subject, 'practical_marks', 0);
                $grouped[$subject_id]['is_entered'] = $grouped[$subject_id]['is_entered'] && !empty($subject['is_entered']);
                $grouped[$subject_id]['is_absent'] = $grouped[$subject_id]['is_absent'] || !empty($subject['is_absent']);
                if ($this->value($subject, 'grade_value', null) !== null) {
                    $grouped[$subject_id]['grade_value'] = $subject['grade_value'];
                }
            }
        }

        $subjects = array();
        $results  = array();
        foreach ($grouped as $subject_id => $row) {
            $subjects[] = $row['config'];
            if (!$row['is_entered']) {
                continue;
            }
            $results[] = array(
                'exam_group_class_batch_exam_subject_id' => $subject_id,
                'attendence' => $row['is_absent'] ? 'absent' : 'present',
                'theory_marks' => $row['theory_marks'],
                'practical_marks' => $row['practical_marks'],
                'get_marks' => $row['theory_marks'] + $row['practical_marks'],
                'grade_value' => $row['grade_value'],
            );
        }

        return $this->calculate($subjects, $results, $settings);
    }

    /**
     * Calculate completed students in a class scope from the existing Daisy exam tables.
     * The returned structure is persisted and consumed unchanged by Marksheet,
     * Patrak and Class Result Summary.
     */
    public function calculateScope($scope)
    {
        $students       = isset($scope['students']) ? (array) $scope['students'] : array();
        $configs        = isset($scope['configs']) ? (array) $scope['configs'] : array();
        $marks          = isset($scope['marks']) ? (array) $scope['marks'] : array();
        $component_map  = isset($scope['component_map']) ? (array) $scope['component_map'] : array();
        $weightages     = isset($scope['weightages']) ? (array) $scope['weightages'] : array();
        $calculation_mode = isset($scope['calculation_mode']) && $scope['calculation_mode'] === 'marks'
            ? 'marks' : 'percentage';
        $exam_type      = isset($scope['exam_type']) ? (string) $scope['exam_type'] : 'basic_system';
        $grade_ranges   = isset($scope['grade_ranges']) ? (array) $scope['grade_ranges'] : array();
        $class_name     = isset($scope['class_name']) ? (string) $scope['class_name'] : '';
        $errors         = array();

        if (empty($students)) {
            return array('status' => false, 'errors' => array('No active students were found for the selected session, class and section.'));
        }
        if (empty($configs)) {
            return array('status' => false, 'errors' => array('No exam marks configuration was found for the selected scope.'));
        }

        $weight_total = 0.0;
        foreach ($weightages as $component_id => $weight) {
            if ((float) $weight > 0) {
                $weight_total += (float) $weight;
            }
        }
        if ($calculation_mode === 'percentage' && abs($weight_total - 100.0) > 0.001) {
            $errors[] = 'CCE weightage must total exactly 100. Current total is ' . number_format($weight_total, 2) . '.';
        } elseif ($calculation_mode === 'marks' && $weight_total <= 0) {
            $errors[] = 'Actual marks contribution must be greater than zero.';
        }

        $config_by_subject = array();
        $numeric_exams = array();
        foreach ($configs as $config_value) {
            $config = $this->row($config_value);
            if (!empty($config['is_grade_only'])) {
                continue;
            }
            $exam_id = (int) $this->value($config, 'exam_id', 0);
            $subject_id = (int) $this->value($config, 'subject_id', 0);
            $numeric_exams[$exam_id] = (string) $this->value($config, 'exam_name', 'Exam #' . $exam_id);
            if (!isset($component_map[$exam_id]) || (int) $component_map[$exam_id] <= 0) {
                continue;
            }
            $component_id = (int) $component_map[$exam_id];
            $theory_max = $this->number($config, 'theory_max_marks');
            $practical_max = $this->number($config, 'practical_max_marks');
            if ($theory_max == 0 && $practical_max == 0) {
                $theory_max = $this->number($config, 'max_marks');
            }
            if ($theory_max < 0 || $practical_max < 0 || ($theory_max + $practical_max) <= 0) {
                $errors[] = (string) $this->value($config, 'subject_name', 'Subject #' . $subject_id)
                    . ' has invalid maximum marks for ' . $numeric_exams[$exam_id] . '.';
            }
            if (!isset($weightages[$component_id]) || (float) $weightages[$component_id] <= 0) {
                $errors[] = $numeric_exams[$exam_id] . ' has no positive CCE weightage.';
            }
            $config['theory_max_marks'] = $theory_max;
            $config['practical_max_marks'] = $practical_max;
            $config['component_id'] = $component_id;
            $config_by_subject[$subject_id][] = $config;
        }

        foreach ($numeric_exams as $exam_id => $exam_name) {
            if (!isset($component_map[$exam_id]) || (int) $component_map[$exam_id] <= 0) {
                $errors[] = $exam_name . ' is not mapped to a CCE component.';
            }
        }
        $has_core_subject = false;
        foreach ($config_by_subject as $subject_configs) {
            $first = reset($subject_configs);
            $category = strtolower((string) $this->value($first, 'result_category', 'core'));
            if ($category !== 'core') {
                continue;
            }
            $has_core_subject = true;
            $subject_component_ids = array_values(array_unique(array_map(function ($row) {
                return (int) $row['component_id'];
            }, $subject_configs)));
            $subject_weight_total = 0.0;
            foreach ($subject_component_ids as $component_id) {
                $subject_weight_total += isset($weightages[$component_id]) ? (float) $weightages[$component_id] : 0.0;
            }
            if (abs($subject_weight_total - $weight_total) > 0.001) {
                $errors[] = (string) $this->value($first, 'subject_name', 'Core subject')
                    . ' covers only ' . number_format($subject_weight_total, 2) . ' of '
                    . number_format($weight_total, 2) . ' configured result marks. Configure it in every required exam.';
            }
        }
        if (!$has_core_subject) {
            $errors[] = 'At least one numeric Core subject is required to generate the class result.';
        }
        if (!empty($errors)) {
            return array('status' => false, 'errors' => array_values(array_unique($errors)));
        }

        $marks_index = array();
        foreach ($marks as $mark_value) {
            $mark = $this->row($mark_value);
            $marks_index[(int) $mark['student_session_id'] . ':' . (int) $mark['exam_subject_id']] = $mark;
        }

        $component_results = array();
        $subject_results = array();
        $student_results = array();
        $skipped_students = array();

        foreach ($students as $student_value) {
            $student = $this->row($student_value);
            $student_session_id = (int) $student['student_session_id'];
            $student_name = trim((string) $this->value($student, 'student_name', 'Student #' . $student_session_id));
            $student_subjects = array();
            $student_components = array();
            $incomplete = array();
            $has_marks = false;

            foreach ($config_by_subject as $subject_id => $subject_configs) {
                $first = reset($subject_configs);
                $subject_name = (string) $this->value($first, 'subject_name', 'Subject #' . $subject_id);
                $category = strtolower((string) $this->value($first, 'result_category', 'core'));
                if (!in_array($category, array('core', 'additional', 'elective'), true)) {
                    $category = 'core';
                }

                $by_component = array();
                foreach ($subject_configs as $config) {
                    $by_component[(int) $config['component_id']][] = $config;
                }

                $theory_obtained = 0.0;
                $theory_maximum = 0.0;
                $practical_obtained = 0.0;
                $practical_maximum = 0.0;
                $subject_absent = false;

                foreach ($by_component as $component_id => $component_configs) {
                    $raw_theory_obtained = 0.0;
                    $raw_theory_maximum = 0.0;
                    $raw_practical_obtained = 0.0;
                    $raw_practical_maximum = 0.0;
                    $component_absent = false;
                    $component_complete = true;

                    foreach ($component_configs as $config) {
                        $mark_key = $student_session_id . ':' . (int) $config['exam_subject_id'];
                        $mark = isset($marks_index[$mark_key]) ? $marks_index[$mark_key] : null;
                        $attendance = $mark === null ? '' : strtolower(trim((string) $this->value($mark, 'attendence', '')));
                        $is_absent = in_array($attendance, array('absent', 'abs', 'a'), true);
                        $theory_max = $this->number($config, 'theory_max_marks');
                        $practical_max = $this->number($config, 'practical_max_marks');
                        $theory_mark = $mark === null ? null : $this->nullableNumber($mark, 'theory_marks');
                        if ($theory_mark === null && $mark !== null) {
                            $theory_mark = $this->nullableNumber($mark, 'get_marks');
                        }
                        $practical_mark = $mark === null ? null : $this->nullableNumber($mark, 'practical_marks');
                        $has_marks = $has_marks || $is_absent || $theory_mark !== null || $practical_mark !== null;
                        $entry_name = $subject_name . ' - ' . (string) $this->value($config, 'exam_name', 'Exam');

                        if (!$is_absent && ($mark === null || ($theory_max > 0 && $theory_mark === null) || ($practical_max > 0 && $practical_mark === null))) {
                            if ($category === 'core') {
                                $incomplete[] = $entry_name . ' is incomplete.';
                            }
                            $component_complete = false;
                            continue;
                        }
                        if ($theory_mark !== null && ($theory_mark < 0 || $theory_mark > $theory_max)) {
                            if ($category === 'core') {
                                $incomplete[] = $entry_name . ' theory marks must be between 0 and ' . $theory_max . '.';
                            }
                            $component_complete = false;
                            continue;
                        }
                        if ($practical_mark !== null && ($practical_mark < 0 || $practical_mark > $practical_max)) {
                            if ($category === 'core') {
                                $incomplete[] = $entry_name . ' practical marks must be between 0 and ' . $practical_max . '.';
                            }
                            $component_complete = false;
                            continue;
                        }

                        $component_absent = $component_absent || $is_absent;
                        $subject_absent = $subject_absent || $is_absent;
                        $raw_theory_maximum += $theory_max;
                        if (!$is_absent && $theory_mark !== null) {
                            $raw_theory_obtained += $theory_mark;
                        }
                        $raw_practical_maximum += $practical_max;
                        if (!$is_absent && $practical_mark !== null) {
                            $raw_practical_obtained += $practical_mark;
                        }
                    }

                    if (!$component_complete) {
                        continue;
                    }
                    $weight = isset($weightages[$component_id]) ? (float) $weightages[$component_id] : 0.0;
                    $raw_maximum = $raw_theory_maximum + $raw_practical_maximum;
                    $raw_obtained = $raw_theory_obtained + $raw_practical_obtained;

                    $theory_weight = $weight * ($raw_theory_maximum / $raw_maximum);
                    $practical_weight = $weight * ($raw_practical_maximum / $raw_maximum);
                    $weighted_theory = $raw_theory_maximum > 0
                        ? ($raw_theory_obtained / $raw_theory_maximum) * $theory_weight
                        : 0.0;
                    $weighted_practical = $raw_practical_maximum > 0
                        ? ($raw_practical_obtained / $raw_practical_maximum) * $practical_weight
                        : 0.0;
                    $weighted_obtained = ($raw_obtained / $raw_maximum) * $weight;
                    $theory_obtained += $weighted_theory;
                    $theory_maximum += $theory_weight;
                    $practical_obtained += $weighted_practical;
                    $practical_maximum += $practical_weight;
                    $student_components[] = array(
                        'student_session_id' => $student_session_id,
                        'subject_id' => (int) $subject_id,
                        'component_id' => (int) $component_id,
                        'raw_obtained' => round($raw_obtained, 4),
                        'raw_maximum' => round($raw_maximum, 4),
                        'weighted_obtained' => round($weighted_obtained, 4),
                        'weighted_maximum' => round($weight, 4),
                        'is_absent' => $component_absent ? 1 : 0,
                    );
                }

                $theory_threshold = (float) ceil($theory_maximum * 0.33);
                $practical_threshold = $practical_maximum > 0 ? (float) ceil($practical_maximum * 0.33) : 0.0;
                $fail_reasons = array();
                if ($subject_absent) {
                    $fail_reasons[] = 'ABS';
                }
                if ($theory_maximum > 0 && $theory_obtained < $theory_threshold) {
                    $fail_reasons[] = 'Theory';
                }
                if ($practical_maximum > 0 && $practical_obtained < $practical_threshold) {
                    $fail_reasons[] = 'Practical';
                }
                $final_obtained = $theory_obtained + $practical_obtained;
                $final_maximum = $theory_maximum + $practical_maximum;
                $student_subjects[] = array(
                    'subject_id' => (int) $subject_id,
                    'subject_name' => $subject_name,
                    'result_category' => $category,
                    'theory_obtained' => round($theory_obtained, 4),
                    'theory_maximum' => round($theory_maximum, 4),
                    'practical_obtained' => round($practical_obtained, 4),
                    'practical_maximum' => round($practical_maximum, 4),
                    'final_obtained' => round($final_obtained, 4),
                    'final_maximum' => round($final_maximum, 4),
                    'is_absent' => $subject_absent ? 1 : 0,
                    'is_failed' => empty($fail_reasons) ? 0 : 1,
                    'fail_reason' => empty($fail_reasons) ? null : implode(', ', $fail_reasons),
                );
            }

            // Keep all three result tables free of partially calculated students.
            if (!empty($incomplete)) {
                $skipped_students[] = array(
                    'student_session_id' => $student_session_id,
                    'student_name' => $student_name,
                    'reasons' => $has_marks ? array_values(array_unique($incomplete)) : array('No marks entered.'),
                );
                continue;
            }

            $core_subjects = array_values(array_filter($student_subjects, function ($row) {
                return $row['result_category'] === 'core';
            }));
            $failed = array_values(array_filter($core_subjects, function ($row) {
                return !empty($row['is_failed']);
            }));
            $core_obtained = array_sum(array_column($core_subjects, 'final_obtained'));
            $core_maximum = array_sum(array_column($core_subjects, 'final_maximum'));
            $percentage = $core_maximum > 0 ? ($core_obtained * 100) / $core_maximum : 0.0;
            $failed_count = count($failed);
            $status = $failed_count === 0 ? 'Pass' : ($failed_count <= 2 ? 'Supplementary' : 'Fail');
            $division = null;
            $grade = null;
            $promoted_to = null;
            if ($status === 'Pass') {
                $division = $percentage >= 60 ? 'First' : ($percentage >= 45 ? 'Second' : ($percentage >= 33 ? 'Third' : null));
                $configured_grade = $this->gradeFromRanges($percentage, $exam_type, $grade_ranges);
                $grade = $configured_grade !== null
                    ? $configured_grade
                    : ($percentage >= 75 ? 'A' : ($percentage >= 60 ? 'B' : ($percentage >= 45 ? 'C' : ($percentage >= 33 ? 'D' : 'E'))));
                if ($percentage < 33) {
                    $status = 'Fail';
                    $division = null;
                    $grade = null;
                } else {
                    $promoted_to = $this->promotedClass($class_name);
                }
            }
            $failed_names = array_map(function ($row) { return $row['subject_name']; }, $failed);

            foreach ($student_components as $component_result) {
                $component_results[] = $component_result;
            }
            foreach ($student_subjects as $subject_result) {
                $subject_result['student_session_id'] = $student_session_id;
                $subject_results[] = $subject_result;
            }
            $student_results[] = array(
                'student_session_id' => $student_session_id,
                'core_obtained' => round($core_obtained, 4),
                'core_maximum' => round($core_maximum, 4),
                'percentage' => round($percentage, 4),
                'result_status' => $status,
                'division_name' => $division,
                'grade_name' => $grade,
                'supplementary_subjects' => $status === 'Supplementary' ? implode(', ', $failed_names) : null,
                'promoted_to' => $status === 'Pass' ? $promoted_to : null,
            );
        }

        if (empty($student_results)) {
            return array(
                'status' => false,
                'errors' => array('No students have complete, valid marks for the configured exams. Previous generated results have not been changed.'),
                'skipped_students' => $skipped_students,
            );
        }

        return array(
            'status' => true,
            'errors' => array(),
            'skipped_students' => $skipped_students,
            'component_results' => $component_results,
            'subject_results' => $subject_results,
            'student_results' => $student_results,
        );
    }

    private function promotedClass($class_name)
    {
        $key = strtoupper(trim((string) $class_name));
        $map = array(
            'NURSERY' => 'LKG', 'LKG' => 'UKG', 'UKG' => 'I',
            'I' => 'II', 'II' => 'III', 'III' => 'IV', 'IV' => 'V',
            'V' => 'VI', 'VI' => 'VII', 'VII' => 'VIII', 'VIII' => 'IX',
            'IX' => 'X', 'X' => 'XI', 'XI' => 'XII', 'XII' => '-',
            '1' => '2', '2' => '3', '3' => '4', '4' => '5', '5' => '6',
            '6' => '7', '7' => '8', '8' => '9', '9' => '10', '10' => '11',
            '11' => '12', '12' => '-',
        );
        return isset($map[$key]) ? $map[$key] : '-';
    }

    private function gradeFromRanges($percentage, $exam_type, $grade_ranges)
    {
        foreach ((array) $grade_ranges as $range_value) {
            $range = $this->row($range_value);
            if (isset($range['exam_type']) && (string) $range['exam_type'] !== (string) $exam_type) {
                continue;
            }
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

    private function aggregateWeighted($summaries, $settings)
    {
        $settings = array_merge($this->defaults, is_array($settings) ? $settings : array());
        $components = array();

        foreach ((array) $summaries as $summary) {
            $component = $this->componentType($summary);
            $weight = $this->componentWeight(array_merge($settings, array(
                'component_type' => $component,
                'component_weight' => $this->value($summary, 'component_weight', 0),
            )));

            foreach ((array) $this->value($summary, 'subjects', array()) as $subject) {
                $subject_id = (int) $this->value($subject, 'subject_id', 0);
                if (!isset($components[$component][$subject_id])) {
                    $components[$component][$subject_id] = array(
                        'subject' => $subject,
                        'weight' => $weight,
                        'theory_marks' => 0.0,
                        'theory_max' => 0.0,
                        'practical_marks' => 0.0,
                        'practical_max' => 0.0,
                        'is_entered' => true,
                        'is_absent' => false,
                    );
                }

                $row =& $components[$component][$subject_id];
                $row['weight'] = $weight;
                $row['theory_marks'] += (float) $this->value($subject, 'theory_marks', 0);
                $row['theory_max'] += (float) $this->value($subject, 'theory_max_marks', 0);
                $row['practical_marks'] += (float) $this->value($subject, 'practical_marks', 0);
                $row['practical_max'] += (float) $this->value($subject, 'practical_max_marks', 0);
                $row['is_entered'] = $row['is_entered'] && !empty($subject['is_entered']);
                $row['is_absent'] = $row['is_absent'] || !empty($subject['is_absent']);
                unset($row);
            }
        }

        $weighted = array();
        foreach ($components as $component_rows) {
            foreach ($component_rows as $subject_id => $row) {
                if (!isset($weighted[$subject_id])) {
                    $weighted[$subject_id] = array(
                        'subject' => $row['subject'],
                        'theory_marks' => 0.0,
                        'theory_max' => 0.0,
                        'practical_marks' => 0.0,
                        'practical_max' => 0.0,
                        'is_entered' => true,
                        'is_absent' => false,
                    );
                }

                $total_component_max = $row['theory_max'] + $row['practical_max'];
                $theory_weight = $total_component_max > 0 ? $row['weight'] * ($row['theory_max'] / $total_component_max) : 0;
                $practical_weight = $total_component_max > 0 ? $row['weight'] * ($row['practical_max'] / $total_component_max) : 0;

                if ($row['theory_max'] > 0) {
                    $weighted[$subject_id]['theory_marks'] += ($row['theory_marks'] / $row['theory_max']) * $theory_weight;
                    $weighted[$subject_id]['theory_max'] += $theory_weight;
                }
                if ($row['practical_max'] > 0) {
                    $weighted[$subject_id]['practical_marks'] += ($row['practical_marks'] / $row['practical_max']) * $practical_weight;
                    $weighted[$subject_id]['practical_max'] += $practical_weight;
                }
                $weighted[$subject_id]['is_entered'] = $weighted[$subject_id]['is_entered'] && $row['is_entered'];
                $weighted[$subject_id]['is_absent'] = $weighted[$subject_id]['is_absent'] || $row['is_absent'];
            }
        }

        $subjects = array();
        $results = array();
        foreach ($weighted as $subject_id => $row) {
            $subject = $row['subject'];
            $subjects[] = array(
                'id' => $subject_id,
                'subject_id' => $subject_id,
                'subject_name' => $this->value($subject, 'subject_name', ''),
                'subject_code' => $this->value($subject, 'subject_code', ''),
                'result_category' => $this->value($subject, 'result_category', 'core'),
                'is_grade_only' => $this->value($subject, 'is_grade_only', 0),
                'theory_max_marks' => $row['theory_max'],
                'practical_max_marks' => $row['practical_max'],
            );

            if (!$row['is_entered']) {
                continue;
            }
            $results[] = array(
                'exam_group_class_batch_exam_subject_id' => $subject_id,
                'attendence' => $row['is_absent'] ? 'absent' : 'present',
                'theory_marks' => $row['theory_marks'],
                'practical_marks' => $row['practical_marks'],
                'get_marks' => $row['theory_marks'] + $row['practical_marks'],
                'grade_value' => $this->value($subject, 'grade_value', null),
            );
        }

        return $this->calculate($subjects, $results, $settings);
    }

    private function hasWeightedComponents($summaries, $settings)
    {
        foreach ((array) $summaries as $summary) {
            $component = $this->componentType($summary);
            if ($component !== 'other' && $this->componentWeight(array_merge((array) $settings, (array) $summary)) > 0) {
                return true;
            }
        }
        return false;
    }

    private function componentType($settings)
    {
        $type = strtolower((string) $this->value((array) $settings, 'component_type', 'other'));
        return in_array($type, array('periodic', 'notebook', 'annual', 'enrichment'), true) ? $type : 'other';
    }

    private function componentWeight($settings)
    {
        $settings = array_merge($this->defaults, is_array($settings) ? $settings : array());
        $configured = $this->number($settings, 'component_weight');
        if ($configured > 0) {
            return $configured;
        }
        $type = $this->componentType($settings);
        $field = $type . '_weight';
        return isset($settings[$field]) && is_numeric($settings[$field]) ? (float) $settings[$field] : 0.0;
    }

    private function division($percentage, $settings)
    {
        if ($percentage >= (float) $settings['division_first_min']) {
            return 'First';
        }
        if ($percentage >= (float) $settings['division_second_min']) {
            return 'Second';
        }
        if ($percentage >= (float) $settings['division_third_min']) {
            return 'Third';
        }
        return null;
    }

    private function componentMinimum($config, $field, $maximum, $settings)
    {
        if ($maximum <= 0) {
            return 0.0;
        }
        $configured = $this->number($config, $field);
        return $configured > 0 ? $configured : (float) ceil(($maximum * (float) $settings['pass_percentage']) / 100);
    }

    private function hasNumericMarks($result)
    {
        foreach (array('theory_marks', 'practical_marks', 'get_marks') as $field) {
            if ($this->nullableNumber($result, $field) !== null) {
                return true;
            }
        }
        return false;
    }

    private function row($value)
    {
        return is_object($value) ? get_object_vars($value) : (array) $value;
    }

    private function value($row, $key, $default = null)
    {
        return is_array($row) && array_key_exists($key, $row) ? $row[$key] : $default;
    }

    private function number($row, $key)
    {
        $value = $this->value($row, $key, 0);
        return is_numeric($value) ? (float) $value : 0.0;
    }

    private function nullableNumber($row, $key)
    {
        if (!is_array($row) || !array_key_exists($key, $row) || $row[$key] === '' || $row[$key] === null) {
            return null;
        }
        return is_numeric($row[$key]) ? (float) $row[$key] : null;
    }
}
