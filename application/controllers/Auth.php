<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Auth
 *
 * Menangani halaman login, proses autentikasi, dan logout
 * menggunakan Session Library CodeIgniter 3.
 */
class Auth extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('user_model');
	}

	/**
	 * Halaman form login. Jika sudah login, langsung ke dashboard.
	 */
	public function index()
	{
		if ($this->session->userdata('user_id'))
		{
			redirect('dashboard');
		}

		$this->load->view('auth/login', array('title' => 'Login'));
	}

	/**
	 * Proses login: baca POST, cek akun, verifikasi password, buat session.
	 */
	public function login()
	{
		if ($this->input->method() !== 'post')
		{
			redirect('auth');
		}

		$nim      = trim((string) $this->input->post('nim', TRUE));
		$password = (string) $this->input->post('password');

		$user = ($nim !== '' && $password !== '')
			? $this->user_model->get_by_username($nim)
			: NULL;

		if ($user && password_verify($password, $user->password))
		{
			// Ganti session ID setelah login untuk mencegah session fixation.
			$this->session->sess_regenerate(TRUE);

			// Hanya data non-sensitif yang disimpan ke session.
			$this->session->set_userdata(array(
				'user_id'  => $user->id,
				'username' => $user->username,
				'nim'      => $user->nim,
				'nama'     => $user->nama,
				'prodi'    => $user->prodi,
				'angkatan' => $user->angkatan,
				'status'   => $user->status,
			));

			$this->session->set_flashdata('pesan', 'Login berhasil. Selamat datang, '.$user->nama.'!');
			redirect('dashboard');
		}

		$this->session->set_flashdata('error', 'NIM atau password salah.');
		redirect('auth');
	}

	/**
	 * Logout: hancurkan seluruh session lalu kembali ke halaman login.
	 */
	public function logout()
	{
		$this->session->sess_destroy();
		redirect('auth');
	}
}
