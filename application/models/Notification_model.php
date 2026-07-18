<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_model extends CI_Model {

    private $table = 'notifikasi';

    public function create($user_id, $pesan, $target_link = null, $tipe_pengajuan = null, $target_id = null)
    {
        $data = [
            'user_id' => $user_id,
            'pesan' => $pesan,
            'target_link' => $target_link,
            'tipe_pengajuan' => $tipe_pengajuan,
            'target_id' => $target_id,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        return $this->db->insert($this->table, $data);
    }

    public function get_by_user($user_id, $limit = 10)
    {
        $this->cleanup_expired_notifications($user_id);
        return $this->db->where('user_id', $user_id)
                        ->where('is_read', 0)
                        ->order_by('created_at', 'DESC')
                        ->limit($limit)
                        ->get($this->table)
                        ->result();
    }

    public function count_unread($user_id)
    {
        $this->cleanup_expired_notifications($user_id);
        return $this->db->where('user_id', $user_id)
                        ->where('is_read', 0)
                        ->count_all_results($this->table);
    }

    public function mark_as_read($id)
    {
        $notif = $this->db->where('id', $id)->get($this->table)->row();
        if ($notif && $this->should_keep_unread($notif)) {
            return true; // Keep unread
        }
        return $this->db->where('id', $id)->update($this->table, ['is_read' => 1]);
    }

    public function mark_all_read($user_id)
    {
        $unread = $this->db->where('user_id', $user_id)
                           ->where('is_read', 0)
                           ->get($this->table)
                           ->result();

        foreach ($unread as $notif) {
            if ($this->should_keep_unread($notif)) {
                continue; // Keep unread
            }
            $this->db->where('id', $notif->id)->update($this->table, ['is_read' => 1]);
        }
        return true;
    }

    public function get_unread($user_id)
    {
        $this->cleanup_expired_notifications($user_id);
        return $this->db->where('user_id', $user_id)
                        ->where('is_read', 0)
                        ->order_by('created_at', 'DESC')
                        ->get($this->table)
                        ->result();
    }

    public function should_keep_unread($notif)
    {
        if (empty($notif->target_id)) {
            return false;
        }

        $has_note = (strpos($notif->pesan, '. Alasan:') !== false || strpos($notif->pesan, '. Catatan:') !== false);
        if (!$has_note) {
            return false;
        }

        $end_date = $this->get_submission_end_date($notif->target_id);
        if (!$end_date) {
            return false;
        }

        return date('Y-m-d') <= $end_date;
    }

    private function get_submission_end_date($target_id)
    {
        if (empty($target_id)) {
            return null;
        }

        $tanggal_mulai = null;
        $tanggal_selesai = null;

        if (strpos($target_id, 'c_') === 0) {
            $id = str_replace('c_', '', $target_id);
            $pengajuan = $this->db->where('id', $id)->get('pengajuan_cuti')->row();
            if ($pengajuan) {
                $tanggal_mulai = $pengajuan->tanggal_mulai;
                $tanggal_selesai = $pengajuan->tanggal_selesai;
            }
        } else if (strpos($target_id, 'd_') === 0) {
            $id = str_replace('d_', '', $target_id);
            $pengajuan = $this->db->where('id', $id)->get('pengajuan_dinas')->row();
            if ($pengajuan) {
                $tanggal_mulai = $pengajuan->tanggal_mulai;
                $tanggal_selesai = $pengajuan->tanggal_selesai;
            }
        } else {
            if (is_numeric($target_id)) {
                $pengajuan = $this->db->where('id', $target_id)->get('pengajuan')->row();
                if ($pengajuan) {
                    $tanggal_mulai = $pengajuan->tanggal_mulai;
                    $tanggal_selesai = $pengajuan->tanggal_selesai;
                }
            }
        }

        if (!$tanggal_mulai) {
            return null;
        }

        return !empty($tanggal_selesai) ? $tanggal_selesai : $tanggal_mulai;
    }

    private function cleanup_expired_notifications($user_id)
    {
        $unread = $this->db->where('user_id', $user_id)
                           ->where('is_read', 0)
                           ->where('target_id IS NOT NULL')
                           ->get($this->table)
                           ->result();

        foreach ($unread as $notif) {
            $has_note = (strpos($notif->pesan, '. Alasan:') !== false || strpos($notif->pesan, '. Catatan:') !== false);
            if ($has_note) {
                $end_date = $this->get_submission_end_date($notif->target_id);
                if ($end_date && date('Y-m-d') > $end_date) {
                    $this->db->where('id', $notif->id)->update($this->table, ['is_read' => 1]);
                }
            }
        }
    }
}

