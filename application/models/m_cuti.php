<?php

class M_cuti extends CI_Model
{

    public function get_all_cuti()
    {
        $hasil = $this->db->query('
            SELECT cuti.*, user_detail.nama_lengkap, jenis_cuti.nama_cuti, status_cuti.status_cuti 
            FROM cuti 
            JOIN user ON cuti.id_user = user.id_user 
            JOIN user_detail ON user.id_user_detail = user_detail.id_user_detail 
            LEFT JOIN jenis_cuti ON cuti.id_jenis_cuti = jenis_cuti.id_jenis_cuti 
            LEFT JOIN status_cuti ON cuti.id_status_cuti = status_cuti.id_status_cuti
            ORDER BY cuti.tgl_diajukan DESC');
        return $hasil;
    }

    public function get_cuti_for_admin()
    {
        $hasil = $this->db->query('
            SELECT cuti.*, user_detail.nama_lengkap, jenis_cuti.nama_cuti, status_cuti.status_cuti
            FROM cuti 
            JOIN user ON cuti.id_user = user.id_user 
            JOIN user_detail ON user.id_user_detail = user_detail.id_user_detail 
            LEFT JOIN jenis_cuti ON cuti.id_jenis_cuti = jenis_cuti.id_jenis_cuti 
            LEFT JOIN status_cuti ON cuti.id_status_cuti = status_cuti.id_status_cuti
            WHERE cuti.id_status_cuti = 4
            ORDER BY cuti.tgl_diajukan DESC');
        return $hasil;
    }

    public function get_all_cuti_by_id_user($id_user)
    {
        $hasil = $this->db->query("
            SELECT cuti.*, user_detail.nama_lengkap, jenis_cuti.nama_cuti, status_cuti.status_cuti 
            FROM cuti 
            JOIN user ON cuti.id_user = user.id_user 
            JOIN user_detail ON user.id_user_detail = user_detail.id_user_detail 
            LEFT JOIN jenis_cuti ON cuti.id_jenis_cuti = jenis_cuti.id_jenis_cuti 
            LEFT JOIN status_cuti ON cuti.id_status_cuti = status_cuti.id_status_cuti
            WHERE cuti.id_user='$id_user' 
            ORDER BY cuti.tgl_diajukan DESC");
        return $hasil;
    }

    public function get_all_cuti_first_by_id_user($id_user)
    {
        $hasil = $this->db->query("SELECT * FROM cuti JOIN user ON cuti.id_user = user.id_user JOIN user_detail ON user.id_user_detail = user_detail.id_user_detail WHERE cuti.id_user='$id_user' AND cuti.id_status_cuti='2' ORDER BY cuti.tgl_diajukan DESC LIMIT 1");
        return $hasil;
    }

    public function get_all_cuti_by_id_cuti($id_cuti)
    {
        $hasil = $this->db->query("
            SELECT * FROM cuti 
            JOIN user ON cuti.id_user = user.id_user 
            JOIN user_detail ON user.id_user_detail = user_detail.id_user_detail
            LEFT JOIN jenis_cuti ON cuti.id_jenis_cuti = jenis_cuti.id_jenis_cuti
            WHERE cuti.id_cuti='$id_cuti'
        ");
        return $hasil;
    }

    public function insert_data_cuti($id_cuti, $id_user, $id_jenis_cuti, $alasan, $mulai, $berakhir, $id_status_cuti, $perihal_cuti)
    {
        $this->db->trans_start();
        $this->db->query("INSERT INTO cuti(id_cuti, id_user, id_jenis_cuti, alasan, tgl_diajukan, mulai, berakhir, id_status_cuti, perihal_cuti) VALUES ('$id_cuti','$id_user', '$id_jenis_cuti','$alasan',NOW(),'$mulai', '$berakhir', '$id_status_cuti', '$perihal_cuti')");
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function delete_cuti($id_cuti)
    {
        $this->db->trans_start();
        $this->db->query("DELETE FROM cuti WHERE id_cuti='$id_cuti'");
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function update_cuti($alasan, $perihal_cuti, $tgl_diajukan, $mulai, $berakhir, $id_cuti)
    {
        $this->db->trans_start();
        $this->db->query("UPDATE cuti SET alasan='$alasan', perihal_cuti='$perihal_cuti', tgl_diajukan='$tgl_diajukan', mulai='$mulai', berakhir='$berakhir' WHERE id_cuti='$id_cuti'");
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function confirm_cuti($id_cuti, $id_status_cuti, $alasan_verifikasi)
    {
        $this->db->trans_start();
        $cuti_detail = $this->db->query("SELECT * FROM cuti WHERE id_cuti = '$id_cuti'")->row();
        if ($cuti_detail && $id_status_cuti == 2 && $cuti_detail->id_jenis_cuti == 1) { 
            $tglMulai = new DateTime($cuti_detail->mulai);
            $tglBerakhir = new DateTime($cuti_detail->berakhir);
            $durasi = $tglBerakhir->diff($tglMulai)->days + 1;
            $id_user = $cuti_detail->id_user;
            $this->db->query("UPDATE user_detail SET jatah_cuti = jatah_cuti - $durasi WHERE id_user_detail = (SELECT id_user_detail FROM user WHERE id_user = '$id_user')");
        }
        $this->db->query("UPDATE cuti SET id_status_cuti='$id_status_cuti', alasan_verifikasi='$alasan_verifikasi' WHERE id_cuti='$id_cuti'");
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    // --- FUNGSI PENGHITUNGAN (COUNT) ---

    public function count_all_cuti()
    {
        $this->db->select('COUNT(cuti.id_cuti) as total_cuti');
        $this->db->from('cuti');
        $this->db->join('user', 'cuti.id_user = user.id_user');
        return $this->db->get();
    }

    public function count_all_cuti_acc()
    {
        $this->db->select('COUNT(cuti.id_cuti) as total_cuti');
        $this->db->from('cuti');
        $this->db->join('user', 'cuti.id_user = user.id_user');
        $this->db->where('cuti.id_status_cuti', 2);
        return $this->db->get();
    }

    public function count_all_cuti_confirm()
    {
        $this->db->select('COUNT(cuti.id_cuti) as total_cuti');
        $this->db->from('cuti');
        $this->db->join('user', 'cuti.id_user = user.id_user');
        $this->db->where('cuti.id_status_cuti', 4);
        return $this->db->get();
    }

    public function count_all_cuti_reject()
    {
        $this->db->select('COUNT(cuti.id_cuti) as total_cuti');
        $this->db->from('cuti');
        $this->db->join('user', 'cuti.id_user = user.id_user');
        $this->db->where('cuti.id_status_cuti', 3);
        return $this->db->get();
    }
    
    public function count_all_cuti_by_id($id_user)
    {
        $hasil = $this->db->query("SELECT COUNT(id_cuti) as total_cuti FROM cuti WHERE cuti.id_user='$id_user'");
        return $hasil;
    }

    public function count_all_cuti_acc_by_id($id_user)
    {
        $hasil = $this->db->query("SELECT COUNT(id_cuti) as total_cuti FROM cuti WHERE id_status_cuti=2 AND cuti.id_user='$id_user'");
        return $hasil;
    }

    public function count_all_cuti_confirm_by_id($id_user)
    {
        $hasil = $this->db->query("SELECT COUNT(id_cuti) as total_cuti FROM cuti WHERE id_status_cuti=1 AND cuti.id_user='$id_user'");
        return $hasil;
    }

    public function count_all_cuti_reject_by_id($id_user)
    {
        $hasil = $this->db->query("SELECT COUNT(id_cuti) as total_cuti FROM cuti WHERE id_status_cuti=3 AND cuti.id_user='$id_user'");
        return $hasil;
    }

    public function get_approved_cuti_for_calendar()
    {
        $this->db->select("user_detail.nama_lengkap as title, cuti.mulai as start, DATE_ADD(cuti.berakhir, INTERVAL 1 DAY) as end");
        $this->db->from('cuti');
        $this->db->join('user', 'cuti.id_user = user.id_user');
        $this->db->join('user_detail', 'user.id_user_detail = user_detail.id_user_detail');
        $this->db->where('cuti.id_status_cuti', 2);
        $query = $this->db->get();
        return $query->result();
    }

    // --- FUNGSI UNTUK ATASAN ---

    public function count_cuti_bawahan_by_status($id_atasan, $id_status_cuti)
    {
        $hasil = $this->db->query("
            SELECT COUNT(cuti.id_cuti) as total_cuti 
            FROM cuti
            JOIN user ON cuti.id_user = user.id_user
            WHERE user.id_atasan = '$id_atasan' 
            AND cuti.id_status_cuti = '$id_status_cuti'
        ");
        return $hasil;
    }

    public function count_all_cuti_bawahan($id_atasan)
    {
        $this->db->select('COUNT(cuti.id_cuti) as total_cuti');
        $this->db->from('cuti');
        $this->db->join('user', 'cuti.id_user = user.id_user');
        $this->db->where('user.id_atasan', $id_atasan);
        return $this->db->get();
    }

    public function update_status_saja($id_cuti, $id_status_cuti)
    {
        $this->db->trans_start();
        $this->db->query("UPDATE cuti SET id_status_cuti='$id_status_cuti' WHERE id_cuti='$id_cuti'");
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function get_cuti_by_status($id_status_cuti)
    {
        $this->db->select('cuti.*, user_detail.nama_lengkap, jenis_cuti.nama_cuti, status_cuti.status_cuti');
        $this->db->from('cuti');
        $this->db->join('user', 'cuti.id_user = user.id_user');
        $this->db->join('user_detail', 'user.id_user_detail = user_detail.id_user_detail');
        $this->db->join('jenis_cuti', 'cuti.id_jenis_cuti = jenis_cuti.id_jenis_cuti', 'left');
        $this->db->join('status_cuti', 'cuti.id_status_cuti = status_cuti.id_status_cuti', 'left');
        $this->db->where('cuti.id_status_cuti', $id_status_cuti);
        $this->db->order_by('cuti.tgl_diajukan', 'DESC');
        return $this->db->get();
    }

    public function get_cuti_bawahan_by_date_range($id_atasan, $start_date, $end_date)
    {
        $this->db->select("
            cuti.*, 
            user_detail.nama_lengkap, 
            user_detail.nip, 
            jenis_cuti.nama_cuti,
            status_cuti.status_cuti,
            DATEDIFF(cuti.berakhir, cuti.mulai) + 1 AS lama_cuti
        ");
        $this->db->from('cuti');
        $this->db->join('user', 'cuti.id_user = user.id_user');
        $this->db->join('user_detail', 'user.id_user_detail = user_detail.id_user_detail');
        $this->db->join('jenis_cuti', 'cuti.id_jenis_cuti = jenis_cuti.id_jenis_cuti', 'left');
        $this->db->join('status_cuti', 'cuti.id_status_cuti = status_cuti.id_status_cuti', 'left');

        $this->db->where('user.id_atasan', $id_atasan);

        if (!empty($start_date)) {
            $this->db->where('cuti.mulai >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('cuti.berakhir <=', $end_date);
        }
        
        $this->db->order_by('cuti.mulai', 'ASC');
        return $this->db->get()->result_array();
    }

    /**
     * [FUNGSI BARU] Mengambil daftar cuti bawahan berdasarkan status.
     * Mirip dengan get_cuti_by_status, tetapi dengan filter tambahan 'id_atasan'.
     */
    public function get_cuti_bawahan_by_status($id_atasan, $id_status_cuti)
    {
        $this->db->select('cuti.*, user_detail.nama_lengkap, user_detail.nip, jenis_cuti.nama_cuti, status_cuti.status_cuti');
        $this->db->from('cuti');
        $this->db->join('user', 'cuti.id_user = user.id_user');
        $this->db->join('user_detail', 'user.id_user_detail = user_detail.id_user_detail');
        $this->db->join('jenis_cuti', 'cuti.id_jenis_cuti = jenis_cuti.id_jenis_cuti', 'left');
        $this->db->join('status_cuti', 'cuti.id_status_cuti = status_cuti.id_status_cuti', 'left');
        
        // Filter utama: hanya untuk bawahan atasan yang sedang login
        $this->db->where('user.id_atasan', $id_atasan);

        // Filter status
        $this->db->where('cuti.id_status_cuti', $id_status_cuti);
        
        $this->db->order_by('cuti.tgl_diajukan', 'DESC');
        return $this->db->get();
    }
}

