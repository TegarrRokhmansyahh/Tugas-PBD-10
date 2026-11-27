<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Profil
 *
 * Menampilkan profil mahasiswa menggunakan komponen Card, Grid,
 * Form, dan Button Bootstrap.
 */
class Profil extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		if ( ! $this->session->userdata('user_id'))
		{
			redirect('auth'); // belum login: kembali ke halaman login
		}
	}

	public function index()
	{
		// Simulasi proses simpan profil (tanpa database).
		if ($this->input->method() === 'post')
		{
			$this->session->set_flashdata(
				'success',
				'Perubahan profil berhasil divalidasi. Mode demo: data belum disimpan ke database.'
			);

			redirect('profil');
		}

		$data = array(
			'title'       => 'Profil Mahasiswa',
			'active_menu' => 'profil',
			'profil'      => array(
				'nim'      => $this->session->userdata('nim'),
				'nama'     => $this->session->userdata('nama'),
				'prodi'    => $this->session->userdata('prodi'),
				'email'    => '',
				'telepon'  => '',
				'angkatan' => $this->session->userdata('angkatan'),
				'semester' => 'Genap 2025/2026',
				'status'   => $this->session->userdata('status'),
				'alamat'   => '',
			),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('templates/navbar', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('profil/index', $data);
		$this->load->view('templates/footer', $data);
		$this->load->view('templates/scripts', $data);
	}
}
