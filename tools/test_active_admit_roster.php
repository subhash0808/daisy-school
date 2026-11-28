<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', __DIR__);
class MY_Model {}
require dirname(__DIR__) . '/application/models/Student_model.php';
class RosterFixture extends Student_model {
    public function __construct() {}
    public function newSearchByClassSectionWithSession($class_id = null, $section_id = null, $session_id = null) {
        return array(
            array('id'=>1, 'student_session_id'=>10, 'roll_no'=>'10', 'admission_no'=>'10', 'firstname'=>'B', 'lastname'=>''),
            array('id'=>2, 'student_session_id'=>20, 'roll_no'=>'2', 'admission_no'=>'2', 'firstname'=>'C', 'lastname'=>''),
            array('id'=>3, 'student_session_id'=>30, 'roll_no'=>'0', 'admission_no'=>'1', 'firstname'=>'A', 'lastname'=>''),
        );
    }
}
$model = new RosterFixture();
foreach (array('roll_no'=>array(2,1,3), 'student_name'=>array(3,1,2), 'admission_no'=>array(3,2,1)) as $order=>$expected) {
    $rows = $model->getActiveAdmitCardStudents(1, 1, 22, null, $order);
    if (array_column($rows, 'student_id') !== $expected) throw new RuntimeException('Wrong order: ' . $order);
}
$rows = $model->getActiveAdmitCardStudents(1, 1, 22, array(2,2,999));
if (array_column($rows, 'student_id') !== array(2) || $rows[0]->new_roll_no !== '2') throw new RuntimeException('Selection/roll mapping failed');
if ($model->getActiveAdmitCardStudents(1, 1, 22, array())) throw new RuntimeException('Empty selection prints all');
echo "PASS: natural roll/admission order, missing rolls last, names, selection and duplicate selections.\n";
