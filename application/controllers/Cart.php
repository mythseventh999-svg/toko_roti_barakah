<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends MY_Controller
{
    public function index()
    {
        require_role(array('pelanggan'));
        $this->render_front('cart/index', array(
            'title' => 'Keranjang',
            'items' => $this->Cart_model->get_items(current_user('id')),
            'total' => $this->Cart_model->total(current_user('id'))
        ));
    }

    public function add()
    {
        require_role(array('pelanggan'));
        $product_id = (int) $this->input->post('product_id', TRUE);
        $quantity = (int) $this->input->post('quantity', TRUE);

        if ($this->Cart_model->add(current_user('id'), $product_id, $quantity ?: 1)) {
            $this->session->set_flashdata('success', 'Produk ditambahkan ke keranjang.');
        } else {
            $this->session->set_flashdata('error', 'Produk tidak tersedia.');
        }

        redirect($this->agent_referrer('produk'));
    }

    public function update()
    {
        require_role(array('pelanggan'));
        $updated = $this->Cart_model->update_quantity(
            current_user('id'),
            (int) $this->input->post('product_id', TRUE),
            (int) $this->input->post('quantity', TRUE)
        );
        if ($updated) {
            $this->session->set_flashdata('success', 'Keranjang diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Produk sudah tidak tersedia atau stok habis.');
        }

        redirect('keranjang');
    }

    public function delete()
    {
        require_role(array('pelanggan'));
        $this->Cart_model->remove(current_user('id'), (int) $this->input->post('product_id', TRUE));
        $this->session->set_flashdata('success', 'Item dihapus dari keranjang.');
        redirect('keranjang');
    }

    private function agent_referrer($fallback)
    {
        $referrer = $this->input->server('HTTP_REFERER', TRUE);
        return $referrer ? $referrer : site_url($fallback);
    }
}
