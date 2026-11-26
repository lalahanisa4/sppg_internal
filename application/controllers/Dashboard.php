
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function index() {

        $data['nama'] = $this->session->userdata('nama');
        $data['role'] = $this->session->userdata('role');

        $data['total_karyawan'] = $this->db
            ->where('status', 'aktif')
            ->count_all_results('karyawan');

        $data['total_barang'] = $this->db
            ->count_all('barang');

        $data['total_supplier'] = $this->db
            ->count_all('supplier');

        $data['stok_menipis'] = $this->db
            ->where('stok <= stok_minimum', NULL, FALSE)
            ->count_all_results('barang');

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
