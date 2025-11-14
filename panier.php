<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Initialiser le panier si nécessaire
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Ajout au panier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $quantity = max(1, (int)$_POST['quantity']);

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $quantity;
    } else {
        $_SESSION['cart'][$id] = $quantity;
    }

    header('Location: panier.php');
    exit;
}

// Suppression d’un produit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_id'])) {
    $remove_id = (int)$_POST['remove_id'];
    unset($_SESSION['cart'][$remove_id]);
    header('Location: panier.php');
    exit;
}

// Récupération des produits du panier
$products = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
}
?>

<h2>Votre panier</h2>

<?php if (empty($products)): ?>
    <p>Votre panier est vide.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Sous-total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): 
                $id = $product['product_id'];
                $quantity = $_SESSION['cart'][$id];
                $subtotal = $product['price'] * $quantity;
                $total += $subtotal;
            ?>
            <tr>
                <td><?= e($product['name']) ?></td>
                <td><?= formatPrice($product['price']) ?></td>
                <td><?= $quantity ?></td>
                <td><?= formatPrice($subtotal) ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="remove_id" value="<?= $id ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td colspan="2"><strong><?= formatPrice($total) ?></strong></td>
            </tr>
        </tfoot>
    </table>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
