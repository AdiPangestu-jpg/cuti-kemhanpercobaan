<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Memuat library Dompdf yang sudah kita install
use Dompdf\Dompdf;

class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Menggunakan pengecekan session yang sudah benar
        if ($this->session->userdata('logged_in') != true || $this->session->userdata('id_user_level') != 2) {
            $this->session->set_flashdata('loggin_err','loggin_err');
            redirect('Login/index');
        }
        // Memuat model yang dibutuhkan
        $this->load->model('m_cuti');
        // [MODIFIKASI BARU] Memuat model m_user agar bisa digunakan
        $this->load->model('m_user');
    }

    public function view_admin()
    {
        $this->load->view('admin/laporan_view');
    }

    // Fungsi untuk membuat laporan rekapitulasi bulanan
    public function cetak_rekap_bulanan()
    {
        // 1. Ambil input tanggal dari form filter
        $start_date = $this->input->post('tanggal_mulai');
        $end_date = $this->input->post('tanggal_selesai');

        // 2. Minta data dari model berdasarkan rentang tanggal
        $data['laporan_cuti'] = $this->m_cuti->get_cuti_by_date_range($start_date, $end_date);
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;

        // 3. Muat view template PDF
        $html = $this->load->view('admin/laporan_rekap_bulanan_pdf', $data, true);
        
        // 4. Konfigurasi dan jalankan Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait'); // Mengatur ukuran kertas
        $dompdf->render();

        // 5. Kirim file PDF ke browser untuk diunduh
        $dompdf->stream("laporan-rekap-cuti-".$start_date."-sd-".$end_date.".pdf", array("Attachment" => 1));
    }

    // [FUNGSI BARU] Untuk membuat laporan sisa cuti pegawai
    public function cetak_sisa_cuti()
    {
        // 1. Minta data dari model m_user
        $data['pegawai'] = $this->m_user->get_all_pegawai_with_sisa_cuti();

        // 2. Muat view template PDF (yang akan kita buat selanjutnya)
        $html = $this->load->view('admin/laporan_sisa_cuti_pdf', $data, true);

        // 3. Konfigurasi dan jalankan Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // 4. Kirim file PDF ke browser untuk diunduh
        $dompdf->stream("laporan-sisa-cuti-pegawai-".date('Y-m-d').".pdf", array("Attachment" => 1));
    }
}

