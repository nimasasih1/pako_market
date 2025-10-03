<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');

        if (!$this->session->userdata('logged_in')) {
            // Belum login → arahkan ke login
            $this->session->set_flashdata('error', 'Anda harus login dulu.');
            redirect('auth/login');
        } elseif ($this->session->userdata('akses') != 'admin') {
            // Sudah login tapi bukan admin → arahkan ke halaman home atau halaman anggota
            $this->session->set_flashdata('error', 'Hanya admin yang bisa mengakses dashboard.');
            redirect('auth/login'); // misal ke halaman anggota
        }

        // Load model, database dsb
        $this->load->database();
        $this->load->model('Transaksi_model');
        $this->load->model('Barang_model');
        $this->load->model('User_model'); // untuk menghitung jumlah anggota
    }

    public function index()
    {
        // Statistik
        // Ambil transaksi per hari untuk bulan ini
        $this->load->model('Transaksi_model');
        $this->load->model('Barang_model');
        $this->load->model('User_model');

        // 1. Data statistik
        $data['jumlah_barang'] = $this->Barang_model->count_all();
        $data['jumlah_transaksi'] = $this->Transaksi_model->count_all();
        $data['jumlah_anggota'] = $this->User_model->count_all_users();

        // 2. Data chart transaksi harian
        $bulan_ini = date('m'); // bulan sekarang
        $tahun_ini = date('Y'); // tahun sekarang

        $transaksi_harian = $this->Transaksi_model->get_total_per_hari($bulan_ini, $tahun_ini);

        $tanggal_harian = [];
        $total_harian = [];

        foreach ($transaksi_harian as $t) {
            $tanggal_harian[] = $t->tanggal;      // tanggal transaksi
            $total_harian[] = (int)$t->total;     // total nominal
        }

        $data['tanggal_harian'] = $tanggal_harian;
        $data['total_harian'] = $total_harian;

        $this->load->view('dashboard/index', $data);
    }
}
