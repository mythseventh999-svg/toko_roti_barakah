<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification extends MY_Controller
{
    public function index()
    {
        require_role(array('pelanggan'));
        $this->render_front('notifications/index', array(
            'title' => 'Notifikasi',
            'notifications' => $this->Notification_model->for_user(current_user('id'))
        ));
    }

    public function read($id)
    {
        require_role(array('pelanggan'));
        $this->Notification_model->mark_read($id, current_user('id'));
        redirect('notifikasi');
    }
}
