<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'home';
$route['produk'] = 'product/index';
$route['produk/(:any)'] = 'product/detail/$1';
$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';
$route['keranjang'] = 'cart/index';
$route['keranjang/tambah'] = 'cart/add';
$route['keranjang/update'] = 'cart/update';
$route['keranjang/hapus'] = 'cart/delete';
$route['checkout'] = 'checkout/index';
$route['pesanan'] = 'order/index';
$route['pesanan/(:any)'] = 'order/detail/$1';
$route['notifikasi'] = 'notification/index';
$route['notifikasi/read/(:num)'] = 'notification/read/$1';
$route['admin/user'] = 'admin/user/index';
$route['admin/user/create'] = 'admin/user/create';
$route['admin/user/store'] = 'admin/user/store';
$route['admin/user/edit/(:num)'] = 'admin/user/edit/$1';
$route['admin/user/update/(:num)'] = 'admin/user/update/$1';
$route['admin/user/delete/(:num)'] = 'admin/user/delete/$1';
$route['admin/laporan'] = 'admin/report/index';
$route['admin/laporan/export-csv'] = 'admin/report/export_csv';
$route['admin/produk'] = 'admin/product/index';
$route['admin/produk/create'] = 'admin/product/create';
$route['admin/produk/store'] = 'admin/product/store';
$route['admin/produk/edit/(:num)'] = 'admin/product/edit/$1';
$route['admin/produk/update/(:num)'] = 'admin/product/update/$1';
$route['admin/produk/delete/(:num)'] = 'admin/product/delete/$1';
$route['admin/kategori'] = 'admin/category/index';
$route['admin/kategori/create'] = 'admin/category/create';
$route['admin/kategori/store'] = 'admin/category/store';
$route['admin/kategori/edit/(:num)'] = 'admin/category/edit/$1';
$route['admin/kategori/update/(:num)'] = 'admin/category/update/$1';
$route['admin/kategori/delete/(:num)'] = 'admin/category/delete/$1';
$route['admin/pesanan'] = 'admin/order/index';
$route['admin/pesanan/(:num)'] = 'admin/order/detail/$1';
$route['admin/pesanan/update-status/(:num)'] = 'admin/order/update_status/$1';
$route['kasir/dashboard'] = 'kasir/dashboard/index';
$route['kasir/pesanan'] = 'kasir/order/index';
$route['kasir/pesanan/(:num)'] = 'kasir/order/detail/$1';
$route['kasir/pesanan/update-status/(:num)'] = 'kasir/order/update_status/$1';
$route['kasir/transaksi'] = 'kasir/transaction/index';
$route['kasir/invoice/(:num)'] = 'kasir/transaction/invoice/$1';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;
