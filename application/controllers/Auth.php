<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

 public function __construct() {
    parent::__construct();

    $this->load->helper('url');
    $this->load->model('User_model');
}

    public function index() {

        if ($this->session->userdata('id_user')) {
            redirect('dashboard');
        }

        $this->load->view('auth/login');
    }

    public function proses_login() {

        $this->form_validation->set_rules(
            'username',
            'Username',
            'required'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                'Username dan password wajib diisi.'
            );

            redirect('auth');
            return;
        }

        $username = $this->input->post(
            'username',
            TRUE
        );

        $password = $this->input->post('password');

        $user = $this->User_model->login($username);

        if ($user && password_verify(
            $password,
            $user->password
        )) {

            $this->session->sess_regenerate(TRUE);

            $this->session->set_userdata(array(
                'id_user' => $user->id_user,
                'username' => $user->username,
                'nama' => $user->nama_lengkap,
                'role' => $user->role
            ));

            redirect('dashboard');

        } else {

            $this->session->set_flashdata(
                'error',
                'Username atau password salah!'
            );

            redirect('auth');
        }
    }

    public function logout() {

        $this->session->sess_destroy();

        redirect('auth');
    }
}