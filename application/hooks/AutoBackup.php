<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AutoBackup {

    public function check_and_backup()
    {
        $CI =& get_instance();
        
        // Skip for AJAX requests or CLI
        if ($CI->input->is_ajax_request() || is_cli()) {
            return;
        }

        $backup_dir = FCPATH . 'uploads/backup_db/';
        $log_file = $backup_dir . 'last_backup.txt';
        
        if (!is_dir($backup_dir)) {
            mkdir($backup_dir, 0755, true);
        }

        $should_backup = false;

        $interval_setting = $CI->db->get_where('settings', ['setting_key' => 'interval_backup'])->row();
        $interval_days = $interval_setting ? intval($interval_setting->setting_value) : 30;
        $interval_seconds = $interval_days * 24 * 60 * 60;

        if (!file_exists($log_file)) {
            $should_backup = true;
        } else {
            $last_backup = file_get_contents($log_file);
            $last_backup_time = strtotime($last_backup);
            
            if (time() - $last_backup_time > $interval_seconds) {
                $should_backup = true;
            }
        }

        if ($should_backup) {
            $CI->load->dbutil();
            
            $prefs = array(
                'format'      => 'zip',
                'filename'    => 'backup_db_' . date('Y_m_d_H_i_s') . '.sql'
            );
            
            $backup = $CI->dbutil->backup($prefs);
            
            $CI->load->helper('file');
            $save_path = $backup_dir . 'backup_' . date('Y_m_d_H_i_s') . '.zip';
            write_file($save_path, $backup);
            
            // Update last backup log
            write_file($log_file, date('Y-m-d H:i:s'));

            // Bersihkan backup lama: simpan maksimal 10 file terbaru
            $this->cleanup_old_backups($backup_dir, 10);
        }
    }

    /**
     * Hapus file backup lama agar disk tidak penuh seiring waktu.
     * Simpan hanya $max_keep file backup terbaru.
     */
    private function cleanup_old_backups($backup_dir, $max_keep = 10)
    {
        $files = glob($backup_dir . 'backup_*.zip');
        if ($files === false || count($files) <= $max_keep) {
            return;
        }

        // Urutkan berdasarkan waktu modifikasi (terlama dulu)
        usort($files, function($a, $b) {
            return filemtime($a) - filemtime($b);
        });

        // Hapus file tertua, sisakan $max_keep file
        $to_delete = count($files) - $max_keep;
        for ($i = 0; $i < $to_delete; $i++) {
            @unlink($files[$i]);
        }
    }
}
