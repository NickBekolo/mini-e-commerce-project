<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Récupération des produits
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll();
?>

<h2>Liste des produits</h2>

<div class="product-list">
    <?php foreach ($products as $product): ?>
        <div class="product-card">
            <h3><?= e($product['name']) ?></h3>
            <p><?= e($product['description']) ?></p>
            <p><strong><?= formatPrice($product['price']) ?></strong></p>

            <form method="POST" action="panier.php">
                <input type="hidden" name="id" value="<?= (int)$product['product_id'] ?>">
                <label for="quantity_<?= $product['product_id'] ?>">Quantité :</label>
                <input type="number" name="quantity" id="quantity_<?= $product['product_id'] ?>" value="1" min="1">
                <button type="submit">Ajouter au panier</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
