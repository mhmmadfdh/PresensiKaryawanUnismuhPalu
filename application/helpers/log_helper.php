<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('catat_log'))
{
    function catat_log($aktivitas)
    {
        $CI =& get_instance();
        
        $id_user = $CI->session->userdata('user_id');
        $nama_user = $CI->session->userdata('nama');
        $role = $CI->session->userdata('role');
        $ip_address = $CI->input->ip_address();
        
        // Coba baca dari database jika session sudah tidak ada (misalnya saat logout)
        if (!$id_user && isset($CI->session->userdata['temp_user_id'])) {
            $id_user = $CI->session->userdata['temp_user_id'];
            $nama_user = $CI->session->userdata['temp_nama'];
            $role = $CI->session->userdata['temp_role'];
        }

        if ($id_user) {
            $data = array(
                'id_user'    => $id_user,
                'nama_user'  => $nama_user,
                'role'       => $role,
                'aktivitas'  => $aktivitas,
                'ip_address' => $ip_address,
                'created_at' => date('Y-m-d H:i:s')
            );
            $CI->db->insert('log_aktivitas', $data);
        }
    }
}
