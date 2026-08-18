<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sms_user_model extends CI_Model
{
    public function find_by_username($username)
    {
        $row = $this->db
            ->select('u.*, r.code AS role_code, r.name AS role_name')
            ->from('sms_users u')
            ->join('sms_roles r', 'r.id = u.role_id')
            ->where('u.username', $username)
            ->limit(1)
            ->get()
            ->row_array();

        return $row ?: null;
    }

    public function find_by_id($id)
    {
        $row = $this->db
            ->select('u.*, r.code AS role_code, r.name AS role_name')
            ->from('sms_users u')
            ->join('sms_roles r', 'r.id = u.role_id')
            ->where('u.id', $id)
            ->limit(1)
            ->get()
            ->row_array();

        return $row ?: null;
    }

    public function ensure_user($role_code, $username, $password, $full_name)
    {
        $role = $this->db->select('id')->from('sms_roles')->where('code', $role_code)->limit(1)->get()->row_array();
        if (!$role) {
            return 0;
        }

        $existing = $this->db->select('id')->from('sms_users')->where('username', $username)->limit(1)->get()->row_array();
        if ($existing) {
            return (int) $existing['id'];
        }

        $this->db->insert('sms_users', [
            'role_id' => (int) $role['id'],
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'full_name' => $full_name,
            'is_active' => 1,
        ]);

        return (int) $this->db->insert_id();
    }

    public function update_last_login($id)
    {
        $this->db->where('id', $id)->update('sms_users', ['last_login_at' => date('Y-m-d H:i:s')]);
    }
}

