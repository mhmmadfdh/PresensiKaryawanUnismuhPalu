<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan_model extends CI_Model {

    private $table = 'pengajuan';

    public function create($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    public function get_all($status = null, $tipe = null, $unit_kerja = null)
    {
        $this->db->select('pengajuan.*, users.nama, users.user, users.unit_kerja, users.jabatan')
                 ->from($this->table)
                 ->join('users', 'users.id = pengajuan.user_id')
                 ->order_by('pengajuan.created_at', 'DESC');

        if ($status) {
            $this->db->where('pengajuan.status', $status);
        }
        if ($tipe) {
            $this->db->where('pengajuan.tipe', $tipe);
        }
        if ($unit_kerja) {
            $this->db->where('users.unit_kerja', $unit_kerja);
        }

        return $this->db->get()->result();
    }

    public function get_by_user($user_id, $status = null, $tipe = null, $limit = 50)
    {
        $this->db->where('user_id', $user_id)
                 ->order_by('created_at', 'DESC');

        if ($status) {
            $this->db->where('status', $status);
        }
        if ($tipe) {
            $this->db->where('tipe', $tipe);
        }
        if ($limit) {
            $this->db->limit($limit);
        }

        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->select('pengajuan.*, users.nama, users.user, users.unit_kerja, users.jabatan')
                        ->from($this->table)
                        ->join('users', 'users.id = pengajuan.user_id')
                        ->where('pengajuan.id', $id)
                        ->get()
                        ->row();
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function count_pending($user_id = null, $unit_kerja = null)
    {
        $this->db->where('status', 'Menunggu');
        if ($user_id) {
            $this->db->where('user_id', $user_id);
        }
        if ($unit_kerja) {
            $this->db->join('users', 'users.id = pengajuan.user_id');
            $this->db->where('users.unit_kerja', $unit_kerja);
        }
        return $this->db->count_all_results($this->table);
    }

    public function get_resume_stats($user_id)
    {
        $this->db->select('tipe, status, COUNT(*) as total')
                 ->from($this->table)
                 ->where('user_id', $user_id)
                 ->group_by(['tipe', 'status']);
        return $this->db->get()->result();
    }
}
