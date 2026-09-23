<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Core_public extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        
        $get_tasm = $this->db->query("SELECT tahun FROM tahun WHERE aktif = 'Y'")->row_array();
        $this->d['tasm'] = $get_tasm['tahun'];
        $this->d['ta'] = substr($get_tasm['tahun'], 0, 4);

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
        // Get all active classes
        $this->db->order_by('tingkat', 'ASC');
        $this->db->order_by('nama', 'ASC');
        $this->d['classes'] = $this->db->get('m_kelas')->result_array();
        
        $this->load->view("submit", $this->d);
    }
    
    // Ajax to get students based on class
    public function get_students()
    {
        $id_kelas = $this->input->post('id_kelas');
        $ta = $this->d['ta'];
        
        $students = $this->db->query("SELECT a.id, a.nama, a.nis FROM m_siswa a LEFT JOIN t_kelas_siswa b ON a.id = b.id_siswa WHERE b.id_kelas = $id_kelas AND b.ta = '$ta' ORDER BY a.nama ASC")->result_array();
        
        echo json_encode($students);
    }

    // Ajax to get targets based on pillar and class level
    public function get_targets()
    {
        $pillar = $this->input->post('pillar');
        $id_kelas = $this->input->post('id_kelas');
        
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

    public function submit_target()
    {
        $id_siswa = $this->input->post('id_siswa');
        $id_kelas = $this->input->post('id_kelas');
        $target_id = $this->input->post('target_id');
        $title = $this->input->post('title');
        $file_link = $this->input->post('file_link');
        
        if(!$id_siswa || !$id_kelas || !$target_id || !$title || !$file_link) {
            $this->session->set_flashdata('error', 'All fields are required.');
            redirect('core_public');
        }
        
        $data = [
            'target_id' => $target_id,
            'id_siswa' => $id_siswa,
            'id_kelas' => $id_kelas,
            'tasm' => $this->d['tasm'],
            'title' => $title,
            'file_link' => $file_link,
            'status' => 'pending',
            'submitted_at' => date('Y-m-d H:i:s'),
        ];
        
        $this->db->insert('core_submissions', $data);
        $this->session->set_flashdata('msg', 'Your CORE Program submission has been sent successfully! Please wait for your homeroom teacher to approve it.');
        
        redirect('core_public');
    }
}
