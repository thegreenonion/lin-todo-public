<?php
try {
    $db = new PDO('mysql:host=db;dbname=todo;charset=utf8mb4', 'todo',
        trim(file_get_contents('/run/db-password/value')),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    http_response_code(503);
    exit('Datenbank nicht verfügbar.');
}
