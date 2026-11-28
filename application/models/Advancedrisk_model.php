<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Advancedrisk_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->load->model('studentfeemaster_model');
    }

    public function getDashboard($filters = array())
    {
        $students = $this->getBaseStudents($filters);
        if (empty($students)) {
            return array(
                'summary'       => $this->emptySummary(),
                'students'      => array(),
                'class_summary' => array(),
            );
        }

        $student_session_ids = array_keys($students);
        $this->attachAttendance($students, $student_session_ids, 60);
        $this->attachHomework($students, $student_session_ids, 45);
        $this->attachExam($students, $student_session_ids);
        $this->attachFee($students, $filters);

        foreach ($students as $student_session_id => $student) {
            $students[$student_session_id] = $this->buildRisk($student);
        }

        $summary       = $this->buildSummary($students);
        $class_summary = $this->buildClassSummary($students);
        $students      = $this->filterByRisk($students, isset($filters['risk']) ? $filters['risk'] : 'all');
        usort($students, array($this, 'sortRiskStudents'));

        return array(
            'summary'       => $summary,
            'students'      => $students,
            'class_summary' => $class_summary,
        );
    }

    private function getBaseStudents($filters)
    {
        $this->db->select('student_session.id as student_session_id, student_session.student_id, student_session.class_id, student_session.section_id, classes.class, sections.section, students.admission_no, students.roll_no, students.firstname, students.lastname, students.guardian_name, students.guardian_phone, students.father_name, students.father_phone, students.mobileno');
        $this->db->from('student_session');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->join('classes', 'classes.id = student_session.class_id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');

        if (!empty($filters['class_id'])) {
            $this->db->where('student_session.class_id', $filters['class_id']);
        }
        if (!empty($filters['section_id'])) {
            $this->db->where('student_session.section_id', $filters['section_id']);
        }
        if (!empty($filters['search_text'])) {
            $this->db->group_start();
            $this->db->like('students.firstname', $filters['search_text']);
            $this->db->or_like('students.lastname', $filters['search_text']);
            $this->db->or_like('students.admission_no', $filters['search_text']);
            $this->db->or_like('students.guardian_phone', $filters['search_text']);
            $this->db->or_like('students.father_phone', $filters['search_text']);
            $this->db->group_end();
        }

        $this->db->order_by('classes.class', 'asc');
        $this->db->order_by('sections.section', 'asc');
        $this->db->order_by('students.admission_no', 'asc');
        $rows = $this->db->get()->result_array();

        $students = array();
        foreach ($rows as $row) {
            $row['attendance_days']       = 0;
            $row['attendance_present']    = 0;
            $row['attendance_absent']     = 0;
            $row['attendance_late']       = 0;
            $row['attendance_half_day']   = 0;
            $row['attendance_percentage'] = null;
            $row['last_absent_date']      = '';
            $row['homework_total']        = 0;
            $row['homework_complete']     = 0;
            $row['homework_pending']      = 0;
            $row['latest_homework_due']   = '';
            $row['exam_name']             = 'No published result';
            $row['exam_percentage']       = null;
            $row['exam_subjects']         = 0;
            $row['weak_subjects']         = array();
            $row['total_due']             = 0;
            $row['fee_due']               = 0;
            $row['transport_due']         = 0;
            $row['aging_label']           = 'Current';
            $row['risk_score']            = 0;
            $row['risk_level']            = 'Stable';
            $row['risk_class']            = 'success';
            $row['risk_reasons']          = array();
            $students[$row['student_session_id']] = $row;
        }

        return $students;
    }

    private function attachAttendance(&$students, $student_session_ids, $days)
    {
        $from_date = date('Y-m-d', strtotime('-' . (int) $days . ' days'));
        $this->db->select('student_session_id, date, attendence_type_id');
        $this->db->from('student_attendences');
        $this->db->where_in('student_session_id', $student_session_ids);
        $this->db->where('date >=', $from_date);
        $this->db->order_by('date', 'desc');
        $rows = $this->db->get()->result_array();

        foreach ($rows as $row) {
            $student_session_id = $row['student_session_id'];
            if (!isset($students[$student_session_id])) {
                continue;
            }

            $type_id = (int) $row['attendence_type_id'];
            if ($type_id == 5) {
                continue;
            }

            $students[$student_session_id]['attendance_days']++;
            if ($type_id == 1) {
                $students[$student_session_id]['attendance_present']++;
            } elseif ($type_id == 2 || $type_id == 3) {
                $students[$student_session_id]['attendance_late']++;
                $students[$student_session_id]['attendance_present']++;
            } elseif ($type_id == 4) {
                $students[$student_session_id]['attendance_absent']++;
                if (empty($students[$student_session_id]['last_absent_date'])) {
                    $students[$student_session_id]['last_absent_date'] = $row['date'];
                }
            } elseif ($type_id == 6) {
                $students[$student_session_id]['attendance_half_day']++;
                $students[$student_session_id]['attendance_present'] += 0.5;
            }
        }

        foreach ($students as $student_session_id => $student) {
            if ($student['attendance_days'] > 0) {
                $students[$student_session_id]['attendance_percentage'] = round(($student['attendance_present'] / $student['attendance_days']) * 100, 2);
            }
        }
    }

    private function attachHomework(&$students, $student_session_ids, $days)
    {
        $from_date = date('Y-m-d', strtotime('-' . (int) $days . ' days'));
        $this->db->select('student_session.id as student_session_id, homework.id as homework_id, homework.homework_date, homework.submit_date, IFNULL(homework_evaluation.status, "") as status');
        $this->db->from('student_session');
        $this->db->join('homework', 'homework.class_id = student_session.class_id and homework.section_id = student_session.section_id and homework.session_id = ' . (int) $this->current_session . ' and homework.homework_date >= ' . $this->db->escape($from_date));
        $this->db->join('homework_evaluation', 'homework_evaluation.homework_id = homework.id and homework_evaluation.student_session_id = student_session.id', 'left');
        $this->db->where_in('student_session.id', $student_session_ids);
        $this->db->order_by('homework.submit_date', 'desc');
        $rows = $this->db->get()->result_array();

        foreach ($rows as $row) {
            $student_session_id = $row['student_session_id'];
            if (!isset($students[$student_session_id])) {
                continue;
            }

            $students[$student_session_id]['homework_total']++;
            if (strtolower((string) $row['status']) == 'complete') {
                $students[$student_session_id]['homework_complete']++;
            } else {
                $students[$student_session_id]['homework_pending']++;
                if (empty($students[$student_session_id]['latest_homework_due']) && !empty($row['submit_date'])) {
                    $students[$student_session_id]['latest_homework_due'] = $row['submit_date'];
                }
            }
        }
    }

    private function attachExam(&$students, $student_session_ids)
    {
        $this->db->select('exam_group_class_batch_exam_students.student_session_id, exam_group_class_batch_exams.id as exam_id, exam_group_class_batch_exams.exam, exam_group_class_batch_exams.date_from, subjects.name as subject_name, exam_group_class_batch_exam_subjects.max_marks, exam_group_exam_results.get_marks');
        $this->db->from('exam_group_class_batch_exam_students');
        $this->db->join('exam_group_class_batch_exams', 'exam_group_class_batch_exams.id = exam_group_class_batch_exam_students.exam_group_class_batch_exam_id');
        $this->db->join('exam_group_class_batch_exam_subjects', 'exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id');
        $this->db->join('exam_group_exam_results', 'exam_group_exam_results.exam_group_class_batch_exam_student_id = exam_group_class_batch_exam_students.id and exam_group_exam_results.exam_group_class_batch_exam_subject_id = exam_group_class_batch_exam_subjects.id', 'left');
        $this->db->join('subjects', 'subjects.id = exam_group_class_batch_exam_subjects.subject_id', 'left');
        $this->db->where_in('exam_group_class_batch_exam_students.student_session_id', $student_session_ids);
        $this->db->where('exam_group_class_batch_exams.session_id', $this->current_session);
        $this->db->where('exam_group_class_batch_exams.is_publish', 1);
        $this->db->order_by('exam_group_class_batch_exam_students.student_session_id', 'asc');
        $this->db->order_by('exam_group_class_batch_exams.date_from', 'desc');
        $this->db->order_by('exam_group_class_batch_exams.id', 'desc');
        $this->db->order_by('CASE WHEN exam_group_class_batch_exam_subjects.subject_order > 0 THEN exam_group_class_batch_exam_subjects.subject_order ELSE 2147483647 END', '', false);
        $this->db->order_by('exam_group_class_batch_exam_subjects.id', 'asc');
        $rows = $this->db->get()->result_array();

        $exams = array();
        $exam_order = array();
        foreach ($rows as $row) {
            $student_session_id = $row['student_session_id'];
            $exam_id = $row['exam_id'];
            if (!isset($exams[$student_session_id])) {
                $exams[$student_session_id] = array();
                $exam_order[$student_session_id] = array();
            }
            if (!isset($exams[$student_session_id][$exam_id])) {
                $exams[$student_session_id][$exam_id] = array(
                    'exam'          => $row['exam'],
                    'date_from'     => $row['date_from'],
                    'max_marks'     => 0,
                    'get_marks'     => 0,
                    'subjects'      => 0,
                    'weak_subjects' => array(),
                );
                $exam_order[$student_session_id][] = $exam_id;
            }

            if ($row['get_marks'] !== null && $row['get_marks'] !== '') {
                $max_marks = (float) $row['max_marks'];
                $get_marks = (float) $row['get_marks'];
                $exams[$student_session_id][$exam_id]['max_marks'] += $max_marks;
                $exams[$student_session_id][$exam_id]['get_marks'] += $get_marks;
                $exams[$student_session_id][$exam_id]['subjects']++;
                if ($max_marks > 0 && (($get_marks / $max_marks) * 100) < 40) {
                    $exams[$student_session_id][$exam_id]['weak_subjects'][] = $row['subject_name'];
                }
            }
        }

        foreach ($exam_order as $student_session_id => $exam_ids) {
            foreach ($exam_ids as $exam_id) {
                $exam = $exams[$student_session_id][$exam_id];
                if ($exam['max_marks'] <= 0) {
                    continue;
                }

                $students[$student_session_id]['exam_name']       = $exam['exam'];
                $students[$student_session_id]['exam_percentage'] = round(($exam['get_marks'] / $exam['max_marks']) * 100, 2);
                $students[$student_session_id]['exam_subjects']   = $exam['subjects'];
                $students[$student_session_id]['weak_subjects']   = array_values(array_unique(array_filter($exam['weak_subjects'])));
                break;
            }
        }
    }

    private function attachFee(&$students, $filters)
    {
        $fee_filters = array(
            'class_id'    => isset($filters['class_id']) ? $filters['class_id'] : '',
            'section_id'  => isset($filters['section_id']) ? $filters['section_id'] : '',
            'search_text' => isset($filters['search_text']) ? $filters['search_text'] : '',
            'status'      => 'all',
        );
        $dashboard = $this->studentfeemaster_model->getSmartFeeTransportDue($fee_filters);
        if (empty($dashboard['students'])) {
            return;
        }

        foreach ($dashboard['students'] as $fee_student) {
            $student_session_id = $fee_student['student_session_id'];
            if (!isset($students[$student_session_id])) {
                continue;
            }

            $students[$student_session_id]['total_due']     = (float) $fee_student['total_due'];
            $students[$student_session_id]['fee_due']       = (float) $fee_student['fee_due'];
            $students[$student_session_id]['transport_due'] = (float) $fee_student['transport_due'];
            $students[$student_session_id]['aging_label']   = $fee_student['aging_label'];
        }
    }

    private function buildRisk($student)
    {
        $score = 0;
        $reasons = array();

        if ($student['attendance_days'] == 0) {
            $score += 1;
            $reasons[] = 'Attendance not recorded';
        } elseif ($student['attendance_percentage'] < 75) {
            $score += 3;
            $reasons[] = 'Attendance below 75%';
        } elseif ($student['attendance_percentage'] < 85) {
            $score += 1;
            $reasons[] = 'Attendance needs attention';
        }
        if ($student['attendance_absent'] >= 5) {
            $score += 1;
            $reasons[] = 'Frequent absence';
        }

        if ($student['exam_percentage'] === null) {
            $reasons[] = 'No published exam result';
        } elseif ($student['exam_percentage'] < 40) {
            $score += 3;
            $reasons[] = 'Exam performance critical';
        } elseif ($student['exam_percentage'] < 60) {
            $score += 1;
            $reasons[] = 'Exam performance can improve';
        }
        if (count($student['weak_subjects']) >= 2) {
            $score += 1;
            $reasons[] = 'Multiple weak subjects';
        }

        if ($student['homework_pending'] >= 3) {
            $score += 2;
            $reasons[] = 'Homework pending';
        } elseif ($student['homework_pending'] > 0) {
            $score += 1;
            $reasons[] = 'Some homework pending';
        }

        if ($student['total_due'] > 0) {
            $score += 1;
            $reasons[] = 'Fee due pending';
        }
        if (stripos($student['aging_label'], '31+') !== false) {
            $score += 1;
            $reasons[] = 'Long pending dues';
        }

        if ($score >= 5) {
            $student['risk_level'] = 'High Attention';
            $student['risk_class'] = 'danger';
        } elseif ($score >= 2) {
            $student['risk_level'] = 'Needs Follow-up';
            $student['risk_class'] = 'warning';
        } else {
            $student['risk_level'] = 'Stable';
            $student['risk_class'] = 'success';
        }

        $student['risk_score']   = $score;
        $student['risk_reasons'] = $reasons;

        return $student;
    }

    private function filterByRisk($students, $risk)
    {
        if (empty($risk) || $risk == 'all') {
            return array_values($students);
        }

        $filtered = array();
        foreach ($students as $student) {
            if ($risk == 'high' && $student['risk_level'] == 'High Attention') {
                $filtered[] = $student;
            } elseif ($risk == 'followup' && $student['risk_level'] == 'Needs Follow-up') {
                $filtered[] = $student;
            } elseif ($risk == 'stable' && $student['risk_level'] == 'Stable') {
                $filtered[] = $student;
            } elseif ($risk == 'low_attendance' && $student['attendance_percentage'] !== null && $student['attendance_percentage'] < 75) {
                $filtered[] = $student;
            } elseif ($risk == 'exam_weak' && ($student['exam_percentage'] !== null && $student['exam_percentage'] < 40 || count($student['weak_subjects']) > 0)) {
                $filtered[] = $student;
            } elseif ($risk == 'homework_pending' && $student['homework_pending'] > 0) {
                $filtered[] = $student;
            } elseif ($risk == 'fee_due' && $student['total_due'] > 0) {
                $filtered[] = $student;
            } elseif ($risk == 'missing_data' && ($student['attendance_days'] == 0 || $student['exam_percentage'] === null)) {
                $filtered[] = $student;
            }
        }

        return $filtered;
    }

    private function buildSummary($students)
    {
        $summary = $this->emptySummary();
        $attendance_sum = 0;
        $attendance_count = 0;
        $exam_sum = 0;
        $exam_count = 0;

        foreach ($students as $student) {
            $summary['total_students']++;
            if ($student['risk_level'] == 'High Attention') {
                $summary['high_attention']++;
            } elseif ($student['risk_level'] == 'Needs Follow-up') {
                $summary['needs_followup']++;
            } else {
                $summary['stable']++;
            }

            if ($student['attendance_percentage'] !== null) {
                $attendance_sum += $student['attendance_percentage'];
                $attendance_count++;
                if ($student['attendance_percentage'] < 75) {
                    $summary['low_attendance']++;
                }
            } else {
                $summary['missing_attendance']++;
            }

            if ($student['exam_percentage'] !== null) {
                $exam_sum += $student['exam_percentage'];
                $exam_count++;
                if ($student['exam_percentage'] < 40 || count($student['weak_subjects']) > 0) {
                    $summary['exam_weak']++;
                }
            } else {
                $summary['missing_exam']++;
            }

            if ($student['homework_pending'] > 0) {
                $summary['homework_pending']++;
            }
            if ($student['total_due'] > 0) {
                $summary['fee_due_students']++;
                $summary['total_due'] += $student['total_due'];
            }
        }

        $summary['avg_attendance'] = $attendance_count > 0 ? round($attendance_sum / $attendance_count, 2) : null;
        $summary['avg_exam']       = $exam_count > 0 ? round($exam_sum / $exam_count, 2) : null;

        return $summary;
    }

    private function buildClassSummary($students)
    {
        $class_summary = array();
        foreach ($students as $student) {
            $key = $student['class_id'] . '_' . $student['section_id'];
            if (!isset($class_summary[$key])) {
                $class_summary[$key] = array(
                    'class'          => $student['class'],
                    'section'        => $student['section'],
                    'class_id'       => $student['class_id'],
                    'section_id'     => $student['section_id'],
                    'total'          => 0,
                    'high'           => 0,
                    'followup'       => 0,
                    'low_attendance' => 0,
                    'score_sum'      => 0,
                    'avg_score'      => 0,
                );
            }

            $class_summary[$key]['total']++;
            $class_summary[$key]['score_sum'] += $student['risk_score'];
            if ($student['risk_level'] == 'High Attention') {
                $class_summary[$key]['high']++;
            } elseif ($student['risk_level'] == 'Needs Follow-up') {
                $class_summary[$key]['followup']++;
            }
            if ($student['attendance_percentage'] !== null && $student['attendance_percentage'] < 75) {
                $class_summary[$key]['low_attendance']++;
            }
        }

        foreach ($class_summary as $key => $row) {
            $class_summary[$key]['avg_score'] = $row['total'] > 0 ? round($row['score_sum'] / $row['total'], 2) : 0;
        }

        usort($class_summary, array($this, 'sortClassSummary'));
        return $class_summary;
    }

    private function emptySummary()
    {
        return array(
            'total_students'     => 0,
            'high_attention'     => 0,
            'needs_followup'     => 0,
            'stable'             => 0,
            'low_attendance'     => 0,
            'missing_attendance' => 0,
            'exam_weak'          => 0,
            'missing_exam'       => 0,
            'homework_pending'   => 0,
            'fee_due_students'   => 0,
            'total_due'          => 0,
            'avg_attendance'     => null,
            'avg_exam'           => null,
        );
    }

    private function sortRiskStudents($a, $b)
    {
        if ($a['risk_score'] != $b['risk_score']) {
            return ($a['risk_score'] > $b['risk_score']) ? -1 : 1;
        }
        if ($a['attendance_percentage'] === null && $b['attendance_percentage'] !== null) {
            return 1;
        }
        if ($a['attendance_percentage'] !== null && $b['attendance_percentage'] === null) {
            return -1;
        }
        if ($a['attendance_percentage'] == $b['attendance_percentage']) {
            return 0;
        }

        return ($a['attendance_percentage'] < $b['attendance_percentage']) ? -1 : 1;
    }

    private function sortClassSummary($a, $b)
    {
        if ($a['high'] != $b['high']) {
            return ($a['high'] > $b['high']) ? -1 : 1;
        }
        if ($a['avg_score'] == $b['avg_score']) {
            return 0;
        }

        return ($a['avg_score'] > $b['avg_score']) ? -1 : 1;
    }
}
