<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 * Lightweight "AI" assistant for existing (legacy) modules.
 * Works without external API keys: answers using DB-backed summaries + rules.
 */
class Aiassistant extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('student_model');
        $this->load->model('studentfee_model');
        $this->load->model('setting_model');
        $this->load->model('examresult_model');
    }

    public function student($student_id)
    {
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $student_id = (int) $student_id;
        $student = $this->student_model->get($student_id);
        if (empty($student)) {
            $this->_json(['ok' => false, 'error' => 'Student not found'], 404);
            return;
        }

        $studentSession = $this->student_model->getStudentSession($student_id);
        $student_session_id = isset($studentSession['student_session_id']) ? (int) $studentSession['student_session_id'] : 0;
        $class_id = isset($student['class_id']) ? (int) $student['class_id'] : 0;

        $feeTotals = null;
        if ($class_id && $student_session_id) {
            $feeTotals = $this->studentfee_model->getStudentTotalFee($class_id, $student_session_id);
        }

        $fees_total = (float) ($feeTotals->totalfee ?? 0);
        $fees_paid = (float) ($feeTotals->fee_deposit ?? 0);
        $fees_due = max(0.0, $fees_total - $fees_paid);

        $recent_exams = $this->_recent_exam_rows($student_id, 5);

        $summary = [
            'student' => [
                'id' => $student_id,
                'name' => trim((string) ($student['firstname'] ?? '') . ' ' . (string) ($student['lastname'] ?? '')),
                'admission_no' => (string) ($student['admission_no'] ?? ''),
                'class' => (string) ($student['class'] ?? ''),
                'section' => (string) ($student['section'] ?? ''),
            ],
            'fees' => [
                'total' => $fees_total,
                'paid' => $fees_paid,
                'due' => $fees_due,
            ],
            'recent_exams' => $recent_exams,
        ];

        $question = (string) $this->input->post('question', true);
        $answer = $question !== '' ? $this->_answer($question, $summary) : $this->_default_answer($summary);

        $this->_json([
            'ok' => true,
            'summary' => $summary,
            'answer' => $answer,
        ]);
    }

    private function _default_answer(array $summary): string
    {
        $s = $summary['student'];
        $f = $summary['fees'];
        $name = $s['name'] !== '' ? $s['name'] : ('Student #' . $s['id']);
        return $name . " ka fees summary: Total " . $this->_money($f['total']) . ", Paid " . $this->_money($f['paid']) . ", Due " . $this->_money($f['due']) . ".";
    }

    private function _answer(string $question, array $summary): string
    {
        $q = mb_strtolower(trim($question));
        $fees = $summary['fees'];
        $exams = $summary['recent_exams'];

        if ($q === '') {
            return $this->_default_answer($summary);
        }

        // Fees intents
        if (strpos($q, 'fees') !== false || strpos($q, 'fee') !== false || strpos($q, 'jama') !== false || strpos($q, 'paid') !== false || strpos($q, 'baki') !== false || strpos($q, 'due') !== false) {
            return "Fees: Total " . $this->_money($fees['total']) . ", Paid " . $this->_money($fees['paid']) . ", Due " . $this->_money($fees['due']) . ".";
        }

        // Exam intents
        if (strpos($q, 'exam') !== false || strpos($q, 'marks') !== false || strpos($q, 'result') !== false) {
            if (empty($exams)) {
                return "Is student ke liye recent exam/marks record nahi mila (current session me).";
            }
            $lines = [];
            foreach ($exams as $row) {
                $lines[] = ($row['exam_name'] ?: 'Exam') . " (" . $row['date_of_exam'] . "): " . $row['get_marks'] . "/" . $row['full_marks'];
            }
            return "Recent exams:\n- " . implode("\n- ", $lines);
        }

        // Fallback: show both
        $resp = $this->_default_answer($summary);
        if (!empty($exams)) {
            $resp .= "\nRecent exam: " . ($exams[0]['exam_name'] ?: 'Exam') . " me " . $exams[0]['get_marks'] . "/" . $exams[0]['full_marks'] . ".";
        }
        return $resp;
    }

    private function _recent_exam_rows(int $student_id, int $limit = 5): array
    {
        // Legacy exam module uses tables: exam_results + exam_schedules + exams
        // Keep it small + safe (ignore if tables missing).
        try {
            $this->db->select('exams.name as exam_name, exam_schedules.date_of_exam, exam_schedules.full_marks, exam_results.get_marks');
            $this->db->from('exam_results');
            $this->db->join('exam_schedules', 'exam_schedules.id = exam_results.exam_schedule_id');
            $this->db->join('exams', 'exams.id = exam_schedules.exam_id');
            $this->db->where('exam_results.student_id', $student_id);
            $this->db->order_by('exam_schedules.date_of_exam', 'DESC');
            $this->db->limit($limit);
            $rows = $this->db->get()->result_array();
            return is_array($rows) ? $rows : [];
        } catch (Throwable $e) {
            return [];
        }
    }

    private function _money($amt): string
    {
        $n = (float) $amt;
        return number_format($n, 2);
    }

    private function _json(array $payload, int $status = 200): void
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload));
    }
}

