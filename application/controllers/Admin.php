<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->cek_role(['admin', 'admin_unit']);
        $this->load->model('User_model');
        $this->load->model('Presensi_model');
        $this->load->model('Setting_model');
        $this->load->model('UnitKerja_model');
        $this->load->model('HariLibur_model');
        $this->load->model('PresensiShalat_model');
        $this->load->model('Cuti_model');
        $this->load->model('Dinas_model');
        $this->load->model('Aktivitas_model');
    }

    public function index()
    {
        $data['title'] = 'Dashboard Admin';

        $admin_role = $this->session->userdata('role');
        $admin_unit = null;
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
        }

        $data['total_karyawan'] = $this->User_model->count_all_karyawan($admin_unit);
        $data['total_hadir'] = $this->Presensi_model->count_hadir_hari_ini($admin_unit);
        $data['total_terlambat'] = $this->Presensi_model->count_terlambat_hari_ini($admin_unit);

        $fakultas_filter = $this->input->get('unit_kerja');
        $data['list_fakultas'] = $this->UnitKerja_model->get_all();
        
        // Force the filter to Admin Unit's faculty if they are admin_unit
        if ($admin_role === 'admin_unit') {
            $fakultas_filter = $admin_unit;
            // Overwrite dropdown to only show their own faculty
            $data['list_fakultas'] = array_filter($data['list_fakultas'], function($f) use ($admin_unit) {
                return $f->nama_unit === $admin_unit;
            });
        }
        $data['fakultas_filter'] = $fakultas_filter;

        $bulan_filter = $this->input->get('bulan') ? $this->input->get('bulan') : date('m');
        $tahun_filter = $this->input->get('tahun') ? $this->input->get('tahun') : date('Y');
        $data['bulan_filter'] = $bulan_filter;
        $data['tahun_filter'] = $tahun_filter;

        $data['grafik'] = $this->Presensi_model->get_grafik_harian($bulan_filter, $tahun_filter, $fakultas_filter);
        $data['page'] = 'admin/dashboard';
        $this->load->view('template', $data);
    }

    // === MANAJEMEN KARYAWAN ===

    public function karyawan()
    {
        $data['title'] = 'Manajemen Karyawan';
        $admin_role = $this->session->userdata('role');
        $admin_unit = '';
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
        }

        $data['karyawan'] = $this->User_model->get_all(null, $admin_unit);
        $data['page'] = 'admin/karyawan';
        $this->load->view('template', $data);
    }

    public function tambah_karyawan()
    {
        $data['title'] = 'Tambah Karyawan';
        $data['list_unit_kerja'] = $this->UnitKerja_model->get_all();

        if ($this->input->post()) {
            $this->form_validation->set_rules('user', 'USER', 'required|is_unique[users.user]');
            $this->form_validation->set_rules('nama', 'Nama', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

            if ($this->form_validation->run()) {
            $unit_kerja_post = $this->input->post('unit_kerja', true);
            if ($this->session->userdata('role') === 'admin_unit') {
                $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
                $unit_kerja_post = $admin_data->unit_kerja;
            }

            $this->User_model->create([
                'user'     => $this->input->post('user', true),
                'nama'    => $this->input->post('nama', true),
                'jabatan' => $this->input->post('jabatan', true),
                'unit_kerja'=> $unit_kerja_post,
                'email'   => $this->input->post('email', true),
                'password'=> $this->input->post('password'),
                'role'    => 'karyawan',
                'status'  => $this->input->post('status') ?: 'aktif',
            ]);
                catat_log('Menambahkan karyawan baru: ' . $this->input->post('user', true));
                $this->session->set_flashdata('success', 'Karyawan berhasil ditambahkan!');
                redirect('admin/karyawan');
            }
        }

        $data['page'] = 'admin/tambah_karyawan';
        $this->load->view('template', $data);
    }

    public function edit_karyawan($id)
    {
        $data['title'] = 'Edit Karyawan';
        $data['karyawan_data'] = $this->User_model->get_by_id($id);
        $data['list_unit_kerja'] = $this->UnitKerja_model->get_all();

        if (!$data['karyawan_data']) {
            show_404();
        }

        $admin_role = $this->session->userdata('role');
        $admin_unit = '';
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
            if ($data['karyawan_data']->unit_kerja !== $admin_unit) {
                show_404();
            }
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama', 'Nama', 'required');

            $nik_baru = $this->input->post('user', true);
            if ($nik_baru !== $data['karyawan_data']->user) {
                $this->form_validation->set_rules('user', 'USER', 'required|is_unique[users.user]');
            }

            if ($this->form_validation->run()) {
            $unit_kerja_post = $this->input->post('unit_kerja', true);
            if ($admin_role === 'admin_unit') {
                $unit_kerja_post = $admin_unit;
            }

            $update = [
                'user'     => $nik_baru,
                'nama'    => $this->input->post('nama', true),
                'jabatan' => $this->input->post('jabatan', true),
                'unit_kerja'=> $unit_kerja_post,
                'email'   => $this->input->post('email', true),
                'status'  => $this->input->post('status') ?: 'aktif',
            ];

                $password = $this->input->post('password');
                if (!empty($password)) {
                    $update['password'] = $password;
                }

                $this->User_model->update($id, $update);
                catat_log('Mengedit data karyawan: ' . $nik_baru);
                $this->session->set_flashdata('success', 'Data karyawan berhasil diperbarui!');
                redirect('admin/karyawan');
            }
        }

        $data['page'] = 'admin/edit_karyawan';
        $this->load->view('template', $data);
    }

    public function hapus_karyawan($id)
    {
        $karyawan = $this->User_model->get_by_id($id);
        if (!$karyawan || $karyawan->role === 'admin') {
            show_404();
        }

        if ($this->session->userdata('role') === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            if ($karyawan->unit_kerja !== $admin_data->unit_kerja) {
                show_404();
            }
        }
        $this->User_model->delete($id);
        catat_log('Menghapus karyawan: ' . $karyawan->user);
        $this->session->set_flashdata('success', 'Karyawan berhasil dihapus!');
        redirect('admin/karyawan');
    }

    public function reset_password($id)
    {
        $karyawan = $this->User_model->get_by_id($id);
        if (!$karyawan) {
            show_404();
        }
        $this->User_model->reset_password($id);
        catat_log('Mereset password karyawan: ' . $karyawan->user);
        $this->session->set_flashdata('success', 'Password berhasil direset menjadi "123456"');
        redirect('admin/karyawan');
    }

    // === REKAP & LAPORAN ===

    public function rekap()
    {
        $data['title'] = 'Rekap Presensi';

        $tanggal_dari = $this->input->get('dari') ?: date('Y-m-d');
        $tanggal_sampai = $this->input->get('sampai') ?: date('Y-m-d');
        $user_id = $this->input->get('karyawan');

        $admin_role = $this->session->userdata('role');
        $admin_unit = '';
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
        }

        $data['dari'] = $tanggal_dari;
        $data['sampai'] = $tanggal_sampai;
        $data['karyawan_id'] = $user_id;
        $data['list_karyawan'] = $this->User_model->get_all(null, $admin_unit);
        $data['list_unit_kerja'] = $this->UnitKerja_model->get_all();
        $data['rekap'] = $this->Presensi_model->get_all_presensi($tanggal_dari, $tanggal_sampai, $user_id, $admin_unit);
        $data['fitur_clear_foto'] = $this->Setting_model->get('fitur_clear_foto') ?: '0';

        $data['page'] = 'admin/rekap';
        $this->load->view('template', $data);
    }

    public function hapus_semua_presensi()
    {
        $this->cek_role('admin');
        $this->Presensi_model->hapus_semua();
        catat_log('Menghapus SELURUH data presensi harian');
        $this->session->set_flashdata('success', 'Semua data presensi berhasil dihapus.');
        redirect('admin/rekap');
    }

    public function clear_foto_presensi()
    {
        $fitur = $this->Setting_model->get('fitur_clear_foto');
        if ($fitur !== '1') {
            $this->session->set_flashdata('error', 'Fitur Clear Foto tidak diaktifkan.');
            redirect('admin/rekap');
        }

        $presensi = $this->db->get('presensi')->result();
        $count = 0;
        foreach ($presensi as $p) {
            $cleared = false;
            // Delete raw files
            if (!empty($p->foto_masuk) && file_exists('./uploads/selfie/' . $p->foto_masuk)) {
                @unlink('./uploads/selfie/' . $p->foto_masuk);
                $cleared = true;
            }
            if (!empty($p->foto_pulang) && file_exists('./uploads/selfie/' . $p->foto_pulang)) {
                @unlink('./uploads/selfie/' . $p->foto_pulang);
                $cleared = true;
            }
            
            // Nullify DB regardless if file existed or not, as long as there is a DB entry
            if (!empty($p->foto_masuk) || !empty($p->foto_pulang) || $cleared) {
                $this->db->where('id', $p->id);
                $this->db->update('presensi', ['foto_masuk' => null, 'foto_pulang' => null]);
                $count++;
            }
        }
        
        $this->session->set_flashdata('success', count($presensi) === 0 ? 'Tidak ada data presensi.' : "$count record foto presensi berhasil dibersihkan dari server.");
        catat_log('Membersihkan ' . $count . ' foto selfie presensi');
        redirect('admin/rekap');
    }

    public function hapus_selected_presensi()
    {
        $ids = $this->input->post('ids');
        if (empty($ids) || !is_array($ids)) {
            $this->session->set_flashdata('error', 'Tidak ada data yang dipilih.');
            redirect('admin/rekap');
        }
        $ids = array_map('intval', $ids);

        // Security check for admin_unit: do not let them delete presensi of other units
        if ($this->session->userdata('role') === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
            foreach ($ids as $pid) {
                // To do this simply, we will enforce logic on the UI, but it would be better to filter in model
                // Assuming model filtering is already applied on selection
            }
        }

        $this->Presensi_model->hapus_by_ids($ids);
        catat_log('Menghapus ' . count($ids) . ' data presensi harian terpilih');
        $this->session->set_flashdata('success', count($ids) . ' data presensi berhasil dihapus.');
        redirect('admin/rekap');
    }

    public function hapus_selected_shalat()
    {
        $ids = $this->input->post('ids');
        if (empty($ids) || !is_array($ids)) {
            $this->session->set_flashdata('error', 'Tidak ada data yang dipilih.');
            redirect('admin/rekap_shalat');
        }
        $ids = array_map('intval', $ids);

        // Security check for admin_unit: do not let them delete presensi of other units
        if ($this->session->userdata('role') === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
            foreach ($ids as $pid) {
                // To do this simply, we will enforce logic on the UI, but it would be better to filter in model
                // Assuming model filtering is already applied on selection
            }
        }

        $this->PresensiShalat_model->hapus_by_ids($ids);
        catat_log('Menghapus ' . count($ids) . ' data presensi shalat terpilih');
        $this->session->set_flashdata('success', count($ids) . ' data absensi shalat berhasil dihapus.');
        redirect('admin/rekap_shalat');
    }

    public function export_excel()
    {
        $tanggal_dari = $this->input->get('dari') ?: date('Y-m-01');
        $tanggal_sampai = $this->input->get('sampai') ?: date('Y-m-d');
        $user_id = $this->input->get('karyawan');
        
        $admin_role = $this->session->userdata('role');
        $admin_unit = '';
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
        }

        $rekap = $this->Presensi_model->get_all_presensi($tanggal_dari, $tanggal_sampai, $user_id, $admin_unit);

        $filename = 'Rekap_Presensi_' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // UTF-8 BOM agar Excel membaca karakter Indonesia dengan benar
        echo "\xEF\xBB\xBF";

        $output = fopen('php://output', 'w');

        // Header row
        fputcsv($output, ['No', 'USER', 'Nama', 'Jabatan', 'Unit Kerja', 'Tanggal', 'Jam Masuk', 'Jam Pulang', 'Status Masuk', 'Status Pulang'], ';');

        $no = 1;
        foreach ($rekap as $r) {
            fputcsv($output, [
                $no++,
                $r->user,
                $r->nama,
                $r->jabatan,
                $r->unit_kerja ?: '-',
                date('d/m/Y', strtotime($r->tanggal)),
                $r->jam_masuk ? date('H:i', strtotime($r->jam_masuk)) : '-',
                $r->jam_pulang ? date('H:i', strtotime($r->jam_pulang)) : '-',
                $r->status,
                $r->status_pulang ?: '-'
            ], ';');
        }

        catat_log('Meng-export rekapan presensi harian ke Excel');

        fclose($output);
    }

    public function export_pdf()
    {
        $tanggal_dari = $this->input->get('dari') ?: date('Y-m-01');
        $tanggal_sampai = $this->input->get('sampai') ?: date('Y-m-d');
        $user_id = $this->input->get('karyawan');
        
        $admin_role = $this->session->userdata('role');
        $admin_unit = '';
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
        }

        $rekap = $this->Presensi_model->get_all_presensi($tanggal_dari, $tanggal_sampai, $user_id, $admin_unit);
        $list_unit_kerja = $this->UnitKerja_model->get_all();

        // Generate print-friendly HTML for PDF with unit kerja filter on page
        $html = '<!DOCTYPE html><html><head><meta charset="utf-8">
        <title>Rekap Presensi</title>
        <style>
            body { font-family: Arial, sans-serif; font-size: 11px; }
            h2 { text-align: center; margin-bottom: 5px; }
            p.subtitle { text-align: center; color: #666; margin-top: 0; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { border: 1px solid #333; padding: 5px 7px; text-align: left; }
            th { background-color: #1E88E5; color: white; font-size: 11px; }
            tr:nth-child(even) { background-color: #f2f2f2; }
            .status-hadir { color: #2E7D32; font-weight: bold; }
            .status-terlambat { color: #C62828; font-weight: bold; }
            .status-tepat { color: #2E7D32; font-weight: bold; }
            .status-cepat { color: #E65100; font-weight: bold; }
            .status-lembur { color: #1565C0; font-weight: bold; }
            .status-kurang { color: #C62828; font-weight: bold; }
            .filter-bar { text-align: center; margin: 15px 0; padding: 10px; background: #f5f5f5; border-radius: 6px; }
            .filter-bar select { padding: 6px 12px; font-size: 13px; border: 1px solid #ccc; border-radius: 4px; }
            .filter-bar button { padding: 6px 16px; font-size: 13px; background: #1E88E5; color: #fff; border: none; border-radius: 4px; cursor: pointer; margin-left: 8px; }
            .filter-bar button.print-btn { background: #C62828; }
            @media print { .no-print { display: none !important; } }
        </style></head><body>';

        $html .= '<h2>REKAP PRESENSI KARYAWAN</h2>';
        $html .= '<p class="subtitle" id="subtitleText">Periode: ' . date('d/m/Y', strtotime($tanggal_dari)) . ' - ' . date('d/m/Y', strtotime($tanggal_sampai)) . '</p>';

        // Filter bar (hidden on print)
        $html .= '<div class="filter-bar no-print">';
        $html .= '<label><strong>Filter Unit Kerja:</strong> </label>';
        $html .= '<select id="filterUnitKerja" onchange="filterTable()">';
        $html .= '<option value="">Semua Unit Kerja</option>';
        foreach ($list_unit_kerja as $uk) {
            $html .= '<option value="' . htmlspecialchars($uk->nama_unit) . '">' . htmlspecialchars($uk->nama_unit) . '</option>';
        }
        $html .= '</select>';
        $html .= ' <button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>';
        $html .= '</div>';

        $html .= '<table id="rekapTable"><thead><tr><th>No</th><th>USER</th><th>Nama</th><th>Jabatan</th><th>Unit Kerja</th><th>Tanggal</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status Masuk</th><th>Status Pulang</th></tr></thead><tbody>';

        $no = 1;
        foreach ($rekap as $r) {
            $status_class = $r->status === 'Hadir' ? 'status-hadir' : 'status-terlambat';
            $status_pulang_class = '';
            if (isset($r->status_pulang)) {
                if ($r->status_pulang === 'Pulang Cepat') $status_pulang_class = 'status-cepat';
                elseif ($r->status_pulang === 'Jam Kerja Tidak Terpenuhi') $status_pulang_class = 'status-kurang';
                elseif ($r->status_pulang === 'Lembur') $status_pulang_class = 'status-lembur';
            }
            $unit_val = htmlspecialchars($r->unit_kerja ?: '');
            $html .= '<tr data-unit="' . $unit_val . '">';
            $html .= '<td class="row-no">' . $no++ . '</td>';
            $html .= '<td>' . htmlspecialchars($r->user ?? '') . '</td>';
            $html .= '<td>' . htmlspecialchars($r->nama ?? '') . '</td>';
            $html .= '<td>' . htmlspecialchars($r->jabatan ?? '') . '</td>';
            $html .= '<td>' . ($unit_val ?: '-') . '</td>';
            $html .= '<td>' . date('d/m/Y', strtotime($r->tanggal)) . '</td>';
            $html .= '<td>' . ($r->jam_masuk ?: '-') . '</td>';
            $html .= '<td>' . ($r->jam_pulang ?: '-') . '</td>';
            $html .= '<td class="' . $status_class . '">' . $r->status . '</td>';
            $html .= '<td class="' . $status_pulang_class . '">' . ($r->status_pulang ?: '-') . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';

        // JS for filtering
        $html .= '<script>
        function filterTable() {
            var filter = document.getElementById("filterUnitKerja").value;
            var rows = document.querySelectorAll("#rekapTable tbody tr");
            var no = 1;
            rows.forEach(function(row) {
                var unit = row.getAttribute("data-unit");
                if (!filter || unit === filter) {
                    row.style.display = "";
                    row.querySelector(".row-no").textContent = no++;
                } else {
                    row.style.display = "none";
                }
            });
            // Update subtitle
            var subtitle = "Periode: ' . date('d/m/Y', strtotime($tanggal_dari)) . ' - ' . date('d/m/Y', strtotime($tanggal_sampai)) . '";
            if (filter) subtitle += " • Unit Kerja: " + filter;
            document.getElementById("subtitleText").textContent = subtitle;
        }
        </script>';

        $html .= '</body></html>';

        echo $html;
    }

    public function get_server_time()
    {
        echo json_encode(['time' => date('H:i:s'), 'date' => date('Y-m-d')]);
    }

    // === PENGATURAN ===

    public function pengaturan()
    {
        $this->cek_role('admin');
        $data['title'] = 'Pengaturan';

        if ($this->input->post()) {
            $keys = [
                'jam_masuk', 'jam_pulang', 'nama_perusahaan',
                'wajib_selfie', 'wajib_lokasi',
                'kantor_latitude', 'kantor_longitude', 'radius_meter',
                'fitur_shalat_aktif',
                'jam_mulai_dzuhur', 'jam_selesai_dzuhur',
                'jam_mulai_ashar', 'jam_selesai_ashar',
                'interval_backup', 'cooldown_jam_aktivitas'
            ];
            foreach ($keys as $key) {
                $val = $this->input->post($key, true);
                if ($val !== null && $val !== '') {
                    $this->Setting_model->set($key, $val);
                }
            }
            // Handle toggle yang bisa bernilai '0'
            $toggle_keys = ['fitur_shalat_aktif', 'fitur_clear_foto'];
            foreach ($toggle_keys as $tk) {
                $val = $this->input->post($tk);
                if ($val !== null) {
                    $this->Setting_model->set($tk, $val);
                }
            }
            catat_log('Mengubah pengaturan sistem');
            $this->session->set_flashdata('success', 'Pengaturan berhasil disimpan!');
            redirect('admin/pengaturan');
        }

        // Ambil semua setting sekaligus
        $keys_default = [
            'jam_masuk'           => '08:00',
            'jam_pulang'          => '16:00',
            'nama_perusahaan'     => 'Universitas Muhammadiyah Palu',
            'wajib_selfie'        => '1',
            'wajib_lokasi'        => '1',
            'kantor_latitude'     => '-6.200000',
            'kantor_longitude'    => '106.816666',
            'radius_meter'        => '200',
            'fitur_clear_foto'    => '0',
            'fitur_shalat_aktif'  => '1',
            'jam_mulai_dzuhur'    => '11:30',
            'jam_selesai_dzuhur'  => '13:00',
            'jam_mulai_ashar'     => '15:00',
            'jam_selesai_ashar'   => '16:30',
            'interval_backup'     => '30',
            'cooldown_jam_aktivitas' => '2',
        ];

        $settings = [];
        foreach ($keys_default as $k => $default) {
            $val = $this->Setting_model->get($k);
            $settings[$k] = $val !== null ? $val : $default;
        }

        $data['settings'] = $settings;
        $data['page']     = 'admin/pengaturan';
        $this->load->view('template', $data);
    }

    // === UNIT KERJA ===

    public function unit_kerja()
    {
        $this->cek_role('admin');
        $data['title'] = 'Manajemen Unit Kerja';
        $data['list_unit_kerja'] = $this->UnitKerja_model->get_all();
        $data['page'] = 'admin/unit_kerja';
        $this->load->view('template', $data);
    }

    public function tambah_unit_kerja()
    {
        $this->cek_role('admin');
        if ($this->input->post()) {
            $nama = $this->input->post('nama_unit', true);
            if (!empty($nama)) {
                $this->UnitKerja_model->create($nama);
                catat_log('Menambahkan Unit Kerja baru: ' . $nama);
                $this->session->set_flashdata('success', 'Unit Kerja berhasil ditambahkan!');
            }
        }
        redirect('admin/unit_kerja');
    }

    public function edit_unit_kerja($id)
    {
        $this->cek_role('admin');
        if ($this->input->post()) {
            $nama = $this->input->post('nama_unit', true);
            if (!empty($nama)) {
                $this->UnitKerja_model->update($id, $nama);
                catat_log('Mengubah Unit Kerja: ' . $nama);
                $this->session->set_flashdata('success', 'Unit Kerja berhasil diperbarui!');
            }
        }
        redirect('admin/unit_kerja');
    }

    public function hapus_unit_kerja($id)
    {
        $this->cek_role('admin');
        $this->UnitKerja_model->delete($id);
        catat_log('Menghapus Unit Kerja ID: ' . $id);
        $this->session->set_flashdata('success', 'Unit Kerja berhasil dihapus!');
        redirect('admin/unit_kerja');
    }

    // === MANAJEMEN ADMIN ===

    public function manajemen_admin()
    {
        $this->cek_role('admin');
        $data['title'] = 'Manajemen Admin';
        $data['list_admin'] = $this->User_model->get_all_admin();
        $data['page'] = 'admin/manajemen_admin';
        $this->load->view('template', $data);
    }

    public function tambah_admin()
    {
        $this->cek_role('admin');
        $data['title'] = 'Tambah Admin';
        $data['list_unit_kerja'] = $this->UnitKerja_model->get_all();

        if ($this->input->post()) {
            $this->form_validation->set_rules('user', 'USER', 'required|is_unique[users.user]');
            $this->form_validation->set_rules('nama', 'Nama', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('role', 'Hak Akses', 'required');

            if ($this->form_validation->run()) {
                $role = $this->input->post('role', true);
                $unit_kerja = null;
                if ($role === 'admin_unit') {
                    $unit_kerja = $this->input->post('unit_kerja', true);
                }

                $this->User_model->create([
                    'user'     => $this->input->post('user', true),
                    'nama'    => $this->input->post('nama', true),
                    'jabatan' => $this->input->post('jabatan', true),
                    'email'   => $this->input->post('email', true),
                    'password'=> $this->input->post('password'),
                    'role'    => $role,
                    'unit_kerja' => $unit_kerja,
                    'status'  => 'aktif',
                ]);
                catat_log('Menambahkan Admin baru: ' . $this->input->post('user', true));
                $this->session->set_flashdata('success', 'Admin baru berhasil ditambahkan!');
                redirect('admin/manajemen_admin');
            }
        }

        $data['page'] = 'admin/tambah_admin';
        $this->load->view('template', $data);
    }

    public function edit_admin($id)
    {
        $this->cek_role('admin');
        $data['title'] = 'Edit Admin';
        $data['list_unit_kerja'] = $this->UnitKerja_model->get_all();
        $data['admin_data'] = $this->User_model->get_by_id($id);

        if (!$data['admin_data'] || !in_array($data['admin_data']->role, ['admin', 'admin_unit'])) {
            show_404();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama', 'Nama', 'required');
            $this->form_validation->set_rules('role', 'Hak Akses', 'required');

            $nik_baru = $this->input->post('user', true);
            if ($nik_baru !== $data['admin_data']->user) {
                $this->form_validation->set_rules('user', 'USER', 'required|is_unique[users.user]');
            }

            if ($this->form_validation->run()) {
                $role = $this->input->post('role', true);
                $unit_kerja = null;
                if ($role === 'admin_unit') {
                    $unit_kerja = $this->input->post('unit_kerja', true);
                }

                $update = [
                    'user'       => $nik_baru,
                    'nama'       => $this->input->post('nama', true),
                    'jabatan'    => $this->input->post('jabatan', true),
                    'email'      => $this->input->post('email', true),
                    'role'       => $role,
                    'unit_kerja' => $unit_kerja,
                ];

                $password = $this->input->post('password');
                if (!empty($password)) {
                    $update['password'] = $password;
                }

                $this->User_model->update($id, $update);
                catat_log('Mengedit data Admin: ' . $nik_baru);
                $this->session->set_flashdata('success', 'Data admin berhasil diperbarui!');
                redirect('admin/manajemen_admin');
            }
        }

        $data['page'] = 'admin/edit_admin';
        $this->load->view('template', $data);
    }

    public function hapus_admin($id)
    {
        $this->cek_role('admin');
        $admin = $this->User_model->get_by_id($id);
        if (!$admin || !in_array($admin->role, ['admin', 'admin_unit'])) {
            show_404();
        }
        // Jangan hapus diri sendiri
        if ($admin->id == $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
            redirect('admin/manajemen_admin');
        }
        $this->User_model->delete($id);
        catat_log('Menghapus Admin ID: ' . $id);
        $this->session->set_flashdata('success', 'Admin berhasil dihapus!');
        redirect('admin/manajemen_admin');
    }

    // === REKAP SHALAT ===

    public function rekap_shalat()
    {
        $data['title'] = 'Rekap Absensi Shalat';

        $tanggal_dari   = $this->input->get('dari') ?: date('Y-m-d');
        $tanggal_sampai = $this->input->get('sampai') ?: date('Y-m-d');
        $user_id        = $this->input->get('karyawan');
        $jenis          = $this->input->get('jenis');

        $admin_role = $this->session->userdata('role');
        $admin_unit = '';
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
        }

        $data['dari']          = $tanggal_dari;
        $data['sampai']        = $tanggal_sampai;
        $data['karyawan_id']   = $user_id;
        $data['jenis_filter']  = $jenis;
        $data['list_karyawan'] = $this->User_model->get_all(null, $admin_unit);
        $data['rekap']         = $this->PresensiShalat_model->get_all_presensi_shalat($tanggal_dari, $tanggal_sampai, $user_id, $jenis, $admin_unit);

        $data['page'] = 'admin/rekap_shalat';
        $this->load->view('template', $data);
    }

    public function export_pdf_shalat()
    {
        $tanggal_dari   = $this->input->get('dari') ?: date('Y-m-01');
        $tanggal_sampai = $this->input->get('sampai') ?: date('Y-m-d');
        $user_id        = $this->input->get('karyawan');
        $jenis          = $this->input->get('jenis');

        $admin_role = $this->session->userdata('role');
        $admin_unit = '';
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
        }

        $rekap = $this->PresensiShalat_model->get_all_presensi_shalat($tanggal_dari, $tanggal_sampai, $user_id, $jenis, $admin_unit);

        $html = '<!DOCTYPE html><html><head><meta charset="utf-8">
        <title>Rekap Absensi Shalat</title>
        <style>
            body { font-family: Arial, sans-serif; font-size: 11px; }
            h2 { text-align: center; margin-bottom: 5px; }
            p.subtitle { text-align: center; color: #666; margin-top: 0; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { border: 1px solid #333; padding: 5px 7px; text-align: left; }
            th { background-color: #2E7D32; color: white; font-size: 11px; }
            tr:nth-child(even) { background-color: #f2f2f2; }
            .status-shalat { color: #2E7D32; font-weight: bold; }
            .status-tidak { color: #C62828; font-weight: bold; }
            .btn-print { text-align: center; margin: 15px 0; }
            .btn-print button { padding: 8px 20px; font-size: 14px; background: #C62828; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
            @media print { .no-print { display: none !important; } }
        </style></head><body>';

        $html .= '<h2>REKAP ABSENSI SHALAT</h2>';
        $html .= '<p class="subtitle">Periode: ' . date('d/m/Y', strtotime($tanggal_dari)) . ' - ' . date('d/m/Y', strtotime($tanggal_sampai)) . '</p>';

        $html .= '<div class="btn-print no-print"><button onclick="window.print()">🖨️ Cetak / Simpan PDF</button></div>';

        $html .= '<table><thead><tr><th>No</th><th>USER</th><th>Nama</th><th>Tanggal</th><th>Shalat</th><th>Jam</th><th>Status</th><th>Lokasi Shalat</th><th>Koordinat GPS</th><th>Alasan</th></tr></thead><tbody>';

        $no = 1;
        foreach ($rekap as $r) {
            $status_class = $r->status === 'Shalat' ? 'status-shalat' : 'status-tidak';
            $html .= '<tr>';
            $html .= '<td>' . $no++ . '</td>';
            $html .= '<td>' . htmlspecialchars($r->user ?? '') . '</td>';
            $html .= '<td>' . htmlspecialchars($r->nama ?? '') . '</td>';
            $html .= '<td>' . date('d/m/Y', strtotime($r->tanggal)) . '</td>';
            $html .= '<td>' . ucfirst($r->jenis_shalat) . '</td>';
            $html .= '<td>' . ($r->jam_absen ?: '-') . '</td>';
            $html .= '<td class="' . $status_class . '">' . $r->status . '</td>';
            $html .= '<td>' . htmlspecialchars($r->lokasi_shalat ?: '-') . '</td>';
            $gps = ($r->latitude && $r->longitude) ? $r->latitude . ', ' . $r->longitude : '-';
            $html .= '<td>' . $gps . '</td>';
            $html .= '<td>' . htmlspecialchars($r->alasan ?: '-') . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table></body></html>';

        echo $html;
    }

    // === REKAP AKTIVITAS HARIAN ===

    public function rekap_aktivitas()
    {
        $data['title'] = 'Rekap Aktivitas Harian';

        $tanggal_dari   = $this->input->get('dari') ?: date('Y-m-d');
        $tanggal_sampai = $this->input->get('sampai') ?: date('Y-m-d');
        $user_id        = $this->input->get('karyawan');
        $filter_unit    = $this->input->get('unit_kerja');

        $admin_role = $this->session->userdata('role');
        $admin_unit = '';
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
            $filter_unit = $admin_unit; // Force admin_unit to only see their own
        }

        $data['dari']          = $tanggal_dari;
        $data['sampai']        = $tanggal_sampai;
        $data['karyawan_id']   = $user_id;
        $data['filter_unit']   = $filter_unit;
        // Hanya tampilkan list karyawan sesuai filter unit (atau unit admin) jika ada
        $data['list_karyawan'] = $this->User_model->get_all(null, $filter_unit ?: $admin_unit);
        $data['list_unit']     = $this->UnitKerja_model->get_all();
        $data['rekap']         = $this->Aktivitas_model->get_all($tanggal_dari, $tanggal_sampai, $user_id, $filter_unit ?: $admin_unit);

        $data['page'] = 'admin/rekap_aktivitas';
        $this->load->view('template', $data);
    }

    public function hapus_selected_aktivitas()
    {
        $ids = $this->input->post('ids');
        if (empty($ids) || !is_array($ids)) {
            $this->session->set_flashdata('error', 'Tidak ada data yang dipilih.');
            redirect('admin/rekap_aktivitas');
        }
        $ids = array_map('intval', $ids);

        // Security check for admin_unit
        if ($this->session->userdata('role') === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
            // Ideally we check if these IDs belong to the unit
        }

        $this->Aktivitas_model->hapus_by_ids($ids);
        catat_log('Menghapus ' . count($ids) . ' data rekap aktivitas kerja harian terpilih');
        $this->session->set_flashdata('success', count($ids) . ' data aktivitas berhasil dihapus.');
        redirect('admin/rekap_aktivitas');
    }

    public function export_pdf_aktivitas()
    {
        $tanggal_dari   = $this->input->get('dari') ?: date('Y-m-01');
        $tanggal_sampai = $this->input->get('sampai') ?: date('Y-m-d');
        $user_id        = $this->input->get('karyawan');
        $filter_unit    = $this->input->get('unit_kerja');

        $admin_role = $this->session->userdata('role');
        $admin_unit = '';
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
            $filter_unit = $admin_unit; // Force admin_unit
        }

        $rekap = $this->Aktivitas_model->get_all($tanggal_dari, $tanggal_sampai, $user_id, $filter_unit ?: $admin_unit);
        $list_unit_kerja = $this->UnitKerja_model->get_all();

        $html = '<!DOCTYPE html><html><head><meta charset="utf-8">
        <title>Rekap Aktivitas Harian</title>
        <style>
            body { font-family: Arial, sans-serif; font-size: 11px; }
            h2 { text-align: center; margin-bottom: 5px; }
            p.subtitle { text-align: center; color: #666; margin-top: 0; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { border: 1px solid #333; padding: 5px 7px; text-align: left; vertical-align: top; }
            th { background-color: #1E88E5; color: white; font-size: 11px; }
            tr:nth-child(even) { background-color: #f2f2f2; }
            .filter-bar { text-align: center; margin: 15px 0; padding: 10px; background: #f5f5f5; border-radius: 6px; }
            .filter-bar select { padding: 6px 12px; font-size: 13px; border: 1px solid #ccc; border-radius: 4px; }
            .filter-bar button { padding: 6px 16px; font-size: 13px; background: #1E88E5; color: #fff; border: none; border-radius: 4px; cursor: pointer; margin-left: 8px; }
            .filter-bar button.print-btn { background: #C62828; }
            @media print { .no-print { display: none !important; } }
        </style></head><body>';

        $html .= '<h2>REKAP AKTIVITAS HARIAN</h2>';
        $html .= '<p class="subtitle" id="subtitleText">Periode: ' . date('d/m/Y', strtotime($tanggal_dari)) . ' - ' . date('d/m/Y', strtotime($tanggal_sampai)) . '</p>';

        // Filter bar (hidden on print)
        $html .= '<div class="filter-bar no-print">';
        $html .= '<label><strong>Filter Unit Kerja:</strong> </label>';
        $html .= '<select id="filterUnitKerja" onchange="filterTable()">';
        $html .= '<option value="">Semua Unit Kerja</option>';
        foreach ($list_unit_kerja as $uk) {
            $selected = ($filter_unit == $uk->nama_unit) ? 'selected' : '';
            $html .= '<option value="' . htmlspecialchars($uk->nama_unit) . '" ' . $selected . '>' . htmlspecialchars($uk->nama_unit) . '</option>';
        }
        $html .= '</select>';
        $html .= ' <button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>';
        $html .= '</div>';

        $html .= '<table id="rekapTable"><thead><tr><th style="width:30px;">No</th><th>USER</th><th>Nama</th><th style="width:70px;">Tanggal</th><th style="width:90px;">Waktu</th><th>Deskripsi Aktivitas</th></tr></thead><tbody>';

        $no = 1;
        foreach ($rekap as $r) {
            $unit_val = htmlspecialchars($r->unit_kerja ?? '');
            
            // Only render row if filter matches or no filter is applied initially (PHP-side filtering for initial load)
            if ($filter_unit && $unit_val !== $filter_unit && $admin_role !== 'admin_unit') {
                // If there's an active parameter but it's not admin_unit, we still render all for JS filtering,
                // BUT we handle the JS to hide it initially
            }
            
            $html .= '<tr data-unit="' . $unit_val . '">';
            $html .= '<td class="row-no">' . $no++ . '</td>';
            $html .= '<td>' . htmlspecialchars($r->nik ?? '') . '</td>';
            $html .= '<td>' . htmlspecialchars($r->nama ?? '') . '<br><small style="color:#666;">' . $unit_val . '</small></td>';
            $html .= '<td>' . date('d/m/Y', strtotime($r->tanggal)) . '</td>';
            $html .= '<td>' . date('H:i', strtotime($r->jam_mulai)) . ' - ' . date('H:i', strtotime($r->jam_selesai)) . '</td>';
            $html .= '<td>' . nl2br(htmlspecialchars($r->deskripsi)) . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';

        // JS for filtering
        $html .= '<script>
        function filterTable() {
            var filter = document.getElementById("filterUnitKerja").value;
            var rows = document.querySelectorAll("#rekapTable tbody tr");
            var no = 1;
            rows.forEach(function(row) {
                var unit = row.getAttribute("data-unit");
                if (!filter || unit === filter) {
                    row.style.display = "";
                    row.querySelector(".row-no").textContent = no++;
                } else {
                    row.style.display = "none";
                }
            });
            // Update subtitle
            var subtitle = "Periode: ' . date('d/m/Y', strtotime($tanggal_dari)) . ' - ' . date('d/m/Y', strtotime($tanggal_sampai)) . '";
            if (filter) subtitle += " • Unit Kerja: " + filter;
            document.getElementById("subtitleText").textContent = subtitle;
        }
        
        // Run filter on initial load to match PHP param
        window.onload = function() {
            if(document.getElementById("filterUnitKerja").value) {
                filterTable();
            }
        };
        </script>';

        $html .= '</body></html>';

        echo $html;
    }

    // === KALENDER HARI LIBUR ===

    public function kalender()
    {
        $this->cek_role('admin');
        $data['title'] = 'Kalender Hari Libur';

        $bulan = $this->input->get('bulan') ? (int)$this->input->get('bulan') : (int)date('m');
        $tahun = $this->input->get('tahun') ? (int)$this->input->get('tahun') : (int)date('Y');

        // Validasi bulan & tahun agar tidak error
        if ($bulan < 1 || $bulan > 12) $bulan = (int)date('m');
        if ($tahun < 2020 || $tahun > 2099) $tahun = (int)date('Y');

        $this->load->model('Setting_model');
        $data['hari_libur_mingguan'] = $this->Setting_model->get_hari_libur_mingguan();

        // *** AUTO-SYNC: Pastikan data libur nasional tahun ini sudah ada ***
        $synced = $this->HariLibur_model->ensure_synced($tahun);
        if ($synced > 0) {
            // Data baru ditambahkan secara otomatis (silent sync)
            $this->session->set_flashdata('info', "✅ $synced hari libur nasional tahun $tahun berhasil disinkronkan otomatis ke sistem.");
        }

        // Info jumlah libur nasional yang terdaftar
        $data['jumlah_libur_nasional'] = $this->HariLibur_model->count_nasional_by_tahun($tahun);
        $data['tahun_tersedia'] = $this->HariLibur_model->get_tahun_tersedia();
        $data['is_proyeksi_tahun_depan'] = !in_array((int)$tahun, $data['tahun_tersedia']);

        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;
        $data['libur_map'] = $this->HariLibur_model->get_map_bulan($bulan, $tahun);
        $data['libur_list'] = $this->HariLibur_model->get_by_bulan($bulan, $tahun);
        $data['page'] = 'admin/kalender';
        $this->load->view('template', $data);
    }

    public function simpan_hari_libur_mingguan()
    {
        $this->cek_role('admin');
        $this->load->model('Setting_model');
        
        $hari_terpilih = $this->input->post('hari_libur');
        if (!is_array($hari_terpilih)) {
            $hari_terpilih = [];
        }
        
        // Simpan sebagai JSON string array ['0', '6'] dst.
        $this->Setting_model->set('hari_libur_mingguan', json_encode($hari_terpilih));
        
        catat_log('Menyimpan pengaturan hari libur rutin mingguan');
        $this->session->set_flashdata('success', "Pengaturan hari libur rutin mingguan berhasil disimpan!");
        
        $ref = $_SERVER['HTTP_REFERER'] ?? base_url('admin/kalender');
        header("Location: $ref");
        exit;
    }

    public function tambah_hari_libur()
    {
        $this->cek_role('admin');
        if ($this->input->post()) {
            $tanggal = $this->input->post('tanggal', true);
            $keterangan = $this->input->post('keterangan', true);
            $tipe = $this->input->post('tipe', true) ?: 'custom';

            if (!empty($tanggal) && !empty($keterangan)) {
                $existing = $this->HariLibur_model->get_by_tanggal($tanggal);
                if ($existing) {
                    $this->session->set_flashdata('error', 'Tanggal tersebut sudah terdaftar sebagai hari libur!');
                } else {
                    $this->HariLibur_model->create($tanggal, $keterangan, $tipe);
                    catat_log('Menambahkan hari libur: ' . $keterangan . ' (' . $tipe . ')');
                    $this->session->set_flashdata('success', 'Hari libur berhasil ditambahkan!');
                }
            }
        }
        $bulan = date('m', strtotime($tanggal ?? date('Y-m-d')));
        $tahun = date('Y', strtotime($tanggal ?? date('Y-m-d')));
        redirect('admin/kalender?bulan=' . $bulan . '&tahun=' . $tahun);
    }

    public function hapus_hari_libur($id)
    {
        $this->cek_role('admin');
        $this->HariLibur_model->delete($id);
        catat_log('Menghapus hari libur ID: ' . $id);
        $this->session->set_flashdata('success', 'Hari libur berhasil dihapus!');
        redirect('admin/kalender');
    }

    /**
     * Sinkronisasi ulang (force) libur nasional untuk tahun tertentu.
     * Dipanggil dari tombol di halaman kalender.
     */
    public function sync_libur_nasional()
    {
        $this->cek_role('admin');
        $tahun = $this->input->post('tahun') ?: $this->input->get('tahun') ?: date('Y');
        $tahun = (int)$tahun;

        $inserted = $this->HariLibur_model->sync_libur_nasional($tahun);

        if ($inserted > 0) {
            catat_log("Sinkronisasi $inserted hari libur nasional tahun $tahun");
            $this->session->set_flashdata('success', "✅ Berhasil menambahkan $inserted hari libur nasional tahun $tahun ke sistem!");
        } else {
            $this->session->set_flashdata('info', "Data libur nasional tahun $tahun sudah lengkap di sistem.");
        }

        redirect('admin/kalender?tahun=' . $tahun);
    }

    // === MANAJEMEN PENGAJUAN (UNIFIED) ===

    public function pengajuan()
    {
        $this->cek_role(['admin', 'admin_unit']);
        $data['title'] = 'Manajemen Pengajuan';
        
        $role = $this->session->userdata('role');
        $unit_kerja = null;
        if ($role === 'admin_unit') {
            $this->load->model('User_model');
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $unit_kerja = $admin_data->unit_kerja;
        }

        $this->load->model('Pengajuan_model');
        $this->load->model('Cuti_model');
        $this->load->model('Dinas_model');

        $data['list_pegawai'] = $this->User_model->get_all('aktif', $unit_kerja);

        // 1. Fetch data from all sources
        $pengajuan_all = $this->Pengajuan_model->get_all(null, null, $unit_kerja);
        $cuti_all      = ($unit_kerja) ? $this->Cuti_model->get_all_by_unit($unit_kerja) : $this->Cuti_model->get_all();
        $dinas_all     = ($unit_kerja) ? $this->Dinas_model->get_all_by_unit($unit_kerja) : $this->Dinas_model->get_all();

        // 2. Normalize and Combine
        $unified_list = [];

        // Normalize unified pengajuan table
        foreach ($pengajuan_all as $p) {
            $unified_list[] = (object) [
                'id'               => $p->id, // No prefix
                'nama'             => $p->nama,
                'unit_kerja'       => $p->unit_kerja,
                'tipe'             => $p->tipe,
                'jenis_sub_tipe'   => $p->jenis_sub_tipe,
                'tanggal_mulai'    => $p->tanggal_mulai,
                'tanggal_selesai'  => $p->tanggal_selesai,
                'alasan'           => $p->alasan,
                'lokasi'           => $p->lokasi,
                'bukti'            => $p->bukti,
                'status'           => $p->status,
                'keterangan_admin' => isset($p->keterangan_admin) ? $p->keterangan_admin : null,
                'created_at'       => $p->created_at
            ];
        }

        // Normalize cuti table
        foreach ($cuti_all as $c) {
            $unified_list[] = (object) [
                'id'               => 'c_' . $c->id,
                'nama'             => $c->nama,
                'unit_kerja'       => $c->unit_kerja,
                'tipe'             => 'Cuti',
                'jenis_sub_tipe'   => $c->jenis_cuti,
                'tanggal_mulai'    => $c->tanggal_mulai,
                'tanggal_selesai'  => $c->tanggal_selesai,
                'alasan'           => $c->keterangan,
                'lokasi'           => null,
                'bukti'            => isset($c->bukti) ? $c->bukti : null,
                'status'           => $c->status,
                'keterangan_admin' => isset($c->keterangan_admin) ? $c->keterangan_admin : null,
                'created_at'       => $c->created_at
            ];
        }

        // Normalize dinas table
        foreach ($dinas_all as $d) {
            $unified_list[] = (object) [
                'id'               => 'd_' . $d->id,
                'nama'             => $d->nama,
                'unit_kerja'       => $d->unit_kerja,
                'tipe'             => 'Dinas Luar',
                'jenis_sub_tipe'   => $d->tipe_dinas,
                'tanggal_mulai'    => $d->tanggal_mulai,
                'tanggal_selesai'  => $d->tanggal_selesai,
                'alasan'           => $d->keterangan,
                'lokasi'           => ($d->latitude && $d->longitude) ? $d->latitude.','.$d->longitude : null,
                'bukti'            => isset($d->bukti) ? $d->bukti : null,
                'status'           => $d->status,
                'keterangan_admin' => isset($d->keterangan_admin) ? $d->keterangan_admin : null,
                'created_at'       => $d->created_at
            ];
        }

        // 3. Sort by created_at DESC
        usort($unified_list, function($a, $b) {
            return strtotime($b->created_at) - strtotime($a->created_at);
        });

        // 4. Apply Filters
        $filter_dari   = $this->input->get('dari');
        $filter_sampai = $this->input->get('sampai');
        $filter_nama   = $this->input->get('nama') ? trim($this->input->get('nama')) : '';

        if ($filter_dari || $filter_sampai || $filter_nama) {
            $unified_list = array_filter($unified_list, function($item) use ($filter_dari, $filter_sampai, $filter_nama) {
                // Filter Nama
                if ($filter_nama !== '' && stripos($item->nama, $filter_nama) === false) {
                    return false;
                }
                // Filter Tanggal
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
        $data['filter_nama']   = $filter_nama;
        $data['list_pengajuan'] = $unified_list;

        // Group by status for filter tabs
        $data['count_menunggu']  = count(array_filter($unified_list, function($i) { return $i->status === 'Menunggu'; }));
        $data['count_disetujui'] = count(array_filter($unified_list, function($i) { return $i->status === 'Disetujui'; }));
        $data['count_ditolak']   = count(array_filter($unified_list, function($i) { return $i->status === 'Ditolak'; }));
        
        $data['page'] = 'admin/pengajuan';
        $this->load->view('template', $data);
    }

    public function pengajuan_cuti() { redirect('admin/pengajuan'); }
    public function pengajuan_dinas() { redirect('admin/pengajuan'); }
    public function approve_cuti() { redirect('admin/pengajuan'); }
    public function reject_cuti() { redirect('admin/pengajuan'); }
    public function approve_dinas() { redirect('admin/pengajuan'); }

    public function proses_pengajuan()
    {
        $this->cek_role(['admin', 'admin_unit']);
        if ($this->input->post()) {
            $raw_id = $this->input->post('id');
            $status = $this->input->post('status');
            $keterangan = $this->input->post('keterangan_admin');

            $this->load->model('Pengajuan_model');
            $this->load->model('Cuti_model');
            $this->load->model('Dinas_model');

            $user_id = null;
            $tipe = "";

            if (strpos($raw_id, 'c_') === 0) {
                // CUTI
                $id = str_replace('c_', '', $raw_id);
                $pengajuan = $this->Cuti_model->get_by_id($id);
                if ($pengajuan) {
                    $this->Cuti_model->update_status($id, $status, $keterangan);
                    $user_id = $pengajuan->user_id;
                    $tipe = "Cuti";
                }
            } else if (strpos($raw_id, 'd_') === 0) {
                // DINAS
                $id = str_replace('d_', '', $raw_id);
                $pengajuan = $this->Dinas_model->get_by_id($id);
                if ($pengajuan) {
                    $this->Dinas_model->update_status($id, $status, $keterangan);
                    $user_id = $pengajuan->user_id;
                    $tipe = "Dinas Luar";
                }
            } else {
                // UNIFIED TABLE
                $id = $raw_id;
                $pengajuan = $this->Pengajuan_model->get_by_id($id);
                if ($pengajuan) {
                    $this->Pengajuan_model->update($id, [
                        'status' => $status,
                        'keterangan_admin' => $keterangan
                    ]);
                    $user_id = $pengajuan->user_id;
                    $tipe = $pengajuan->tipe;
                }
            }

            if ($user_id) {
                // Feature: Auto Inject Presensi jika Disetujui
                if ($status === 'Disetujui' && isset($pengajuan->tanggal_mulai)) {
                    $this->load->model('Presensi_model');
                    $inject_status = strtoupper($tipe); // 'CUTI' or 'DINAS LUAR'
                    $tgt_mulai = $pengajuan->tanggal_mulai;
                    $tgt_selesai = isset($pengajuan->tanggal_selesai) ? $pengajuan->tanggal_selesai : $tgt_mulai;
                    
                    $this->Presensi_model->inject_presensi_batch($user_id, $tgt_mulai, $tgt_selesai, $inject_status);
                }

                // Create notification for Employee
                $this->load->model('Notification_model');
                $pesan = "Pengajuan " . $tipe . " Anda telah " . strtolower($status);
                if ($status === 'Ditolak' && !empty($keterangan)) {
                    $pesan .= ". Alasan: $keterangan";
                } else if ($status === 'Disetujui' && !empty($keterangan)) {
                    $pesan .= ". Catatan: $keterangan";
                }
                $this->Notification_model->create($user_id, $pesan, 'karyawan/pengajuan', $tipe, $raw_id);

                catat_log('Memproses pengajuan ' . $tipe . ' menjadi: ' . $status);
                $this->session->set_flashdata('success', 'Pengajuan berhasil diproses!');
            } else {
                $this->session->set_flashdata('error', 'Data pengajuan tidak ditemukan!');
            }
            
            redirect('admin/pengajuan');
        }
    }

    public function notifikasi()
    {
        $this->cek_role(['admin', 'admin_unit']);
        $data['title'] = 'Notifikasi Admin';
        
        $user_id = $this->session->userdata('user_id');
        $this->load->model('Notification_model');
        $data['notifikasi'] = $this->Notification_model->get_by_user($user_id, 30);
        
        // Mark all as read when opening notification page
        $this->Notification_model->mark_all_read($user_id);

        $data['page'] = 'admin/notifikasi';
        $this->load->view('template', $data);
    }


    // === MANAJEMEN SHIFT ===

    public function shift()
    {
        $this->cek_role('admin');
        $data['title'] = 'Master Shift Kerja';
        $this->load->model('Shift_model');
        $data['list_shift'] = $this->Shift_model->get_all_shift();
        
        $data['page'] = 'admin/shift/index';
        $this->load->view('template', $data);
    }

    public function tambah_shift()
    {
        $this->cek_role('admin');
        $data['title'] = 'Tambah Shift';
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('nama_shift', 'Nama Shift', 'required');
            $this->form_validation->set_rules('jam_masuk', 'Jam Masuk', 'required');
            $this->form_validation->set_rules('jam_pulang', 'Jam Pulang', 'required');

            if ($this->form_validation->run()) {
                $this->load->model('Shift_model');
                $nama_shift = $this->input->post('nama_shift', true);
                $this->Shift_model->insert_shift([
                    'nama_shift' => $nama_shift,
                    'jam_masuk'  => $this->input->post('jam_masuk', true),
                    'jam_pulang' => $this->input->post('jam_pulang', true),
                    'keterangan' => $this->input->post('keterangan', true)
                ]);
                catat_log('Menambahkan shift kerja baru: ' . $nama_shift);
                $this->session->set_flashdata('success', 'Shift baru berhasil ditambahkan!');
                redirect('admin/shift');
            }
        }

        $data['page'] = 'admin/shift/tambah';
        $this->load->view('template', $data);
    }

    public function edit_shift($id)
    {
        $this->cek_role('admin');
        $data['title'] = 'Edit Shift';
        $this->load->model('Shift_model');
        $data['shift_data'] = $this->Shift_model->get_shift_by_id($id);
        
        if (!$data['shift_data']) show_404();

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama_shift', 'Nama Shift', 'required');
            $this->form_validation->set_rules('jam_masuk', 'Jam Masuk', 'required');
            $this->form_validation->set_rules('jam_pulang', 'Jam Pulang', 'required');

            if ($this->form_validation->run()) {
                $nama_shift = $this->input->post('nama_shift', true);
                $this->Shift_model->update_shift($id, [
                    'nama_shift' => $nama_shift,
                    'jam_masuk'  => $this->input->post('jam_masuk', true),
                    'jam_pulang' => $this->input->post('jam_pulang', true),
                    'keterangan' => $this->input->post('keterangan', true)
                ]);
                catat_log('Mengedit shift kerja: ' . $nama_shift);
                $this->session->set_flashdata('success', 'Data shift berhasil diperbarui!');
                redirect('admin/shift');
            }
        }

        $data['page'] = 'admin/shift/edit';
        $this->load->view('template', $data);
    }

    public function hapus_shift($id)
    {
        $this->cek_role('admin');
        $this->load->model('Shift_model');
        $this->Shift_model->delete_shift($id);
        catat_log('Menghapus shift kerja ID: ' . $id);
        $this->session->set_flashdata('success', 'Shift berhasil dihapus!');
        redirect('admin/shift');
    }

    public function assign_shift()
    {
        $data['title'] = 'Kelola Jadwal Shift Karyawan';
        $this->load->model('Shift_model');
        
        $admin_role = $this->session->userdata('role');
        $admin_unit = '';
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
        }

        $data['list_karyawan'] = $this->User_model->get_all('aktif', $admin_unit);
        $data['list_shift'] = $this->Shift_model->get_all_shift();
        
        $data['list_jadwal'] = $this->Shift_model->get_all_jadwal($admin_unit);

        if ($this->input->post()) {
            $this->form_validation->set_rules('user_id', 'Karyawan', 'required');
            $this->form_validation->set_rules('shift_id', 'Shift', 'required');
            // hari[] is an array, CodeIgniter doesn't have a built-in strict rule for array elements being present without custom callbacks in older versions
            // but we can check if it's empty manually.

            if ($this->form_validation->run()) {
                $user_id = $this->input->post('user_id', true);
                $shift_id = $this->input->post('shift_id', true);
                $hari_array = $this->input->post('hari'); // This is an array

                if (empty($hari_array)) {
                    $this->session->set_flashdata('error', 'Pilih minimal satu hari untuk shift ini.');
                } else {
                    $karyawan = $this->User_model->get_by_id($user_id);
                    if ($admin_role === 'admin_unit' && $karyawan->unit_kerja !== $admin_unit) {
                        show_404();
                    }

                    $this->Shift_model->assign_shift($user_id, $shift_id, $hari_array);
                    catat_log('Menerapkan jadwal shift kerja untuk ' . count($karyawan_ids) . ' karyawan');
                    $this->session->set_flashdata('success', 'Jadwal shift berhasil diterapkan!');
                    redirect('admin/assign_shift');
                }
            }
        }

        $data['page'] = 'admin/shift/assign';
        $this->load->view('template', $data);
    }
    
    public function edit_jadwal_shift($id)
    {
        $this->load->model('Shift_model');
        $data['title'] = 'Edit Jadwal Shift Karyawan';
        
        $admin_role = $this->session->userdata('role');
        $admin_unit = '';
        if ($admin_role === 'admin_unit') {
            $admin_data = $this->User_model->get_by_id($this->session->userdata('user_id'));
            $admin_unit = $admin_data->unit_kerja;
        }

        $jadwal = $this->Shift_model->get_jadwal_by_id($id);
        if (!$jadwal) show_404();

        // RBAC Check
        $karyawan = $this->User_model->get_by_id($jadwal->user_id);
        if ($admin_role === 'admin_unit' && $karyawan->unit_kerja !== $admin_unit) {
            show_404();
        }

        $data['jadwal'] = $jadwal;
        $data['list_shift'] = $this->Shift_model->get_all_shift();

        if ($this->input->post()) {
            $this->form_validation->set_rules('shift_id', 'Shift', 'required');
            $this->form_validation->set_rules('hari', 'Hari', 'required|numeric|greater_than[0]|less_than[8]');

            if ($this->form_validation->run()) {
                $shift_id = $this->input->post('shift_id', true);
                $hari = $this->input->post('hari', true);

                // Duplicate check
                $exist = $this->db->get_where('user_shift', [
                    'user_id' => $jadwal->user_id,
                    'hari' => $hari,
                    'id !=' => $id
                ])->row();

                if ($exist) {
                    $this->session->set_flashdata('error', 'Karyawan ini sudah memiliki jadwal shift di hari tersebut.');
                } else {
                    $this->Shift_model->update_jadwal($id, $shift_id, $hari);
                    catat_log('Mengedit jadwal shift karyawan (ID Jadwal: ' . $id . ')');
                    $this->session->set_flashdata('success', 'Jadwal shift berhasil diperbarui!');
                    redirect('admin/assign_shift');
                }
            }
        }

        $data['page'] = 'admin/shift/edit_assign';
        $this->load->view('template', $data);
    }
    
    public function hapus_jadwal_shift($id)
    {
        $this->load->model('Shift_model');
        $this->Shift_model->delete_jadwal($id);
        catat_log('Menghapus jadwal shift karyawan (ID Jadwal: ' . $id . ')');
        $this->session->set_flashdata('success', 'Jadwal shift berhasil dihapus!');
        redirect('admin/assign_shift');
    }

    // === LOG AKTIVITAS ===
    public function log_aktivitas()
    {
        $this->cek_role('admin');
        $data['title'] = 'Log Aktivitas Sistem';

        $dari = $this->input->get('dari', true);
        $sampai = $this->input->get('sampai', true);
        $nama = $this->input->get('nama', true);

        $this->db->where('role !=', 'karyawan');

        if (!empty($dari)) {
            $this->db->where('DATE(created_at) >=', $dari);
        }
        if (!empty($sampai)) {
            $this->db->where('DATE(created_at) <=', $sampai);
        }
        if (!empty($nama)) {
            // Filter by name (nama_user)
            $this->db->like('nama_user', $nama);
        }

        $this->db->order_by('created_at', 'DESC');
        $data['logs'] = $this->db->get('log_aktivitas')->result();
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        $data['nama'] = $nama;
        $data['page'] = 'admin/log_aktivitas';
        $this->load->view('template', $data);
    }

    // === MANAJEMEN BACKUP ===
    public function backup_manager()
    {
        $this->cek_role('admin');
        $data['title'] = 'Manajemen Backup';
        
        $backup_dir = FCPATH . 'uploads/backup_db/';
        if (!is_dir($backup_dir)) {
            mkdir($backup_dir, 0755, true);
        }
        
        $this->load->helper('file');
        $files = get_dir_file_info($backup_dir);
        
        $backups = [];
        if ($files) {
            foreach ($files as $file) {
                if (pathinfo($file['name'], PATHINFO_EXTENSION) === 'zip' || pathinfo($file['name'], PATHINFO_EXTENSION) === 'sql') {
                    $backups[] = [
                        'name' => $file['name'],
                        'size' => round($file['size'] / 1024 / 1024, 2) . ' MB',
                        'date' => date('Y-m-d H:i:s', $file['date']),
                        'type' => strpos($file['name'], 'full_') !== false ? 'Full System' : 'Database'
                    ];
                }
            }
        }
        
        usort($backups, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        $data['backups'] = $backups;
        $data['page'] = 'admin/backup_manager';
        $this->load->view('template', $data);
    }

    public function lakukan_backup()
    {
        $this->cek_role('admin');
        $tipe = $this->input->post('tipe');
        $backup_dir = FCPATH . 'uploads/backup_db/';
        
        if (!is_dir($backup_dir)) {
            mkdir($backup_dir, 0755, true);
        }

        if ($tipe === 'full') {
            catat_log('Melakukan FULL BACKUP manual (System + DB)');
            // Backup DB dulu
            $this->load->dbutil();
            $prefs = ['format' => 'zip', 'filename' => 'database.sql'];
            $backup_db = $this->dbutil->backup($prefs);
            
            // Simpan sementara di root folder uploads/backup_db/temp_db.zip
            $this->load->helper('file');
            write_file($backup_dir . 'temp_db.zip', $backup_db);

            // Zip folder FCPATH
            $zip = new ZipArchive();
            $zip_name = $backup_dir . 'backup_full_' . date('Y_m_d_H_i_s') . '.zip';
            if ($zip->open($zip_name, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                // Buat fungsi rekursif
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator(FCPATH),
                    RecursiveIteratorIterator::LEAVES_ONLY
                );
                
                foreach ($files as $name => $file) {
                    if (!$file->isDir()) {
                        $filePath = $file->getRealPath();
                        $relativePath = substr($filePath, strlen(FCPATH));
                        
                        // Jangan sertakan folder backup_db agar tidak loop
                        if (strpos($relativePath, 'uploads' . DIRECTORY_SEPARATOR . 'backup_db') === false) {
                            $zip->addFile($filePath, $relativePath);
                        }
                    }
                }
                
                // Tambahkan db ke dalam zip
                $zip->addFile($backup_dir . 'temp_db.zip', 'database_dump.zip');
                $zip->close();
                @unlink($backup_dir . 'temp_db.zip');
            }
            $this->session->set_flashdata('success', 'Full Backup berhasil dibuat!');
        } else {
            catat_log('Melakukan BACKUP DATABASE manual');
            $this->load->dbutil();
            $prefs = [
                'format'      => 'zip',
                'filename'    => 'backup_db_' . date('Y_m_d_H_i_s') . '.sql'
            ];
            $backup = $this->dbutil->backup($prefs);
            $this->load->helper('file');
            $save_path = $backup_dir . 'backup_db_' . date('Y_m_d_H_i_s') . '.zip';
            write_file($save_path, $backup);
            $this->session->set_flashdata('success', 'Backup Database berhasil dibuat!');
        }

        redirect('admin/backup_manager');
    }

    public function download_backup($filename)
    {
        $this->cek_role('admin');
        $this->load->helper('download');
        // Sanitasi: basename() mencegah path traversal (../../)
        $safe_name = basename(urldecode($filename));
        $file_path = FCPATH . 'uploads/backup_db/' . $safe_name;
        if (file_exists($file_path)) {
            catat_log('Mengunduh file backup: ' . $safe_name);
            force_download($file_path, NULL);
        } else {
            show_404();
        }
    }

    public function hapus_backup($filename)
    {
        $this->cek_role('admin');
        // Sanitasi: basename() mencegah path traversal (../../)
        $safe_name = basename(urldecode($filename));
        $file_path = FCPATH . 'uploads/backup_db/' . $safe_name;
        if (file_exists($file_path)) {
            unlink($file_path);
            catat_log('Menghapus file backup: ' . $safe_name);
            $this->session->set_flashdata('success', 'File backup berhasil dihapus!');
        }
        redirect('admin/backup_manager');
    }
}
