<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class HariLibur_model extends CI_Model {

    private $table = 'hari_libur';

    /**
     * Ambil semua hari libur dalam bulan & tahun tertentu
     */
    public function get_by_bulan($bulan, $tahun)
    {
        $this->db->where('MONTH(tanggal)', $bulan);
        $this->db->where('YEAR(tanggal)', $tahun);
        $this->db->order_by('tanggal', 'ASC');
        return $this->db->get($this->table)->result();
    }

    /**
     * Ambil hari libur berdasarkan tanggal
     */
    public function get_by_tanggal($tanggal)
    {
        return $this->db->get_where($this->table, ['tanggal' => $tanggal])->row();
    }

    /**
     * Cek apakah tanggal tertentu adalah hari libur atau weekend
     * Return: false jika hari kerja, atau string keterangan jika libur
     */
    public function cek_libur($tanggal = null)
    {
        if (!$tanggal) $tanggal = date('Y-m-d');
        
        $this->load->model('Setting_model');
        $libur_mingguan = $this->Setting_model->get_hari_libur_mingguan();

        // Cek hari libur rutin mingguan
        $hari_indonesia = [
            0 => 'Hari Minggu',
            1 => 'Hari Senin',
            2 => 'Hari Selasa',
            3 => 'Hari Rabu',
            4 => 'Hari Kamis',
            5 => 'Hari Jumat',
            6 => 'Hari Sabtu'
        ];

        $hari = date('w', strtotime($tanggal));
        if (in_array((string)$hari, $libur_mingguan)) {
            return $hari_indonesia[$hari];
        }

        // Cek tabel hari libur
        $libur = $this->get_by_tanggal($tanggal);
        if ($libur) return $libur->keterangan;

        return false;
    }

    /**
     * Tambah hari libur baru
     */
    public function create($tanggal, $keterangan, $tipe = 'custom')
    {
        return $this->db->insert($this->table, [
            'tanggal'    => $tanggal,
            'keterangan' => $keterangan,
            'tipe'       => $tipe,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Hapus hari libur
     */
    public function delete($id)
    {
        return $this->db->where('id', $id)->delete($this->table);
    }

    /**
     * Ambil semua hari libur (untuk export/listing)
     */
    public function get_all()
    {
        $this->db->order_by('tanggal', 'ASC');
        return $this->db->get($this->table)->result();
    }

    /**
     * Ambil map tanggal => keterangan untuk bulan tertentu (untuk kalender)
     */
    public function get_map_bulan($bulan, $tahun)
    {
        $list = $this->get_by_bulan($bulan, $tahun);
        $map = [];
        foreach ($list as $item) {
            $day = (int)date('j', strtotime($item->tanggal));
            $map[$day] = $item;
        }
        return $map;
    }

    /**
     * Hitung jumlah hari libur nasional di tahun tertentu
     */
    public function count_nasional_by_tahun($tahun)
    {
        $this->db->where('YEAR(tanggal)', $tahun);
        $this->db->where('tipe', 'nasional');
        return $this->db->count_all_results($this->table);
    }

    /**
     * Sinkronisasi data libur nasional dari API ke database, dengan fallback ke config lokal.
     * Menghapus data libur nasional lama untuk tahun tersebut lalu mengimpor yang baru.
     * 
     * @param int $tahun Tahun yang akan disinkronkan
     * @return int Jumlah data yang berhasil diimpor
     */
    public function sync_libur_nasional($tahun)
    {
        $list = null;

        // 1. Coba ambil dari API Hari Libur Indonesia
        $url = "https://api-hari-libur.vercel.app/api?year=" . $tahun;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5); // 5 detik timeout
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($http_code == 200 && $response) {
            $data = json_decode($response, true);
            if (isset($data['status']) && $data['status'] === true && !empty($data['data'])) {
                $list = [];
                foreach ($data['data'] as $item) {
                    if (isset($item['date']) && isset($item['description'])) {
                        $list[] = [
                            'tanggal' => $item['date'],
                            'keterangan' => $item['description']
                        ];
                    }
                }
            }
        }

        // 2. Jika API gagal, gunakan fallback dari config lokal
        if (empty($list)) {
            $CI =& get_instance();
            $CI->config->load('LiburNasional_data', true);
            $all_data = $CI->config->item('libur_nasional', 'LiburNasional_data');

            if (isset($all_data[$tahun]) && !empty($all_data[$tahun])) {
                $list = $all_data[$tahun];
            } else {
                // Fallback libur nasional berulang dengan tanggal tetap (standar)
                $list = [
                    ['tanggal' => "{$tahun}-01-01", 'keterangan' => 'Tahun Baru Masehi'],
                    ['tanggal' => "{$tahun}-05-01", 'keterangan' => 'Hari Buruh Internasional'],
                    ['tanggal' => "{$tahun}-06-01", 'keterangan' => 'Hari Lahir Pancasila'],
                    ['tanggal' => "{$tahun}-08-17", 'keterangan' => 'Hari Kemerdekaan RI'],
                    ['tanggal' => "{$tahun}-12-25", 'keterangan' => 'Hari Raya Natal']
                ];
            }
        }

        // Hapus data libur nasional lama untuk tahun ini agar tidak ada data yang salah/double
        $this->db->where('YEAR(tanggal)', $tahun);
        $this->db->where('tipe', 'nasional');
        $this->db->delete($this->table);

        $inserted = 0;
        foreach ($list as $item) {
            $this->db->insert($this->table, [
                'tanggal'    => $item['tanggal'],
                'keterangan' => $item['keterangan'],
                'tipe'       => 'nasional',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            $inserted++;
        }

        return $inserted;
    }

    /**
     * Pastikan data libur nasional sudah tersinkronisasi untuk tahun tertentu.
     * Jika belum ada data sama sekali di database, otomatis sync dari API/Config.
     * 
     * @param int $tahun Tahun yang dicek
     * @return int Jumlah data baru yang ditambahkan (0 jika sudah ada)
     */
    public function ensure_synced($tahun)
    {
        // Cek apakah data libur nasional tahun ini sudah ada di database
        $this->db->where('YEAR(tanggal)', $tahun);
        $this->db->where('tipe', 'nasional');
        $count = $this->db->count_all_results($this->table);

        // Jika belum ada data sama sekali, otomatis jalankan sync
        if ($count === 0) {
            return $this->sync_libur_nasional($tahun);
        }
        
        return 0;
    }

    /**
     * Ambil daftar tahun yang tersedia di config libur nasional
     * 
     * @return array List tahun yang memiliki data
     */
    public function get_tahun_tersedia()
    {
        $CI =& get_instance();
        $CI->config->load('LiburNasional_data', true);
        $all_data = $CI->config->item('libur_nasional', 'LiburNasional_data');
        
        if (!is_array($all_data)) return [];
        return array_keys($all_data);
    }
}
