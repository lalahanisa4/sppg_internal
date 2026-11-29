<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang_model extends CI_Model {

    // Mengambil seluruh data barang beserta nama kategorinya
    public function get_all() {
        $this->db->select('barang.*, kategori_barang.nama_kategori');
        $this->db->from('barang');
        $this->db->join(
            'kategori_barang',
            'kategori_barang.id_kategori = barang.id_kategori'
        );
        $this->db->order_by('barang.id_barang', 'DESC');

        return $this->db->get()->result();
    }

    // Mengambil seluruh kategori
    public function get_kategori() {
        return $this->db
            ->order_by('nama_kategori', 'ASC')
            ->get('kategori_barang')
            ->result();
    }

    // Mengambil satu barang berdasarkan ID
    public function get_by_id($id) {
        return $this->db
            ->select('barang.*, kategori_barang.nama_kategori')
            ->from('barang')
            ->join(
                'kategori_barang',
                'kategori_barang.id_kategori = barang.id_kategori'
            )
            ->where('barang.id_barang', $id)
            ->get()
            ->row();
    }

    // Mengecek apakah kode barang sudah digunakan
    public function cek_kode($kode, $id = NULL) {
        $this->db->where('kode_barang', $kode);

        if ($id !== NULL) {
            $this->db->where('id_barang !=', $id);
        }

        return $this->db->get('barang')->num_rows() > 0;
    }
}