
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Karyawan_model extends CI_Model {

    public function get_all() {
        $this->db->select('karyawan.*, users.username, users.role');
        $this->db->from('karyawan');
        $this->db->join(
            'users',
            'users.id_user = karyawan.id_user',
            'left'
        );
        $this->db->order_by('karyawan.id_karyawan', 'DESC');

        return $this->db->get()->result();
    }

    public function get_by_id($id) {
    return $this->db
        ->select('karyawan.*, users.username, users.role')
        ->from('karyawan')
        ->join('users', 'users.id_user = karyawan.id_user', 'left')
        ->where('karyawan.id_karyawan', $id)
        ->get()
        ->row();
}
}
