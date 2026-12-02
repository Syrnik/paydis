<?php
return [
    'name'     => /*_wp*/('Payment Method Discount'),
    'img'      => 'img/icon16.png',
    'version'  => '2.1.1',
    'vendor'   => '670917',
    'handlers' => [
        'backend_settings_discounts' => 'handlerBackendSettingsDiscounts',
        'order_calculate_discount'   => 'handlerOrderCalculateDiscount'
    ],
];
