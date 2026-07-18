<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shift_model extends CI_Model {

    private $table_shift = 'shift';
    private $table_user_shift = 'user_shift';

    // === MANAJEMEN MASTER SHIFT ===
    
    public function get_all_shift()
    {
        $this->db->order_by('nama_shift', 'ASC');
        return $this->db->get($this->table_shift)->result();
    }

    public function get_shift_by_id($id)
    {
        return $this->db->get_where($this->table_shift, ['id' => $id])->row();
    }

    public function insert_shift($data)
    {
        return $this->db->insert($this->table_shift, $data);
    }

    public function update_shift($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table_shift, $data);
    }

    public function delete_shift($id)
    {
        return $this->db->where('id', $id)->delete($this->table_shift);
    }

    // === MANAJEMEN JADWAL SHIFT KARYAWAN ===
    
    public function assign_shift($user_id, $shift_id, $hari_array)
    {
        if (!is_array($hari_array)) return false;

        foreach ($hari_array as $hari) {
            // Check if exist
            $exist = $this->db->get_where($this->table_user_shift, [
                'user_id' => $user_id,
                'hari' => $hari
            ])->row();
            
            if ($exist) {
                // Update
                $this->db->where('id', $exist->id)->update($this->table_user_shift, ['shift_id' => $shift_id]);
            } else {
                // Insert
                $this->db->insert($this->table_user_shift, [
                    'user_id' => $user_id,
                    'shift_id' => $shift_id,
                    'hari' => $hari
                ]);
            }
        }
        return true;
    }

    public function get_jadwal_by_id($id)
    {
        $this->db->select('user_shift.*, users.nama, shift.nama_shift');
        $this->db->join('users', 'users.id = user_shift.user_id');
        $this->db->join('shift', 'shift.id = user_shift.shift_id');
        return $this->db->get_where($this->table_user_shift, ['user_shift.id' => $id])->row();
    }

    public function update_jadwal($id, $shift_id, $hari)
    {
        return $this->db->where('id', $id)->update($this->table_user_shift, [
            'shift_id' => $shift_id,
            'hari' => $hari
        ]);
    }

    public function delete_jadwal($id)
    {
        return $this->db->where('id', $id)->delete($this->table_user_shift);
    }

    public function get_jadwal_by_user($user_id)
    {
        $this->db->select('user_shift.*, shift.nama_shift, shift.jam_masuk, shift.jam_pulang, shift.keterangan');
        $this->db->join('shift', 'shift.id = user_shift.shift_id');
        $this->db->where('user_shift.user_id', $user_id);
        $this->db->order_by('user_shift.hari', 'ASC');
        return $this->db->get($this->table_user_shift)->result();
    }
    
    public function get_all_jadwal($unit_kerja = null)
    {
        $this->db->select('user_shift.*, users.nama, users.unit_kerja, shift.nama_shift, shift.jam_masuk, shift.jam_pulang');
        $this->db->join('users', 'users.id = user_shift.user_id');
        $this->db->join('shift', 'shift.id = user_shift.shift_id');
        
        if ($unit_kerja) {
            $this->db->where('users.unit_kerja', $unit_kerja);
        }
        
        $this->db->order_by('users.nama', 'ASC');
        $this->db->order_by('user_shift.hari', 'ASC');
        return $this->db->get($this->table_user_shift)->result();
    }

    // Get current shift for attendance processing
    public function get_shift_hari_ini($user_id, $tanggal = null)
    {
        if (!$tanggal) $tanggal = date('Y-m-d');
        $hari_ini = date('N', strtotime($tanggal)); // 1 (for Monday) through 7 (for Sunday)
        
        $this->db->select('shift.*');
        $this->db->join('shift', 'shift.id = user_shift.shift_id');
        $this->db->where('user_shift.user_id', $user_id);
        $this->db->where('user_shift.hari', $hari_ini);
        return $this->db->get($this->table_user_shift)->row();
    }
}
