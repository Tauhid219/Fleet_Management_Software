<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Settings of one machine. Copy local.example.php to local.php and edit the copy.
// local.php is not committed, because jwt_key is a secret.
return [
    'base_url' => 'http://localhost/fleet_manage/backend/',

    // At least 32 characters. Create one with:
    //   php -r "echo bin2hex(random_bytes(32));"
    'jwt_key' => '',

    // Addresses from which the React app may call this API.
    'cors_origins' => ['http://localhost:3000'],
];
