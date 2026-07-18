<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function login($user, $password)
    {
        $user = $this->db->get_where('users', [
            'user' => $user,
            'status' => 'aktif'
        ])->row();

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }
}
