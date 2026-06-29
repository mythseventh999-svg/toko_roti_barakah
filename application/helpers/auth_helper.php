<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function current_user($key = NULL)
{
    $CI =& get_instance();
    $user = $CI->session->userdata('user');

    if (!$user) {
        return NULL;
    }

    return $key ? (isset($user[$key]) ? $user[$key] : NULL) : $user;
}

function is_logged_in()
{
    return current_user() !== NULL;
}

function has_role($roles)
{
    $user = current_user();
    $roles = (array) $roles;

    return $user && in_array($user['role'], $roles, TRUE);
}

function require_login()
{
    if (!is_logged_in()) {
        redirect('login');
    }
}

function require_role($roles)
{
    require_login();

    if (!has_role($roles)) {
        show_error('Akses ditolak untuk role ini.', 403, 'Akses Ditolak');
    }
}

function redirect_by_role($role)
{
    if ($role === 'admin') {
        redirect('admin/dashboard');
    }

    if ($role === 'kasir') {
        redirect('kasir/dashboard');
    }

    redirect('/');
}

function csrf_input()
{
    $CI =& get_instance();
    return '<input type="hidden" name="'.$CI->security->get_csrf_token_name().'" value="'.$CI->security->get_csrf_hash().'">';
}

function order_statuses()
{
    return array(
        'Menunggu Konfirmasi',
        'Diproses',
        'Sedang Dibuat',
        'Siap Diambil',
        'Dikirim',
        'Selesai',
        'Dibatalkan'
    );
}

function order_status_transitions()
{
    return array(
        'Menunggu Konfirmasi' => array('Diproses', 'Dibatalkan'),
        'Diproses' => array('Sedang Dibuat', 'Dibatalkan'),
        'Sedang Dibuat' => array('Siap Diambil', 'Dikirim', 'Dibatalkan'),
        'Siap Diambil' => array('Dikirim', 'Selesai', 'Dibatalkan'),
        'Dikirim' => array('Selesai', 'Dibatalkan'),
        'Selesai' => array(),
        'Dibatalkan' => array()
    );
}

function order_next_statuses($current_status, $include_current = TRUE)
{
    $transitions = order_status_transitions();
    $next = isset($transitions[$current_status]) ? $transitions[$current_status] : array();

    return $include_current ? array_merge(array($current_status), $next) : $next;
}

function can_transition_order_status($current_status, $next_status)
{
    if ($current_status === $next_status || !in_array($next_status, order_statuses(), TRUE)) {
        return FALSE;
    }

    return in_array($next_status, order_next_statuses($current_status, FALSE), TRUE);
}
