
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    protected $role;

    public function __construct() {
        parent::__construct();

        // Load helper URL untuk semua halaman
        $this->load->helper('url');

        // Periksa session login
        if (!$this->session->userdata('id_user')) {
            redirect('auth');
        }

        $this->role = $this->session->userdata('role');
    }

    // Pemeriksaan hak akses
    protected function cek_role($roles = array()) {

        if (!in_array($this->role, $roles, TRUE)) {

            show_error(
                'Anda tidak memiliki hak akses.',
                403,
                'Akses Ditolak'
            );
        }
    }
}
