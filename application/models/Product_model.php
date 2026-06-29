<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends MY_Model
{
    protected $table = 'products';

    public function all($filters = array())
    {
        if ($this->ready()) {
            $this->db->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
                ->from($this->table)
                ->join('categories', 'categories.id = products.category_id', 'left');

            if (!empty($filters['frontend'])) {
                $this->db->where('products.status', 'active');
            }

            if (!empty($filters['search'])) {
                $this->db->group_start()
                    ->like('products.name', $filters['search'])
                    ->or_like('products.description', $filters['search'])
                    ->group_end();
            }

            if (!empty($filters['category'])) {
                $this->db->where('categories.slug', $filters['category']);
            }

            $sort = isset($filters['sort']) ? $filters['sort'] : 'latest';
            if ($sort === 'price_asc') {
                $this->db->order_by('products.price', 'ASC');
            } elseif ($sort === 'price_desc') {
                $this->db->order_by('products.price', 'DESC');
            } else {
                $this->db->order_by('products.created_at', 'DESC');
            }

            $query = $this->db->get();
            if ($query) {
                return $query->result_array();
            }
        }

        return $this->filter_demo($filters);
    }

    public function best_sellers($limit = 4)
    {
        if ($this->ready()) {
            $query = $this->db->select('products.*, categories.name AS category_name')
                ->from($this->table)
                ->join('categories', 'categories.id = products.category_id', 'left')
                ->where('products.status', 'active')
                ->where('products.is_best_seller', 1)
                ->limit($limit)
                ->get();
            if ($query) {
                return $query->result_array();
            }
        }

        return array_slice(array_values(array_filter($this->demo_products(), function ($product) {
            return (int) $product['is_best_seller'] === 1;
        })), 0, $limit);
    }

    public function find($id)
    {
        if ($this->ready()) {
            $query = $this->db->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
                ->from($this->table)
                ->join('categories', 'categories.id = products.category_id', 'left')
                ->where('products.id', $id)
                ->get();
            if ($query && $query->num_rows()) {
                return $query->row_array();
            }
        }

        foreach ($this->demo_products() as $product) {
            if ((int) $product['id'] === (int) $id) {
                return $product;
            }
        }

        return NULL;
    }

    public function find_by_slug($slug)
    {
        if ($this->ready()) {
            $query = $this->db->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
                ->from($this->table)
                ->join('categories', 'categories.id = products.category_id', 'left')
                ->where('products.slug', $slug)
                ->where('products.status', 'active')
                ->get();
            if ($query && $query->num_rows()) {
                return $query->row_array();
            }
        }

        foreach ($this->demo_products() as $product) {
            if ($product['slug'] === $slug && $product['status'] === 'active') {
                return $product;
            }
        }

        return NULL;
    }

    public function related($product, $limit = 4)
    {
        $products = array_filter($this->all(array('frontend' => TRUE)), function ($item) use ($product) {
            return (int) $item['category_id'] === (int) $product['category_id']
                && (int) $item['id'] !== (int) $product['id'];
        });

        return array_slice(array_values($products), 0, $limit);
    }

    public function save($data, $id = NULL)
    {
        $data['is_best_seller'] = !empty($data['is_best_seller']) ? 1 : 0;
        $data['updated_at'] = $this->now();

        if (!$this->ready()) {
            return TRUE;
        }

        if ($id) {
            return $this->db->where('id', $id)->update($this->table, $data);
        }

        $data['created_at'] = $this->now();
        return $this->db->insert($this->table, $data);
    }

    public function delete($id)
    {
        return $this->ready() ? $this->db->where('id', $id)->delete($this->table) : TRUE;
    }

    public function count_all()
    {
        if ($this->ready()) {
            return (int) $this->db->count_all($this->table);
        }

        return count($this->demo_products());
    }

    public function low_stock($limit = 5)
    {
        if ($this->ready()) {
            $query = $this->db->where('stock <=', 8)
                ->order_by('stock', 'ASC')
                ->limit($limit)
                ->get($this->table);
            if ($query) {
                return $query->result_array();
            }
        }

        $items = $this->demo_products();
        usort($items, function ($a, $b) {
            return $a['stock'] - $b['stock'];
        });

        return array_slice($items, 0, $limit);
    }

    public function top_sellers($limit = 5)
    {
        if ($this->ready()) {
            $query = $this->db->select('order_items.product_name AS name, SUM(order_items.quantity) AS sold')
                ->from('order_items')
                ->join('orders', 'orders.id = order_items.order_id')
                ->where('orders.status !=', 'Dibatalkan')
                ->group_by('order_items.product_id')
                ->order_by('sold', 'DESC')
                ->limit($limit)
                ->get();
            if ($query) {
                return $query->result_array();
            }
        }

        return array(
            array('name' => 'Roti Coklat', 'sold' => 42),
            array('name' => 'Croissant Butter', 'sold' => 31),
            array('name' => 'Paket Sarapan Barakah', 'sold' => 27)
        );
    }

    private function filter_demo($filters)
    {
        $products = $this->demo_products();

        if (!empty($filters['frontend'])) {
            $products = array_filter($products, function ($product) {
                return $product['status'] === 'active';
            });
        }

        if (!empty($filters['search'])) {
            $needle = strtolower($filters['search']);
            $products = array_filter($products, function ($product) use ($needle) {
                return strpos(strtolower($product['name'].' '.$product['description']), $needle) !== FALSE;
            });
        }

        if (!empty($filters['category'])) {
            $products = array_filter($products, function ($product) use ($filters) {
                return $product['category_slug'] === $filters['category'];
            });
        }

        $sort = isset($filters['sort']) ? $filters['sort'] : 'latest';
        usort($products, function ($a, $b) use ($sort) {
            if ($sort === 'price_asc') {
                return $a['price'] - $b['price'];
            }
            if ($sort === 'price_desc') {
                return $b['price'] - $a['price'];
            }
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        return array_values($products);
    }

    private function demo_products()
    {
        $now = date('Y-m-d H:i:s');
        return array(
            array('id' => 1, 'category_id' => 1, 'category_name' => 'Roti Manis', 'category_slug' => 'roti-manis', 'name' => 'Roti Coklat', 'slug' => 'roti-coklat', 'description' => 'Roti lembut dengan isian coklat lumer dan aroma butter.', 'price' => 8500, 'stock' => 24, 'image' => 'assets/uploads/products/roti-coklat.svg', 'is_best_seller' => 1, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now),
            array('id' => 2, 'category_id' => 1, 'category_name' => 'Roti Manis', 'category_slug' => 'roti-manis', 'name' => 'Roti Keju', 'slug' => 'roti-keju', 'description' => 'Roti manis isi keju gurih dengan taburan susu.', 'price' => 9000, 'stock' => 18, 'image' => 'assets/uploads/products/roti-keju.svg', 'is_best_seller' => 1, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now),
            array('id' => 3, 'category_id' => 1, 'category_name' => 'Roti Manis', 'category_slug' => 'roti-manis', 'name' => 'Roti Sobek', 'slug' => 'roti-sobek', 'description' => 'Roti sobek keluarga dengan tekstur empuk dan ringan.', 'price' => 22000, 'stock' => 12, 'image' => 'assets/uploads/products/roti-sobek.svg', 'is_best_seller' => 1, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now),
            array('id' => 4, 'category_id' => 3, 'category_name' => 'Donat', 'category_slug' => 'donat', 'name' => 'Donat Gula', 'slug' => 'donat-gula', 'description' => 'Donat klasik empuk dengan balutan gula halus.', 'price' => 7000, 'stock' => 30, 'image' => 'assets/uploads/products/donat-gula.svg', 'is_best_seller' => 0, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now),
            array('id' => 5, 'category_id' => 4, 'category_name' => 'Pastry', 'category_slug' => 'pastry', 'name' => 'Croissant Butter', 'slug' => 'croissant-butter', 'description' => 'Croissant flaky dengan butter premium dan lapisan renyah.', 'price' => 18000, 'stock' => 9, 'image' => 'assets/uploads/products/croissant-butter.svg', 'is_best_seller' => 1, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now),
            array('id' => 6, 'category_id' => 2, 'category_name' => 'Roti Tawar', 'category_slug' => 'roti-tawar', 'name' => 'Roti Tawar Premium', 'slug' => 'roti-tawar-premium', 'description' => 'Roti tawar lembut untuk toast, sandwich, dan sarapan.', 'price' => 24000, 'stock' => 16, 'image' => 'assets/uploads/products/roti-tawar-premium.svg', 'is_best_seller' => 0, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now),
            array('id' => 7, 'category_id' => 5, 'category_name' => 'Paket Hemat', 'category_slug' => 'paket-hemat', 'name' => 'Paket Sarapan Barakah', 'slug' => 'paket-sarapan-barakah', 'description' => 'Paket roti tawar, croissant, dan roti manis untuk keluarga.', 'price' => 52000, 'stock' => 7, 'image' => 'assets/uploads/products/paket-sarapan-barakah.svg', 'is_best_seller' => 1, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now),
            array('id' => 8, 'category_id' => 4, 'category_name' => 'Pastry', 'category_slug' => 'pastry', 'name' => 'Banana Bread', 'slug' => 'banana-bread', 'description' => 'Banana bread moist dengan pisang matang dan kacang panggang.', 'price' => 28000, 'stock' => 11, 'image' => 'assets/uploads/products/banana-bread.svg', 'is_best_seller' => 0, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now)
        );
    }
}
