<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Model extends CI_Model
{
    protected $db_ready = FALSE;

    public function __construct()
    {
        parent::__construct();

        if (!extension_loaded('mysqli')) {
            return;
        }

        $db = $this->load->database('', TRUE);

        if ($db && !empty($db->conn_id)) {
            $this->db = $db;
            $this->db_ready = TRUE;
        }
    }

    protected function ready()
    {
        return $this->db_ready;
    }

    protected function now()
    {
        return date('Y-m-d H:i:s');
    }
}
