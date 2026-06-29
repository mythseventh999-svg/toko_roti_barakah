<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Order_model');
    }

    public function index()
    {
        require_role(array('pelanggan'));
        $items = $this->Cart_model->get_items(current_user('id'));

        if (empty($items)) {
            $this->session->set_flashdata('error', 'Keranjang masih kosong.');
            redirect('keranjang');
        }

        if ($this->input->method() === 'post') {
            $this->validation_rules(array(
                array('field' => 'customer_name', 'label' => 'Nama', 'rules' => 'required'),
                array('field' => 'customer_phone', 'label' => 'Nomor HP', 'rules' => 'required'),
                array('field' => 'customer_address', 'label' => 'Alamat', 'rules' => 'required'),
                array('field' => 'payment_method', 'label' => 'Metode Pembayaran', 'rules' => 'required|in_list[COD,Transfer Bank,QRIS]')
            ));

            if ($this->form_validation->run()) {
                foreach ($items as $item) {
                    if ((int) $item['quantity'] > (int) $item['stock']) {
                        $this->session->set_flashdata('error', 'Stok '.$item['name'].' tidak mencukupi.');
                        redirect('keranjang');
                    }
                }

                $invoice = $this->Order_model->create_from_cart(current_user('id'), array(
                    'customer_name' => $this->input->post('customer_name', TRUE),
                    'customer_phone' => $this->input->post('customer_phone', TRUE),
                    'customer_address' => $this->input->post('customer_address', TRUE),
                    'payment_method' => $this->input->post('payment_method', TRUE),
                    'notes' => $this->input->post('notes', TRUE)
                ), $items);

                if ($invoice) {
                    $this->Cart_model->clear(current_user('id'));
                    $this->session->set_flashdata('success', 'Pesanan berhasil dibuat.');
                    redirect('pesanan/'.$invoice);
                }

                $this->session->set_flashdata('error', 'Checkout gagal diproses. Stok atau ketersediaan produk berubah, silakan cek keranjang kembali.');
                redirect('keranjang');
            }
        }

        $this->render_front('checkout/index', array(
            'title' => 'Checkout',
            'items' => $items,
            'total' => $this->Cart_model->total(current_user('id'))
        ));
    }
}
