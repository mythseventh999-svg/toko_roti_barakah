<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Order_model');
    }

    public function index()
    {
        require_role(array('pelanggan'));
        $this->render_front('orders/index', array(
            'title' => 'Riwayat Pesanan',
            'orders' => $this->Order_model->for_user(current_user('id'))
        ));
    }

    public function detail($invoice)
    {
        require_role(array('pelanggan'));
        $order = $this->Order_model->find_by_invoice($invoice);
        if (!$order || (int) $order['user_id'] !== (int) current_user('id')) {
            show_error('Pesanan tidak ditemukan.', 404, 'Tidak ditemukan');
        }

        $this->render_front('orders/detail', array(
            'title' => 'Detail Pesanan',
            'order' => $order,
            'items' => $this->Order_model->items($order['id']),
            'histories' => $this->Order_model->histories($order['id'])
        ));
    }
}
