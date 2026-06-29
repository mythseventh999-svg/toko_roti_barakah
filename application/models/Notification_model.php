<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_model extends MY_Model
{
    protected $table = 'notifications';

    public function for_user($user_id)
    {
        if ($this->ready()) {
            $query = $this->db->select('notifications.*, orders.invoice_number')
                ->from($this->table)
                ->join('orders', 'orders.id = notifications.order_id', 'left')
                ->where('notifications.user_id', $user_id)
                ->order_by('notifications.created_at', 'DESC')
                ->get();
            if ($query) {
                return $query->result_array();
            }
        }

        return $this->session_notifications($user_id);
    }

    public function create($user_id, $order_id, $title, $message)
    {
        $data = array(
            'user_id' => $user_id,
            'order_id' => $order_id,
            'title' => $title,
            'message' => $message,
            'is_read' => 0,
            'created_at' => $this->now()
        );

        if ($this->ready()) {
            return $this->db->insert($this->table, $data);
        }

        $items = $this->session_notifications($user_id);
        $data['id'] = count($items) + 1;
        $data['invoice_number'] = 'INV-DEMO';
        array_unshift($items, $data);
        $this->session->set_userdata('barakah_notifications_'.$user_id, $items);

        return TRUE;
    }

    public function mark_read($id, $user_id)
    {
        if ($this->ready()) {
            return $this->db->where('id', $id)->where('user_id', $user_id)->update($this->table, array('is_read' => 1));
        }

        $items = $this->session_notifications($user_id);
        foreach ($items as &$item) {
            if ((int) $item['id'] === (int) $id) {
                $item['is_read'] = 1;
            }
        }
        $this->session->set_userdata('barakah_notifications_'.$user_id, $items);

        return TRUE;
    }

    public function count_unread($user_id)
    {
        if ($this->ready()) {
            return (int) $this->db->where('user_id', $user_id)->where('is_read', 0)->count_all_results($this->table);
        }

        return count(array_filter($this->session_notifications($user_id), function ($item) {
            return (int) $item['is_read'] === 0;
        }));
    }

    private function session_notifications($user_id)
    {
        $items = $this->session->userdata('barakah_notifications_'.$user_id);
        return is_array($items) ? $items : array();
    }
}
