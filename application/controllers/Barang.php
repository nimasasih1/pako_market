<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Barang_model');
        $this->load->helper(array('url', 'file', 'form'));
        $this->load->library('session');
    }

    public function index()
    {
        $data['barang'] = $this->Barang_model->get_all();

        // Generator kode otomatis
        $row = $this->db
            ->select('kode_barang')
            ->like('kode_barang', 'BRG', 'after')
            ->order_by('kode_barang', 'DESC')
            ->limit(1)
            ->get('barang')
            ->row();

        $next = 'BRG01';
        if ($row && preg_match('/^BRG(\d+)$/', $row->kode_barang, $m)) {
            $num = intval($m[1]) + 1;
            $next = 'BRG' . str_pad($num, 2, '0', STR_PAD_LEFT);
        }
        $data['kode_baru'] = $next;

        $this->load->view('barang/index', $data);
    }

    public function store()
    {
        $kode = $this->input->post('kode_barang');
        if (empty($kode)) {
            $row = $this->db
                ->select('kode_barang')
                ->like('kode_barang', 'BRG', 'after')
                ->order_by('kode_barang', 'DESC')
                ->limit(1)
                ->get('barang')
                ->row();

            $kode = 'BRG01';
            if ($row && preg_match('/^BRG(\d+)$/', $row->kode_barang, $m)) {
                $num = intval($m[1]) + 1;
                $kode = 'BRG' . str_pad($num, 2, '0', STR_PAD_LEFT);
            }
        }

        $data = [
            'kode_barang' => $kode,
            'nama_barang' => $this->input->post('nama_barang'),
            'harga'       => $this->input->post('harga'),
            'stok'        => $this->input->post('stok'),
        ];

        if ($this->db->insert('barang', $data)) {
            $this->session->set_flashdata('success', 'Data berhasil disimpan.');
        } else {
            $err = $this->db->error();
            $this->session->set_flashdata('error', 'Gagal menyimpan data: ' . ($err['message'] ?? 'unknown'));
        }

        redirect('barang/index');
    }

    public function edit($kode_barang)
    {
        $data['barang_edit'] = $this->Barang_model->get_by_kode($kode_barang);
        $data['barang'] = $this->Barang_model->get_all();

        $this->load->view('barang/index', $data);
    }

    public function update($kode_barang)
    {
        $data = [
            'nama_barang' => $this->input->post('nama_barang'),
            'harga'       => $this->input->post('harga'),
            'stok'        => $this->input->post('stok'),
        ];

        $this->db->where('kode_barang', $kode_barang);
        if ($this->db->update('barang', $data)) {
            $this->session->set_flashdata('success', 'Data berhasil diupdate.');
        } else {
            $err = $this->db->error();
            $this->session->set_flashdata('error', 'Gagal update data: ' . ($err['message'] ?? 'unknown'));
        }

        redirect('barang/index');
    }

    public function delete($kode_barang)
    {
        $this->db->where('kode_barang', $kode_barang);
        if ($this->db->delete('barang')) {
            $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        } else {
            $err = $this->db->error();
            $this->session->set_flashdata('error', 'Gagal hapus data: ' . ($err['message'] ?? 'unknown'));
        }

        redirect('barang/index');
    }
}
