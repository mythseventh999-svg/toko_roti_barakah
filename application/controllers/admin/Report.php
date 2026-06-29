<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Report_model', 'Product_model'));
    }

    public function index()
    {
        $date_from = $this->input->get('dari', TRUE);
        $date_to = $this->input->get('sampai', TRUE);

        $this->render_admin('admin/reports/index', array(
            'title' => 'Laporan Penjualan',
            'summary' => $this->Report_model->summary($date_from, $date_to),
            'transactions' => $this->Report_model->transactions($date_from, $date_to),
            'top_sellers' => $this->Product_model->top_sellers(),
            'date_from' => $date_from,
            'date_to' => $date_to
        ));
    }

    public function export_csv()
    {
        require_role(array('admin'));
        $transactions = $this->Report_model->transactions(
            $this->input->get('dari', TRUE),
            $this->input->get('sampai', TRUE)
        );

        $rows = array("Invoice,Nama Pelanggan,Tanggal,Metode,Status,Total");
        foreach ($transactions as $order) {
            $rows[] = implode(',', array(
                $order['invoice_number'],
                '"'.str_replace('"', '""', $order['customer_name']).'"',
                $order['created_at'],
                $order['payment_method'],
                $order['status'],
                $order['total_amount']
            ));
        }

        $this->output
            ->set_content_type('text/csv')
            ->set_header('Content-Disposition: attachment; filename="laporan-barakah-'.date('Ymd').'.csv"')
            ->set_output(implode("\n", $rows));
    }
}
