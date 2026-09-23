<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Core_target extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->sespre = $this->config->item('session_name_prefix');
        
        $this->d['admlevel'] = $this->session->userdata($this->sespre . 'level');
        $this->d['url'] = "core_target";
        
        $get_tasm = $this->db->query("SELECT tahun FROM tahun WHERE aktif = 'Y'")->row_array();
        $this->d['tasm'] = $get_tasm['tahun'];
        $this->d['ta'] = substr($get_tasm['tahun'], 0, 4);

        $this->d['wk'] = $this->session->userdata($this->sespre . 'walikelas');
        
        // Ensure only admin or homeroom can access
        if ($this->d['admlevel'] != 'admin' && (!isset($this->d['wk']) || !$this->d['wk']['is_wali'])) {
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
        
        $this->db->order_by('tingkat', 'ASC');
        $this->db->order_by('pillar', 'ASC');
        $this->d['targets'] = $this->db->get('core_targets')->result_array();
        
        $this->load->view("template_utama", $this->d);
    }

    public function add()
    {
        $this->d['p'] = "form";
        $this->d['mode'] = "add";
        $this->d['data'] = null;
        $this->load->view("template_utama", $this->d);
    }

    public function edit($id)
    {
        $this->d['p'] = "form";
        $this->d['mode'] = "edit";
        $this->d['data'] = $this->db->get_where('core_targets', ['id' => $id])->row_array();
        $this->load->view("template_utama", $this->d);
    }

    public function save()
    {
        $mode = $this->input->post('mode');
        $id = $this->input->post('id');
        
        $data = [
            'pillar' => $this->input->post('pillar'),
            'tingkat' => $this->input->post('tingkat'),
            'component' => $this->input->post('component'),
            'requirement' => $this->input->post('requirement'),
            'target_qty' => $this->input->post('target_qty'),
            'target_level' => $this->input->post('target_level'),
            'suggested_time' => $this->input->post('suggested_time'),
            'evidence' => $this->input->post('evidence'),
        ];
        
        if ($mode == 'add') {
            $data['created_by'] = $this->session->userdata($this->sespre . 'konid') ?: 0;
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('core_targets', $data);
            $this->session->set_flashdata('msg', 'Data added successfully');
        } else {
            $this->db->where('id', $id);
            $this->db->update('core_targets', $data);
            $this->session->set_flashdata('msg', 'Data updated successfully');
        }
        
        redirect('core_target');
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('core_targets');
        $this->session->set_flashdata('msg', 'Data deleted successfully');
        redirect('core_target');
    }
}
