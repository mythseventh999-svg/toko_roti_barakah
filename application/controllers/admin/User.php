<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index()
    {
        $this->render_admin('admin/users/index', array(
            'title' => 'Manajemen User',
            'users' => $this->User_model->all()
        ));
    }

    public function create()
    {
        $this->render_admin('admin/users/form', array(
            'title' => 'Tambah User',
            'user' => NULL,
            'action' => site_url('admin/user/store')
        ));
    }

    public function store()
    {
        if ($this->validate_user(TRUE)) {
            $email = $this->input->post('email', TRUE);
            if ($this->User_model->email_exists($email)) {
                $this->session->set_flashdata('error', 'Email sudah digunakan.');
                redirect('admin/user/create');
            }

            $this->User_model->save($this->user_payload());
            $this->session->set_flashdata('success', 'User berhasil ditambahkan.');
            redirect('admin/user');
        }
        $this->create();
    }

    public function edit($id)
    {
        $user = $this->User_model->find($id);
        if (!$user) {
            show_404();
        }

        $this->render_admin('admin/users/form', array(
            'title' => 'Edit User',
            'user' => $user,
            'action' => site_url('admin/user/update/'.$id)
        ));
    }

    public function update($id)
    {
        if ($this->validate_user(FALSE)) {
            $email = $this->input->post('email', TRUE);
            if ($this->User_model->email_exists($email, $id)) {
                $this->session->set_flashdata('error', 'Email sudah digunakan.');
                redirect('admin/user/edit/'.$id);
            }

            $this->User_model->save($this->user_payload(), $id);
            $this->session->set_flashdata('success', 'User berhasil diperbarui.');
            redirect('admin/user');
        }
        $this->edit($id);
    }

    public function delete($id)
    {
        if ((int) $id === (int) current_user('id')) {
            $this->session->set_flashdata('error', 'Akun yang sedang login tidak bisa dihapus.');
            redirect('admin/user');
        }

        $this->User_model->delete($id);
        $this->session->set_flashdata('success', 'User berhasil dihapus.');
        redirect('admin/user');
    }

    private function validate_user($password_required)
    {
        $rules = array(
            array('field' => 'name', 'label' => 'Nama', 'rules' => 'required'),
            array('field' => 'email', 'label' => 'Email', 'rules' => 'required|valid_email'),
            array('field' => 'role', 'label' => 'Role', 'rules' => 'required|in_list[admin,kasir,pelanggan]'),
            array('field' => 'status', 'label' => 'Status', 'rules' => 'required|in_list[active,inactive]')
        );
        if ($password_required) {
            $rules[] = array('field' => 'password', 'label' => 'Password', 'rules' => 'required|min_length[6]');
        }
        return $this->validation_rules($rules);
    }

    private function user_payload()
    {
        return array(
            'name' => $this->input->post('name', TRUE),
            'email' => $this->input->post('email', TRUE),
            'password' => $this->input->post('password', TRUE),
            'phone' => $this->input->post('phone', TRUE),
            'address' => $this->input->post('address', TRUE),
            'role' => $this->input->post('role', TRUE),
            'status' => $this->input->post('status', TRUE)
        );
    }
}
