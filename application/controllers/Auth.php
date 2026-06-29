<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function login()
    {
        if (is_logged_in()) {
            redirect_by_role(current_user('role'));
        }

        if ($this->input->method() === 'post') {
            $this->validation_rules(array(
                array('field' => 'email', 'label' => 'Email', 'rules' => 'required|valid_email'),
                array('field' => 'password', 'label' => 'Password', 'rules' => 'required')
            ));

            if ($this->form_validation->run()) {
                $user = $this->User_model->authenticate(
                    $this->input->post('email', TRUE),
                    $this->input->post('password', TRUE)
                );

                if ($user) {
                    $this->session->set_userdata('user', $user);
                    redirect_by_role($user['role']);
                }

                $this->session->set_flashdata('error', 'Email atau password tidak sesuai, atau akun sedang nonaktif.');
            }
        }

        $this->render_auth('auth/login', array('title' => 'Login'));
    }

    public function register()
    {
        if (is_logged_in()) {
            redirect_by_role(current_user('role'));
        }

        if ($this->input->method() === 'post') {
            $this->validation_rules(array(
                array('field' => 'name', 'label' => 'Nama', 'rules' => 'required|min_length[3]'),
                array('field' => 'email', 'label' => 'Email', 'rules' => 'required|valid_email'),
                array('field' => 'password', 'label' => 'Password', 'rules' => 'required|min_length[6]'),
                array('field' => 'phone', 'label' => 'Nomor HP', 'rules' => 'required'),
                array('field' => 'address', 'label' => 'Alamat', 'rules' => 'required')
            ));

            $email = $this->input->post('email', TRUE);
            if ($this->form_validation->run()) {
                if ($this->User_model->email_exists($email)) {
                    $this->session->set_flashdata('error', 'Email sudah terdaftar.');
                } else {
                    $this->User_model->create_customer(array(
                        'name' => $this->input->post('name', TRUE),
                        'email' => $email,
                        'password' => $this->input->post('password', TRUE),
                        'phone' => $this->input->post('phone', TRUE),
                        'address' => $this->input->post('address', TRUE)
                    ));
                    $this->session->set_flashdata('success', 'Akun berhasil dibuat. Silakan login.');
                    redirect('login');
                }
            }
        }

        $this->render_auth('auth/register', array('title' => 'Register'));
    }

    public function logout()
    {
        $this->session->unset_userdata('user');
        $this->session->set_flashdata('success', 'Anda sudah logout.');
        redirect('login');
    }
}
