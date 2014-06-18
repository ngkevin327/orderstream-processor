<?php

return array(
    'bigcommerce' => array(
        'store_hash' => getenv('BC_STORE_HASH') ?: '',
        'client_id' => getenv('BC_CLIENT_ID') ?: '',
        'access_token' => getenv('BC_ACCESS_TOKEN') ?: '',
    ),
);
