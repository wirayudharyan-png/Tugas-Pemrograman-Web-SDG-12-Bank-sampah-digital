<?php

/*
 * Konfigurasi level nasabah.
 *
 *  - min_kg     : total berat setoran seumur hidup (kg) untuk mencapai level
 *  - multiplier : pengali poin dalam persen (100 = 1x, 110 = 1,1x)
 *
 * Publikasikan untuk mengubah:  php artisan vendor:publish --tag=poin-config
 */
return [
    'tiers' => [
        'bronze' => ['label' => 'Bronze', 'min_kg' => 0,   'multiplier' => 100],
        'silver' => ['label' => 'Silver', 'min_kg' => 50,  'multiplier' => 110],
        'gold'   => ['label' => 'Gold',   'min_kg' => 200, 'multiplier' => 125],
    ],
];
