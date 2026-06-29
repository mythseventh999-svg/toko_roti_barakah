<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product extends MY_Controller
{
    public function index()
    {
        $filters = array(
            'frontend' => TRUE,
            'search' => $this->input->get('q', TRUE),
            'category' => $this->input->get('kategori', TRUE),
            'sort' => $this->input->get('sort', TRUE)
        );

        $this->render_front('products/index', array(
            'title' => 'Katalog Produk',
            'products' => $this->Product_model->all($filters),
            'categories' => $this->Category_model->all(),
            'filters' => $filters
        ));
    }

    public function detail($slug)
    {
        $product = $this->Product_model->find_by_slug($slug);
        if (!$product) {
            show_404();
        }

        $this->render_front('products/detail', array(
            'title' => $product['name'],
            'product' => $product,
            'related' => $this->Product_model->related($product)
        ));
    }
}
