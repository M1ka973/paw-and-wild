<?php
// Connexion à MySQL (valeurs par défaut de XAMPP)
function connexion()
{
    return new PDO(
        'mysql:host=127.0.0.1;port=3306;dbname=paw_and_wild;charset=utf8mb4',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
}
