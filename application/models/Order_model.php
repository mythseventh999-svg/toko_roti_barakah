<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends MY_Model
{
    protected $table = 'orders';

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Order_item_model', 'Notification_model'));
    }

    public function create_from_cart($user_id, $checkout, $items)
    {
        if (empty($items)) {
            return FALSE;
        }

        $invoice = generate_invoice_number();

        if ($this->ready()) {
            $this->db->trans_begin();

            $total = 0;
            $prepared_items = array();

            foreach ($items as $item) {
                $product_id = (int) (isset($item['product_id']) ? $item['product_id'] : $item['id']);
                $quantity = (int) $item['quantity'];

                if ($product_id <= 0 || $quantity <= 0) {
                    $this->db->trans_rollback();
                    return FALSE;
                }

                $product_query = $this->db->select('id, name, price, stock')
                    ->where('id', $product_id)
                    ->where('status', 'active')
                    ->get('products');
                $product = ($product_query && $product_query->num_rows()) ? $product_query->row_array() : NULL;

                if (!$product) {
                    $this->db->trans_rollback();
                    return FALSE;
                }

                $this->db->set('stock', 'stock - '.$quantity, FALSE)
                    ->where('id', $product_id)
                    ->where('status', 'active')
                    ->where('stock >=', $quantity)
                    ->update('products');

                if ($this->db->affected_rows() !== 1) {
                    $this->db->trans_rollback();
                    return FALSE;
                }

                $subtotal = (float) $product['price'] * $quantity;
                $total += $subtotal;
                $prepared_items[] = array(
                    'product_id' => $product_id,
                    'product_name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                );
            }

            if (empty($prepared_items)) {
                $this->db->trans_rollback();
                return FALSE;
            }

            $order = array(
                'user_id' => $user_id,
                'invoice_number' => $invoice,
                'customer_name' => $checkout['customer_name'],
                'customer_phone' => $checkout['customer_phone'],
                'customer_address' => $checkout['customer_address'],
                'payment_method' => $checkout['payment_method'],
                'notes' => isset($checkout['notes']) ? $checkout['notes'] : '',
                'total_amount' => $total,
                'status' => 'Menunggu Konfirmasi',
                'created_at' => $this->now(),
                'updated_at' => $this->now()
            );

            if (!$this->db->insert($this->table, $order)) {
                $this->db->trans_rollback();
                return FALSE;
            }

            $order_id = $this->db->insert_id();

            $order_items = array();
            foreach ($prepared_items as $item) {
                $order_items[] = array(
                    'order_id' => $order_id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                    'created_at' => $this->now(),
                    'updated_at' => $this->now()
                );
            }

            if (!$this->db->insert_batch('order_items', $order_items)) {
                $this->db->trans_rollback();
                return FALSE;
            }

            if (!$this->db->insert('order_status_histories', array(
                'order_id' => $order_id,
                'status' => 'Menunggu Konfirmasi',
                'note' => 'Pesanan dibuat oleh pelanggan.',
                'changed_by' => $user_id,
                'created_at' => $this->now()
            ))) {
                $this->db->trans_rollback();
                return FALSE;
            }

            if (!$this->insert_notification($user_id, $order_id, 'Pesanan diterima', 'Pesanan '.$invoice.' menunggu konfirmasi toko.')) {
                $this->db->trans_rollback();
                return FALSE;
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return FALSE;
            }

            $this->db->trans_commit();
            return $invoice;
        }

        $total = array_sum(array_map(function ($item) {
            return (float) $item['subtotal'];
        }, $items));
        $orders = $this->session_orders();
        $order_id = count($orders) + 1001;
        $order = array(
            'user_id' => $user_id,
            'invoice_number' => $invoice,
            'customer_name' => $checkout['customer_name'],
            'customer_phone' => $checkout['customer_phone'],
            'customer_address' => $checkout['customer_address'],
            'payment_method' => $checkout['payment_method'],
            'notes' => isset($checkout['notes']) ? $checkout['notes'] : '',
            'total_amount' => $total,
            'status' => 'Menunggu Konfirmasi',
            'created_at' => $this->now(),
            'updated_at' => $this->now()
        );
        $order['id'] = $order_id;
        $order['items'] = $items;
        $order['histories'] = array(array(
            'status' => 'Menunggu Konfirmasi',
            'note' => 'Pesanan dibuat oleh pelanggan.',
            'created_at' => $this->now(),
            'changed_by_name' => $checkout['customer_name']
        ));
        $orders[] = $order;
        $this->session->set_userdata('barakah_orders', $orders);
        $this->Notification_model->create($user_id, $order_id, 'Pesanan diterima', 'Pesanan '.$invoice.' menunggu konfirmasi toko.');

        return $invoice;
    }

    public function for_user($user_id)
    {
        if ($this->ready()) {
            $query = $this->db->where('user_id', $user_id)->order_by('created_at', 'DESC')->get($this->table);
            if ($query) {
                return $query->result_array();
            }
        }

        return array_values(array_filter($this->session_orders_with_seed(), function ($order) use ($user_id) {
            return (int) $order['user_id'] === (int) $user_id;
        }));
    }

    public function all($filters = array())
    {
        if ($this->ready()) {
            $this->db->select('orders.*, users.name AS user_name')
                ->from($this->table)
                ->join('users', 'users.id = orders.user_id', 'left');

            if (!empty($filters['status'])) {
                $this->db->where('orders.status', $filters['status']);
            }

            if (!empty($filters['date'])) {
                $this->db->where('DATE(orders.created_at)', $filters['date']);
            }

            if (!empty($filters['search'])) {
                $this->db->group_start()
                    ->like('orders.invoice_number', $filters['search'])
                    ->or_like('orders.customer_name', $filters['search'])
                    ->group_end();
            }

            $query = $this->db->order_by('orders.created_at', 'DESC')->get();
            if ($query) {
                return $query->result_array();
            }
        }

        $orders = $this->session_orders_with_seed();
        if (!empty($filters['status'])) {
            $orders = array_filter($orders, function ($order) use ($filters) {
                return $order['status'] === $filters['status'];
            });
        }
        if (!empty($filters['search'])) {
            $needle = strtolower($filters['search']);
            $orders = array_filter($orders, function ($order) use ($needle) {
                return strpos(strtolower($order['invoice_number'].' '.$order['customer_name']), $needle) !== FALSE;
            });
        }

        return array_values($orders);
    }

    public function latest($limit = 5)
    {
        return array_slice($this->all(), 0, $limit);
    }

    public function find($id)
    {
        if ($this->ready()) {
            $query = $this->db->where('id', $id)->get($this->table);
            if ($query && $query->num_rows()) {
                return $query->row_array();
            }
        }

        foreach ($this->session_orders_with_seed() as $order) {
            if ((int) $order['id'] === (int) $id) {
                return $order;
            }
        }

        return NULL;
    }

    public function find_by_invoice($invoice)
    {
        if ($this->ready()) {
            $query = $this->db->where('invoice_number', $invoice)->get($this->table);
            if ($query && $query->num_rows()) {
                return $query->row_array();
            }
        }

        foreach ($this->session_orders_with_seed() as $order) {
            if ($order['invoice_number'] === $invoice) {
                return $order;
            }
        }

        return NULL;
    }

    public function items($order_id)
    {
        if ($this->ready()) {
            return $this->Order_item_model->by_order($order_id);
        }

        $order = $this->find($order_id);
        return $order && isset($order['items']) ? $order['items'] : array();
    }

    public function histories($order_id)
    {
        if ($this->ready()) {
            $query = $this->db->select('order_status_histories.*, users.name AS changed_by_name')
                ->from('order_status_histories')
                ->join('users', 'users.id = order_status_histories.changed_by', 'left')
                ->where('order_status_histories.order_id', $order_id)
                ->order_by('order_status_histories.created_at', 'ASC')
                ->get();
            if ($query) {
                return $query->result_array();
            }
        }

        $order = $this->find($order_id);
        return $order && isset($order['histories']) ? $order['histories'] : array();
    }

    public function update_status($order_id, $status, $note, $changed_by)
    {
        $order = $this->find($order_id);
        if (!$order) {
            return FALSE;
        }

        if (!can_transition_order_status($order['status'], $status)) {
            return FALSE;
        }

        if ($this->ready()) {
            $this->db->trans_begin();

            $this->db->where('id', $order_id)
                ->where('status', $order['status'])
                ->update($this->table, array(
                    'status' => $status,
                    'updated_at' => $this->now()
                ));

            if ($this->db->affected_rows() !== 1) {
                $this->db->trans_rollback();
                return FALSE;
            }

            if ($status === 'Dibatalkan') {
                $items_query = $this->db->select('product_id, quantity')
                    ->where('order_id', $order_id)
                    ->get('order_items');
                $items = $items_query ? $items_query->result_array() : array();

                foreach ($items as $item) {
                    if (!empty($item['product_id'])) {
                        $this->db->set('stock', 'stock + '.(int) $item['quantity'], FALSE)
                            ->where('id', (int) $item['product_id'])
                            ->update('products');

                        if ($this->db->trans_status() === FALSE) {
                            $this->db->trans_rollback();
                            return FALSE;
                        }
                    }
                }
            }

            if (!$this->db->insert('order_status_histories', array(
                'order_id' => $order_id,
                'status' => $status,
                'note' => $note,
                'changed_by' => $changed_by,
                'created_at' => $this->now()
            ))) {
                $this->db->trans_rollback();
                return FALSE;
            }

            if (!$this->insert_notification($order['user_id'], $order_id, 'Status pesanan diperbarui', 'Pesanan '.$order['invoice_number'].' sekarang: '.$status.'.')) {
                $this->db->trans_rollback();
                return FALSE;
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return FALSE;
            }

            $this->db->trans_commit();
            return TRUE;
        }

        $orders = $this->session_orders_with_seed();
        $updated = FALSE;
        foreach ($orders as &$item) {
            if ((int) $item['id'] === (int) $order_id) {
                $item['status'] = $status;
                $item['updated_at'] = $this->now();
                $item['histories'][] = array('status' => $status, 'note' => $note, 'changed_by_name' => current_user('name'), 'created_at' => $this->now());
                $updated = TRUE;
                break;
            }
        }

        if (!$updated) {
            return FALSE;
        }

        $this->session->set_userdata('barakah_orders', $orders);
        $this->Notification_model->create($order['user_id'], $order_id, 'Status pesanan diperbarui', 'Pesanan '.$order['invoice_number'].' sekarang: '.$status.'.');

        return TRUE;
    }

    public function count_today()
    {
        if ($this->ready()) {
            return (int) $this->db->where('DATE(created_at)', date('Y-m-d'))->count_all_results($this->table);
        }

        return 3;
    }

    public function revenue_today()
    {
        if ($this->ready()) {
            $query = $this->db->select_sum('total_amount')->where('DATE(created_at)', date('Y-m-d'))->where('status !=', 'Dibatalkan')->get($this->table);
            return $query && $query->row('total_amount') ? (float) $query->row('total_amount') : 0;
        }

        return 286000;
    }

    public function count_by_status($status)
    {
        if ($this->ready()) {
            return (int) $this->db->where('status', $status)->count_all_results($this->table);
        }

        return $status === 'Menunggu Konfirmasi' ? 2 : 1;
    }

    public function completed_today()
    {
        if ($this->ready()) {
            return (int) $this->db->where('status', 'Selesai')->where('DATE(updated_at)', date('Y-m-d'))->count_all_results($this->table);
        }

        return 4;
    }

    private function session_orders()
    {
        $orders = $this->session->userdata('barakah_orders');
        return is_array($orders) ? $orders : array();
    }

    private function session_orders_with_seed()
    {
        $orders = $this->session_orders();
        return empty($orders) ? $this->seed_orders() : $orders;
    }

    private function insert_notification($user_id, $order_id, $title, $message)
    {
        return $this->db->insert('notifications', array(
            'user_id' => $user_id,
            'order_id' => $order_id,
            'title' => $title,
            'message' => $message,
            'is_read' => 0,
            'created_at' => $this->now()
        ));
    }

    private function seed_orders()
    {
        $now = date('Y-m-d H:i:s');
        return array(
            array(
                'id' => 1001,
                'user_id' => 3,
                'invoice_number' => 'INV-BRK-DEMO01',
                'customer_name' => 'Pelanggan Demo',
                'customer_phone' => '081234560003',
                'customer_address' => 'Jl. Mawar No. 21, Bandung',
                'payment_method' => 'COD',
                'notes' => 'Ambil sore.',
                'total_amount' => 43500,
                'status' => 'Diproses',
                'created_at' => $now,
                'updated_at' => $now,
                'items' => array(
                    array('product_name' => 'Roti Coklat', 'name' => 'Roti Coklat', 'price' => 8500, 'quantity' => 3, 'subtotal' => 25500),
                    array('product_name' => 'Croissant Butter', 'name' => 'Croissant Butter', 'price' => 18000, 'quantity' => 1, 'subtotal' => 18000)
                ),
                'histories' => array(
                    array('status' => 'Menunggu Konfirmasi', 'note' => 'Pesanan dibuat oleh pelanggan.', 'changed_by_name' => 'Pelanggan Demo', 'created_at' => $now),
                    array('status' => 'Diproses', 'note' => 'Pesanan sedang diproses kasir.', 'changed_by_name' => 'Kasir Barakah', 'created_at' => $now)
                )
            )
        );
    }
}
