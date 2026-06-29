<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function e($value)
{
    return html_escape($value);
}

function rupiah($number)
{
    return 'Rp '.number_format((float) $number, 0, ',', '.');
}

function tanggal_indo($date)
{
    if (!$date) {
        return '-';
    }

    $months = array(
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    );
    $timestamp = strtotime($date);

    return date('d', $timestamp).' '.$months[(int) date('n', $timestamp)].' '.date('Y H:i', $timestamp);
}

function status_badge_class($status)
{
    $map = array(
        'Menunggu Konfirmasi' => 'warning',
        'Diproses' => 'primary',
        'Sedang Dibuat' => 'info',
        'Siap Diambil' => 'success',
        'Dikirim' => 'dark',
        'Selesai' => 'success',
        'Dibatalkan' => 'danger'
    );

    return isset($map[$status]) ? $map[$status] : 'secondary';
}

function product_image($product)
{
    $image = isset($product['image']) && $product['image']
        ? $product['image']
        : 'assets/frontend/img/product-placeholder.svg';

    return base_url($image);
}

function old($field, $fallback = '')
{
    $CI =& get_instance();
    $posted = $CI->input->post($field, TRUE);

    return $posted !== NULL ? $posted : $fallback;
}
