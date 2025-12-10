<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_notification extends CI_Model {
    
    public function create_notification($data) {
        $this->db->insert('notifications', $data);
        return $this->db->insert_id();
    }
    
    public function get_unread_count($user_id) {
        $this->db->where('receiver_id', $user_id);
        $this->db->where('is_read', 0);
        return $this->db->count_all_results('notifications');
    }
    
    public function get_notifications($user_id, $limit = 10) {
        $this->db->select('n.*, u.nama as sender_name');
        $this->db->from('notifications n');
        $this->db->join('ta_user u', 'u.id_user = n.sender_id', 'left');
        $this->db->where('n.receiver_id', $user_id);
        $this->db->order_by('n.created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }
    
    public function mark_as_read($notification_id, $user_id) {
        $this->db->where('id', $notification_id);
        $this->db->where('receiver_id', $user_id);
        $this->db->update('notifications', [
            'is_read' => 1,
            'read_at' => date('Y-m-d H:i:s')
        ]);
        return $this->db->affected_rows() > 0;
    }
    
    public function get_all_user_notifications($user_id, $limit = 20, $offset = 0) {
        $this->db->select('n.*, u.nama as sender_name');
        $this->db->from('notifications n');
        $this->db->join('ta_user u', 'u.id_user = n.sender_id', 'left');
        $this->db->where('n.receiver_id', $user_id);
        $this->db->order_by('n.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result_array();
    }
    
    public function mark_all_as_read($user_id) {
        $this->db->where('receiver_id', $user_id);
        $this->db->where('is_read', 0);
        return $this->db->update('notifications', [
            'is_read' => 1,
            'read_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    public function get_notification($id) {
        return $this->db->get_where('notifications', ['id' => $id])->row_array();
    }
    
    public function get_total_notifications($user_id) {
        $this->db->where('receiver_id', $user_id);
        return $this->db->count_all_results('notifications');
    }
    
    public function get_assigned_units($evaluator_id) {
        $this->db->select('ref_unit.*');
        $this->db->from('evaluator_assignments');
        $this->db->join('ref_unit', 'ref_unit.id_unit = evaluator_assignments.unit_id');
        $this->db->where('evaluator_id', $evaluator_id);
        return $this->db->get()->result_array();
    }

    public function get_evaluator_for_unit($unit_id) {
        $this->db->select('ta_user.*');
        $this->db->from('evaluator_assignments');
        $this->db->join('ta_user', 'ta_user.id_user = evaluator_assignments.evaluator_id');
        $this->db->where('unit_id', $unit_id);
        return $this->db->get()->row_array();
    }
}
