<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    private $table = 'users';

    public function get_all($status = null, $unit_kerja = null)
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        if ($unit_kerja) {
            $this->db->where('unit_kerja', $unit_kerja);
        }
        $this->db->where('role', 'karyawan');
        $this->db->order_by('nama', 'ASC');
        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function create($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        } else {
            unset($data['password']);
        }
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete($this->table);
    }

    public function reset_password($id, $new_password = '123456')
    {
        $hash = password_hash($new_password, PASSWORD_BCRYPT);
        return $this->db->where('id', $id)->update($this->table, ['password' => $hash]);
    }

    public function count_all_karyawan($unit_kerja = null)
    {
        $this->db->where('role', 'karyawan');
        if ($unit_kerja) {
            $this->db->where('unit_kerja', $unit_kerja);
        }
        return $this->db->count_all_results($this->table);
    }

    public function cek_nik($user, $exclude_id = null)
    {
        $this->db->where('user', $user);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->count_all_results($this->table) > 0;
    }

    public function get_fakultas()
    {
        $this->db->select('unit_kerja');
        $this->db->where('role', 'karyawan');
        $this->db->where('unit_kerja IS NOT NULL');
        $this->db->where('unit_kerja !=', '');
        $this->db->group_by('unit_kerja');
        $this->db->order_by('unit_kerja', 'ASC');
        return $this->db->get($this->table)->result();
    }

    public function get_all_admin()
    {
        $this->db->where_in('role', ['admin', 'admin_unit']);
        $this->db->order_by('nama', 'ASC');
        return $this->db->get($this->table)->result();
    }
}
