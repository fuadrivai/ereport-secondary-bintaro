<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Core_tracker extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->sespre = $this->config->item('session_name_prefix');
        
        $this->d['admlevel'] = $this->session->userdata($this->sespre . 'level');
        $this->d['url'] = "core_tracker";
        
        $get_tasm = $this->db->query("SELECT tahun FROM tahun WHERE aktif = 'Y'")->row_array();
        $this->d['tasm'] = $get_tasm['tahun'];
        $this->d['ta'] = substr($get_tasm['tahun'], 0, 4);

        $this->d['wk'] = $this->session->userdata($this->sespre . 'walikelas');
        
        // Only admin or homeroom can access
        if ($this->d['admlevel'] != 'admin' && (!isset($this->d['wk']) || !$this->d['wk']['is_wali'])) {
            redirect('home');
        }
    }

    public function index()
    {
        $this->d['p'] = "tracker";
        
        // Determine available classes
        if ($this->d['admlevel'] == 'admin') {
            $this->db->order_by('tingkat', 'ASC');
            $this->db->order_by('nama', 'ASC');
            $this->d['classes'] = $this->db->get('m_kelas')->result_array();
        } else {
            // Homeroom teacher
            $id_kelas = $this->d['wk']['id_walikelas'];
            $this->d['classes'] = $this->db->get_where('m_kelas', ['id' => $id_kelas])->result_array();
        }
        
        // Get selected class or default to first available
        $selected_class_id = $this->input->get('class_id');
        if (!$selected_class_id && count($this->d['classes']) > 0) {
            $selected_class_id = $this->d['classes'][0]['id'];
        }
        
        $this->d['selected_class_id'] = $selected_class_id;
        
        // Prepare matrix data if a class is selected
        $this->d['students'] = [];
        $this->d['targets'] = [];
        $this->d['matrix'] = [];
        $this->d['selected_kelas'] = null;
        
        if ($selected_class_id) {
            $ta = $this->d['ta'];
            $kelas = $this->db->get_where('m_kelas', ['id' => $selected_class_id])->row();
            $this->d['selected_kelas'] = $kelas;
            
            // 1. Get Students
            $this->d['students'] = $this->db->query("SELECT a.id, a.nama, a.nis FROM m_siswa a LEFT JOIN t_kelas_siswa b ON a.id = b.id_siswa WHERE b.id_kelas = $selected_class_id AND b.ta = '$ta' ORDER BY a.nama ASC")->result_array();
            
            // 2. Get Targets for this Grade level (Tingkat)
            $this->db->where('tingkat', $kelas->tingkat);
            $this->db->order_by('pillar', 'ASC');
            $this->d['targets'] = $this->db->get('core_targets')->result_array();
            
            // 3. Get Submissions for these students
            $this->db->where('id_kelas', $selected_class_id);
            $this->db->where('tasm', $this->d['tasm']);
            $submissions = $this->db->get('core_submissions')->result_array();
            
            // 4. Build Matrix
            // Structure: matrix[student_id][target_id] = array of counts and submissions
            foreach ($submissions as $sub) {
                if (!isset($this->d['matrix'][$sub['id_siswa']][$sub['target_id']])) {
                    $this->d['matrix'][$sub['id_siswa']][$sub['target_id']] = [
                        'approved_count' => 0,
                        'pending_count' => 0,
                        'rejected_count' => 0,
                        'submissions' => []
                    ];
                }
                
                if ($sub['status'] == 'approved') {
                    $this->d['matrix'][$sub['id_siswa']][$sub['target_id']]['approved_count']++;
                } else if ($sub['status'] == 'pending') {
                    $this->d['matrix'][$sub['id_siswa']][$sub['target_id']]['pending_count']++;
                } else if ($sub['status'] == 'rejected') {
                    $this->d['matrix'][$sub['id_siswa']][$sub['target_id']]['rejected_count']++;
                }
                
                $this->d['matrix'][$sub['id_siswa']][$sub['target_id']]['submissions'][] = $sub;
            }
        }
        
        $this->load->view("template_utama", $this->d);
    }
}
