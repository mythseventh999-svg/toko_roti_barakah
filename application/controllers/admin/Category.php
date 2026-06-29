<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category extends MY_Controller
{
    public function index()
    {
        $this->render_admin('admin/categories/index', array(
            'title' => 'Manajemen Kategori',
            'categories' => $this->Category_model->all()
        ));
    }

    public function create()
    {
        $this->render_admin('admin/categories/form', array(
            'title' => 'Tambah Kategori',
            'category' => NULL,
            'action' => site_url('admin/kategori/store')
        ));
    }

    public function store()
    {
        if ($this->validate_category()) {
            $this->Category_model->save($this->category_payload());
            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
            redirect('admin/kategori');
        }
        $this->create();
    }

    public function edit($id)
    {
        $category = $this->Category_model->find($id);
        if (!$category) {
            show_404();
        }

        $this->render_admin('admin/categories/form', array(
            'title' => 'Edit Kategori',
            'category' => $category,
            'action' => site_url('admin/kategori/update/'.$id)
        ));
    }

    public function update($id)
    {
        if ($this->validate_category()) {
            $this->Category_model->save($this->category_payload(), $id);
            $this->session->set_flashdata('success', 'Kategori berhasil diperbarui.');
            redirect('admin/kategori');
        }
        $this->edit($id);
    }

    public function delete($id)
    {
        $this->Category_model->delete($id);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        redirect('admin/kategori');
    }

    private function validate_category()
    {
        return $this->validation_rules(array(
            array('field' => 'name', 'label' => 'Nama kategori', 'rules' => 'required'),
            array('field' => 'slug', 'label' => 'Slug', 'rules' => 'required')
        ));
    }

    private function category_payload()
    {
        return array(
            'name' => $this->input->post('name', TRUE),
            'slug' => $this->input->post('slug', TRUE),
            'description' => $this->input->post('description', TRUE)
        );
    }
}
