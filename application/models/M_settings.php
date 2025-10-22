<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_settings extends CI_Model {

    /**
     * Mengambil nilai dari sebuah pengaturan berdasarkan namanya.
     * @param string $setting_name Nama pengaturan yang ingin diambil.
     * @return string|null Nilai dari pengaturan, atau null jika tidak ditemukan.
     */
    public function get_setting($setting_name)
    {
        $this->db->select('value');
        $this->db->where('key', $setting_name);
        $query = $this->db->get('settings');
        
        if ($query && $query->num_rows() > 0) {
            return $query->row()->value;
        }
        
        // Return default values
        switch($setting_name) {
            case 'reset_mode':
                return 'manual';
            case 'last_reset_year':
                return date('Y') - 1;
            default:
                return null;
        }
    }

    /**
     * Memperbarui nilai dari sebuah pengaturan.
     * @param string $setting_name Nama pengaturan yang akan diperbarui.
     * @param string $setting_value Nilai baru untuk pengaturan tersebut.
     * @return bool TRUE jika berhasil, FALSE jika gagal.
     */
    public function update_setting($setting_name, $setting_value)
    {
        $this->db->trans_start();
        
        // Cek apakah setting sudah ada
        $this->db->select('key');
        $this->db->where('key', $setting_name);
        $query = $this->db->get('settings');
        
        if ($query && $query->num_rows() > 0) {
            // Update existing
            $this->db->where('key', $setting_name);
            $this->db->update('settings', array('value' => $setting_value));
        } else {
            // Insert new
            $this->db->insert('settings', array(
                'key' => $setting_name,
                'value' => $setting_value
            ));
        }
        
        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}
