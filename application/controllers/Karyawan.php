<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Karyawan extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->cek_role(['admin', 'admin_unit', 'karyawan']);
        $this->load->model('Presensi_model');
        $this->load->model('Setting_model');
        $this->load->model('HariLibur_model');
        $this->load->model('PresensiShalat_model');
        $this->load->model('Cuti_model');
        $this->load->model('Dinas_model');
        $this->load->model('User_model');
        $this->load->model('Aktivitas_model');
    }

    public function fix_db() {
        $this->db->query("ALTER TABLE presensi MODIFY status ENUM('Hadir', 'Terlambat', 'Alpha', 'Izin') NOT NULL DEFAULT 'Alpha'");
        $this->db->query("UPDATE presensi SET status = 'Izin' WHERE status = ''");
        echo "DB Fixed";
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['user'] = (object) [
            'nama'    => $this->session->userdata('nama'),
            'jabatan' => $this->session->userdata('jabatan'),
            'user'     => $this->session->userdata('user')
        ];
        $data['presensi']    = $this->Presensi_model->get_presensi_hari_ini($this->session->userdata('user_id'));
        $data['batas_masuk'] = $this->Setting_model->get_jam_masuk();
        $data['jam_pulang']  = $this->Setting_model->get_jam_pulang();
        $data['wajib_selfie']= $this->Setting_model->get('wajib_selfie') ?? '1';
        $data['wajib_lokasi']= $this->Setting_model->get('wajib_lokasi') ?? '1';

        // Cek hari libur / weekend
        $data['hari_libur'] = $this->HariLibur_model->cek_libur(date('Y-m-d'));

        // Data shalat
        $data['fitur_shalat_aktif'] = $this->Setting_model->is_fitur_shalat_aktif();
        log_message('error', 'DEBUG: fitur_shalat_aktif is: ' . ($data['fitur_shalat_aktif'] ? 'TRUE' : 'FALSE'));
        $data['jam_shalat'] = $this->Setting_model->get_jam_shalat();
        $data['shalat_hari_ini'] = [];
        if ($data['fitur_shalat_aktif']) {
            $shalat_records = $this->PresensiShalat_model->get_semua_shalat_hari_ini($this->session->userdata('user_id'));
            foreach ($shalat_records as $s) {
                $data['shalat_hari_ini'][$s->jenis_shalat] = $s;
            }
        }

        // Data cuti & dinas
        $data['cuti_pending'] = $this->Cuti_model->get_pending_count($this->session->userdata('user_id'));
        $data['dinas_pending'] = $this->Dinas_model->get_pending_count($this->session->userdata('user_id'));

        // Aktivitas cooldown logic untuk Dashboard
        $data['is_allowed_to_add_aktivitas'] = false;
        $data['aktivitas_cooldown_message'] = 'Anda belum absen masuk.';

        if ($data['presensi'] && $data['presensi']->jam_masuk && !in_array(strtoupper($data['presensi']->status), ['CUTI', 'DINAS LUAR'])) {
            $waktu_sekarang = time();
            $jam_masuk = strtotime(date('Y-m-d') . ' ' . $data['presensi']->jam_masuk);
            $aktivitas_hari_ini = $this->Aktivitas_model->get_by_user_tanggal($this->session->userdata('user_id'), date('Y-m-d'));
            
            // Aturan Dinamis: Ambil dari database (default 2 jam)
            $cooldown_jam = (float)($this->Setting_model->get('cooldown_jam_aktivitas') ?? 2);
            $waktu_bisa_input_masuk = $jam_masuk + ($cooldown_jam * 3600);
            
            if ($waktu_sekarang < $waktu_bisa_input_masuk) {
                // Belum melewati jeda waktu tunggu
                $data['is_allowed_to_add_aktivitas'] = false;
                $data['aktivitas_cooldown_message'] = 'Terkunci. Bisa input pukul ' . date('H:i', $waktu_bisa_input_masuk);
            } else {
                // Sudah lewat 2 jam dari absen masuk, sekarang cek aktivitas sebelumnya
                if (empty($aktivitas_hari_ini)) {
                    $data['is_allowed_to_add_aktivitas'] = true;
                    $data['aktivitas_cooldown_message'] = 'Input laporan kegiatan harian';
                } else {
                    $aktivitas_terakhir = end($aktivitas_hari_ini);
                    $jam_selesai_terakhir = strtotime($aktivitas_terakhir->tanggal . ' ' . $aktivitas_terakhir->jam_selesai);
                    if (!$jam_selesai_terakhir || $jam_selesai_terakhir < $jam_masuk) {
                         $jam_selesai_terakhir = strtotime($aktivitas_terakhir->created_at);
                    }
                    $waktu_bisa_input_lanjutan = $jam_selesai_terakhir + (30 * 60); // 30 mins from last activity
                    
                    if ($waktu_sekarang >= $waktu_bisa_input_lanjutan) {
                        $data['is_allowed_to_add_aktivitas'] = true;
                        $data['aktivitas_cooldown_message'] = 'Input laporan kegiatan harian baru';
                    } else {
                        $data['is_allowed_to_add_aktivitas'] = false;
                        $data['aktivitas_cooldown_message'] = 'Terkunci. Bisa input pukul ' . date('H:i', $waktu_bisa_input_lanjutan);
                    }
                }
            }
        }

        $data['page']        = 'karyawan/dashboard';
        $this->load->view('template', $data);
    }

    // Simpan foto selfie dari base64 data URL (dengan kompresi otomatis)
    private function simpan_foto($base64_data, $suffix = 'masuk')
    {
        if (empty($base64_data) || strpos($base64_data, 'data:image') === false) {
            return null;
        }

        // Ambil data binary dari base64
        $image_parts  = explode(';base64,', $base64_data);
        $image_base64 = base64_decode($image_parts[1]);

        $filename  = date('Ymd_His') . '_' . $this->session->userdata('user_id') . '_' . $suffix . '.jpg';
        $filepath  = FCPATH . 'uploads/selfie/' . $filename;

        // Kompresi gambar menggunakan GD Library
        $source_image = @imagecreatefromstring($image_base64);
        if ($source_image) {
            $orig_width  = imagesx($source_image);
            $orig_height = imagesy($source_image);

            // Resize ke max 800px (menjaga aspect ratio)
            $max_dimension = 800;
            $quality = 60; // Kualitas JPEG (1-100, lebih rendah = lebih kecil)

            if ($orig_width > $max_dimension || $orig_height > $max_dimension) {
                if ($orig_width >= $orig_height) {
                    $new_width  = $max_dimension;
                    $new_height = (int) round($orig_height * ($max_dimension / $orig_width));
                } else {
                    $new_height = $max_dimension;
                    $new_width  = (int) round($orig_width * ($max_dimension / $orig_height));
                }
            } else {
                // Gambar sudah kecil, tetap kompres kualitas saja
                $new_width  = $orig_width;
                $new_height = $orig_height;
            }

            // Buat canvas baru dan resize
            $resized = imagecreatetruecolor($new_width, $new_height);

            // Preserve transparency jika ada (untuk PNG input)
            imagealphablending($resized, false);
            imagesavealpha($resized, true);

            imagecopyresampled($resized, $source_image, 0, 0, 0, 0, $new_width, $new_height, $orig_width, $orig_height);

            // Simpan sebagai JPEG terkompresi
            $saved = imagejpeg($resized, $filepath, $quality);

            // Bersihkan memori
            imagedestroy($source_image);
            imagedestroy($resized);

            if ($saved) {
                return $filename;
            }
        } else {
            // Fallback: simpan tanpa kompresi jika GD gagal
            if (file_put_contents($filepath, $image_base64)) {
                return $filename;
            }
        }

        return null;
    }

    // Validasi lokasi vs koordinat kantor
    private function validasi_lokasi($lat, $lng)
    {
        $kantor_lat  = (float)($this->Setting_model->get('kantor_latitude')  ?: -6.2);
        $kantor_lng  = (float)($this->Setting_model->get('kantor_longitude') ?: 106.8);
        $radius      = (int)($this->Setting_model->get('radius_meter')       ?: 200);

        $jarak = $this->Presensi_model->hitung_jarak($lat, $lng, $kantor_lat, $kantor_lng);

        return [
            'valid' => ($jarak <= $radius),
            'jarak' => $jarak,
            'radius'=> $radius
        ];
    }

    public function absen_masuk()
    {
        $user_id      = $this->session->userdata('user_id');
        $presensi     = $this->Presensi_model->get_presensi_hari_ini($user_id);
        $wajib_selfie = $this->Setting_model->get('wajib_selfie');
        $wajib_lokasi = $this->Setting_model->get('wajib_lokasi');

        // Cek hari libur / weekend
        $cek_libur = $this->HariLibur_model->cek_libur(date('Y-m-d'));
        if ($cek_libur) {
            $this->session->set_flashdata('error', 'Tidak dapat presensi hari ini: ' . $cek_libur);
            redirect('karyawan');
        }

        if ($presensi) {
            $this->session->set_flashdata('error', 'Anda sudah melakukan absen masuk hari ini.');
            redirect('karyawan');
        }

        if (!$this->input->post()) {
            redirect('karyawan');
        }

        $lat    = $this->input->post('latitude');
        $lng    = $this->input->post('longitude');
        $foto   = $this->input->post('foto_selfie');
        $jarak  = null;

        // Validasi wajib selfie
        if ($wajib_selfie == '1' && empty($foto)) {
            $this->session->set_flashdata('error', 'Selfie wajib disertakan saat presensi!');
            redirect('karyawan');
        }

        // Validasi wajib lokasi
        if ($wajib_lokasi == '1') {
            if (empty($lat) || empty($lng)) {
                $this->session->set_flashdata('error', 'Izin lokasi diperlukan untuk presensi. Aktifkan GPS Anda.');
                redirect('karyawan');
            }

            // Validasi akurasi GPS (server-side) — tolak jika > 100m
            $accuracy = (int)$this->input->post('accuracy');
            if ($accuracy > 100) {
                log_message('error', "GPS ACCURACY REJECTED: user_id={$user_id}, accuracy={$accuracy}m, lat={$lat}, lng={$lng}");
                $this->session->set_flashdata('error', "Akurasi GPS Anda terlalu rendah (±{$accuracy}m). Pindah ke area terbuka, nyalakan WiFi, lalu coba lagi.");
                redirect('karyawan');
            }

            $cek = $this->validasi_lokasi((float)$lat, (float)$lng);
            $jarak = $cek['jarak'];
            if (!$cek['valid']) {
                $this->session->set_flashdata('error', "Lokasi Anda terlalu jauh dari kantor! Jarak: {$jarak}m (maksimal {$cek['radius']}m).");
                redirect('karyawan');
            }
        }

        // Simpan foto selfie
        $nama_foto = $this->simpan_foto($foto, 'masuk');

        // Simpan presensi
        $hasil = $this->Presensi_model->absen_masuk($user_id, $nama_foto, $lat, $lng, $jarak);
        
        if (!$hasil['status']) {
            $this->session->set_flashdata('error', $hasil['pesan']);
            redirect('karyawan');
        }

        $pesan = 'Absen masuk berhasil dicatat!';
        if ($jarak !== null) $pesan .= " (Jarak kantor: {$jarak}m)";
        $this->session->set_flashdata('success', $pesan);
        redirect('karyawan');
    }


    public function absen_pulang()
    {
        $user_id      = $this->session->userdata('user_id');
        $presensi     = $this->Presensi_model->get_presensi_hari_ini($user_id);
        $wajib_selfie = $this->Setting_model->get('wajib_selfie');
        $wajib_lokasi = $this->Setting_model->get('wajib_lokasi');

        // Cek hari libur / weekend
        $cek_libur = $this->HariLibur_model->cek_libur(date('Y-m-d'));
        if ($cek_libur) {
            $this->session->set_flashdata('error', 'Tidak dapat presensi hari ini: ' . $cek_libur);
            redirect('karyawan');
        }

        if (!$presensi) {
            $this->session->set_flashdata('error', 'Anda belum melakukan absen masuk.');
            redirect('karyawan');
        }
        if ($presensi->jam_pulang) {
            $this->session->set_flashdata('error', 'Anda sudah melakukan absen pulang hari ini.');
            redirect('karyawan');
        }
        if (!$this->input->post()) {
            redirect('karyawan');
        }

        $lat    = $this->input->post('latitude');
        $lng    = $this->input->post('longitude');
        $foto   = $this->input->post('foto_selfie');
        $jarak  = null;

        // Validasi wajib selfie
        if ($wajib_selfie == '1' && empty($foto)) {
            $this->session->set_flashdata('error', 'Selfie wajib disertakan saat presensi pulang!');
            redirect('karyawan');
        }

        // Validasi lokasi
        if ($wajib_lokasi == '1') {
            if (empty($lat) || empty($lng)) {
                $this->session->set_flashdata('error', 'Izin lokasi diperlukan. Aktifkan GPS Anda.');
                redirect('karyawan');
            }

            // Validasi akurasi GPS (server-side) — tolak jika > 100m
            $accuracy = (int)$this->input->post('accuracy');
            if ($accuracy > 100) {
                log_message('error', "GPS ACCURACY REJECTED (pulang): user_id={$user_id}, accuracy={$accuracy}m, lat={$lat}, lng={$lng}");
                $this->session->set_flashdata('error', "Akurasi GPS Anda terlalu rendah (±{$accuracy}m). Pindah ke area terbuka, nyalakan WiFi, lalu coba lagi.");
                redirect('karyawan');
            }

            $cek = $this->validasi_lokasi((float)$lat, (float)$lng);
            $jarak = $cek['jarak'];
            if (!$cek['valid']) {
                $this->session->set_flashdata('error', "Lokasi Anda terlalu jauh dari kantor! Jarak: {$jarak}m (maksimal {$cek['radius']}m).");
                redirect('karyawan');
            }
        }

        $nama_foto = $this->simpan_foto($foto, 'pulang');
        $hasil = $this->Presensi_model->absen_pulang($user_id, $nama_foto, $lat, $lng, $jarak);

        if (!$hasil['status']) {
            $this->session->set_flashdata('error', $hasil['pesan']);
            redirect('karyawan');
        }

        $durasi = $hasil['total_jam_kerja'];
        $status_pulang = $hasil['status_pulang'];
        $status_efektif = $hasil['status_efektif'];

        // 1. Kirim Notifikasi Sistem (Database)
        $this->load->model('Notification_model');
        $status_emoji = ($status_efektif === 'Efektif') ? '🟢' : '🔴';
        $pesan_notifikasi = "📊 Presensi Pulang Berhasil!\n⏱️ Total Jam Kerja: {$durasi}\n{$status_emoji} Status Kerja: {$status_efektif} ({$status_pulang})";
        $this->Notification_model->create($user_id, $pesan_notifikasi, 'karyawan/notifikasi');

        // 2. Set Flashdata untuk Pop-up Alert yang Sangat Cantik (HTML)
        $status_badge = ($status_efektif === 'Efektif') 
            ? '<span style="background:#e8f5e9;color:#2e7d32;padding:3px 8px;border-radius:6px;font-weight:700;font-size:12px;border:1px solid #c8e6c9;">Efektif</span>'
            : '<span style="background:#ffebee;color:#c62828;padding:3px 8px;border-radius:6px;font-weight:700;font-size:12px;border:1px solid #ffcdd2;">Tidak Efektif</span>';

        $pesan_success = "<strong>Absen pulang berhasil dicatat!</strong><br><br>"
                       . "<div style='text-align:left; background:#f8fafc; padding:12px; border-radius:10px; border:1px solid #e2e8f0; font-size:13.5px; display:flex; flex-direction:column; gap:6px;'>"
                       . "<span>⏱️ <strong>Total Jam Kerja:</strong> {$durasi}</span>"
                       . "<span>💼 <strong>Status Keefektifan:</strong> {$status_badge} ({$status_pulang})</span>"
                       . "</div>";

        if ($jarak !== null) {
            $pesan_success .= "<div style='font-size:12px;color:#64748b;margin-top:8px;text-align:center;'><i class='fas fa-map-marker-alt'></i> Jarak kantor: {$jarak}m</div>";
        }

        $this->session->set_flashdata('success', $pesan_success);
        redirect('karyawan');
    }

    public function absen_shalat()
    {
        $user_id = $this->session->userdata('user_id');

        if (!$this->input->post()) {
            redirect('karyawan');
        }

        // Cek fitur aktif
        if (!$this->Setting_model->is_fitur_shalat_aktif()) {
            $this->session->set_flashdata('error', 'Fitur absensi shalat tidak aktif.');
            redirect('karyawan');
        }

        $jenis = $this->input->post('jenis_shalat', true);
        if (!in_array($jenis, ['dzuhur', 'ashar'])) {
            $this->session->set_flashdata('error', 'Jenis shalat tidak valid.');
            redirect('karyawan');
        }

        // Cek sudah absen shalat ini hari ini
        $sudah = $this->PresensiShalat_model->get_absen_shalat_hari_ini($user_id, $jenis);
        if ($sudah) {
            $this->session->set_flashdata('error', 'Anda sudah mengisi absen shalat ' . $jenis . ' hari ini.');
            redirect('karyawan');
        }

        // Cek jam shalat
        $jam_shalat = $this->Setting_model->get_jam_shalat();
        $jam_sekarang = date('H:i');
        $mulai   = $jam_shalat[$jenis]['mulai'];
        $selesai = $jam_shalat[$jenis]['selesai'];

        if ($jam_sekarang < $mulai || $jam_sekarang > $selesai) {
            $this->session->set_flashdata('error', 'Belum waktunya absen shalat ' . $jenis . '. Waktu: ' . $mulai . ' - ' . $selesai);
            redirect('karyawan');
        }

        $status_shalat = $this->input->post('status_shalat', true);
        $lat           = $this->input->post('latitude');
        $lng           = $this->input->post('longitude');
        $lokasi_shalat = trim($this->input->post('lokasi_shalat', true));
        $alasan        = trim($this->input->post('alasan_shalat', true));

        if ($status_shalat === 'Tidak Shalat') {
            if (empty($alasan)) {
                $this->session->set_flashdata('error', 'Alasan wajib diisi jika tidak shalat.');
                redirect('karyawan');
            }
        } else {
            $status_shalat = 'Shalat';
        }

        $this->PresensiShalat_model->absen_shalat([
            'user_id'       => $user_id,
            'jenis_shalat'  => $jenis,
            'latitude'      => $lat,
            'longitude'     => $lng,
            'lokasi_shalat' => $lokasi_shalat,
            'alasan'        => $alasan,
            'status'        => $status_shalat,
        ]);

        $label = ucfirst($jenis);
        if ($status_shalat === 'Shalat') {
            $this->session->set_flashdata('success', 'Absen shalat ' . $label . ' berhasil dicatat! 🕌');
        } else {
            $this->session->set_flashdata('success', 'Laporan tidak shalat ' . $label . ' berhasil dicatat.');
        }
        redirect('karyawan');
    }

    // ============ CUTI ============
    public function form_cuti()
    {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Form Cuti';
        $data['user']  = (object)['nama' => $this->session->userdata('nama')];
        $data['riwayat_cuti'] = $this->Cuti_model->get_by_user($user_id);
        $data['page']  = 'karyawan/form_cuti';
        $this->load->view('template', $data);
    }

    public function simpan_cuti()
    {
        if (!$this->input->post()) {
            redirect('karyawan/form_cuti');
        }

        $user_id = $this->session->userdata('user_id');
        $data = [
            'user_id'         => $user_id,
            'jenis_cuti'      => $this->input->post('jenis_cuti', true),
            'tanggal_mulai'   => $this->input->post('tanggal_mulai'),
            'tanggal_selesai' => $this->input->post('tanggal_selesai'),
            'keterangan'      => trim($this->input->post('keterangan', true)),
        ];

        if (empty($data['jenis_cuti']) || empty($data['tanggal_mulai']) || empty($data['tanggal_selesai'])) {
            $this->session->set_flashdata('error', 'Semua field wajib diisi!');
            redirect('karyawan/form_cuti');
        }

        // Handle upload bukti (opsional)
        if (!empty($_FILES['bukti']['name'])) {
            $config['upload_path']   = './uploads/pengajuan/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['file_name']     = 'bukti_cuti_' . time() . '_' . $user_id;
            $this->load->library('upload', $config);
            if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, true);
            
            if ($this->upload->do_upload('bukti')) {
                $data['bukti'] = $this->upload->data('file_name');
                // Compress image if not PDF
                $this->_compress_image($config['upload_path'] . $data['bukti']);
            }
        }

        $this->Cuti_model->tambah($data);

        // Kirim notifikasi ke semua admin
        $this->load->model('Notification_model');
        $admin_list = $this->User_model->get_all_admin();
        $nama_user = $this->session->userdata('nama');
        $jenis = $this->input->post('jenis_cuti', true);
        foreach ($admin_list as $admin) {
            if ($admin->role === 'admin_unit') {
                $me = $this->User_model->get_by_id($user_id);
                if ($admin->unit_kerja !== $me->unit_kerja) continue;
            }
            $this->Notification_model->create(
                $admin->id,
                "Pengajuan Cuti ($jenis) baru dari $nama_user",
                'admin/pengajuan',
                'Cuti'
            );
        }

        $this->session->set_flashdata('success', 'Pengajuan cuti berhasil dikirim! Menunggu persetujuan.');
        redirect('karyawan/form_cuti');
    }

    // ============ DINAS LUAR ============
    public function form_dinas()
    {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Form Dinas Luar';
        $data['user']  = (object)['nama' => $this->session->userdata('nama')];
        $data['riwayat_dinas'] = $this->Dinas_model->get_by_user($user_id);
        $data['page']  = 'karyawan/form_dinas';
        $this->load->view('template', $data);
    }

    public function simpan_dinas()
    {
        if (!$this->input->post()) {
            redirect('karyawan/form_dinas');
        }

        $user_id = $this->session->userdata('user_id');
        $data = [
            'user_id'         => $user_id,
            'tipe_dinas'      => $this->input->post('tipe_dinas', true),
            'latitude'        => $this->input->post('latitude'),
            'longitude'       => $this->input->post('longitude'),
            'tanggal_mulai'   => $this->input->post('tanggal_mulai'),
            'tanggal_selesai' => $this->input->post('tanggal_selesai'),
            'jam_mulai'       => $this->input->post('jam_mulai'),
            'jam_selesai'     => $this->input->post('jam_selesai'),
            'keterangan'      => trim($this->input->post('keterangan', true)),
        ];

        if (empty($data['tipe_dinas']) || empty($data['tanggal_mulai']) || empty($data['tanggal_selesai'])) {
            $this->session->set_flashdata('error', 'Field Wajib dibagian atas harus diisi!');
            redirect('karyawan/form_dinas');
        }

        // Handle upload bukti (opsional)
        if (!empty($_FILES['bukti']['name'])) {
            $config['upload_path']   = './uploads/pengajuan/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['file_name']     = 'bukti_dinas_' . time() . '_' . $user_id;
            // Initialize the upload library again in case it was used previously
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, true);
            
            if ($this->upload->do_upload('bukti')) {
                $data['bukti'] = $this->upload->data('file_name');
                // Compress image if not PDF
                $this->_compress_image($config['upload_path'] . $data['bukti']);
            }
        }

        $this->Dinas_model->tambah($data);

        // Kirim notifikasi ke semua admin
        $this->load->model('Notification_model');
        $admin_list = $this->User_model->get_all_admin();
        $nama_user = $this->session->userdata('nama');
        $tipe = $this->input->post('tipe_dinas', true);
        foreach ($admin_list as $admin) {
            if ($admin->role === 'admin_unit') {
                $me = $this->User_model->get_by_id($user_id);
                if ($admin->unit_kerja !== $me->unit_kerja) continue;
            }
            $this->Notification_model->create(
                $admin->id,
                "Pengajuan Dinas Luar ($tipe) baru dari $nama_user",
                'admin/pengajuan',
                'Dinas Luar'
            );
        }

        $this->session->set_flashdata('success', 'Pengajuan dinas luar berhasil dikirim! Menunggu persetujuan.');
        redirect('karyawan/form_dinas');
    }

    // ============ AKTIVITAS HARIAN ============
    public function aktivitas()
    {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Input Laporan Harian';
        $data['user']  = (object)['nama' => $this->session->userdata('nama')];
        
        // Ambil data presensi untuk mengecek jam masuk
        $presensi = $this->Presensi_model->get_presensi_hari_ini($user_id);
        
        // Ambil data aktivitas hari ini untuk ditampilkan di riwayat dan validasi waktu
        $aktivitas_hari_ini = $this->Aktivitas_model->get_by_user_tanggal($user_id, date('Y-m-d'));
        
        // State awal
        $data['is_allowed_to_add'] = false;
        $data['cooldown_message'] = 'Anda belum melakukan absen masuk hari ini.';
        $data['waktu_tunggu'] = '';

        if ($presensi && $presensi->jam_masuk) {
            $waktu_sekarang = time();
            $jam_masuk = strtotime(date('Y-m-d') . ' ' . $presensi->jam_masuk);
            
            // Aturan Dinamis: Ambil dari database (default 2 jam)
            $cooldown_jam = (float)($this->Setting_model->get('cooldown_jam_aktivitas') ?? 2);
            $waktu_bisa_input_masuk = $jam_masuk + ($cooldown_jam * 3600);
            
            if ($waktu_sekarang < $waktu_bisa_input_masuk) {
                $data['is_allowed_to_add'] = false;
                $data['cooldown_message'] = "Anda baru bisa menginput aktivitas pertama {$cooldown_jam} jam setelah absen masuk.";
                $data['waktu_tunggu'] = date('H:i', $waktu_bisa_input_masuk);
            } else {
                if (empty($aktivitas_hari_ini)) {
                    $data['is_allowed_to_add'] = true;
                } else {
                    $aktivitas_terakhir = end($aktivitas_hari_ini); // Ambil aktivitas terakhir hari ini
                    // Gunakan jam_selesai aktivitas terakhir sebagai acuan 
                    $jam_selesai_terakhir = strtotime($aktivitas_terakhir->tanggal . ' ' . $aktivitas_terakhir->jam_selesai);
                    
                    // Fallback jika jam selesai aneh / kosong, gunakan created_at
                    if (!$jam_selesai_terakhir || $jam_selesai_terakhir < $jam_masuk) {
                         $jam_selesai_terakhir = strtotime($aktivitas_terakhir->created_at);
                    }
                    
                    $waktu_bisa_input_lanjutan = $jam_selesai_terakhir + (30 * 60); // +30 menit
                    
                    if ($waktu_sekarang >= $waktu_bisa_input_lanjutan) {
                        $data['is_allowed_to_add'] = true;
                    } else {
                        $data['is_allowed_to_add'] = false;
                        $data['cooldown_message'] = 'Anda harus menunggu 30 menit dari aktivitas terakhir untuk mengisi aktivitas baru.';
                        $data['waktu_tunggu'] = date('H:i', $waktu_bisa_input_lanjutan);
                    }
                }
            }
        }

        // Tampilkan 50 aktivitas terakhir untuk riwayat bawah
        $data['riwayat_aktivitas'] = $this->Aktivitas_model->get_by_user($user_id, 50);

        $data['page']  = 'karyawan/aktivitas';
        $this->load->view('template', $data);
    }

    public function simpan_aktivitas()
    {
        if (!$this->input->post()) {
            redirect('karyawan/aktivitas');
        }

        $user_id = $this->session->userdata('user_id');
        $data = [
            'user_id'     => $user_id,
            'tanggal'     => $this->input->post('tanggal', true),
            'deskripsi'   => trim($this->input->post('deskripsi', true)),
            'jam_mulai'   => $this->input->post('jam_mulai', true),
            'jam_selesai' => $this->input->post('jam_selesai', true),
        ];

        if (empty($data['tanggal']) || empty($data['deskripsi']) || empty($data['jam_mulai']) || empty($data['jam_selesai'])) {
            $this->session->set_flashdata('error', 'Semua field wajib diisi!');
            redirect('karyawan/aktivitas');
        }

        // Server-side validation untuk batas 3 hari (Sabtu -> Selasa blokir = Max -2 hari)
        $tanggal_input = strtotime($data['tanggal']);
        $batas_minimal = strtotime('-2 days', strtotime(date('Y-m-d')));
        $batas_maksimal = strtotime(date('Y-m-d'));

        if ($tanggal_input < $batas_minimal) {
            $this->session->set_flashdata('error', 'Tanggal tidak valid. Anda hanya dapat menginput aktivitas maksimal 3 hari ke belakang.');
            redirect('karyawan/aktivitas');
        } else if ($tanggal_input > $batas_maksimal) {
            $this->session->set_flashdata('error', 'Tanggal tidak valid. Anda tidak dapat menginput aktivitas untuk hari di masa depan.');
            redirect('karyawan/aktivitas');
        }

        // Server-side validation untuk aturan waktu
        if ($data['tanggal'] == date('Y-m-d')) {
            $presensi = $this->Presensi_model->get_presensi_hari_ini($user_id);
            if (!$presensi || !$presensi->jam_masuk) {
                $this->session->set_flashdata('error', 'Anda belum melakukan absen masuk hari ini!');
                redirect('karyawan/aktivitas');
            }

            $waktu_sekarang = time();
            $jam_masuk = strtotime(date('Y-m-d') . ' ' . $presensi->jam_masuk);
            $aktivitas_hari_ini = $this->Aktivitas_model->get_by_user_tanggal($user_id, date('Y-m-d'));

            // Aturan Dinamis: Ambil dari database (default 2 jam)
            $cooldown_jam = (float)($this->Setting_model->get('cooldown_jam_aktivitas') ?? 2);
            $waktu_bisa_input_masuk = $jam_masuk + ($cooldown_jam * 3600);
            
            if ($waktu_sekarang < $waktu_bisa_input_masuk) {
                $this->session->set_flashdata('error', "Anda baru bisa menginput aktivitas pertama {$cooldown_jam} jam setelah absen masuk.");
                redirect('karyawan/aktivitas');
            } else {
                if (!empty($aktivitas_hari_ini)) {
                    $aktivitas_terakhir = end($aktivitas_hari_ini);
                    $jam_selesai_terakhir = strtotime($aktivitas_terakhir->tanggal . ' ' . $aktivitas_terakhir->jam_selesai);
                    if (!$jam_selesai_terakhir || $jam_selesai_terakhir < $jam_masuk) {
                         $jam_selesai_terakhir = strtotime($aktivitas_terakhir->created_at);
                    }
                    $waktu_bisa_input_lanjutan = $jam_selesai_terakhir + (30 * 60);
                    
                    if ($waktu_sekarang < $waktu_bisa_input_lanjutan) {
                        $this->session->set_flashdata('error', 'Anda harus menunggu 30 menit dari aktivitas terakhir untuk mengisi aktivitas baru.');
                        redirect('karyawan/aktivitas');
                    }
                }
            }
        }

        // Handle upload bukti foto
        if (!empty($_FILES['bukti_foto']['name'])) {
            $config['upload_path']   = './uploads/aktivitas/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['file_name']     = 'aktivitas_' . date('Ymd_His') . '_' . $user_id;
            $config['max_size']      = 5120; // 5MB max
            
            $this->load->library('upload', $config);
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }
            
            if ($this->upload->do_upload('bukti_foto')) {
                $upload_data = $this->upload->data();
                $data['bukti_foto'] = $upload_data['file_name'];
                
                // Compress image manually just like selfie
                $filepath = $upload_data['full_path'];
                $this->_compress_image($filepath);
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('karyawan/aktivitas');
            }
        } else {
            $this->session->set_flashdata('error', 'Bukti aktivitas wajib diunggah!');
            redirect('karyawan/aktivitas');
        }

        $this->Aktivitas_model->tambah($data);
        $this->session->set_flashdata('success', 'Aktivitas berhasil ditambahkan!');
        redirect('karyawan/aktivitas');
    }

    public function edit_aktivitas($id)
    {
        $user_id = $this->session->userdata('user_id');
        $aktivitas = $this->Aktivitas_model->get_by_id($id, $user_id);

        if (!$aktivitas) {
            $this->session->set_flashdata('error', 'Data aktivitas tidak ditemukan.');
            redirect('karyawan/aktivitas');
        }

        $data['title'] = 'Edit Aktivitas';
        $data['user']  = (object)['nama' => $this->session->userdata('nama')];
        $data['aktivitas'] = $aktivitas;
        $data['page']  = 'karyawan/edit_aktivitas';
        $this->load->view('template', $data);
    }

    public function update_aktivitas($id)
    {
        $user_id = $this->session->userdata('user_id');
        $aktivitas = $this->Aktivitas_model->get_by_id($id, $user_id);

        if (!$aktivitas) {
            $this->session->set_flashdata('error', 'Data aktivitas tidak ditemukan.');
            redirect('karyawan/aktivitas');
        }

        $data = [
            'tanggal'     => $this->input->post('tanggal'),
            'deskripsi'   => $this->input->post('deskripsi'),
            'jam_mulai'   => $this->input->post('jam_mulai'),
            'jam_selesai'  => $this->input->post('jam_selesai'),
        ];

        // Handle upload bukti foto baru (opsional)
        if (!empty($_FILES['bukti_foto']['name'])) {
            $config['upload_path']   = './uploads/aktivitas/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['file_name']     = 'aktivitas_' . date('Ymd_His') . '_' . $user_id;
            $config['max_size']      = 5120; // 5MB max

            $this->load->library('upload', $config);
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            if ($this->upload->do_upload('bukti_foto')) {
                $upload_data = $this->upload->data();
                $data['bukti_foto'] = $upload_data['file_name'];

                // Compress image
                $filepath = $upload_data['full_path'];
                $this->_compress_image($filepath);

                // Hapus foto lama jika ada
                if (!empty($aktivitas->bukti_foto)) {
                    $old_path = FCPATH . 'uploads/aktivitas/' . $aktivitas->bukti_foto;
                    if (file_exists($old_path)) {
                        @unlink($old_path);
                    }
                }
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('karyawan/edit_aktivitas/' . $id);
                return;
            }
        }
        // Jika tidak upload foto baru, foto lama tetap dipertahankan

        $this->Aktivitas_model->update($id, $data, $user_id);
        $this->session->set_flashdata('success', 'Aktivitas berhasil diperbarui!');
        redirect('karyawan/aktivitas');
    }

    // Fungsi kompresi gambar tambahan
    private function _compress_image($filepath)
    {
        // Skip if PDF or doesn't exist
        if (!file_exists($filepath) || strtolower(pathinfo($filepath, PATHINFO_EXTENSION)) == 'pdf') {
            return false;
        }

        $info = getimagesize($filepath);
        if (!$info) return false;

        if ($info['mime'] == 'image/jpeg') {
            $image = imagecreatefromjpeg($filepath);
        } elseif ($info['mime'] == 'image/png') {
            $image = imagecreatefrompng($filepath);
        } else {
            return false;
        }

        // Resize: Max 800px dimension
        $orig_width = imagesx($image);
        $orig_height = imagesy($image);
        $max_dim = 800;

        if ($orig_width > $max_dim || $orig_height > $max_dim) {
            if ($orig_width > $orig_height) {
                $new_width = $max_dim;
                $new_height = (int)($orig_height * ($max_dim / $orig_width));
            } else {
                $new_height = $max_dim;
                $new_width = (int)($orig_width * ($max_dim / $orig_height));
            }

            $new_image = imagecreatetruecolor($new_width, $new_height);
            // Preserve transparency for PNG
            if ($info['mime'] == 'image/png') {
                imagealphablending($new_image, false);
                imagesavealpha($new_image, true);
            }
            
            imagecopyresampled($new_image, $image, 0, 0, 0, 0, $new_width, $new_height, $orig_width, $orig_height);
            imagedestroy($image);
            $image = $new_image;
        }

        if ($info['mime'] == 'image/jpeg') {
            imagejpeg($image, $filepath, 60); // Quality 60%
        } elseif ($info['mime'] == 'image/png') {
            imagepng($image, $filepath, 7); // Compression level 7
        }
        
        imagedestroy($image);
        return true;
    }

    public function riwayat()
    {
        $user_id = $this->session->userdata('user_id');
        
        $data['title'] = 'Rekap Bulanan';
        $data['user']  = $this->User_model->get_by_id($user_id);

        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');
        $user_id = $this->session->userdata('user_id');

        $data['bulan']   = $bulan;
        $data['tahun']   = $tahun;
        
        // Ambil pengaturan jam masuk
        $jam_masuk_setting = trim($this->Setting_model->get_jam_masuk()); // e.g., '07:30'
        if (strlen($jam_masuk_setting) === 5) {
            $jam_masuk_setting .= ':00';
        }

        // Ambil data dari database
        $riwayat_db = $this->Presensi_model->get_riwayat($user_id, $bulan, $tahun);
        $cuti_db    = $this->Cuti_model->get_by_user_status($user_id, 'Disetujui');
        $dinas_db   = $this->Dinas_model->get_by_user_status($user_id, 'Disetujui');
        
        // Mapping presensi by date
        $presensi_map = [];
        foreach ($riwayat_db as $r) {
            $presensi_map[$r->tanggal] = $r;
        }

        // Mapping Cuti dan Dinas by date
        $cuti_map = [];
        foreach ($cuti_db as $c) {
            $begin = new DateTime($c->tanggal_mulai);
            $end   = new DateTime($c->tanggal_selesai);
            $end->modify('+1 day'); 
            $interval = DateInterval::createFromDateString('1 day');
            $period = new DatePeriod($begin, $interval, $end);
            foreach ($period as $dt) {
                $cuti_map[$dt->format('Y-m-d')] = $c->jenis_cuti;
            }
        }

        $dinas_map = [];
        foreach ($dinas_db as $d) {
            $begin = new DateTime($d->tanggal_mulai);
            $end   = new DateTime($d->tanggal_selesai);
            $end->modify('+1 day');
            $period = new DatePeriod($begin, DateInterval::createFromDateString('1 day'), $end);
            foreach ($period as $dt) {
                $dinas_map[$dt->format('Y-m-d')] = $d->tipe_dinas;
            }
        }

        // Hitung kalender sebulan
        $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, (int)$bulan, (int)$tahun);
        $hari_ini_tgl = date('Y-m-d');
        
        // Ambil tanggal bergabung (created_at) karyawan
        $tanggal_gabung = date('Y-m-d', strtotime($data['user']->created_at));
        
        $laporan = [];
        $stat_target = 0;
        $stat_hadir = 0;
        $stat_alpa = 0;
        $stat_cuti = 0;

        // Ambil data shift user untuk mapping hari
        $this->load->model('Shift_model');
        $jadwal_shift = $this->Shift_model->get_jadwal_by_user($user_id);
        $shift_map = [];
        foreach ($jadwal_shift as $js) {
            $shift_map[$js->hari] = $js;
        }

        for ($i = 1; $i <= $jumlah_hari; $i++) {
            $tgl = sprintf('%04d-%02d-%02d', $tahun, $bulan, $i);
            $is_future = ($tgl > $hari_ini_tgl);
            $is_before_joined = ($tgl < $tanggal_gabung);
            
            $libur = $this->HariLibur_model->cek_libur($tgl);
            $hari_ke = date('N', strtotime($tgl));
            $shift_hari_ini = isset($shift_map[$hari_ke]) ? $shift_map[$hari_ke] : null;

            $row = [
                'tanggal' => $tgl,
                'is_libur' => $libur ? true : false,
                'keterangan_libur' => $libur,
                'masuk' => '-',
                'pulang' => '-',
                'alpa' => 0,
                'terlambat_menit' => 0,
                'tap' => 0,
                'keterangan_lain' => ''
            ];

            // Jika sebelum tanggal bergabung
            if ($is_before_joined) {
                $row['keterangan_lain'] = 'Belum Bergabung';
                $row['is_libur'] = true;
            } else if ($is_future) {
                // Menghitung target untuk masa depan (selama bulan yang bersangkutan)
                // Hanya flag libur untuk view membedakan warna
                if ($libur) {
                    $row['is_libur'] = true;
                    $row['keterangan_libur'] = $libur;
                } else {
                    $stat_target++; // Tambahkan ke target bulan ini
                }
            } else if ($libur) {
                // Hari Libur Rutin yang sudah lewat (menurut kalender atau setting mingguan)
                $row['is_libur'] = true;
                $row['keterangan_libur'] = $libur;
                
                // Cek apakah lembur (ada presensi di hari libur)
                if (isset($presensi_map[$tgl])) {
                    $p = $presensi_map[$tgl];
                    $stat_hadir++; // Lembur dianggap hadir
                    $row['masuk'] = $p->jam_masuk ?: '-';
                    $row['pulang'] = $p->jam_pulang ?: '-';
                }
            } else {
                // Hari Kerja Efektif
                if (isset($cuti_map[$tgl]) || isset($dinas_map[$tgl])) {
                    $stat_target++; // Cuti/Dinas memakan target hari
                    if (isset($cuti_map[$tgl])) {
                        $row['keterangan_lain'] = 'Cuti (' . $cuti_map[$tgl] . ')';
                        $stat_cuti++;
                    } else {
                        $row['keterangan_lain'] = $dinas_map[$tgl];
                        $stat_hadir++; // Dinas luar
                    }
                } else {
                    $stat_target++;
                    if (isset($presensi_map[$tgl])) {
                        $p = $presensi_map[$tgl];
                        $stat_hadir++;
                        $row['masuk'] = $p->jam_masuk ?: '-';
                        $row['pulang'] = $p->jam_pulang ?: '-';
                        
                        if ($p->jam_masuk) {
                            $tMasuk = strtotime($p->jam_masuk);
                            $batas_waktu = $shift_hari_ini ? $shift_hari_ini->jam_masuk : $jam_masuk_setting;
                            $tBatas = strtotime($batas_waktu);
                            if ($tMasuk > $tBatas) {
                                $row['terlambat_menit'] = round(($tMasuk - $tBatas) / 60);
                            }
                        }

                        if (!$p->jam_pulang) {
                            $row['tap'] = 1;
                        }
                    } else {
                        // Murni Alpa
                        $row['alpa'] = 1;
                        $stat_alpa++;
                    }
                }
            }

            $laporan[] = (object) $row;
        }

        $stat_progress = $stat_target > 0 ? round(($stat_hadir / $stat_target) * 100) : 0;

        $data['laporan'] = $laporan;
        $data['statistik'] = [
            'target' => $stat_target,
            'hadir' => $stat_hadir,
            'alpa' => $stat_alpa,
            'cuti' => $stat_cuti,
            'progress' => $stat_progress
        ];
        $data['page']    = 'karyawan/riwayat';
        $this->load->view('template', $data);
    }

    // ============ JADWAL SHIFT ============
    public function jadwal_shift()
    {
        $data['title'] = 'Jadwal Shift';
        $data['user']  = (object)['nama' => $this->session->userdata('nama')];

        $user_id = $this->session->userdata('user_id');

        $this->load->model('Shift_model');
        $data['list_jadwal'] = $this->Shift_model->get_jadwal_by_user($user_id);

        $data['page'] = 'karyawan/jadwal_shift';
        $this->load->view('template', $data);
    }

    // ============ PENGAJUAN (UNIFIED) ============
    public function pengajuan()
    {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Menu Pengajuan';
        $data['user']  = $this->User_model->get_by_id($user_id);

        $this->load->model('Pengajuan_model');
        $this->load->model('Cuti_model');
        $this->load->model('Dinas_model');
        
        // 1. Fetch data from all sources
        $pengajuan_all = $this->Pengajuan_model->get_by_user($user_id, null, null, 100);
        $cuti_all      = $this->Cuti_model->get_by_user($user_id, 100);
        $dinas_all     = $this->Dinas_model->get_by_user($user_id, 100);

        // 2. Normalize and Combine
        $unified_list = [];

        // Normalize unified pengajuan table
        foreach ($pengajuan_all as $p) {
            $unified_list[] = (object) [
                'id'               => $p->id,
                'tipe'             => $p->tipe, // Already has tipe
                'jenis_sub_tipe'   => $p->jenis_sub_tipe,
                'tanggal_mulai'    => $p->tanggal_mulai,
                'tanggal_selesai'  => $p->tanggal_selesai,
                'alasan'           => $p->alasan,
                'lokasi'           => $p->lokasi,
                'bukti'            => $p->bukti,
                'status'           => $p->status,
                'keterangan_admin' => $p->keterangan_admin,
                'created_at'       => $p->created_at
            ];
        }

        // Normalize cuti table
        foreach ($cuti_all as $c) {
            $unified_list[] = (object) [
                'id'               => 'c_' . $c->id,
                'tipe'             => 'Cuti',
                'jenis_sub_tipe'   => $c->jenis_cuti,
                'tanggal_mulai'    => $c->tanggal_mulai,
                'tanggal_selesai'  => $c->tanggal_selesai,
                'alasan'           => $c->keterangan,
                'lokasi'           => null,
                'bukti'            => null,
                'status'           => $c->status,
                'keterangan_admin' => $c->keterangan_admin ?? null, // Assuming field exists based on patterns
                'created_at'       => $c->created_at
            ];
        }

        // Normalize dinas table
        foreach ($dinas_all as $d) {
            $unified_list[] = (object) [
                'id'               => 'd_' . $d->id,
                'tipe'             => 'Dinas Luar',
                'jenis_sub_tipe'   => $d->tipe_dinas,
                'tanggal_mulai'    => $d->tanggal_mulai,
                'tanggal_selesai'  => $d->tanggal_selesai,
                'alasan'           => $d->keterangan,
                'lokasi'           => ($d->latitude && $d->longitude) ? $d->latitude.','.$d->longitude : null,
                'bukti'            => null,
                'status'           => $d->status,
                'keterangan_admin' => $d->keterangan_admin ?? null,
                'created_at'       => $d->created_at
            ];
        }

        // 3. Sort by created_at DESC
        usort($unified_list, function($a, $b) {
            return strtotime($b->created_at) - strtotime($a->created_at);
        });

        // Apply Filters
        $filter_dari   = $this->input->get('dari');
        $filter_sampai = $this->input->get('sampai');

        if ($filter_dari || $filter_sampai) {
            $unified_list = array_filter($unified_list, function($item) use ($filter_dari, $filter_sampai) {
                $item_timestamp = strtotime($item->created_at);
                if ($filter_dari) {
                    $dari_timestamp = strtotime($filter_dari . ' 00:00:00');
                    if ($item_timestamp < $dari_timestamp) return false;
                }
                if ($filter_sampai) {
                    $sampai_timestamp = strtotime($filter_sampai . ' 23:59:59');
                    if ($item_timestamp > $sampai_timestamp) return false;
                }
                return true;
            });
        }
        
        $data['filter_dari']   = $filter_dari;
        $data['filter_sampai'] = $filter_sampai;
        $data['list_pengajuan'] = $unified_list;

        // 4. Group by status for tabs
        $data['menunggu']  = array_filter($unified_list, function($item) { return $item->status === 'Menunggu'; });
        $data['disetujui'] = array_filter($unified_list, function($item) { return $item->status === 'Disetujui'; });
        $data['ditolak']   = array_filter($unified_list, function($item) { return $item->status === 'Ditolak'; });

        $data['counts'] = [
            'menunggu'  => count($data['menunggu']),
            'disetujui' => count($data['disetujui']),
            'ditolak'   => count($data['ditolak']),
        ];

        // 5. Calculate Resume stats
        $resume_raw = [];
        foreach ($unified_list as $item) {
            $key = $item->tipe . '|' . $item->status;
            if (!isset($resume_raw[$key])) {
                $resume_raw[$key] = (object) ['tipe' => $item->tipe, 'status' => $item->status, 'total' => 0];
            }
            $resume_raw[$key]->total++;
        }
        $data['resume'] = array_values($resume_raw);

        $data['page'] = 'karyawan/pengajuan';
        $this->load->view('template', $data);
    }

    public function status_pengajuan()
    {
        redirect('karyawan/pengajuan');
    }

    public function tambah_pengajuan()
    {
        if ($this->input->post()) {
            $user_id = $this->session->userdata('user_id');
            $tipe = $this->input->post('tipe', true);
            
            $data = [
                'user_id' => $user_id,
                'tipe' => $tipe,
                'tanggal_mulai' => $this->input->post('tanggal_mulai', true),
                'tanggal_selesai' => $this->input->post('tanggal_selesai', true) ?: null,
                'jenis_sub_tipe' => $this->input->post('jenis_sub_tipe', true) ?: '-',
                'alasan' => $this->input->post('alasan', true),
                'lokasi' => $this->input->post('lokasi', true) ?: null,
                'status' => 'Menunggu'
            ];

            // Handle upload bukti
            if (!empty($_FILES['bukti']['name'])) {
                $config['upload_path']   = './uploads/pengajuan/';
                $config['allowed_types'] = 'jpg|jpeg|png|pdf';
                $config['file_name']     = 'bukti_' . time() . '_' . $user_id;
                $this->load->library('upload', $config);
                if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, true);
                
                if ($this->upload->do_upload('bukti')) {
                    $data['bukti'] = $this->upload->data('file_name');
                    // Compress image if not PDF
                    $this->_compress_image($config['upload_path'] . $data['bukti']);
                }
            }

            $this->load->model('Pengajuan_model');
            $this->Pengajuan_model->create($data);

            // Create notification for Admin
            $this->load->model('Notification_model');
            $admin_list = $this->User_model->get_all_admin();
            $nama_user = $this->session->userdata('nama');
            foreach ($admin_list as $admin) {
                // If admin_unit, only notify if same unit
                if ($admin->role === 'admin_unit') {
                    $me = $this->User_model->get_by_id($user_id);
                    if ($admin->unit_kerja !== $me->unit_kerja) continue;
                }
                $this->Notification_model->create($admin->id, "Pengajuan $tipe baru dari $nama_user", "admin/pengajuan");
            }

            $this->session->set_flashdata('success', 'Pengajuan berhasil terkirim!');
            redirect('karyawan/pengajuan');
        }
    }

    public function notifikasi()
    {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Notifikasi';
        
        $this->load->model('Notification_model');
        $data['notifikasi'] = $this->Notification_model->get_by_user($user_id, 30);
        
        // Mark all as read when opening notification page
        $this->Notification_model->mark_all_read($user_id);

        $data['page'] = 'karyawan/notifikasi';
        $this->load->view('template', $data);
    }


    // ============ REKAP TAHUNAN ============
    public function rekap_tahunan()
    {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Rekapitulasi Tahunan';
        $data['user']  = $this->User_model->get_by_id($user_id);

        if (!$data['user']) {
            $this->session->set_flashdata('error', 'Sesi berakhir atau data user tidak ditemukan.');
            redirect('auth');
        }
        
        $tahun = $this->input->get('tahun') ?: date('Y');
        $data['tahun_filter'] = $tahun;
        
        // Setup default quotas based on image
        $data['cuti_quota'] = [
            'TAHUNAN' => 12,
            'SAKIT' => 14,
            'MELAHIRKAN' => 90,
            'ALASAN PENTING' => 60
        ];

        // Fetch user's approved cuti for the year
        $this->load->model('Cuti_model');
        $cuti_approved = $this->Cuti_model->get_by_user_status($user_id, 'Disetujui');
        
        $cuti_usage = [
            'TAHUNAN' => 0,
            'SAKIT' => 0,
            'MELAHIRKAN' => 0,
            'ALASAN PENTING' => 0
        ];

        foreach ($cuti_approved as $c) {
            $tahun_cuti = date('Y', strtotime($c->tanggal_mulai));
            if ($tahun_cuti == $tahun) {
                // Approximate days calculated from date diff
                $begin = new DateTime($c->tanggal_mulai);
                $end   = new DateTime($c->tanggal_selesai);
                $end->modify('+1 day');
                $days = $end->diff($begin)->days;
                
                $jenis = strtoupper($c->jenis_cuti);
                if (isset($cuti_usage[$jenis])) {
                    $cuti_usage[$jenis] += $days;
                } else {
                    $cuti_usage[$jenis] = $days;
                }
            }
        }
        $data['cuti_usage'] = $cuti_usage;

        // Fetch Presensi for the year
        $this->load->model('Presensi_model');
        $this->load->model('Dinas_model');

        // Hitung TK (Tanpa Keterangan) dengan lebih akurat per hari
        $created_at = $data['user']->created_at ?? date('Y-m-d H:i:s');
        $tanggal_gabung = date('Y-m-d', strtotime($created_at));
        $hari_ini_tgl = date('Y-m-d');
        
        $tk_kali = 0;
        $hadir_kali = 0;
        
        // Ambil pengaturan
        $jam_masuk_setting = trim($this->Setting_model->get_jam_masuk());
        if (strlen($jam_masuk_setting) === 5) $jam_masuk_setting .= ':00';
        
        // Ambil data libur tahun ini
        $this->load->model('HariLibur_model');
        
        // Cuti dan Dinas Luar Map (untuk skip hitungan Alpha di hari cuti/dinas)
        $cuti_map = [];
        foreach ($cuti_approved as $c) {
            $begin = new DateTime($c->tanggal_mulai);
            $end   = new DateTime($c->tanggal_selesai);
            $end->modify('+1 day'); 
            foreach (new DatePeriod($begin, new DateInterval('P1D'), $end) as $dt) {
                $cuti_map[$dt->format('Y-m-d')] = true;
            }
        }

        // Ambil Dinas Luar tahun ini untuk mapping
        $this->load->model('Dinas_model');
        $dinas_approved = $this->Dinas_model->get_by_user_status($user_id, 'Disetujui');
        $dinas_kali = 0;
        $dinas_map = [];
        foreach ($dinas_approved as $d) {
            $tahun_dinas = date('Y', strtotime($d->tanggal_mulai));
            if ($tahun_dinas == $tahun) {
                $begin = new DateTime($d->tanggal_mulai);
                $end   = new DateTime($d->tanggal_selesai);
                $end->modify('+1 day');
                $days = $end->diff($begin)->days;
                $dinas_kali += $days; // Count total days
                
                foreach (new DatePeriod($begin, new DateInterval('P1D'), $end) as $dt) {
                    $dinas_map[$dt->format('Y-m-d')] = true;
                }
            }
        }

        // Ambil Presensi tahun ini
        $presensi_all = $this->db->where('user_id', $user_id)
                                 ->like('tanggal', $tahun . '-', 'after')
                                 ->get('presensi')
                                 ->result();
        $presensi_map = [];
        foreach ($presensi_all as $p) {
            $presensi_map[$p->tanggal] = $p;
        }

        // Ambil Jadwal Shift
        $this->load->model('Shift_model');
        $jadwal_shift = $this->Shift_model->get_jadwal_by_user($user_id);
        $shift_map = [];
        foreach ($jadwal_shift as $js) {
            $shift_map[$js->hari] = $js;
        }

        // Hitung per hari untuk tahun tersebut
        $bulan_awal = ($tahun == date('Y', strtotime($tanggal_gabung))) ? date('n', strtotime($tanggal_gabung)) : 1;
        $bulan_akhir = ($tahun == date('Y')) ? date('n') : 12;

        for ($b = $bulan_awal; $b <= $bulan_akhir; $b++) {
            $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $b, (int)$tahun);
            for ($i = 1; $i <= $jumlah_hari; $i++) {
                $tgl = sprintf('%04d-%02d-%02d', $tahun, $b, $i);
                
                // Skip future days and days before joined
                if ($tgl > $hari_ini_tgl || $tgl < $tanggal_gabung) continue;
                
                $libur = $this->HariLibur_model->cek_libur($tgl);
                if ($libur) continue;
                
                // Skip jika ada Cuti atau Dinas Luar
                if (isset($cuti_map[$tgl]) || isset($dinas_map[$tgl])) continue;

                $hari_ke = date('N', strtotime($tgl));
                $shift_hari_ini = isset($shift_map[$hari_ke]) ? $shift_map[$hari_ke] : null;

                if (isset($presensi_map[$tgl])) {
                    $p = $presensi_map[$tgl];
                    $has_infraction = false;

                    // Hitung Hadir (Jika status Hadir atau Terlambat)
                    if ($p->status == 'Hadir' || $p->status == 'Terlambat') {
                        $hadir_kali++;
                    }

                    // Hitung Terlambat (Masuk ke hitungan TK)
                    if ($p->jam_masuk && $p->status != 'Alpha') {
                        $batas_waktu = $shift_hari_ini ? $shift_hari_ini->jam_masuk : $jam_masuk_setting;
                        $tMasuk = strtotime($p->jam_masuk);
                        $tBatas = strtotime($batas_waktu);
                        if ($tMasuk > $tBatas) {
                            $has_infraction = true;
                        }
                    }
                    // Hitung TAP (Tanpa Absen Pulang)
                    if (!$p->jam_pulang && $p->status != 'Alpha') {
                        $has_infraction = true;
                    }
                    // Hitung Alpha (jika ada record Alpha)
                    if ($p->status == 'Alpha') {
                        $has_infraction = true;
                    }

                    if ($has_infraction) {
                        $tk_kali++;
                    }
                } else {
                    // Alpha murni (tidak masuk kerja, tidak absen, tidak libur, bukan cuti/dinas)
                    $tk_kali++;
                }
            }
        }

        $data['hadir_kali'] = $hadir_kali + $dinas_kali; // Hadir di kantor + Dinas Luar
        $data['tk_kali']    = $tk_kali;
        $data['dinas_kali'] = $dinas_kali;

        $data['page'] = 'karyawan/rekap_tahunan';
        $this->load->view('template', $data);
    }


    // ============ RIWAYAT SHALAT ============
    public function riwayat_shalat()
    {
        $data['title'] = 'Riwayat Shalat';
        $data['user']  = (object)['nama' => $this->session->userdata('nama')];
        
        $user_id = $this->session->userdata('user_id');
        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');
        
        $data['bulan_filter'] = $bulan;
        $data['tahun_filter'] = $tahun;

        $this->load->model('PresensiShalat_model');
        $data['riwayat'] = $this->PresensiShalat_model->get_riwayat_shalat($user_id, $bulan, $tahun);

        $data['page'] = 'karyawan/riwayat_shalat';
        $this->load->view('template', $data);
    }
}
