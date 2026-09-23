<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Core_submission extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->sespre = $this->config->item('session_name_prefix');
        
        $this->d['admlevel'] = $this->session->userdata($this->sespre . 'level');
        $this->d['url'] = "core_submission";
        
        $get_tasm = $this->db->query("SELECT tahun FROM tahun WHERE aktif = 'Y'")->row_array();
        $this->d['tasm'] = $get_tasm['tahun'];
        $this->d['ta'] = substr($get_tasm['tahun'], 0, 4);

        $this->d['wk'] = $this->session->userdata($this->sespre . 'walikelas');
        
        // Ensure only homeroom can access
        if ($this->d['admlevel'] != 'guru' || !isset($this->d['wk']) || !$this->d['wk']['is_wali']) {
            redirect('home');
        }
        
        $this->pillars = [
            'Character & Community',
            'Outreach & Wellbeing',
            'Resilience & Readiness',
            'Exploration & Experience'
        ];
        $this->d['pillars'] = $this->pillars;
    }

    public function index()
    {
        $this->d['p'] = "list";
        
        $id_kelas = $this->d['wk']['id_walikelas'];
        
        // Fetch submissions for this class
        $this->db->select('s.*, t.pillar, t.component, t.requirement, t.target_qty, m.nama as nama_siswa');
        $this->db->from('core_submissions s');
        $this->db->join('core_targets t', 's.target_id = t.id');
        $this->db->join('m_siswa m', 's.id_siswa = m.id');
        $this->db->where('s.id_kelas', $id_kelas);
        $this->db->where('s.tasm', $this->d['tasm']);
        $this->db->order_by('s.submitted_at', 'DESC');
        $this->d['submissions'] = $this->db->get()->result_array();
        
        $this->load->view("template_utama", $this->d);
    }

    public function change_status($id, $status)
    {
        if (in_array($status, ['approved', 'rejected'])) {
            $data = [
                'status' => $status,
                'approved_by' => $this->session->userdata($this->sespre . 'konid'),
                'approved_at' => date('Y-m-d H:i:s')
            ];
            $this->db->where('id', $id);
            $this->db->update('core_submissions', $data);
            $this->session->set_flashdata('msg', 'Submission status updated to ' . $status);
        }
        redirect('core_submission');
    }

    public function manual_add()
    {
        $this->d['p'] = "manual_add";
        
        // Get students in this class
        $id_kelas = $this->d['wk']['id_walikelas'];
        $ta = $this->d['ta'];
        $this->d['students'] = $this->db->query("SELECT a.id, a.nama, a.nis, a.nisn FROM m_siswa a LEFT JOIN t_kelas_siswa b ON a.id = b.id_siswa WHERE b.id_kelas = $id_kelas AND b.ta = '$ta' ORDER BY a.nama ASC")->result_array();
        
        $this->load->view("template_utama", $this->d);
    }
    
    // Ajax to get targets based on pillar and class level
    public function get_targets()
    {
        $pillar = $this->input->post('pillar');
        $id_kelas = $this->d['wk']['id_walikelas'];
        
        // Get class tingkat
        $kelas = $this->db->get_where('m_kelas', ['id' => $id_kelas])->row();
        if(!$kelas) {
            echo json_encode([]);
            return;
        }
        
        $this->db->where('pillar', $pillar);
        $this->db->where('tingkat', $kelas->tingkat);
        $targets = $this->db->get('core_targets')->result_array();
        
        echo json_encode($targets);
    }

    public function save_manual()
    {
        $target_id = $this->input->post('target_id');
        $id_siswa = $this->input->post('id_siswa');
        $title = $this->input->post('title');
        $file_link = $this->input->post('file_link');
        
        $data = [
            'target_id' => $target_id,
            'id_siswa' => $id_siswa,
            'id_kelas' => $this->d['wk']['id_walikelas'],
            'tasm' => $this->d['tasm'],
            'title' => $title,
            'file_link' => $file_link,
            'status' => 'approved',
            'submitted_at' => date('Y-m-d H:i:s'),
            'approved_by' => $this->session->userdata($this->sespre . 'konid'),
            'approved_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->insert('core_submissions', $data);
        $this->session->set_flashdata('msg', 'Manual submission added and auto-approved.');
        
        redirect('core_submission');
    }
}
