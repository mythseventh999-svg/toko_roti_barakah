<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart_model extends MY_Model
{
    protected $table = 'carts';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Product_model');
    }

    public function get_items($user_id)
    {
        if ($this->ready()) {
            $query = $this->db->select('carts.*, products.name, products.slug, products.price, products.stock, products.image, categories.name AS category_name')
                ->from($this->table)
                ->join('products', 'products.id = carts.product_id')
                ->join('categories', 'categories.id = products.category_id', 'left')
                ->where('carts.user_id', $user_id)
                ->where('products.status', 'active')
                ->order_by('carts.created_at', 'DESC')
                ->get();
            if ($query) {
                $items = $query->result_array();
                foreach ($items as &$item) {
                    $item['subtotal'] = (float) $item['price'] * (int) $item['quantity'];
                }
                return $items;
            }
        }

        $items = array();
        foreach ($this->session_cart($user_id) as $product_id => $quantity) {
            $product = $this->Product_model->find($product_id);
            if (!$product || $product['status'] !== 'active') {
                continue;
            }

            $items[] = array_merge($product, array(
                'product_id' => $product['id'],
                'quantity' => $quantity,
                'subtotal' => (float) $product['price'] * (int) $quantity
            ));
        }

        return $items;
    }

    public function add($user_id, $product_id, $quantity = 1)
    {
        $product = $this->Product_model->find($product_id);
        if (!$product || $product['status'] !== 'active' || $product['stock'] <= 0) {
            return FALSE;
        }

        $quantity = max(1, min((int) $quantity, (int) $product['stock']));

        if ($this->ready()) {
            $existing = $this->db->where('user_id', $user_id)->where('product_id', $product_id)->get($this->table);
            if ($existing && $existing->num_rows()) {
                $row = $existing->row_array();
                $new_quantity = min((int) $row['quantity'] + $quantity, (int) $product['stock']);
                return $this->db->where('id', $row['id'])->update($this->table, array(
                    'quantity' => $new_quantity,
                    'updated_at' => $this->now()
                ));
            }

            return $this->db->insert($this->table, array(
                'user_id' => $user_id,
                'product_id' => $product_id,
                'quantity' => $quantity,
                'created_at' => $this->now(),
                'updated_at' => $this->now()
            ));
        }

        $cart = $this->session_cart($user_id);
        $cart[$product_id] = isset($cart[$product_id])
            ? min($cart[$product_id] + $quantity, (int) $product['stock'])
            : $quantity;
        $this->save_session_cart($user_id, $cart);

        return TRUE;
    }

    public function update_quantity($user_id, $product_id, $quantity)
    {
        $product = $this->Product_model->find($product_id);
        if (!$product || $product['status'] !== 'active' || $product['stock'] <= 0) {
            $this->remove($user_id, $product_id);
            return FALSE;
        }

        $quantity = max(1, min((int) $quantity, (int) $product['stock']));

        if ($this->ready()) {
            return $this->db->where('user_id', $user_id)
                ->where('product_id', $product_id)
                ->update($this->table, array('quantity' => $quantity, 'updated_at' => $this->now()));
        }

        $cart = $this->session_cart($user_id);
        if (isset($cart[$product_id])) {
            $cart[$product_id] = $quantity;
            $this->save_session_cart($user_id, $cart);
        }

        return TRUE;
    }

    public function remove($user_id, $product_id)
    {
        if ($this->ready()) {
            return $this->db->where('user_id', $user_id)->where('product_id', $product_id)->delete($this->table);
        }

        $cart = $this->session_cart($user_id);
        unset($cart[$product_id]);
        $this->save_session_cart($user_id, $cart);

        return TRUE;
    }

    public function clear($user_id)
    {
        if ($this->ready()) {
            return $this->db->where('user_id', $user_id)->delete($this->table);
        }

        $this->save_session_cart($user_id, array());
        return TRUE;
    }

    public function count_items($user_id)
    {
        $items = $this->get_items($user_id);
        return array_sum(array_map(function ($item) {
            return (int) $item['quantity'];
        }, $items));
    }

    public function total($user_id)
    {
        $items = $this->get_items($user_id);
        return array_sum(array_map(function ($item) {
            return (float) $item['subtotal'];
        }, $items));
    }

    private function session_cart($user_id)
    {
        $cart = $this->session->userdata($this->session_key($user_id));
        return is_array($cart) ? $cart : array();
    }

    private function save_session_cart($user_id, $cart)
    {
        $this->session->set_userdata($this->session_key($user_id), $cart);
    }

    private function session_key($user_id)
    {
        return 'barakah_cart_'.$user_id;
    }
}
