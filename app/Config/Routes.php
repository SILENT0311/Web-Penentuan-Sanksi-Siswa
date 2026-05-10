<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'User/user::index');
$routes->get('/', 'User\user::index');
$routes->get('user/pelanggaran', 'User\user::pelanggaran');
$routes->post('user/prosesSanksi', 'User\user::prosesSanksi');
$routes->get('/user/hasil', 'User\user::hasil');

$routes->get('/admin', 'Admin\admin::index');
$routes->get('admin/unduh_file', 'Admin\admin::unduh_file');

$routes->get('/kriteria', 'Admin\admin::kriteriasanksi');
$routes->post('/kriteria/proses', 'Admin\admin::prosesKriteriaSanksi');

$routes->get('/alternatif-tertib', 'Admin\admin::alternatif_tertib');
$routes->post('/alternatif-tertib/proses', 'Admin\admin::prosesAlternatifTertib');


$routes->get('/alternatif-etika', 'Admin\admin::alternatif_etika');
$routes->post('/alternatif-etika/proses', 'Admin\admin::prosesAlternatifEtika');


$routes->get('/alternatif-kriminal', 'Admin\admin::alternatif_kriminal');
$routes->post('/alternatif-kriminal/proses', 'Admin\admin::prosesAlternatifKriminal');

$routes->get('/hasil-penilaian', 'Admin\admin::hasil_penilaian');
$routes->post('/hasil-penilaian/proses', 'Admin\Admin::perhitunganAHP');




