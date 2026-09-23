<?php

return [
    'host'    => $_ENV['DB_HOST'] ?? null,
    'dbname'  => $_ENV['DB_NAME'] ?? null,
    'user'    => $_ENV['DB_USER'] ?? null,
    'pass'    => $_ENV['DB_PASS'] ?? null,
    'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
];
