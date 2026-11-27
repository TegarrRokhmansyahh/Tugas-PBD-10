<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * User_model
 *
 * Mengambil data akun dari tabel `pengguna` (lihat database.sql).
 * Password disimpan sebagai hash hasil password_hash().
 */
class User_model extends CI_Model {

	/**
	 * Mencari akun berdasarkan username (di sini: NIM).
	 *
	 * @param string $username
	 * @return object|null Baris akun, atau NULL jika tidak ditemukan.
	 */
	public function get_by_username($username)
	{
		$row = $this->db
			->get_where('pengguna', array('username' => (string) $username), 1)
			->row();

		return $row ? $row : NULL;
	}
}
