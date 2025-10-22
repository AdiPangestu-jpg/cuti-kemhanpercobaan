<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_user');
        $this->load->model('m_jenis_kelamin');
        $this->load->model('m_cuti');
        $this->load->model('m_settings');
    }

    public function view_super_admin()
    {
        $this->load->view('super_admin/settings');
    }
    
    public function view_admin()
    {
        $data['reset_mode'] = $this->m_settings->get_setting('reset_mode');
        $this->load->view('admin/settings', $data);
    }
    
    public function view_pegawai()
    {
        $data['pegawai_data'] = $this->m_user->get_pegawai_by_id($this->session->userdata('id_user'))->result_array();
        $data['pegawai'] = $this->m_user->get_pegawai_by_id($this->session->userdata('id_user'))->row_array();
        $data['jenis_kelamin'] = $this->m_jenis_kelamin->get_all_jenis_kelamin()->result_array();
        $this->load->view('pegawai/settings', $data);
    }
    
    public function lengkapi_data()
    {
        $id = $this->input->post("id");
        $nama_lengkap = $this->input->post("nama_lengkap");
        $no_telp = $this->input->post("no_telp");
        $alamat = $this->input->post("alamat");
        $id_jenis_kelamin = $this->input->post("id_jenis_kelamin");
        $nip = $this->input->post("nip");
        $pangkat = $this->input->post("pangkat");
        $jabatan = $this->input->post("jabatan");

        $hasil = $this->m_user->update_user_detail($id, $nama_lengkap, $id_jenis_kelamin, $no_telp, $alamat, $nip, $pangkat, $jabatan);

        if($hasil==false){
            $this->session->set_flashdata('eror','eror');
            redirect('Settings/view_pegawai');
        }else{
            $this->session->set_flashdata('input','input');
            redirect('Settings/view_pegawai');
        }
    }

    public function update_reset_mode()
    {
        if ($this->session->userdata('logged_in') == true AND $this->session->userdata('id_user_level') == 2) {
            $reset_mode = $this->input->post('reset_mode');
            $this->m_settings->update_setting('reset_mode', $reset_mode);
            $this->session->set_flashdata('success_reset', 'Pengaturan mode reset berhasil diperbarui.');
            redirect('Settings/view_admin');
        } else {
            redirect('Login/index');
        }
    }
    
    public function settings_account_super_admin()
    {
        $id = $this->session->userdata('id_user');
        $username = $this->input->post("username");
        $password = $this->input->post("password");
        $re_password = $this->input->post("re_password");

        if($password == $re_password)
        {
            $hasil = $this->m_user->update_user($id, $username, $password);

            if($hasil==false){
                $this->session->set_flashdata('eror_edit','eror_edit');
                redirect('Settings/view_super_admin');
            }else{
                $this->session->set_flashdata('edit','edit');
                redirect('Settings/view_super_admin');
            }
            
        }else{
            $this->session->set_flashdata('password_err','password_err');
            redirect('Settings/view_super_admin');
        }
    }

    public function settings_account_admin()
    {
        $id = $this->session->userdata('id_user');
        $username = $this->input->post("username");
        $password = $this->input->post("password");
        $re_password = $this->input->post("re_password");

        if($password == $re_password)
        {
            $hasil = $this->m_user->update_user($id, $username, $password);

            if($hasil==false){
                $this->session->set_flashdata('eror_edit','eror_edit');
                redirect('Settings/view_admin');
            }else{
                $this->session->set_flashdata('edit','edit');
                redirect('Settings/view_admin');
            }
            
        }else{
            $this->session->set_flashdata('password_err','password_err');
            redirect('Settings/view_admin');
        }
    }

    // [MODIFIKASI] Fungsi ini sekarang hanya memproses password dan memanggil fungsi model yang baru
    public function settings_account_pegawai()
    {
        $id = $this->session->userdata('id_user');
        $password = $this->input->post("password");
        $re_password = $this->input->post("re_password");

        if($password == $re_password)
        {
            // Panggil fungsi model yang hanya mengupdate password
            $hasil = $this->m_user->update_password_only($id, $password);

            if($hasil==false){
                $this->session->set_flashdata('eror_edit','eror_edit');
                redirect('Settings/view_pegawai');
            }else{
                $this->session->set_flashdata('edit','edit');
                redirect('Settings/view_pegawai');
            }
            
        }else{
            $this->session->set_flashdata('password_err','password_err');
            redirect('Settings/view_pegawai');
        }
    }

    public function proses_reset_cuti()
    {
        if ($this->session->userdata('logged_in') == true AND $this->session->userdata('id_user_level') == 2) {
            
            $hasil = $this->m_cuti->reset_cuti_tahunan();

            if($hasil==false){
                $this->session->set_flashdata('eror_reset','Gagal mereset data cuti.');
            }else{
                $this->m_settings->update_setting('last_reset_year', date('Y'));
                $this->session->set_flashdata('success_reset','Jatah cuti tahunan berhasil direset secara manual.');
            }
            redirect('Settings/view_admin');
            
        }else{
            $this->session->set_flashdata('loggin_err','loggin_err');
            redirect('Login/index');
        }
    }
    
}

