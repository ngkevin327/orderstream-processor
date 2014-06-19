<?php

Route::post('api/orders/ingest', 'OrderIngestController@store');
Route::post('hooks/payments', 'PaymentWebhookController@handle');
