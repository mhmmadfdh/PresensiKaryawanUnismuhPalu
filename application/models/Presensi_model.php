<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Presensi_model extends CI_Model {

    private $table = 'presensi';

    public function get_presensi_hari_ini($user_id)
    {
        return $this->db->get_where($this->table, [
            'user_id' => $user_id,
            'tanggal' => date('Y-m-d')
        ])->row();
    }

    // Hitung jarak (meter) antara dua koordinat menggunakan Haversine formula
    public function hitung_jarak($lat1, $lon1, $lat2, $lon2)
    {
        $R = 6371000; // radius bumi dalam meter
        $phi1 = deg2rad($lat1);
        $phi2 = deg2rad($lat2);
        $dphi = deg2rad($lat2 - $lat1);
        $dlam = deg2rad($lon2 - $lon1);
        $a = sin($dphi/2)**2 + cos($phi1) * cos($phi2) * sin($dlam/2)**2;
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return (int)round($R * $c);
    }

    public function absen_masuk($user_id, $foto = null, $latitude = null, $longitude = null, $jarak = null)
    {
        $this->load->model('Setting_model');
        $this->load->model('Shift_model');

        $shift = $this->Shift_model->get_shift_hari_ini($user_id);
        $jam_sekarang = date('H:i:s');
        $waktu_sekarang = strtotime($jam_sekarang);
        
        $presensi_hari_ini = $this->get_presensi_hari_ini($user_id);
        if ($presensi_hari_ini && in_array(strtoupper($presensi_hari_ini->status), ['CUTI', 'DINAS LUAR'])) {
            return ['status' => false, 'pesan' => 'Anda sedang dalam status ' . $presensi_hari_ini->status . '. Anda tidak perlu melakukan presensi kantor.'];
        }

        if ($shift) {
            $batas_masuk = $shift->jam_masuk;
            $waktu_mulai_shift = strtotime($batas_masuk);
            
            // Aturan 1: Tidak bisa absen masuk jika terlalu cepat (misal lebih dari 4 jam sebelum shift dimulai)
            if ($waktu_sekarang < ($waktu_mulai_shift - 14400)) {
                return ['status' => false, 'pesan' => 'Belum waktunya absen masuk! Jadwal shift Anda dimulai pukul ' . date('H:i', $waktu_mulai_shift)];
            }

            // Aturan 2: Tidak bisa absen masuk jika shift sudah hampir selesai
            $waktu_selesai_shift = strtotime($shift->jam_pulang);
            if ($waktu_selesai_shift < $waktu_mulai_shift) {
                $waktu_selesai_shift += 86400; // +1 hari
            }

            if ($waktu_sekarang > ($waktu_selesai_shift - 3600)) {
                return ['status' => false, 'pesan' => 'Jadwal shift Anda sudah berakhir/hampir berakhir hari ini. Anda tidak dapat absen masuk.'];
            }
            $batas_masuk = $shift->jam_masuk;
        } else {
            // Cek apakah karyawan ini terdaftar di sistem shift?
            $any_shift = $this->Shift_model->get_jadwal_by_user($user_id);
            if (empty($any_shift)) {
                // KARYAWAN REGULER (Tanpa jadwal shift sama sekali)
                $batas_masuk = $this->Setting_model->get_jam_masuk();
            } else {
                // KARYAWAN SHIFT (Tapi hari ini tidak ada jadwal)
                return ['status' => false, 'pesan' => 'Anda tidak memiliki jadwal shift pada hari ini.'];
            }
        }

        $status = ($waktu_sekarang > strtotime($batas_masuk)) ? 'Terlambat' : 'Hadir';

        $insert = $this->db->insert($this->table, [
            'user_id'    => $user_id,
            'tanggal'    => date('Y-m-d'),
            'jam_masuk'  => $jam_sekarang,
            'status'     => $status,
            'latitude'   => $latitude,
            'longitude'  => $longitude,
            'foto_masuk' => $foto,
            'jarak_masuk'=> $jarak,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        return ['status' => $insert, 'pesan' => ''];
    }

    public function absen_pulang($user_id, $foto = null, $latitude = null, $longitude = null, $jarak = null)
    {
        $this->load->model('Setting_model');
        $this->load->model('Shift_model');

        $shift = $this->Shift_model->get_shift_hari_ini($user_id);
        $jam_sekarang = date('H:i:s');
        $waktu_sekarang = strtotime($jam_sekarang);

        if ($shift) {
            $batas_pulang = $shift->jam_pulang;
            $waktu_selesai_shift = strtotime($batas_pulang);
            $waktu_mulai_shift = strtotime($shift->jam_masuk);

            if ($waktu_selesai_shift < $waktu_mulai_shift) {
                $waktu_selesai_shift += 86400; // Handle cross midnight
            }
            
            // Aturan 3: Tidak bisa absen pulang jika sudah lewat sangat lama dari jam shift
            if ($waktu_sekarang > ($waktu_selesai_shift + 28800)) {
                return ['status' => false, 'pesan' => 'Jadwal shift Anda sudah lama berakhir. Anda tidak dapat melakukan absen pulang untuk shift ini.'];
            }
        } else {
            // Cek apakah karyawan ini terdaftar di sistem shift?
            $any_shift = $this->Shift_model->get_jadwal_by_user($user_id);
            if (empty($any_shift)) {
                // KARYAWAN REGULER
                $batas_pulang = $this->Setting_model->get_jam_pulang();
            } else {
                // KARYAWAN SHIFT (Tapi hari ini tidak ada jadwal)
                return ['status' => false, 'pesan' => 'Anda tidak memiliki jadwal shift pada hari ini.'];
            }
        }

        $presensi_hari_ini = $this->get_presensi_hari_ini($user_id);
        
        if (!$presensi_hari_ini) {
            return ['status' => false, 'pesan' => 'Anda belum melakukan absen masuk hari ini.'];
        }
        
        if (in_array(strtoupper($presensi_hari_ini->status), ['CUTI', 'DINAS LUAR'])) {
            return ['status' => false, 'pesan' => 'Anda sedang dalam status ' . $presensi_hari_ini->status . '. Anda tidak perlu melakukan presensi pulang.'];
        }

        // Cek syarat minimal jam kerja
        $waktu_masuk = strtotime($presensi_hari_ini->jam_masuk);
        
        // Handle cross day if user shifts overlap midnight (very basic handler)
        if ($waktu_sekarang < $waktu_masuk) {
            $waktu_sekarang += 86400;
        }
        
        $selisih_jam = ($waktu_sekarang - $waktu_masuk) / 3600;
        
        $target_durasi = 8;
        if ($shift) {
            $target_durasi = (strtotime($shift->jam_pulang) - strtotime($shift->jam_masuk)) / 3600;
            if ($target_durasi < 0) $target_durasi += 24; 
        }

        if ($selisih_jam >= 8) {
            $status_pulang = 'Jam Kerja Terpenuhi';
        } else if ($selisih_jam >= 6) {
            $status_pulang = 'Jam Kerja Efektif';
        } else if ($selisih_jam < $target_durasi) {
            $status_pulang = 'Jam Kerja Tidak Terpenuhi';
        } else {
            // Compare string to avoid cross day issue if using simple time
            if ($jam_sekarang < $batas_pulang && $waktu_sekarang < ($waktu_masuk + 86400)) {
                $status_pulang = 'Pulang Cepat';
            } else {
                $status_pulang = 'Lembur';
            }
        }

        $update = $this->db->where([
            'user_id' => $user_id,
            'tanggal' => date('Y-m-d')
        ])->update($this->table, [
            'jam_pulang'    => $jam_sekarang,
            'status_pulang' => $status_pulang,
            'foto_pulang'   => $foto,
            'jarak_pulang'  => $jarak,
        ]);

        $hours = floor($selisih_jam);
        $minutes = round(($selisih_jam - $hours) * 60);
        $durasi_str = "{$hours} jam {$minutes} menit";

        $is_efektif = in_array($status_pulang, ['Jam Kerja Terpenuhi', 'Jam Kerja Efektif', 'Lembur']);
        $status_efektif = $is_efektif ? 'Efektif' : 'Tidak Efektif';
        
        return [
            'status' => $update, 
            'pesan' => '',
            'total_jam_kerja' => $durasi_str,
            'status_pulang' => $status_pulang,
            'status_efektif' => $status_efektif
        ];
    }

    public function get_riwayat($user_id, $bulan = null, $tahun = null)
    {
        $this->db->where('user_id', $user_id);

        if ($bulan && $tahun) {
            $this->db->where('MONTH(tanggal)', $bulan);
            $this->db->where('YEAR(tanggal)', $tahun);
        }

        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get($this->table)->result();
    }

    public function hapus_semua()
    {
        return $this->db->empty_table($this->table);
    }

    public function hapus_by_ids($ids)
    {
        if (empty($ids)) return false;
        $this->db->where_in('id', $ids);
        return $this->db->delete($this->table);
    }

    public function get_all_presensi($tanggal_dari = null, $tanggal_sampai = null, $user_id = null, $unit_kerja = null)
    {
        $this->db->select('presensi.*, users.nama, users.user, users.jabatan, users.unit_kerja');
        $this->db->join('users', 'users.id = presensi.user_id');

        if ($tanggal_dari && $tanggal_sampai) {
            $this->db->where('presensi.tanggal >=', $tanggal_dari);
            $this->db->where('presensi.tanggal <=', $tanggal_sampai);
        }

        if ($user_id) {
            $this->db->where('presensi.user_id', $user_id);
        }

        if ($unit_kerja) {
            $this->db->where('users.unit_kerja', $unit_kerja);
        }

        $this->db->order_by('presensi.tanggal', 'DESC');
        return $this->db->get($this->table)->result();
    }

    public function count_hadir_hari_ini($unit_kerja = null)
    {
        $this->db->where('tanggal', date('Y-m-d'))
                 ->where('jam_masuk IS NOT NULL');
                 
        if ($unit_kerja) {
            $this->db->join('users', 'users.id = presensi.user_id');
            $this->db->where('users.unit_kerja', $unit_kerja);
        }
        
        return $this->db->count_all_results($this->table);
    }

    public function count_terlambat_hari_ini($unit_kerja = null)
    {
        $this->db->where('tanggal', date('Y-m-d'))
                 ->where('presensi.status', 'Terlambat');
                 
        if ($unit_kerja) {
            $this->db->join('users', 'users.id = presensi.user_id');
            $this->db->where('users.unit_kerja', $unit_kerja);
        }
        
        return $this->db->count_all_results($this->table);
    }

    public function get_grafik_bulanan($tahun = null, $unit_kerja = null)
    {
        if (!$tahun) $tahun = date('Y');

        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $this->db->from($this->table);
            $this->db->join('users', 'users.id = presensi.user_id');
            $this->db->where('MONTH(presensi.tanggal)', $i);
            $this->db->where('YEAR(presensi.tanggal)', $tahun);
            $this->db->where('presensi.status', 'Hadir');
            if ($unit_kerja) {
                $this->db->where('users.unit_kerja', $unit_kerja);
            }
            $hadir = $this->db->count_all_results();

            $this->db->from($this->table);
            $this->db->join('users', 'users.id = presensi.user_id');
            $this->db->where('MONTH(presensi.tanggal)', $i);
            $this->db->where('YEAR(presensi.tanggal)', $tahun);
            $this->db->where('presensi.status', 'Terlambat');
            if ($unit_kerja) {
                $this->db->where('users.unit_kerja', $unit_kerja);
            }
            $terlambat = $this->db->count_all_results();

            $data[] = [
                'bulan'     => $i,
                'hadir'     => $hadir,
                'terlambat' => $terlambat
            ];
        }
        return $data;
    }

    public function get_grafik_harian($bulan = null, $tahun = null, $unit_kerja = null)
    {
        if (!$bulan) $bulan = date('m');
        if (!$tahun) $tahun = date('Y');

        $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $data = [];

        for ($i = 1; $i <= $jumlah_hari; $i++) {
            $tanggal = sprintf('%04d-%02d-%02d', $tahun, $bulan, $i);

            $this->db->from($this->table);
            $this->db->join('users', 'users.id = presensi.user_id');
            $this->db->where('presensi.tanggal', $tanggal);
            $this->db->where('presensi.status', 'Hadir');
            if ($unit_kerja) {
                $this->db->where('users.unit_kerja', $unit_kerja);
            }
            $hadir = $this->db->count_all_results();

            $this->db->from($this->table);
            $this->db->join('users', 'users.id = presensi.user_id');
            $this->db->where('presensi.tanggal', $tanggal);
            $this->db->where('presensi.status', 'Terlambat');
            if ($unit_kerja) {
                $this->db->where('users.unit_kerja', $unit_kerja);
            }
            $terlambat = $this->db->count_all_results();

            $data[] = [
                'tanggal'   => $i,
                'hadir'     => $hadir,
                'terlambat' => $terlambat
            ];
        }
        return $data;
    }

    public function inject_presensi_batch($user_id, $tanggal_mulai, $tanggal_selesai, $status)
    {
        $start = new DateTime($tanggal_mulai);
        $end = new DateTime($tanggal_selesai ?: $tanggal_mulai);
        $end->modify('+1 day');
        
        $interval = new DateInterval('P1D');
        $period = new DatePeriod($start, $interval, $end);

        $this->load->model('HariLibur_model');

        foreach ($period as $date) {
            $tanggal = $date->format('Y-m-d');
            
            // Skip jika hari tersebut adalah hari libur (weekend atau libur nasional)
            if ($this->HariLibur_model->cek_libur($tanggal)) {
                continue;
            }

            // Check if record exists
            $existing = $this->db->where(['user_id' => $user_id, 'tanggal' => $tanggal])->get($this->table)->row();
            
            if ($existing) {
                // Update
                $this->db->where('id', $existing->id)->update($this->table, [
                    'status' => $status,
                    'jam_masuk' => '00:00:01', // Set dummy time so count_hadir queries detect it's filled
                    'jam_pulang' => '00:00:02',
                    'status_pulang' => $status
                ]);
            } else {
                // Insert
                $this->db->insert($this->table, [
                    'user_id' => $user_id,
                    'tanggal' => $tanggal,
                    'jam_masuk' => '00:00:01',
                    'jam_pulang' => '00:00:02',
                    'status' => $status,
                    'status_pulang' => $status,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
        }
    }
}
