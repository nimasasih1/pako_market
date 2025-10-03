<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model {

     public function __construct() {
        parent::__construct();
        $this->load->model('Transaksi_model'); // model transaksi
        $this->load->library('session');
    }

    // Laporan transaksi
    public function index() {
        $data['transaksi'] = $this->Transaksi_model->get_all(); // ambil semua transaksi
        $this->load->view('transaksi/index', $data);
    }

    public function get_all()
    {
        return $this->db->order_by('tanggal_transaksi','desc')
                        ->get('transaksi')
                        ->result();
    }

    // Data untuk grafik
    public function get_grafik()
    {
        return $this->db->select('barang.nama_barang, SUM(transaksi.subtotal) as total')
                        ->from('transaksi')
                        ->join('barang', 'transaksi.kode_barang = barang.kode_barang', 'left')
                        ->group_by('transaksi.kode_barang')
                        ->get()
                        ->result();
    }

    // Hitung semua transaksi
    public function count_all()
    {
        return $this->db->count_all('transaksi');
    }

    // Method untuk ambil total transaksi harian
    public function get_total_per_hari($bulan, $tahun)
{
    $this->db->select("DATE(tanggal_transaksi) as tanggal, SUM(subtotal) as total");
    $this->db->from('transaksi');
    $this->db->where("MONTH(tanggal_transaksi)", $bulan);
    $this->db->where("YEAR(tanggal_transaksi)", $tahun);
    $this->db->group_by("DATE(tanggal_transaksi)");
    $this->db->order_by("DATE(tanggal_transaksi)", "ASC");
    return $this->db->get()->result();
}

// Model Transaksi_model
public function delete($id)
{
    return $this->db->delete('transaksi', ['id_transaksi' => $id]);
}

}
