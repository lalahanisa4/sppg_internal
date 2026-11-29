
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Karyawan extends MY_Controller {

    public function __construct() {
        parent::__construct();

        $this->cek_role(['kepala_sppg']);

        $this->load->model('Karyawan_model');
        $this->load->library('form_validation');
    }

    private function load_template($view, $data = []) {
        $data['nama'] = $this->session->userdata('nama');
        $data['role'] = $this->session->userdata('role');

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('templates/footer');
    }

    public function index() {
        $data['karyawan'] = $this->Karyawan_model->get_all();
        $data['total_karyawan'] = count($data['karyawan']);

        $this->load_template('karyawan/index', $data);
    }

    public function tambah() {
        $this->load_template('karyawan/tambah');
    }

    public function simpan() {

        $buat_akun = $this->input->post('buat_akun') == '1';

        // Validasi data karyawan
        $this->form_validation->set_rules(
            'nip', 'NIP', 'required|trim'
        );
        $this->form_validation->set_rules(
            'nama', 'Nama lengkap', 'required|trim'
        );
        $this->form_validation->set_rules(
            'jenis_kelamin', 'Jenis kelamin', 'required'
        );
        $this->form_validation->set_rules(
            'no_hp', 'Nomor HP', 'trim'
        );
        $this->form_validation->set_rules(
            'jabatan', 'Jabatan', 'required|trim'
        );
        $this->form_validation->set_rules(
            'bagian', 'Bagian', 'required|trim'
        );
        $this->form_validation->set_rules(
            'tanggal_masuk', 'Tanggal masuk', 'required'
        );

        // Validasi akun hanya jika pilihan buat akun dicentang
        if ($buat_akun) {
            $this->form_validation->set_rules(
                'username', 'Username', 'required|trim'
            );
            $this->form_validation->set_rules(
                'password', 'Password', 'required|min_length[8]'
            );
            $this->form_validation->set_rules(
                'role', 'Role', 'required'
            );
        }

        if ($this->form_validation->run() == FALSE) {
            $this->load_template('karyawan/tambah');
            return;
        }

        // Periksa NIP agar tidak duplikat
        $nip = $this->input->post('nip', TRUE);

        $cek_nip = $this->db
            ->where('nip', $nip)
            ->get('karyawan')
            ->row();

        if ($cek_nip) {
            $this->session->set_flashdata(
                'error',
                'NIP tersebut sudah terdaftar.'
            );
            redirect('karyawan/tambah');
            return;
        }

        $id_user = NULL;

        $this->db->trans_begin();

        // Jika akun login dibuat
        if ($buat_akun) {
            $username = $this->input->post('username', TRUE);
            $role = $this->input->post('role', TRUE);

            $roles_valid = [
                'kepala_sppg',
                'akuntan',
                'ahli_gizi',
                'kepala_gudang'
            ];

            if (!in_array($role, $roles_valid, TRUE)) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Role tidak valid.');
                redirect('karyawan/tambah');
                return;
            }

            $cek_username = $this->db
                ->where('username', $username)
                ->get('users')
                ->row();

            if ($cek_username) {
                $this->db->trans_rollback();
                $this->session->set_flashdata(
                    'error',
                    'Username sudah digunakan.'
                );
                redirect('karyawan/tambah');
                return;
            }

            $user = [
                'username' => $username,
                'password' => password_hash(
                    $this->input->post('password'),
                    PASSWORD_DEFAULT
                ),
                'nama_lengkap' => $this->input->post('nama', TRUE),
                'role' => $role,
                'status' => 'aktif'
            ];

            $this->db->insert('users', $user);
            $id_user = $this->db->insert_id();
        }

        // Simpan data karyawan
        $karyawan = [
            'id_user' => $id_user,
            'nip' => $nip,
            'nama' => $this->input->post('nama', TRUE),
            'jenis_kelamin' => $this->input->post('jenis_kelamin', TRUE),
            'no_hp' => $this->input->post('no_hp', TRUE),
            'alamat' => $this->input->post('alamat', TRUE),
            'jabatan' => $this->input->post('jabatan', TRUE),
            'bagian' => $this->input->post('bagian', TRUE),
            'tanggal_masuk' => $this->input->post('tanggal_masuk', TRUE),
            'status' => 'aktif'
        ];

        $this->db->insert('karyawan', $karyawan);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'error',
                'Data karyawan gagal disimpan. Silakan coba kembali.'
            );

            redirect('karyawan/tambah');
            return;
        }

        $this->db->trans_commit();

        $this->session->set_flashdata(
            'success',
            'Data karyawan berhasil ditambahkan.'
        );

        redirect('karyawan');
    }

    public function detail($id) {

    $data['detail'] = $this->db
        ->select('karyawan.*, users.username, users.role')
        ->from('karyawan')
        ->join('users', 'users.id_user = karyawan.id_user', 'left')
        ->where('karyawan.id_karyawan', $id)
        ->get()
        ->row();

    if (!$data['detail']) {
        show_404();
    }

    $this->load_template('karyawan/detail', $data);
}
public function edit($id) {
    $data['karyawan'] = $this->Karyawan_model->get_by_id($id);

    if (!$data['karyawan']) {
        show_404();
    }

    $this->load_template('karyawan/edit', $data);
}

public function update($id) {

    $karyawan = $this->Karyawan_model->get_by_id($id);

    if (!$karyawan) {
        show_404();
    }

    $nip       = trim($this->input->post('nip', TRUE));
    $nama      = trim($this->input->post('nama', TRUE));
    $jk        = $this->input->post('jenis_kelamin', TRUE);
    $no_hp     = trim($this->input->post('no_hp', TRUE));
    $alamat    = trim($this->input->post('alamat', TRUE));
    $jabatan   = trim($this->input->post('jabatan', TRUE));
    $bagian    = $this->input->post('bagian', TRUE);
    $tanggal   = $this->input->post('tanggal_masuk', TRUE);

    // Validasi data wajib
    $this->form_validation->set_rules('nip', 'NIP', 'required|trim');
    $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
    $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');
    $this->form_validation->set_rules('jabatan', 'Jabatan', 'required|trim');
    $this->form_validation->set_rules('bagian', 'Bagian', 'required');
    $this->form_validation->set_rules('tanggal_masuk', 'Tanggal Masuk', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->load_template('karyawan/edit', [
            'karyawan' => $karyawan
        ]);
        return;
    }

    // Cek NIP duplikat, kecuali milik karyawan ini sendiri
    $cek_nip = $this->db
        ->where('nip', $nip)
        ->where('id_karyawan !=', $id)
        ->get('karyawan')
        ->row();

    if ($cek_nip) {
        $this->session->set_flashdata('error', 'NIP sudah digunakan oleh karyawan lain.');
        redirect('karyawan/edit/' . $id);
        return;
    }

    // Mulai transaksi database
    $this->db->trans_begin();

    $data_karyawan = [
        'nip'           => $nip,
        'nama'          => $nama,
        'jenis_kelamin' => $jk,
        'no_hp'         => $no_hp,
        'alamat'        => $alamat,
        'jabatan'       => $jabatan,
        'bagian'        => $bagian,
        'tanggal_masuk' => $tanggal
    ];

    $this->db->where('id_karyawan', $id);
    $this->db->update('karyawan', $data_karyawan);

    // Perbarui akun jika karyawan memilikinya
    if (!empty($karyawan->id_user)) {

        $username = trim($this->input->post('username', TRUE));
        $role     = $this->input->post('role', TRUE);
        $password = $this->input->post('password');

        $role_valid = [
            'kepala_sppg',
            'akuntan',
            'ahli_gizi',
            'kepala_gudang'
        ];

        // Cek username milik pengguna lain
        $cek_username = $this->db
            ->where('username', $username)
            ->where('id_user !=', $karyawan->id_user)
            ->get('users')
            ->row();

        if (
            empty($username) ||
            $cek_username ||
            !in_array($role, $role_valid, TRUE)
        ) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'error',
                'Username sudah digunakan atau role tidak valid.'
            );

            redirect('karyawan/edit/' . $id);
            return;
        }

        $data_user = [
            'username'     => $username,
            'nama_lengkap' => $nama,
            'role'         => $role
        ];

        // Password hanya diperbarui jika diisi
        if (!empty($password)) {
            if (strlen($password) < 8) {
                $this->db->trans_rollback();
                $this->session->set_flashdata(
                    'error',
                    'Password minimal 8 karakter.'
                );
                redirect('karyawan/edit/' . $id);
                return;
            }

            $data_user['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->db->where('id_user', $karyawan->id_user);
        $this->db->update('users', $data_user);
    }

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        $this->session->set_flashdata('error', 'Data karyawan gagal diperbarui.');
    } else {
        $this->db->trans_commit();
        $this->session->set_flashdata('success', 'Data karyawan berhasil diperbarui.');
    }

    redirect('karyawan');
}

public function nonaktifkan($id) {

    $karyawan = $this->Karyawan_model->get_by_id($id);

    if (!$karyawan) {
        show_404();
    }

    // Mulai transaksi
    $this->db->trans_begin();

    // Ubah status karyawan
    $this->db
        ->where('id_karyawan', $id)
        ->update('karyawan', [
            'status' => 'nonaktif'
        ]);

    // Jika memiliki akun login, nonaktifkan juga
    if (!empty($karyawan->id_user)) {
        $this->db
            ->where('id_user', $karyawan->id_user)
            ->update('users', [
                'status' => 'nonaktif'
            ]);
    }

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();

        $this->session->set_flashdata(
            'error',
            'Karyawan gagal dinonaktifkan.'
        );
    } else {
        $this->db->trans_commit();

        $this->session->set_flashdata(
            'success',
            'Karyawan berhasil dinonaktifkan.'
        );
    }

    redirect('karyawan');
}

public function aktifkan($id) {

    $karyawan = $this->Karyawan_model->get_by_id($id);

    if (!$karyawan) {
        show_404();
    }

    $this->db->trans_begin();

    // Aktifkan kembali karyawan
    $this->db
        ->where('id_karyawan', $id)
        ->update('karyawan', [
            'status' => 'aktif'
        ]);

    // Aktifkan kembali akun login jika ada
    if (!empty($karyawan->id_user)) {
        $this->db
            ->where('id_user', $karyawan->id_user)
            ->update('users', [
                'status' => 'aktif'
            ]);
    }

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();

        $this->session->set_flashdata(
            'error',
            'Karyawan gagal diaktifkan kembali.'
        );
    } else {
        $this->db->trans_commit();

        $this->session->set_flashdata(
            'success',
            'Karyawan berhasil diaktifkan kembali.'
        );
    }

    redirect('karyawan');
}
}
