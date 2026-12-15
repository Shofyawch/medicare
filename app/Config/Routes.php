<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Dashboard::index');

// DATA PASIEN

$routes->get('patients', 'Patients::index');
$routes->get('patients/create', 'Patients::create');
$routes->post('patients/store', 'Patients::store');
$routes->get('patients/show/(:num)', 'Patients::show/$1');
$routes->get('patients/edit/(:num)', 'Patients::edit/$1');
$routes->post('patients/update/(:num)', 'Patients::update/$1');
$routes->post('patients/delete/(:num)', 'Patients::delete/$1');

// DATA RAWAT INAP
$routes->get('admissions', 'Admissions::index');
$routes->get('admissions/create', 'Admissions::create');
$routes->post('admissions/store', 'Admissions::store');
$routes->get('admissions/edit/(:num)', 'Admissions::edit/$1');
$routes->post('admissions/update/(:num)', 'Admissions::update/$1');
$routes->post('admissions/delete/(:num)', 'Admissions::delete/$1');

// DATA DIAGNOSIS ICD
$routes->get('diagnoses-icd', 'DiagnosisIcd::index');
$routes->get('diagnoses-icd/create', 'DiagnosisIcd::create');
$routes->post('diagnoses-icd/store', 'DiagnosisIcd::store');
$routes->get('diagnoses-icd/edit/(:num)/(:num)', 'DiagnosisIcd::edit/$1/$2');
$routes->post('diagnoses-icd/update/(:num)/(:num)', 'DiagnosisIcd::update/$1/$2');
$routes->post('diagnoses-icd/delete/(:num)/(:num)', 'DiagnosisIcd::delete/$1/$2');

// DATA LABORATORIUM
$routes->get('laboratory', 'Laboratory::index');
$routes->get('laboratory/create', 'Laboratory::create');
$routes->post('laboratory/store', 'Laboratory::store');
$routes->get('laboratory/edit/(:num)', 'Laboratory::edit/$1');
$routes->post('laboratory/update/(:num)', 'Laboratory::update/$1');
$routes->post('laboratory/delete/(:num)', 'Laboratory::delete/$1');

// PENGATURAN
$routes->get('settings', 'Settings::index');
// ===================== INTEGRASI KLINIK FARMASI =====================
$routes->get('resep-farmasi', 'ResepFarmasi::index');
$routes->get('resep-farmasi/create', 'ResepFarmasi::create');
$routes->post('resep-farmasi/store', 'ResepFarmasi::store');
$routes->get('resep-farmasi/(:num)', 'ResepFarmasi::detail/$1');
$routes->post('resep-farmasi/(:num)/kirim', 'ResepFarmasi::kirim/$1');
$routes->post('resep-farmasi/(:num)/cek', 'ResepFarmasi::cek/$1');
$routes->get('log-integrasi', 'LogIntegrasiRs::index');

// API yang dipanggil Klinik Farmasi (wajib header X-API-KEY)
$routes->group('api', ['filter' => 'apikey'], static function ($routes) {
    $routes->get('pasien/(:segment)', 'Api\Pasien::show/$1');
    $routes->patch('prescriptions/(:num)/status', 'Api\Prescriptions::status/$1');
});