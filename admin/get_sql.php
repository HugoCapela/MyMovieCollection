<?php

$allowed = [
    'tabela_users_movies',
    'delete_data_users_movies',
    'drop_users_movies'
];

$script = $_GET['script'] ?? '';

if (!in_array($script, $allowed, true)) {
    http_response_code(400);
    exit;
}

$file = __DIR__ . "/../db/{$script}.sql";

if (!file_exists($file)) {
    http_response_code(404);
    exit('Ficheiro não encontrado.');
}

header('Content-Type: text/plain');

echo file_get_contents($file);
?>