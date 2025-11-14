<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mini E-Commerce</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main>
<nav>
    <a href="index.php">Accueil</a> |
    <a href="ajouter.php">Ajouter un produit</a> |
    <a href="panier.php">Panier (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)</a>
</nav>
