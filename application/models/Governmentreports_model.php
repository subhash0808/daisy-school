<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Governmentreports_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function getDashboard($filters = array())
    {
        $students = $this->getStudents($filters);

        return array(
            'summary'          => $this->buildSummary($students),
            'age_wise'         => $this->buildAgeWise($students, $this->getAsOnDate($filters)),
            'category_wise'    => $this->buildCategoryWise($students),
            'pen_apaar_missing'=> $this->filterPenApaarMissing($students),
            'samagra_missing'  => $this->filterSamagraMissing($students),
            'aadhaar_mismatch' => $this->filterAadhaarReview($students),
            'portal_export'    => $this->buildPortalRows($students),
        );
    }

    public function getExportRows($type, $filters = array())
    {
        $dashboard = $this->getDashboard($filters);
        if ($type == 'age_wise') {
            return $this->flattenAgeRows($dashboard['age_wise']);
        }
        if ($type == 'category_wise') {
            return $this->flattenCategoryRows($dashboard['category_wise']);
        }
        if ($type == 'pen_apaar_missing') {
            return $this->studentRowsForExport($dashboard['pen_apaar_missing']);
        }
        if ($type == 'samagra_missing') {
            return $this->studentRowsForExport($dashboard['samagra_missing']);
        }
        if ($type == 'aadhaar_mismatch') {
            return $this->studentRowsForExport($dashboard['aadhaar_mismatch']);
        }

        return $dashboard['portal_export'];
    }

    public function getStudents($filters = array())
    {
        $this->db->select('student_session.id as student_session_id, student_session.class_id, student_session.section_id, students.id as student_id, students.admission_no, students.roll_no, students.firstname, students.lastname, students.father_name, students.mother_name, students.guardian_phone, students.father_phone, students.dob, students.gender, students.category_id, IFNULL(categories.category, "") as category, students.cast, students.rte, students.adhar_no, students.aadhaar_name, students.aadhaar_name_match_status, students.samagra_id, students.pen_no, students.apaar_id, students.apaar_consent_status, students.digilocker_status, classes.class, sections.section');
        $this->db->from('student_session');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->join('classes', 'classes.id = student_session.class_id');
        $this->db->join('sections', 'sections.id = student_session.section_id');
        $this->db->join('categories', 'categories.id = students.category_id', 'left');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->where('students.is_active', 'yes');

        if (!empty($filters['class_id'])) {
            $this->db->where('student_session.class_id', $filters['class_id']);
        }
        if (!empty($filters['section_id'])) {
            $this->db->where('student_session.section_id', $filters['section_id']);
        }
        if (!empty($filters['gender'])) {
            $this->db->where('students.gender', $filters['gender']);
        }
        if (!empty($filters['category_id'])) {
            $this->db->where('students.category_id', $filters['category_id']);
        }
        $this->db->order_by('classes.id', 'asc');
        $this->db->order_by('sections.id', 'asc');
        $this->db->order_by('students.firstname', 'asc');

        $students = $this->db->get()->result_array();
        $students = $this->applyCustomGovernmentFields($students);

        if (!empty($filters['search_text'])) {
            $students = $this->filterStudentsBySearch($students, $filters['search_text']);
        }

        return $students;
    }

    private function applyCustomGovernmentFields($students)
    {
        if (empty($students)) {
            return $students;
        }

        $student_index = array();
        $student_ids   = array();
        foreach ($students as $index => $student) {
            $student_id = (int) $student['student_id'];
            $student_index[$student_id] = $index;
            $student_ids[] = $student_id;
        }

        $this->db->select('custom_field_values.belong_table_id, custom_fields.name, custom_field_values.field_value');
        $this->db->from('custom_field_values');
        $this->db->join('custom_fields', 'custom_fields.id = custom_field_values.custom_field_id');
        $this->db->where('custom_fields.belong_to', 'students');
        $this->db->where_in('custom_field_values.belong_table_id', $student_ids);
        $this->db->where('custom_field_values.field_value !=', '');
        $this->db->order_by('custom_fields.weight', 'asc');
        $this->db->order_by('custom_fields.id', 'asc');
        $custom_rows = $this->db->get()->result_array();

        foreach ($custom_rows as $custom_row) {
            $student_id = (int) $custom_row['belong_table_id'];
            if (!isset($student_index[$student_id])) {
                continue;
            }

            $target = $this->detectGovernmentCustomKey($custom_row['name']);
            if ($target === null) {
                continue;
            }

            $value = trim((string) $custom_row['field_value']);
            if (!$this->hasValue($value)) {
                continue;
            }

            $index = $student_index[$student_id];
            if ($this->shouldUseCustomValue($target, $students[$index][$target])) {
                $students[$index][$target] = $value;
            }
        }

        return $students;
    }

    private function detectGovernmentCustomKey($name)
    {
        $label = strtolower(preg_replace('/[^a-z0-9]+/', '', (string) $name));

        if ($label === '') {
            return null;
        }
        if (strpos($label, 'samagra') !== false || strpos($label, 'sssm') !== false) {
            return 'samagra_id';
        }
        if (strpos($label, 'digilocker') !== false || strpos($label, 'digilocker') !== false) {
            return 'digilocker_status';
        }
        if ((strpos($label, 'consent') !== false || strpos($label, 'sahmati') !== false) &&
            (strpos($label, 'apaar') !== false || strpos($label, 'aapar') !== false || strpos($label, 'apar') !== false)) {
            return 'apaar_consent_status';
        }
        if ((strpos($label, 'aadhaar') !== false || strpos($label, 'aadhar') !== false || strpos($label, 'adhar') !== false) &&
            (strpos($label, 'status') !== false || strpos($label, 'match') !== false || strpos($label, 'mismatch') !== false)) {
            return 'aadhaar_name_match_status';
        }
        if ((strpos($label, 'aadhaar') !== false || strpos($label, 'aadhar') !== false || strpos($label, 'adhar') !== false) &&
            strpos($label, 'name') !== false) {
            return 'aadhaar_name';
        }
        if ((strpos($label, 'aadhaar') !== false || strpos($label, 'aadhar') !== false || strpos($label, 'adhar') !== false) &&
            (strpos($label, 'number') !== false || strpos($label, 'no') !== false || strpos($label, 'id') !== false)) {
            return 'adhar_no';
        }
        if (strpos($label, 'apaar') !== false || strpos($label, 'aapar') !== false || strpos($label, 'aparid') !== false || $label == 'apar') {
            return 'apaar_id';
        }
        if (strpos($label, 'permanenteducationnumber') !== false || strpos($label, 'pennumber') !== false || strpos($label, 'penno') !== false || $label == 'pen') {
            return 'pen_no';
        }

        return null;
    }

    private function shouldUseCustomValue($target, $current_value)
    {
        if (in_array($target, array('aadhaar_name_match_status', 'apaar_consent_status', 'digilocker_status'), true)) {
            return !$this->hasValue($current_value) || in_array(strtolower(trim((string) $current_value)), array('unknown', 'not_collected', 'pending'), true);
        }

        return !$this->hasValue($current_value);
    }

    private function filterStudentsBySearch($students, $search_text)
    {
        $search_text = strtolower(trim((string) $search_text));
        if ($search_text === '') {
            return $students;
        }

        $filtered = array();
        foreach ($students as $student) {
            $haystack = strtolower(implode(' ', array(
                $student['firstname'],
                $student['lastname'],
                $student['admission_no'],
                $student['roll_no'],
                $student['samagra_id'],
                $student['pen_no'],
                $student['apaar_id'],
                $student['adhar_no'],
                $student['aadhaar_name'],
            )));

            if (strpos($haystack, $search_text) !== false) {
                $filtered[] = $student;
            }
        }

        return $filtered;
    }

    private function buildSummary($students)
    {
        $summary = array(
            'total_students'       => count($students),
            'missing_dob'          => 0,
            'missing_category'     => 0,
            'missing_pen_apaar'    => 0,
            'missing_samagra'      => 0,
            'aadhaar_review'       => 0,
            'aadhaar_mismatch'     => 0,
            'consent_missing'      => 0,
            'portal_ready'         => 0,
        );

        foreach ($students as $student) {
            if (!$this->hasValue($student['dob']) || $student['dob'] == '0000-00-00') {
                $summary['missing_dob']++;
            }
            if (!$this->hasValue($student['category_id']) || !$this->hasValue($student['category'])) {
                $summary['missing_category']++;
            }
            if (!$this->hasValue($student['pen_no']) || !$this->hasValue($student['apaar_id'])) {
                $summary['missing_pen_apaar']++;
            }
            if (!$this->hasValue($student['samagra_id'])) {
                $summary['missing_samagra']++;
            }
            if ($this->needsAadhaarReview($student)) {
                $summary['aadhaar_review']++;
            }
            if (strtolower((string) $student['aadhaar_name_match_status']) == 'mismatch') {
                $summary['aadhaar_mismatch']++;
            }
            if (!$this->hasConsent($student)) {
                $summary['consent_missing']++;
            }
            if (count($this->getMissingFields($student)) == 0) {
                $summary['portal_ready']++;
            }
        }

        return $summary;
    }

    private function buildAgeWise($students, $as_on)
    {
        $buckets = $this->getAgeBuckets();
        $rows    = array();
        $total   = $this->emptyBucketRow($buckets);

        foreach ($students as $student) {
            $class_key = $student['class_id'] . '-' . $student['section_id'];
            if (!isset($rows[$class_key])) {
                $rows[$class_key] = $this->emptyBucketRow($buckets);
                $rows[$class_key]['class']   = $student['class'];
                $rows[$class_key]['section'] = $student['section'];
            }

            $bucket = $this->ageBucket($student['dob'], $as_on);
            $gender = $this->normalizeGender($student['gender']);

            $rows[$class_key]['buckets'][$bucket]++;
            $rows[$class_key]['total']++;
            $rows[$class_key][$gender]++;

            $total['buckets'][$bucket]++;
            $total['total']++;
            $total[$gender]++;
        }

        return array(
            'as_on'   => $as_on,
            'buckets' => $buckets,
            'rows'    => array_values($rows),
            'total'   => $total,
        );
    }

    private function buildCategoryWise($students)
    {
        $categories = array();
        foreach ($students as $student) {
            $label = $this->categoryLabel($student);
            $categories[$label] = $label;
        }
        ksort($categories);

        $rows    = array();
        $summary = array();
        foreach ($categories as $category) {
            $summary[$category] = array('total' => 0, 'male' => 0, 'female' => 0, 'other' => 0);
        }

        foreach ($students as $student) {
            $class_key = $student['class_id'] . '-' . $student['section_id'];
            if (!isset($rows[$class_key])) {
                $rows[$class_key] = array(
                    'class'      => $student['class'],
                    'section'    => $student['section'],
                    'categories' => array(),
                    'total'      => 0,
                    'male'       => 0,
                    'female'     => 0,
                    'other'      => 0,
                );
                foreach ($categories as $category) {
                    $rows[$class_key]['categories'][$category] = 0;
                }
            }

            $label  = $this->categoryLabel($student);
            $gender = $this->normalizeGender($student['gender']);

            $rows[$class_key]['categories'][$label]++;
            $rows[$class_key]['total']++;
            $rows[$class_key][$gender]++;

            $summary[$label]['total']++;
            $summary[$label][$gender]++;
        }

        return array(
            'categories' => array_values($categories),
            'rows'       => array_values($rows),
            'summary'    => $summary,
        );
    }

    private function filterPenApaarMissing($students)
    {
        $rows = array();
        foreach ($students as $student) {
            if (!$this->hasValue($student['pen_no']) || !$this->hasValue($student['apaar_id'])) {
                $rows[] = $student;
            }
        }

        return $rows;
    }

    private function filterSamagraMissing($students)
    {
        $rows = array();
        foreach ($students as $student) {
            if (!$this->hasValue($student['samagra_id'])) {
                $rows[] = $student;
            }
        }

        return $rows;
    }

    private function filterAadhaarReview($students)
    {
        $rows = array();
        foreach ($students as $student) {
            if ($this->needsAadhaarReview($student)) {
                $rows[] = $student;
            }
        }

        return $rows;
    }

    private function buildPortalRows($students)
    {
        $rows = array();
        foreach ($students as $student) {
            $rows[] = array(
                'Admission No'      => $student['admission_no'],
                'Roll No'           => $student['roll_no'],
                'Student Name'      => $this->studentName($student),
                'Class'             => $student['class'],
                'Section'           => $student['section'],
                'DOB'               => $student['dob'],
                'Gender'            => $student['gender'],
                'Category'          => $this->categoryLabel($student),
                'Caste'             => $student['cast'],
                'Father Name'       => $student['father_name'],
                'Mother Name'       => $student['mother_name'],
                'Aadhaar No'        => $student['adhar_no'],
                'Aadhaar Name'      => $student['aadhaar_name'],
                'Aadhaar Status'    => $student['aadhaar_name_match_status'],
                'Samagra ID'        => $student['samagra_id'],
                'PEN No'            => $student['pen_no'],
                'APAAR ID'          => $student['apaar_id'],
                'Consent Status'    => $student['apaar_consent_status'],
                'DigiLocker Status' => $student['digilocker_status'],
                'Missing Fields'    => implode(', ', $this->getMissingFields($student)),
            );
        }

        return $rows;
    }

    private function flattenAgeRows($age_wise)
    {
        $rows = array();
        foreach ($age_wise['rows'] as $row) {
            $export = array(
                'Class'   => $row['class'],
                'Section' => $row['section'],
                'Male'    => $row['male'],
                'Female'  => $row['female'],
                'Other'   => $row['other'],
                'Total'   => $row['total'],
            );
            foreach ($age_wise['buckets'] as $bucket => $label) {
                $export[$label] = isset($row['buckets'][$bucket]) ? $row['buckets'][$bucket] : 0;
            }
            $rows[] = $export;
        }

        return $rows;
    }

    private function flattenCategoryRows($category_wise)
    {
        $rows = array();
        foreach ($category_wise['rows'] as $row) {
            $export = array(
                'Class'   => $row['class'],
                'Section' => $row['section'],
                'Male'    => $row['male'],
                'Female'  => $row['female'],
                'Other'   => $row['other'],
                'Total'   => $row['total'],
            );
            foreach ($category_wise['categories'] as $category) {
                $export[$category] = isset($row['categories'][$category]) ? $row['categories'][$category] : 0;
            }
            $rows[] = $export;
        }

        return $rows;
    }

    private function studentRowsForExport($students)
    {
        $rows = array();
        foreach ($students as $student) {
            $rows[] = array(
                'Admission No'      => $student['admission_no'],
                'Roll No'           => $student['roll_no'],
                'Student Name'      => $this->studentName($student),
                'Class'             => $student['class'],
                'Section'           => $student['section'],
                'DOB'               => $student['dob'],
                'Gender'            => $student['gender'],
                'Category'          => $this->categoryLabel($student),
                'Samagra ID'        => $student['samagra_id'],
                'PEN No'            => $student['pen_no'],
                'APAAR ID'          => $student['apaar_id'],
                'Aadhaar No'        => $student['adhar_no'],
                'Aadhaar Name'      => $student['aadhaar_name'],
                'Aadhaar Status'    => $student['aadhaar_name_match_status'],
                'Consent Status'    => $student['apaar_consent_status'],
                'DigiLocker Status' => $student['digilocker_status'],
                'Missing Fields'    => implode(', ', $this->getMissingFields($student)),
            );
        }

        return $rows;
    }

    private function emptyBucketRow($buckets)
    {
        $row = array(
            'class'   => '',
            'section' => '',
            'buckets' => array(),
            'total'   => 0,
            'male'    => 0,
            'female'  => 0,
            'other'   => 0,
        );
        foreach ($buckets as $bucket => $label) {
            $row['buckets'][$bucket] = 0;
        }

        return $row;
    }

    private function getAgeBuckets()
    {
        return array(
            'under_3' => 'Under 3',
            3         => '3 Years',
            4         => '4 Years',
            5         => '5 Years',
            6         => '6 Years',
            7         => '7 Years',
            8         => '8 Years',
            9         => '9 Years',
            10        => '10 Years',
            11        => '11 Years',
            12        => '12 Years',
            13        => '13 Years',
            14        => '14 Years',
            15        => '15 Years',
            16        => '16 Years',
            17        => '17 Years',
            '18_plus' => '18+',
            'missing' => 'Missing DOB',
        );
    }

    private function ageBucket($dob, $as_on)
    {
        $age = $this->calculateAge($dob, $as_on);
        if ($age === null) {
            return 'missing';
        }
        if ($age < 3) {
            return 'under_3';
        }
        if ($age >= 18) {
            return '18_plus';
        }

        return (int) $age;
    }

    private function calculateAge($dob, $as_on)
    {
        if (!$this->hasValue($dob) || $dob == '0000-00-00') {
            return null;
        }

        try {
            $dob_date   = new DateTime($dob);
            $as_on_date = new DateTime($as_on);
            if ($dob_date > $as_on_date) {
                return null;
            }
            return (int) $dob_date->diff($as_on_date)->y;
        } catch (Exception $e) {
            return null;
        }
    }

    private function getAsOnDate($filters)
    {
        if (!empty($filters['as_on']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters['as_on'])) {
            return $filters['as_on'];
        }

        return date('Y-m-d');
    }

    private function categoryLabel($student)
    {
        if ($this->hasValue($student['category'])) {
            return $student['category'];
        }
        if ($this->hasValue($student['cast'])) {
            return $student['cast'];
        }

        return 'Unmapped';
    }

    private function normalizeGender($gender)
    {
        $gender = strtolower(trim((string) $gender));
        if ($gender == 'male' || $gender == 'boy') {
            return 'male';
        }
        if ($gender == 'female' || $gender == 'girl') {
            return 'female';
        }

        return 'other';
    }

    private function studentName($student)
    {
        return trim($student['firstname'] . ' ' . $student['lastname']);
    }

    private function needsAadhaarReview($student)
    {
        $status = strtolower(trim((string) $student['aadhaar_name_match_status']));
        if (!$this->hasValue($student['adhar_no'])) {
            return true;
        }
        if (!$this->hasValue($student['aadhaar_name'])) {
            return true;
        }

        return !in_array($status, array('matched', 'match'), true);
    }

    private function hasConsent($student)
    {
        $status = strtolower(trim((string) $student['apaar_consent_status']));
        return in_array($status, array('collected', 'not_required', 'yes'), true);
    }

    private function getMissingFields($student)
    {
        $missing = array();
        if (!$this->hasValue($student['dob']) || $student['dob'] == '0000-00-00') {
            $missing[] = 'DOB';
        }
        if (!$this->hasValue($student['gender'])) {
            $missing[] = 'Gender';
        }
        if (!$this->hasValue($student['category_id']) && !$this->hasValue($student['category'])) {
            $missing[] = 'Category';
        }
        if (!$this->hasValue($student['adhar_no'])) {
            $missing[] = 'Aadhaar No';
        }
        if (!$this->hasValue($student['aadhaar_name'])) {
            $missing[] = 'Aadhaar Name';
        }
        if (!$this->hasValue($student['samagra_id'])) {
            $missing[] = 'Samagra ID';
        }
        if (!$this->hasValue($student['pen_no'])) {
            $missing[] = 'PEN No';
        }
        if (!$this->hasValue($student['apaar_id'])) {
            $missing[] = 'APAAR ID';
        }
        if (!$this->hasConsent($student)) {
            $missing[] = 'APAAR Consent';
        }
        if ($this->needsAadhaarReview($student)) {
            $missing[] = 'Aadhaar Review';
        }

        return $missing;
    }

    private function hasValue($value)
    {
        return $value !== null && trim((string) $value) !== '' && trim((string) $value) !== '0';
    }
}
