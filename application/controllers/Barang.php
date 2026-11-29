<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends MY_Controller {

    public function __construct() {
        parent::__construct();

        // Kepala SPPG dan Kepala Gudang dapat mengelola barang
        $this->cek_role(['kepala_sppg', 'kepala_gudang']);

        $this->load->model('Barang_model');
        $this->load->library('form_validation');
    }

    // Template halaman
    private function load_template($view, $data = []) {
        $data['nama'] = $this->session->userdata('nama');
        $data['role'] = $this->session->userdata('role');

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('templates/footer');
    }

    // Halaman daftar barang
    public function index() {
        $data['barang'] = $this->Barang_model->get_all();
        $data['total_barang'] = count($data['barang']);

        $data['stok_menipis'] = $this->db
            ->where('stok <= stok_minimum', NULL, FALSE)
            ->count_all_results('barang');

        $this->load_template('barang/index', $data);
    }

    // Halaman tambah barang
public function tambah() {
    $data['kategori'] = $this->Barang_model->get_kategori();

    $this->load_template('barang/tambah', $data);
}

// Simpan barang
public function simpan() {

    $this->form_validation->set_rules(
        'kode_barang',
        'Kode Barang',
        'required|trim'
    );

    $this->form_validation->set_rules(
        'nama_barang',
        'Nama Barang',
        'required|trim'
    );

    $this->form_validation->set_rules(
        'id_kategori',
        'Kategori',
        'required|integer'
    );

    $this->form_validation->set_rules(
        'satuan',
        'Satuan',
        'required|trim'
    );

    $this->form_validation->set_rules(
        'stok_minimum',
        'Stok Minimum',
        'required|numeric'
    );

    if ($this->form_validation->run() == FALSE) {
        $this->tambah();
        return;
    }

    $kode = trim($this->input->post('kode_barang', TRUE));

    // Cek kode barang
    if ($this->Barang_model->cek_kode($kode)) {
        $this->session->set_flashdata(
            'error',
            'Kode barang sudah digunakan.'
        );

        redirect('barang/tambah');
        return;
    }

    // Cek kategori
    $kategori = $this->db
        ->where('id_kategori', $this->input->post('id_kategori'))
        ->get('kategori_barang')
        ->row();

    if (!$kategori) {
        $this->session->set_flashdata(
            'error',
            'Kategori barang tidak ditemukan.'
        );

        redirect('barang/tambah');
        return;
    }

    $stok_minimum = $this->input->post('stok_minimum');

    if (!is_numeric($stok_minimum) || $stok_minimum < 0) {
        $this->session->set_flashdata(
            'error',
            'Stok minimum tidak boleh negatif.'
        );

        redirect('barang/tambah');
        return;
    }

    $data = [
        'kode_barang'  => $kode,
        'nama_barang'  => trim($this->input->post('nama_barang', TRUE)),
        'id_kategori'  => $kategori->id_kategori,
        'satuan'       => trim($this->input->post('satuan', TRUE)),
        'stok'         => 0,
        'stok_minimum' => $stok_minimum
    ];

    $simpan = $this->db->insert('barang', $data);

    if ($simpan) {
        $this->session->set_flashdata(
            'success',
            'Barang berhasil ditambahkan.'
        );

        redirect('barang');
    } else {
        $this->session->set_flashdata(
            'error',
            'Barang gagal ditambahkan.'
        );

        redirect('barang/tambah');
    }
}

public function detail($id) {
    $data['barang'] = $this->Barang_model->get_by_id($id);

    if (!$data['barang']) {
        show_404();
        return;
    }

    $this->load_template('barang/detail', $data);
}

public function edit($id) {
    $data['barang'] = $this->Barang_model->get_by_id($id);

    if (!$data['barang']) {
        show_404();
        return;
    }

    $data['kategori'] = $this->Barang_model->get_kategori();

    $this->load_template('barang/edit', $data);
}

public function update($id) {
    $barang = $this->Barang_model->get_by_id($id);

    if (!$barang) {
        show_404();
        return;
    }

    $this->form_validation->set_rules(
        'kode_barang', 'Kode Barang', 'required|trim'
    );
    $this->form_validation->set_rules(
        'nama_barang', 'Nama Barang', 'required|trim'
    );
    $this->form_validation->set_rules(
        'id_kategori', 'Kategori', 'required|integer'
    );
    $this->form_validation->set_rules(
        'satuan', 'Satuan', 'required|trim'
    );
    $this->form_validation->set_rules(
        'stok_minimum', 'Stok Minimum', 'required|numeric'
    );

    if ($this->form_validation->run() == FALSE) {
        $this->edit($id);
        return;
    }

    $kode = trim($this->input->post('kode_barang', TRUE));
    $stok_minimum = $this->input->post('stok_minimum');
    $id_kategori = $this->input->post('id_kategori');

    if ($this->Barang_model->cek_kode($kode, $id)) {
        $this->session->set_flashdata('error', 'Kode barang sudah digunakan.');
        redirect('barang/edit/' . $id);
        return;
    }

    $kategori = $this->db
        ->where('id_kategori', $id_kategori)
        ->get('kategori_barang')
        ->row();

    if (!$kategori) {
        $this->session->set_flashdata('error', 'Kategori barang tidak ditemukan.');
        redirect('barang/edit/' . $id);
        return;
    }

    if (!is_numeric($stok_minimum) || $stok_minimum < 0) {
        $this->session->set_flashdata('error', 'Stok minimum tidak boleh negatif.');
        redirect('barang/edit/' . $id);
        return;
    }

    $data = [
        'kode_barang' => $kode,
        'nama_barang' => trim($this->input->post('nama_barang', TRUE)),
        'id_kategori' => $kategori->id_kategori,
        'satuan' => trim($this->input->post('satuan', TRUE)),
        'stok_minimum' => $stok_minimum
    ];

    $this->db->where('id_barang', $id);
    $update = $this->db->update('barang', $data);

    if ($update) {
        $this->session->set_flashdata('success', 'Data barang berhasil diperbarui.');
        redirect('barang');
    } else {
        $this->session->set_flashdata('error', 'Data barang gagal diperbarui.');
        redirect('barang/edit/' . $id);
    }
}
}