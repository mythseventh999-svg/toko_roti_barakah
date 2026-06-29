<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('User_model', 'Order_model', 'Report_model'));
    }

    public function index()
    {
        $this->render_admin('admin/dashboard', array(
            'title' => 'Dashboard Admin',
            'total_products' => $this->Product_model->count_all(),
            'total_orders_today' => $this->Order_model->count_today(),
            'revenue_today' => $this->Order_model->revenue_today(),
            'total_customers' => $this->User_model->count_customers(),
            'pending_orders' => $this->Order_model->count_by_status('Menunggu Konfirmasi'),
            'low_stock' => $this->Product_model->low_stock(),
            'latest_orders' => $this->Order_model->latest(),
            'top_sellers' => $this->Product_model->top_sellers(),
            'daily_revenue' => $this->Report_model->daily_revenue()
        ));
    }
}
