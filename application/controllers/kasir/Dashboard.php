<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Order_model');
    }

    public function index()
    {
        $this->render_kasir('kasir/dashboard', array(
            'title' => 'Dashboard Kasir',
            'incoming_orders' => $this->Order_model->count_by_status('Menunggu Konfirmasi'),
            'processed_orders' => $this->Order_model->count_by_status('Diproses'),
            'completed_today' => $this->Order_model->completed_today(),
            'transactions_today' => $this->Order_model->count_today(),
            'orders' => $this->Order_model->latest(8)
        ));
    }
}
