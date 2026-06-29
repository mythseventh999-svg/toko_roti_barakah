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
        $filters = array(
            'status' => $this->input->get('status', TRUE),
            'date' => $this->input->get('tanggal', TRUE),
            'search' => $this->input->get('q', TRUE)
        );
        $this->render_admin('admin/orders/index', array(
            'title' => 'Manajemen Pesanan',
            'orders' => $this->Order_model->all($filters),
            'filters' => $filters,
            'statuses' => order_statuses()
        ));
    }

    public function detail($id)
    {
        $order = $this->Order_model->find($id);
        if (!$order) {
            show_404();
        }

        $this->render_admin('admin/orders/detail', array(
            'title' => 'Detail Pesanan',
            'order' => $order,
            'items' => $this->Order_model->items($id),
            'histories' => $this->Order_model->histories($id),
            'statuses' => order_next_statuses($order['status'], FALSE),
            'update_url' => site_url('admin/pesanan/update-status/'.$id)
        ));
    }

    public function update_status($id)
    {
        require_role(array('admin'));

        $status = $this->input->post('status', TRUE);
        if (!in_array($status, order_statuses(), TRUE)) {
            show_error('Status tidak valid.', 422);
        }

        if ($this->Order_model->update_status($id, $status, $this->input->post('note', TRUE), current_user('id'))) {
            $this->session->set_flashdata('success', 'Status pesanan diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Status pesanan gagal diperbarui. Pastikan alur status masih valid.');
        }

        redirect('admin/pesanan/'.$id);
    }
}
