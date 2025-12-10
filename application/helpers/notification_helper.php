<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('send_notification')) {
    function send_notification($sender_id, $receiver_id, $title, $message, $related_url = null) {
        $CI =& get_instance();
        $CI->load->model('m_notification');
        
        return $CI->m_notification->create_notification([
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'title' => $title,
            'message' => $message,
            'related_url' => $related_url,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}

if (!function_exists('get_evaluator_for_unit')) {
    function get_evaluator_for_unit($unit_id) {
        $CI =& get_instance();
        $CI->load->model('m_notification');
        return $CI->m_notification->get_evaluator_for_unit($unit_id);
    }
}

if (!function_exists('get_assigned_units')) {
    function get_assigned_units($evaluator_id) {
        $CI =& get_instance();
        $CI->load->model('m_notification');
        return $CI->m_notification->get_assigned_units($evaluator_id);
    }
}
