<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends MY_Model
{
    public function summary($date_from = NULL, $date_to = NULL)
    {
        if ($this->ready()) {
            $this->apply_date_filter($date_from, $date_to);
            $orders = $this->db->where('status !=', 'Dibatalkan')->get('orders');
            $total_transactions = $orders ? $orders->num_rows() : 0;

            $this->apply_date_filter($date_from, $date_to);
            $revenue_query = $this->db->select_sum('total_amount')->where('status !=', 'Dibatalkan')->get('orders');
            $revenue = $revenue_query && $revenue_query->row('total_amount') ? (float) $revenue_query->row('total_amount') : 0;

            return array('total_transactions' => $total_transactions, 'revenue' => $revenue);
        }

        return array('total_transactions' => 18, 'revenue' => 1864000);
    }

    public function transactions($date_from = NULL, $date_to = NULL)
    {
        if ($this->ready()) {
            $this->apply_date_filter($date_from, $date_to);
            $query = $this->db->order_by('created_at', 'DESC')->get('orders');
            if ($query) {
                return $query->result_array();
            }
        }

        return array(
            array('invoice_number' => 'INV-BRK-DEMO01', 'customer_name' => 'Pelanggan Demo', 'total_amount' => 43500, 'payment_method' => 'COD', 'status' => 'Diproses', 'created_at' => date('Y-m-d H:i:s')),
            array('invoice_number' => 'INV-BRK-DEMO02', 'customer_name' => 'Siti Rahma', 'total_amount' => 104000, 'payment_method' => 'QRIS', 'status' => 'Selesai', 'created_at' => date('Y-m-d H:i:s'))
        );
    }

    public function daily_revenue($days = 7)
    {
        if ($this->ready()) {
            $query = $this->db->select('DATE(created_at) AS date, SUM(total_amount) AS total')
                ->from('orders')
                ->where('status !=', 'Dibatalkan')
                ->where('created_at >=', date('Y-m-d 00:00:00', strtotime('-'.($days - 1).' days')))
                ->group_by('DATE(created_at)')
                ->order_by('date', 'ASC')
                ->get();
            if ($query) {
                return $query->result_array();
            }
        }

        $data = array();
        for ($i = $days - 1; $i >= 0; $i--) {
            $data[] = array('date' => date('Y-m-d', strtotime('-'.$i.' days')), 'total' => rand(90000, 320000));
        }
        return $data;
    }

    private function apply_date_filter($date_from, $date_to)
    {
        if ($date_from) {
            $this->db->where('DATE(created_at) >=', $date_from);
        }

        if ($date_to) {
            $this->db->where('DATE(created_at) <=', $date_to);
        }
    }
}
