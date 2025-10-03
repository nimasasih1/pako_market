<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Transaksi_model');
        $this->load->model('Barang_model');
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper('url');

    }

    // Form input transaksi
    public function create()
    {
        $data['users'] = $this->User_model->get_all();
        $data['barang'] = $this->Barang_model->get_all();

        // Ambil transaksi dengan join barang agar nama_barang ada
        $this->db->select('t.*, b.nama_barang');
        $this->db->from('transaksi t');
        $this->db->join('barang b', 't.kode_barang = b.kode_barang', 'left');
        $data['transaksi'] = $this->db->get()->result();

        $data['grafik'] = $this->Transaksi_model->get_grafik();
        $this->load->view('transaksi/index1', $data);
    }

    // Simpan transaksi
    // Simpan transaksi
    public function store()
    {
        $items_json = $this->input->post('items_json');
        $items = json_decode($items_json, true);

        if (empty($items)) {
            $this->session->set_flashdata('error', 'Tidak ada item di arsip.');
            redirect('transaksi/create');
            return;
        }

        $this->db->trans_start();
        $total_beli = 0;

        foreach ($items as $item) {
            $barang = $this->db->get_where('barang', ['kode_barang' => $item['kode']])->row();
            if (!$barang) continue;

            if ($barang->stok < $item['qty']) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', "Stok {$barang->nama_barang} tidak cukup.");
                redirect('transaksi/create');
                return;
            }

            // Hitung subtotal awal
            $subtotal = $item['harga'] * $item['qty'];

            // Terapkan diskon 10% jika subtotal >= 1000000
            if ($subtotal >= 1000000) {
                $subtotal = $subtotal - ($subtotal * 0.10);
            }

            $total_beli += $subtotal;

            $data = [
                'kode_barang' => $item['kode'],
                'harga' => $item['harga'],
                'qty' => $item['qty'],
                'subtotal' => $subtotal,
                'tanggal_transaksi' => date('Y-m-d H:i:s'),
                'username' => $item['id_anggota']
            ];

            $this->db->insert('transaksi', $data);

            // Kurangi stok barang
            $this->db->where('kode_barang', $item['kode'])
                ->set('stok', 'stok - ' . (int)$item['qty'], FALSE)
                ->update('barang');
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal menyimpan transaksi.');
        } else {
            $this->session->set_flashdata('success', "Transaksi berhasil disimpan. Total bayar: Rp " . number_format($total_beli, 0, ',', '.'));
        }

        redirect('transaksi/create');
    }


    // Laporan transaksi
    public function index()
    {
        // Join tabel barang agar nama_barang muncul
        $this->db->select('t.*, b.nama_barang');
        $this->db->from('transaksi t');
        $this->db->join('barang b', 't.kode_barang = b.kode_barang', 'left');
        $data['transaksi'] = $this->db->get()->result();
        $data['jumlah_anggota'] = $this->User_model->count_all_users();

        $data['grafik'] = $this->Transaksi_model->get_grafik();
        $this->load->view('transaksi/index', $data);
    }

    // Hapus transaksi
    public function delete($id_transaksi)
    {
        if (!$id_transaksi) {
            $this->session->set_flashdata('error', 'ID transaksi tidak valid.');
            redirect('transaksi/index');
            return;
        }

        $this->db->where('id_transaksi', $id_transaksi);
        $hapus = $this->db->delete('transaksi');

        if ($hapus) {
            $this->session->set_flashdata('success', 'Data transaksi berhasil dihapus.');
        } else {
            $err = $this->db->error();
            $this->session->set_flashdata('error', 'Gagal hapus data: ' . ($err['message'] ?? 'unknown'));
        }

        redirect('transaksi/index');
    }
}
