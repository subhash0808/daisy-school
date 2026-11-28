<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Advancedparentsummary_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->load->model('studentfeemaster_model');
        $this->load->model('student_model');
    }

    public function searchStudents($filters = array())
    {
        $this->db->select('student_session.id as student_session_id, students.id as student_id, students.admission_no, students.roll_no, students.firstname, students.lastname, students.guardian_name, students.guardian_phone, students.father_name, students.father_phone, classes.class, sections.section, student_session.class_id, student_session.section_id');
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

        return $this->db->get()->result_array();
    }

    public function getSummary($student_session_id)
    {
        $student = $this->student_model->getByStudentSession($student_session_id);
        if (empty($student)) {
            return array();
        }

        $fee        = $this->studentfeemaster_model->getSmartFeeStudentDue($student_session_id);
        $attendance = $this->getAttendanceSummary($student_session_id);
        $homework   = $this->getHomeworkSummary($student);
        $exam       = $this->getExamSummary($student_session_id);
        $risk       = $this->buildRisk($fee, $attendance, $homework, $exam);

        $summary = array(
            'student'    => $student,
            'fee'        => $this->normalizeFeeSummary($fee),
            'attendance' => $attendance,
            'homework'   => $homework,
            'exam'       => $exam,
            'risk'       => $risk,
        );
        $summary['messages'] = $this->buildMessages($summary);

        return $summary;
    }

    private function normalizeFeeSummary($fee)
    {
        if (empty($fee)) {
            return array(
                'total_due'     => 0,
                'fee_due'       => 0,
                'transport_due' => 0,
                'aging_label'   => 'Current',
            );
        }

        return array(
            'total_due'     => (float) $fee['total_due'],
            'fee_due'       => (float) $fee['fee_due'],
            'transport_due' => (float) $fee['transport_due'],
            'aging_label'   => !empty($fee['aging_label']) ? $fee['aging_label'] : 'Current',
        );
    }

    private function getAttendanceSummary($student_session_id)
    {
        $from_date = date('Y-m-d', strtotime('-60 days'));
        $this->db->select('student_attendences.date, student_attendences.attendence_type_id, attendence_type.type');
        $this->db->from('student_attendences');
        $this->db->join('attendence_type', 'attendence_type.id = student_attendences.attendence_type_id', 'left');
        $this->db->where('student_attendences.student_session_id', $student_session_id);
        $this->db->where('student_attendences.date >=', $from_date);
        $this->db->order_by('student_attendences.date', 'desc');
        $records = $this->db->get()->result_array();

        $summary = array(
            'records'     => count($records),
            'working'     => 0,
            'present'     => 0,
            'absent'      => 0,
            'late'        => 0,
            'half_day'    => 0,
            'percentage'  => 0,
            'recent_absent' => array(),
        );

        foreach ($records as $row) {
            $type_id = (int) $row['attendence_type_id'];
            if ($type_id == 5) {
                continue;
            }

            $summary['working']++;
            if ($type_id == 1) {
                $summary['present']++;
            } elseif ($type_id == 2 || $type_id == 3) {
                $summary['late']++;
                $summary['present']++;
            } elseif ($type_id == 4) {
                $summary['absent']++;
                if (count($summary['recent_absent']) < 5) {
                    $summary['recent_absent'][] = $row['date'];
                }
            } elseif ($type_id == 6) {
                $summary['half_day']++;
                $summary['present'] += 0.5;
            }
        }

        if ($summary['working'] > 0) {
            $summary['percentage'] = round(($summary['present'] / $summary['working']) * 100, 2);
        }

        return $summary;
    }

    private function getHomeworkSummary($student)
    {
        $from_date = date('Y-m-d', strtotime('-45 days'));
        $this->db->select('homework.id, homework.homework_date, homework.submit_date, homework.description, IFNULL(subjects.name, IFNULL(direct_subjects.name, "")) as subject_name, homework_evaluation.status');
        $this->db->from('homework');
        $this->db->join('subject_group_subjects', 'subject_group_subjects.id = homework.subject_group_subject_id', 'left');
        $this->db->join('subjects', 'subjects.id = subject_group_subjects.subject_id', 'left');
        $this->db->join('subjects as direct_subjects', 'direct_subjects.id = homework.subject_id', 'left');
        $this->db->join('homework_evaluation', 'homework_evaluation.homework_id = homework.id and homework_evaluation.student_session_id = ' . (int) $student['student_session_id'], 'left');
        $this->db->where('homework.session_id', $this->current_session);
        $this->db->where('homework.class_id', $student['class_id']);
        $this->db->where('homework.section_id', $student['section_id']);
        $this->db->where('homework.homework_date >=', $from_date);
        $this->db->order_by('homework.homework_date', 'desc');
        $rows = $this->db->get()->result_array();

        $summary = array(
            'total'      => count($rows),
            'complete'   => 0,
            'pending'    => 0,
            'recent_pending' => array(),
        );

        foreach ($rows as $row) {
            if (strtolower((string) $row['status']) == 'complete') {
                $summary['complete']++;
            } else {
                $summary['pending']++;
                if (count($summary['recent_pending']) < 5) {
                    $summary['recent_pending'][] = $row;
                }
            }
        }

        return $summary;
    }

    private function getExamSummary($student_session_id)
    {
        $sql = "SELECT exam_group_class_batch_exams.id as exam_id, exam_group_class_batch_exams.exam, exam_group_class_batch_exams.date_from, exam_group_class_batch_exams.date_to, subjects.name as subject_name, exam_group_class_batch_exam_subjects.max_marks, exam_group_exam_results.get_marks, exam_group_exam_results.attendence FROM exam_group_class_batch_exam_students INNER JOIN exam_group_class_batch_exams ON exam_group_class_batch_exams.id = exam_group_class_batch_exam_students.exam_group_class_batch_exam_id INNER JOIN exam_group_class_batch_exam_subjects ON exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = exam_group_class_batch_exams.id LEFT JOIN exam_group_exam_results ON exam_group_exam_results.exam_group_class_batch_exam_student_id = exam_group_class_batch_exam_students.id AND exam_group_exam_results.exam_group_class_batch_exam_subject_id = exam_group_class_batch_exam_subjects.id LEFT JOIN subjects ON subjects.id = exam_group_class_batch_exam_subjects.subject_id WHERE exam_group_class_batch_exam_students.student_session_id = ? AND exam_group_class_batch_exams.session_id = ? AND exam_group_class_batch_exams.is_publish = 1 ORDER BY exam_group_class_batch_exams.date_from DESC, exam_group_class_batch_exams.id DESC, CASE WHEN exam_group_class_batch_exam_subjects.subject_order > 0 THEN exam_group_class_batch_exam_subjects.subject_order ELSE 2147483647 END ASC, exam_group_class_batch_exam_subjects.id ASC";
        $rows = $this->db->query($sql, array((int) $student_session_id, (int) $this->current_session))->result_array();

        $exams = array();
        foreach ($rows as $row) {
            $exam_id = $row['exam_id'];
            if (!isset($exams[$exam_id])) {
                $exams[$exam_id] = array(
                    'exam'       => $row['exam'],
                    'date_from'  => $row['date_from'],
                    'max_marks'  => 0,
                    'get_marks'  => 0,
                    'subjects'   => 0,
                    'weak_subjects' => array(),
                );
            }

            if ($row['get_marks'] !== null && $row['get_marks'] !== '') {
                $max_marks = (float) $row['max_marks'];
                $get_marks = (float) $row['get_marks'];
                $exams[$exam_id]['max_marks'] += $max_marks;
                $exams[$exam_id]['get_marks'] += $get_marks;
                $exams[$exam_id]['subjects']++;
                if ($max_marks > 0 && (($get_marks / $max_marks) * 100) < 40) {
                    $exams[$exam_id]['weak_subjects'][] = $row['subject_name'];
                }
            }
        }

        $latest = array(
            'exam'       => 'No published result',
            'percentage' => null,
            'subjects'   => 0,
            'weak_subjects' => array(),
        );
        foreach ($exams as $exam) {
            if ($exam['max_marks'] > 0) {
                $exam['percentage'] = round(($exam['get_marks'] / $exam['max_marks']) * 100, 2);
                $latest = $exam;
                break;
            }
        }

        return $latest;
    }

    private function buildRisk($fee, $attendance, $homework, $exam)
    {
        $score = 0;
        $reasons = array();

        $fee_due = !empty($fee['total_due']) ? (float) $fee['total_due'] : 0;
        if ($fee_due > 0) {
            $score += 2;
            $reasons[] = 'Fee due pending';
        }
        if ($attendance['working'] > 0 && $attendance['percentage'] < 75) {
            $score += 3;
            $reasons[] = 'Attendance below 75%';
        } elseif ($attendance['working'] > 0 && $attendance['percentage'] < 85) {
            $score += 1;
            $reasons[] = 'Attendance needs attention';
        }
        if ($homework['pending'] >= 3) {
            $score += 2;
            $reasons[] = 'Homework pending';
        } elseif ($homework['pending'] > 0) {
            $score += 1;
            $reasons[] = 'Some homework pending';
        }
        if ($exam['percentage'] !== null && $exam['percentage'] < 40) {
            $score += 3;
            $reasons[] = 'Exam performance critical';
        } elseif ($exam['percentage'] !== null && $exam['percentage'] < 60) {
            $score += 1;
            $reasons[] = 'Exam performance can improve';
        }

        if ($score >= 5) {
            $level = 'High Attention';
            $class = 'danger';
        } elseif ($score >= 2) {
            $level = 'Needs Follow-up';
            $class = 'warning';
        } else {
            $level = 'Stable';
            $class = 'success';
        }

        return array('score' => $score, 'level' => $level, 'class' => $class, 'reasons' => $reasons);
    }

    private function buildMessages($summary)
    {
        $student = $summary['student'];
        $name = trim($student['firstname'] . ' ' . $student['lastname']);
        $attendance_text = $summary['attendance']['working'] > 0 ? $summary['attendance']['percentage'] . '%' : 'not recorded';
        $exam_text = $summary['exam']['percentage'] !== null ? $summary['exam']['percentage'] . '%' : 'not available';
        $fee_due = number_format((float) $summary['fee']['total_due'], 2, '.', '');
        $transport_due = number_format((float) $summary['fee']['transport_due'], 2, '.', '');

        $english = "Dear Parent, quick update for " . $name . ": attendance is " . $attendance_text . ", latest exam performance is " . $exam_text . ", pending homework count is " . $summary['homework']['pending'] . ", and total fee due is Rs. " . $fee_due . " including transport due Rs. " . $transport_due . ". Overall status: " . $summary['risk']['level'] . ". Please connect with the school if you need details.";
        $hindi = "Dear Parent, " . $name . " ka quick update: attendance " . $attendance_text . ", latest exam performance " . $exam_text . ", pending homework " . $summary['homework']['pending'] . ", total fee due Rs. " . $fee_due . " aur transport due Rs. " . $transport_due . ". Overall status: " . $summary['risk']['level'] . ". Kripya zarurat ho to school se contact karein.";

        return array(
            'english' => $english,
            'hindi'   => $hindi,
        );
    }
}
