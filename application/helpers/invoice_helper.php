<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function generate_invoice_number()
{
    return 'INV-BRK-'.date('Ymd').'-'.strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}
