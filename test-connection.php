<?php
try {
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=acme_core;charset=utf8mb4', 'root', '');
    echo '✅ Connexion réussie !';
} catch (PDOException $e) {
    echo 'Erreur : ' . $e->getMessage();
}