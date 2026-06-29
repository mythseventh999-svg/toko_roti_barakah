<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends MY_Model
{
    protected $table = 'categories';

    public function all()
    {
        if ($this->ready()) {
            $query = $this->db->order_by('name', 'ASC')->get($this->table);
            if ($query) {
                return $query->result_array();
            }
        }

        return $this->demo_categories();
    }

    public function find($id)
    {
        if ($this->ready()) {
            $query = $this->db->where('id', $id)->get($this->table);
            if ($query && $query->num_rows()) {
                return $query->row_array();
            }
        }

        foreach ($this->demo_categories() as $category) {
            if ((int) $category['id'] === (int) $id) {
                return $category;
            }
        }

        return NULL;
    }

    public function save($data, $id = NULL)
    {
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

        return count($this->demo_categories());
    }

    private function demo_categories()
    {
        return array(
            array('id' => 1, 'name' => 'Roti Manis', 'slug' => 'roti-manis', 'description' => 'Roti lembut dengan isian manis.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')),
            array('id' => 2, 'name' => 'Roti Tawar', 'slug' => 'roti-tawar', 'description' => 'Roti tawar premium untuk sarapan.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')),
            array('id' => 3, 'name' => 'Donat', 'slug' => 'donat', 'description' => 'Donat empuk dengan topping klasik.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')),
            array('id' => 4, 'name' => 'Pastry', 'slug' => 'pastry', 'description' => 'Pastry butter dengan layer renyah.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')),
            array('id' => 5, 'name' => 'Paket Hemat', 'slug' => 'paket-hemat', 'description' => 'Paket roti pilihan untuk keluarga.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'))
        );
    }
}
