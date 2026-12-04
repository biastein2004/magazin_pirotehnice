<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new DBController();
$user_id = (int)$_SESSION['user_id'];

$items = $db->getDBResult(
    "SELECT c.id, c.quantity, p.name, p.price, p.image, p.stock,
            (p.price * c.quantity) AS subtotal
     FROM tbl_cart c
     JOIN products p ON p.id = c.product_id
     WHERE c.user_id = ?",
    [$user_id]
);

$total = 0;
?>
<!DOCTYPE html>
<html lang="ro">
<head>
<meta charset="utf-8">
<title>Coș de cumpărături</title>
<style>
  body { font-family: Arial, sans-serif; margin: 20px; }
  table { border-collapse: collapse; width: 100%; max-width: 800px; }
  th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
  img { width: 70px; }
  .total { font-size: 18px; font-weight: bold; margin: 15px 0; }
  a.btn { margin-right: 15px; }
</style>
</head>
<body>
<h1>Coș de cumpărături</h1>

<?php if (empty($items)): ?>
  <p>Coșul este gol.</p>
<?php else: ?>
  <table>
    <tr>
      <th>Imagine</th><th>Produs</th><th>Preț</th>
      <th>Cantitate</th><th>Subtotal</th><th>Acțiuni</th>
    </tr>
    <?php foreach ($items as $it): $total += $it['subtotal']; ?>
    <tr>
      <td><img src="uploads/<?= htmlspecialchars($it['image']) ?>" alt=""></td>
      <td><?= htmlspecialchars($it['name']) ?></td>
      <td><?= number_format($it['price'], 2) ?> RON</td>
      <td>
        <form method="post" action="update_cart.php">
          <input type="number" name="quantity" value="<?= (int)$it['quantity'] ?>" min="0" max="<?= (int)$it['stock'] ?>">
          <input type="hidden" name="cart_id" value="<?= (int)$it['id'] ?>">
          <input type="submit" value="Actualizează">
        </form>
      </td>
      <td><?= number_format($it['subtotal'], 2) ?> RON</td>
      <td><a href="remove_from_cart.php?cart_id=<?= (int)$it['id'] ?>">Scoate</a></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <p class="total">Total: <?= number_format($total, 2) ?> RON</p>
  <a class="btn" href="empty_cart.php">Golește coșul</a>
<?php endif; ?>

<a class="btn" href="index.php">Continuă cumpărăturile</a>
<a class="btn" href="logout.php">Logout</a>
<p><small>Proiect didactic, produse și date fictive.</small></p>
</body>
</html>
