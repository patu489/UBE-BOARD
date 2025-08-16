<?php
// Copy this to config.php and fill in your credentials.
return [
  'db' => [
    'host' => '127.0.0.1',
    'port' => 3306,
    'name' => 'ube_db',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4'
  ],
  'app' => [
    'env' => 'dev', // dev|prod
    'base_url' => '' // e.g., 'http://localhost:8000'
  ]
];
