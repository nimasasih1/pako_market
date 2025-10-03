<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Barang_model');
        $this->load->helper(array('url','file'));
        $this->load->library('session');
    }

    public function index()
    {
        $data['barang'] = $this->Barang_model->get_all();

        // Generate kode baru otomatis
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

        $this->load->view('dashboard/index', $data);
    }
}
