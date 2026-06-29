<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Order_model');
    }

    public function index()
    {
        $this->render_kasir('kasir/transactions/index', array(
            'title' => 'Transaksi',
            'orders' => $this->Order_model->all(array('status' => $this->input->get('status', TRUE)))
        ));
    }

    public function invoice($id)
    {
        $order = $this->Order_model->find($id);
        if (!$order) {
            show_404();
        }

        $this->render_kasir('orders/detail', array(
            'title' => 'Invoice',
            'order' => $order,
            'items' => $this->Order_model->items($id),
            'histories' => $this->Order_model->histories($id)
        ));
    }
}
