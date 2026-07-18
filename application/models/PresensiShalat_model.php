<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PresensiShalat_model extends CI_Model {

    private $table = 'presensi_shalat';

    /**
     * Cek apakah user sudah absen shalat hari ini untuk jenis tertentu
     */
    public function get_absen_shalat_hari_ini($user_id, $jenis_shalat)
    {
        return $this->db->get_where($this->table, [
            'user_id'       => $user_id,
            'tanggal'       => date('Y-m-d'),
            'jenis_shalat'  => $jenis_shalat
        ])->row();
    }

    /**
     * Ambil semua absen shalat hari ini untuk user
     */
    public function get_semua_shalat_hari_ini($user_id)
    {
        return $this->db->get_where($this->table, [
            'user_id' => $user_id,
            'tanggal' => date('Y-m-d')
        ])->result();
    }

    /**
     * Simpan absen shalat
     */
    public function absen_shalat($data)
    {
        return $this->db->insert($this->table, [
            'user_id'        => $data['user_id'],
            'tanggal'        => date('Y-m-d'),
            'jenis_shalat'   => $data['jenis_shalat'],
            'jam_absen'      => date('H:i:s'),
            'latitude'       => isset($data['latitude']) ? $data['latitude'] : null,
            'longitude'      => isset($data['longitude']) ? $data['longitude'] : null,
            'lokasi_shalat'  => isset($data['lokasi_shalat']) ? $data['lokasi_shalat'] : null,
            'alasan'         => isset($data['alasan']) ? $data['alasan'] : null,
            'status'         => $data['status'],
            'created_at'     => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Rekap semua presensi shalat (join users) dengan filter
     */
    public function get_all_presensi_shalat($tanggal_dari = null, $tanggal_sampai = null, $user_id = null, $jenis = null, $unit_kerja = null)
    {
        $this->db->select('presensi_shalat.*, users.nama, users.user, users.jabatan, users.unit_kerja');
        $this->db->join('users', 'users.id = presensi_shalat.user_id');

        if ($tanggal_dari && $tanggal_sampai) {
            $this->db->where('presensi_shalat.tanggal >=', $tanggal_dari);
            $this->db->where('presensi_shalat.tanggal <=', $tanggal_sampai);
        }

        if ($user_id) {
            $this->db->where('presensi_shalat.user_id', $user_id);
        }

        if ($jenis) {
            $this->db->where('presensi_shalat.jenis_shalat', $jenis);
        }

        if ($unit_kerja) {
            $this->db->where('users.unit_kerja', $unit_kerja);
        }

        $this->db->order_by('presensi_shalat.tanggal', 'DESC');
        $this->db->order_by('presensi_shalat.jenis_shalat', 'ASC');
        return $this->db->get($this->table)->result();
    }

    /**
     * Riwayat shalat per user
     */
    public function get_riwayat_shalat($user_id, $bulan = null, $tahun = null)
    {
        $this->db->where('user_id', $user_id);

        if ($bulan && $tahun) {
            $this->db->where('MONTH(tanggal)', $bulan);
            $this->db->where('YEAR(tanggal)', $tahun);
        }

        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('jenis_shalat', 'ASC');
        return $this->db->get($this->table)->result();
    }

    /**
     * Hapus berdasarkan array ID
     */
    public function hapus_by_ids($ids)
    {
        if (empty($ids)) return false;
        $this->db->where_in('id', $ids);
        return $this->db->delete($this->table);
    }
}
