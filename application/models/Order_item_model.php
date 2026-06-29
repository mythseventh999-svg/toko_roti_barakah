<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_item_model extends MY_Model
{
    protected $table = 'order_items';

    public function by_order($order_id)
    {
        if ($this->ready()) {
            $query = $this->db->where('order_id', $order_id)->get($this->table);
            if ($query) {
                return $query->result_array();
            }
        }

        return array();
    }

    public function create_batch($items)
    {
        if (!$this->ready()) {
            return TRUE;
        }

        return $this->db->insert_batch($this->table, $items);
    }
}
