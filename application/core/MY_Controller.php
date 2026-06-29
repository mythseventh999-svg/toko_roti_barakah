<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    protected $layout_data = array();

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');

        $this->load->model(array(
            'Product_model',
            'Category_model',
            'Cart_model',
            'Notification_model'
        ));

        $this->layout_data['current_user'] = current_user();
        $this->layout_data['cart_count'] = is_logged_in()
            ? $this->Cart_model->count_items(current_user('id'))
            : 0;
        $this->layout_data['unread_count'] = is_logged_in()
            ? $this->Notification_model->count_unread(current_user('id'))
            : 0;
    }

    protected function render_front($view, $data = array())
    {
        $data = array_merge($this->layout_data, $data);
        $this->load->view('layouts/frontend_header', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/frontend_footer', $data);
    }

    protected function render_auth($view, $data = array())
    {
        $data = array_merge($this->layout_data, $data);
        $this->load->view('layouts/auth_header', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/auth_footer', $data);
    }

    protected function render_admin($view, $data = array())
    {
        require_role(array('admin'));
        $data = array_merge($this->layout_data, $data);
        $this->load->view('layouts/admin_header', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/admin_footer', $data);
    }

    protected function render_kasir($view, $data = array())
    {
        require_role(array('kasir'));
        $data = array_merge($this->layout_data, $data);
        $this->load->view('layouts/kasir_header', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/admin_footer', $data);
    }

    protected function validation_rules($rules)
    {
        $this->form_validation->set_rules($rules);
        $this->form_validation->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');
        return $this->form_validation->run();
    }
}
