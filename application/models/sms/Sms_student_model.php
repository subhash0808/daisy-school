<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sms_student_model extends CI_Model
{
    public function all()
    {
        return $this->db
            ->from('sms_students')
            ->order_by('id', 'DESC')
            ->get()
            ->result_array();
    }

    public function find($id)
    {
        $row = $this->db->from('sms_students')->where('id', $id)->limit(1)->get()->row_array();
        return $row ?: null;
    }

    public function create($data)
    {
        $this->db->insert('sms_students', $data);
        return (int) $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id)->update('sms_students', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id)->delete('sms_students');
    }
}

