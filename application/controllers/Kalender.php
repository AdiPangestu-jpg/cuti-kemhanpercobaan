<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kalender extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Pastikan hanya admin yang bisa akses
        if ($this->session->userdata('logged_in') != true || $this->session->userdata('id_user_level') != 2) {
            $this->session->set_flashdata('loggin_err','loggin_err');
            redirect('Login/index');
        }
        $this->load->model('m_cuti');
    }

    // Fungsi untuk menampilkan halaman kalender
    public function view_admin()
    {
        $this->load->view('admin/kalender_view');
    }

    // Fungsi untuk menyediakan data cuti dalam format JSON yang dibutuhkan oleh FullCalendar
    public function get_events()
    {
        header('Content-Type: application/json');
        $events = $this->m_cuti->get_approved_cuti_for_calendar();
        echo json_encode($events);
    }
}
