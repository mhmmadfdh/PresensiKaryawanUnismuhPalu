<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cuti_model extends CI_Model {

    public function tambah($data)
    {
        return $this->db->insert('pengajuan_cuti', $data);
    }

    public function get_by_user($user_id, $limit = 20)
    {
        return $this->db->where('user_id', $user_id)
                        ->order_by('created_at', 'DESC')
                        ->limit($limit)
                        ->get('pengajuan_cuti')
                        ->result();
    }

    public function get_pending_count($user_id)
    {
        return $this->db->where('user_id', $user_id)
                        ->where('status', 'Menunggu')
                        ->count_all_results('pengajuan_cuti');
    }

    public function get_all($status = null)
    {
        $this->db->select('pengajuan_cuti.*, users.nama, users.user, users.unit_kerja')
                 ->from('pengajuan_cuti')
                 ->join('users', 'users.id = pengajuan_cuti.user_id')
                 ->order_by('pengajuan_cuti.created_at', 'DESC');

        if ($status) {
            $this->db->where('pengajuan_cuti.status', $status);
        }

        return $this->db->get()->result();
    }

    public function get_all_by_unit($unit_kerja, $status = null)
    {
        $this->db->select('pengajuan_cuti.*, users.nama, users.user, users.unit_kerja')
                 ->from('pengajuan_cuti')
                 ->join('users', 'users.id = pengajuan_cuti.user_id')
                 ->where('users.unit_kerja', $unit_kerja)
                 ->order_by('pengajuan_cuti.created_at', 'DESC');

        if ($status) {
            $this->db->where('pengajuan_cuti.status', $status);
        }

        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db->where('id', $id)->get('pengajuan_cuti')->row();
    }

    public function update_status($id, $status, $keterangan = null)
    {
        $data = ['status' => $status];
        if ($keterangan !== null) {
            $data['keterangan_admin'] = $keterangan;
        }
        return $this->db->where('id', $id)->update('pengajuan_cuti', $data);
    }

    public function count_all_pending()
    {
        return $this->db->where('status', 'Menunggu')->count_all_results('pengajuan_cuti');
    }

    public function count_all_pending_by_unit($unit_kerja)
    {
        return $this->db->join('users', 'users.id = pengajuan_cuti.user_id')
                        ->where('users.unit_kerja', $unit_kerja)
                        ->where('pengajuan_cuti.status', 'Menunggu')
                        ->count_all_results('pengajuan_cuti');
    }

    public function count_by_user_status($user_id, $status)
    {
        return $this->db->where('user_id', $user_id)
                        ->where('status', $status)
                        ->count_all_results('pengajuan_cuti');
    }

    public function get_by_user_status($user_id, $status)
    {
        return $this->db->where('user_id', $user_id)
                        ->where('status', $status)
                        ->order_by('created_at', 'DESC')
                        ->get('pengajuan_cuti')
                        ->result();
    }

    public function get_resume_by_user($user_id)
    {
        return $this->db->select('jenis_cuti, COUNT(*) as jumlah')
                        ->where('user_id', $user_id)
                        ->group_by('jenis_cuti')
                        ->get('pengajuan_cuti')
                        ->result();
    }
}
