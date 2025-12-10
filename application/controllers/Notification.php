<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('m_notification');
        if (!$this->session->userdata('logged_in')) {
            $this->output->set_status_header(401);
            exit('Unauthorized');
        }
    }
    
    public function get_notifications() {
        $user_id = $this->session->userdata('id_user');
        $notifications = $this->m_notification->get_notifications($user_id);
        
        // Format time
        foreach ($notifications as &$notif) {
            $notif['time_ago'] = timespan(strtotime($notif['created_at']), time()) . ' yang lalu';
            $notif['icon'] = get_notification_icon($notif['type'] ?? 'info');
            $notif['class'] = get_notification_class($notif['type'] ?? 'info');
        }
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($notifications));
    }

    public function mark_as_read($notification_id) {
        $user_id = $this->session->userdata('id_user');
        $success = $this->m_notification->mark_as_read($notification_id, $user_id);
        echo json_encode(['success' => $success]);
    }

    public function get_unread_count() {
        $user_id = $this->session->userdata('id_user');
        $count = $this->m_notification->get_unread_count($user_id);
        echo json_encode(['count' => $count]);
    }
}
