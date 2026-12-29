<?php

if (!isset($routes)) {
    $routes = \Config\Services::routes(true);
}

$routes->group('struktur-organisasi', ['namespace' => 'Informasi\Controllers'], function ($subroutes) {
    $subroutes->get('', 'Informasi::strukturOrganisasi');
    $subroutes->get('index', 'Informasi::strukturOrganisasi');
});

$routes->group('faq', ['namespace' => 'Informasi\Controllers'], function ($subroutes) {
    $subroutes->get('', 'Informasi::faq');
    $subroutes->get('index', 'Informasi::faq');
});

$routes->group('kontak', ['namespace' => 'Informasi\Controllers'], function ($subroutes) {
    $subroutes->get('', 'Informasi::kontak');
    $subroutes->get('index', 'Informasi::kontak');
});
