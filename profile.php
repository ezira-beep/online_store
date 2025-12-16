<?php require 'db.php'; include 'header.php'; if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT id, name, email, created_at FROM users WHERE id = ?'); $stmt->execute([$user_id]); $user = $stmt->fetch();
?>
<div class="row">
  <div class="col-md-6">
    <h3>Your Profile</h3>
    <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
    <p><strong>Member since:</strong> <?= htmlspecialchars($user['created_at']) ?></p>
  </div>
  <div class="col-md-6">
    <h4>Orders</h4>
    <?php
    $o = $pdo->prepare('SELECT id, total_price, order_date, status FROM orders WHERE user_id = ? ORDER BY order_date DESC');
    $o->execute([$user_id]); $orders = $o->fetchAll();
    if (empty($orders)) echo '<div>No orders yet.</div>';
    else {
      echo '<ul class="list-group">';
      foreach ($orders as $ord) {
        echo '<li class="list-group-item">Order #' . $ord['id'] . ' — $' . number_format($ord['total_price'],2) . ' — ' . $ord['order_date'] . '</li>';
      }
      echo '</ul>';
    }
    ?>
  </div>
</div>
<?php include 'footer.php'; ?>