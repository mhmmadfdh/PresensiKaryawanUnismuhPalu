<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            $role = $this->session->userdata('role');
            redirect(in_array($role, ['admin', 'admin_unit']) ? 'admin' : 'karyawan');
        }
        redirect('auth/login');
    }

    public function login()
    {
        if ($this->session->userdata('logged_in')) {
            $role = $this->session->userdata('role');
            redirect(in_array($role, ['admin', 'admin_unit']) ? 'admin' : 'karyawan');
        }

        $data['error'] = '';

        if ($this->input->post()) {
            $user = $this->input->post('user', true);
            $password = $this->input->post('password');

            $user = $this->Auth_model->login($user, $password);

            if ($user) {
                $session_data = [
                    'user_id'   => $user->id,
                    'user'       => $user->user,
                    'nama'      => $user->nama,
                    'role'      => $user->role,
                    'jabatan'   => $user->jabatan,
                    'logged_in' => true
                ];
                $this->session->set_userdata($session_data);
                catat_log('Login ke dalam sistem');
                if (in_array($user->role, ['admin', 'admin_unit'])) {
                    redirect('admin');
                } else {
                    redirect('karyawan');
                }
            } else {
                $data['error'] = 'USER atau Password salah!';
            }
        }

        $this->load->view('auth/login', $data);
    }

    public function logout()
    {
        catat_log('Logout dari sistem');
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
