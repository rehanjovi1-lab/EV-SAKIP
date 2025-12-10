<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Evaluator_assignment extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_notification');
        if (!$this->session->userdata('logged_in') || $this->session->userdata('id_role') != 1) {
            redirect('auth2');
        }
    }

    public function index() {
        $this->load->model('m_users');
        $data['evaluators'] = $this->m_users->get_evaluators();
        $this->load->view('v_evaluator_assignment', $data);
    }

    public function get_units() {
        $evaluator_id = $this->input->get('evaluator_id');
        $this->load->model('m_unit');
        $assigned = $this->m_notification->get_assigned_units($evaluator_id);
        $assigned_ids = array_column($assigned, 'id_unit');
        
        $units = $this->m_unit->get_all_units();
        $result = [];
        foreach ($units as $unit) {
            $result[] = [
                'id' => $unit['id_unit'],
                'text' => $unit['nama_unit'],
                'selected' => in_array($unit['id_unit'], $assigned_ids)
            ];
        }
        
        echo json_encode($result);
    }

    public function save_assignments() {
        $evaluator_id = $this->input->post('evaluator_id');
        $unit_ids = $this->input->post('unit_ids') ?: [];
        
        // Delete existing assignments
        $this->db->where('evaluator_id', $evaluator_id);
        $this->db->delete('evaluator_assignments');
        
        // Add new assignments
        foreach ($unit_ids as $unit_id) {
            $this->db->insert('evaluator_assignments', [
                'evaluator_id' => $evaluator_id,
                'unit_id' => $unit_id
            ]);
        }
        
        echo json_encode(['success' => true]);
    }
}
