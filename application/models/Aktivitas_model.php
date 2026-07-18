<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Aktivitas_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        // Auto-create table if not exists (simple migration)
        $this->create_table_if_not_exists();
    }

    private function create_table_if_not_exists()
    {
        if (!$this->db->table_exists('aktivitas')) {
            $query = "CREATE TABLE `aktivitas` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `user_id` int(11) NOT NULL,
                `tanggal` date NOT NULL,
                `deskripsi` text NOT NULL,
                `jam_mulai` time DEFAULT NULL,
                `jam_selesai` time DEFAULT NULL,
                `bukti_foto` varchar(255) DEFAULT NULL,
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `user_id` (`user_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            $this->db->query($query);
        }
    }

    public function get_by_user($user_id, $limit = null)
    {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('jam_mulai', 'DESC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get('aktivitas')->result();
    }

    public function get_by_user_tanggal($user_id, $tanggal)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('tanggal', $tanggal);
        $this->db->order_by('jam_mulai', 'ASC');
        return $this->db->get('aktivitas')->result();
    }

    public function get_all($dari = null, $sampai = null, $user_id = null, $admin_unit = null)
    {
        $this->db->select('a.*, u.nama, u.jabatan, u.unit_kerja, u.user as nik');
        $this->db->from('aktivitas a');
        $this->db->join('users u', 'u.id = a.user_id', 'left');

        if ($dari) {
            $this->db->where('a.tanggal >=', $dari);
        }
        if ($sampai) {
            $this->db->where('a.tanggal <=', $sampai);
        }
        if ($user_id) {
            $this->db->where('a.user_id', $user_id);
        }
        if ($admin_unit) {
            $this->db->where('u.unit_kerja', $admin_unit);
        }

        $this->db->order_by('a.tanggal', 'DESC');
        $this->db->order_by('u.nama', 'ASC');
        $this->db->order_by('a.jam_mulai', 'ASC');

        return $this->db->get()->result();
    }

    public function tambah($data)
    {
        return $this->db->insert('aktivitas', $data);
    }

    public function get_by_id($id, $user_id = null)
    {
        $this->db->where('id', $id);
        if ($user_id) {
            $this->db->where('user_id', $user_id);
        }
        return $this->db->get('aktivitas')->row();
    }

    public function update($id, $data, $user_id = null)
    {
        $this->db->where('id', $id);
        if ($user_id) {
            $this->db->where('user_id', $user_id);
        }
        return $this->db->update('aktivitas', $data);
    }

    public function hapus($id, $user_id = null)
    {
        $this->db->where('id', $id);
        if ($user_id) {
            $this->db->where('user_id', $user_id);
        }
        
        // Get foto before delete to unlink
        $row = $this->db->get('aktivitas')->row();
        if ($row && !empty($row->bukti_foto)) {
            $path = FCPATH . 'uploads/aktivitas/' . $row->bukti_foto;
            if (file_exists($path)) {
                @unlink($path);
            }
        }
        
        $this->db->where('id', $id);
        if ($user_id) {
            $this->db->where('user_id', $user_id);
        }
        return $this->db->delete('aktivitas');
    }

    public function hapus_by_ids($ids)
    {
        if (empty($ids)) return false;

        $this->db->where_in('id', $ids);
        $items = $this->db->get('aktivitas')->result();
        
        foreach ($items as $row) {
            if (!empty($row->bukti_foto)) {
                $path = FCPATH . 'uploads/aktivitas/' . $row->bukti_foto;
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
        }

        $this->db->where_in('id', $ids);
        return $this->db->delete('aktivitas');
    }
}
