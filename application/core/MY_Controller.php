<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Makassar');
    }

    protected function cek_login()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    protected function cek_role($roles)
    {
        $this->cek_login();
        $user_role = $this->session->userdata('role');
        
        if (is_array($roles)) {
            if (!in_array($user_role, $roles)) {
                redirect('auth/login');
            }
        } else {
            if ($user_role !== $roles) {
                redirect('auth/login');
            }
        }
    }
}
