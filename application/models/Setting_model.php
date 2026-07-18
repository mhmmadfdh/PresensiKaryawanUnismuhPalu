<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model {

    private $table = 'settings';

    public function get($key)
    {
        $row = $this->db->get_where($this->table, ['setting_key' => $key])->row();
        return $row ? $row->setting_value : null;
    }

    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    public function set($key, $value)
    {
        $exists = $this->db->get_where($this->table, ['setting_key' => $key])->row();
        if ($exists) {
            return $this->db->where('setting_key', $key)->update($this->table, [
                'setting_value' => $value,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            return $this->db->insert($this->table, [
                'setting_key' => $key,
                'setting_value' => $value,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    public function get_jam_masuk()
    {
        $val = $this->get('jam_masuk');
        return $val ?: '08:00';
    }

    public function get_jam_pulang()
    {
        $val = $this->get('jam_pulang');
        return $val ?: '17:00';
    }

     public function get_hari_libur_mingguan()
    {
        $val = $this->get('hari_libur_mingguan');
        if ($val !== null) {
            $arr = json_decode($val, true);
            if (is_array($arr)) return $arr;
        }
        // Jika belum diset, default libur adalah Minggu(0) dan Sabtu(6)
        return ['0', '6'];
    }

    public function is_fitur_shalat_aktif()
    {
        $val = $this->get('fitur_shalat_aktif');
        return ($val !== null ? $val : '1') === '1';
    }

    public function get_jam_shalat()
    {
        return [
            'dzuhur' => [
                'mulai'   => $this->get('jam_mulai_dzuhur') ?: '11:30',
                'selesai' => $this->get('jam_selesai_dzuhur') ?: '13:00',
            ],
            'ashar' => [
                'mulai'   => $this->get('jam_mulai_ashar') ?: '15:00',
                'selesai' => $this->get('jam_selesai_ashar') ?: '16:30',
            ],
        ];
    }
}
