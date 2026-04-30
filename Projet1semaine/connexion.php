<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=projet1semaine;charset=utf8', 'root', 'Pontlong23*');
    echo "Connexion réussie !";
}
catch (Exception $e)
{
    echo "Erreur de connexion : " . $e->getMessage();
}
?>