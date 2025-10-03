<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    // Halaman login
    public function login()
    {
        $this->load->view('user/index'); // form login
    }

    // Proses login
    public function process_login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->User_model->get_by_username($username);

        if ($user && password_verify($password, $user->password)) {

            // Hanya admin yang boleh login
            if ($user->akses != 'admin') {
                $this->session->set_flashdata('error', 'Hanya admin yang bisa login.');
                redirect('auth/login');
                return;
            }

            // Set session admin
            $this->session->set_userdata([
                'username'  => $user->username,
                'akses'     => $user->akses,
                'logged_in' => TRUE
            ]);

            // Redirect ke dashboard admin
            redirect('dashboard/index');
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah.');
            redirect('auth/login');
        }
    }

    // Logout
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
