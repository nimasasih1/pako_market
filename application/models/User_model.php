<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    protected $table = 'user';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Hitung semua user dengan role anggota
    public function count_all_users()
{
    return $this->db->count_all('user'); // Hitung semua baris di tabel user
}

    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    // Ambil user berdasarkan username
    public function get_by_username($username)
    {
        return $this->db->get_where($this->table, ['username' => $username])->row();
    }

    // Update password / tambah user
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }
    
}
