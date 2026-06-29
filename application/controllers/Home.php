<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller
{
    public function index()
    {
        $this->render_front('frontend/home', array(
            'title' => 'Toko Roti Barakah',
            'categories' => $this->Category_model->all(),
            'best_sellers' => $this->Product_model->best_sellers(4)
        ));
    }
}
