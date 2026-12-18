<?php

/** Declares the plugin identity, capabilities and Webasyst hooks. */

return [
    'description' => 'Работа с заказами и отгрузками Авито в MPS.',
    'shipment_check' => [
        'models' => ['pvz', 'dbs', 'rdbs', 'courier', 'cnc', 'postamat', 'cdbs'],
        'statuses' => ['ready_to_ship'],
    ],
    'name' => 'Авито',
    'vendor' => 1046725,
    'version' => '1.0',
    'img' => 'img/logo.png',
    'mps_type' => 'marketplace',
];
