<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product extends MY_Controller
{
    public function index()
    {
        $this->render_admin('admin/products/index', array(
            'title' => 'Manajemen Produk',
            'products' => $this->Product_model->all()
        ));
    }

    public function create()
    {
        $this->render_admin('admin/products/form', array(
            'title' => 'Tambah Produk',
            'product' => NULL,
            'categories' => $this->Category_model->all(),
            'action' => site_url('admin/produk/store')
        ));
    }

    public function store()
    {
        if ($this->validate_product()) {
            $data = $this->product_payload();
            $data['image'] = $this->upload_image();
            $this->Product_model->save($data);
            $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
            redirect('admin/produk');
        }

        $this->create();
    }

    public function edit($id)
    {
        $product = $this->Product_model->find($id);
        if (!$product) {
            show_404();
        }

        $this->render_admin('admin/products/form', array(
            'title' => 'Edit Produk',
            'product' => $product,
            'categories' => $this->Category_model->all(),
            'action' => site_url('admin/produk/update/'.$id)
        ));
    }

    public function update($id)
    {
        $product = $this->Product_model->find($id);
        if (!$product) {
            show_404();
        }

        if ($this->validate_product()) {
            $data = $this->product_payload();
            $data['image'] = $this->upload_image($product['image']);
            $this->Product_model->save($data, $id);
            $this->session->set_flashdata('success', 'Produk berhasil diperbarui.');
            redirect('admin/produk');
        }

        $this->edit($id);
    }

    public function delete($id)
    {
        $this->Product_model->delete($id);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        redirect('admin/produk');
    }

    private function validate_product()
    {
        return $this->validation_rules(array(
            array('field' => 'name', 'label' => 'Nama produk', 'rules' => 'required'),
            array('field' => 'category_id', 'label' => 'Kategori', 'rules' => 'required|integer'),
            array('field' => 'price', 'label' => 'Harga', 'rules' => 'required|numeric'),
            array('field' => 'stock', 'label' => 'Stok', 'rules' => 'required|integer'),
            array('field' => 'status', 'label' => 'Status', 'rules' => 'required|in_list[active,inactive]')
        ));
    }

    private function product_payload()
    {
        $name = $this->input->post('name', TRUE);
        return array(
            'category_id' => (int) $this->input->post('category_id', TRUE),
            'name' => $name,
            'slug' => $this->input->post('slug', TRUE) ?: $this->slugify($name),
            'description' => $this->input->post('description', TRUE),
            'price' => (float) $this->input->post('price', TRUE),
            'stock' => (int) $this->input->post('stock', TRUE),
            'is_best_seller' => $this->input->post('is_best_seller') ? 1 : 0,
            'status' => $this->input->post('status', TRUE)
        );
    }

    private function upload_image($current = '')
    {
        if (empty($_FILES['image']['name'])) {
            return $current ?: 'assets/frontend/img/product-placeholder.svg';
        }

        $config = array(
            'upload_path' => FCPATH.'assets/uploads/products/',
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size' => 2048,
            'encrypt_name' => TRUE
        );
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('image')) {
            return 'assets/uploads/products/'.$this->upload->data('file_name');
        }

        $this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
        return $current ?: 'assets/frontend/img/product-placeholder.svg';
    }

    private function slugify($text)
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        return strtolower($text ?: 'produk');
    }
}
