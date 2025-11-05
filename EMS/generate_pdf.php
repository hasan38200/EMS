<?php
require_once './includes/functions.php';
require_login();
require_once './config/db.php';

if (!isset($_GET['bill_id']) || !is_numeric($_GET['bill_id'])) {
    header('Location: billing.php'); exit;
}
$bill_id = (int)$_GET['bill_id'];

// fetch bill
$stmt = mysqli_prepare($conn, "
  SELECT b.id,b.bill_number,b.status,b.created_at,c.campus_name,u.name AS creator_name,u.email AS creator_email
  FROM bills b
  JOIN campuses c ON b.campus_id = c.id
  JOIN users u ON b.created_by = u.id
  WHERE b.id = ? LIMIT 1
");
mysqli_stmt_bind_param($stmt, 'i', $bill_id);
mysqli_stmt_execute($stmt);
$bill = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);

if (!$bill) { echo "Bill not found"; exit; }

// fetch items
$stmt2 = mysqli_prepare($conn, "SELECT item_name, quantity FROM bill_items WHERE bill_id = ?");
mysqli_stmt_bind_param($stmt2, 'i', $bill_id);
mysqli_stmt_execute($stmt2);
$items_res = mysqli_stmt_get_result($stmt2);
mysqli_stmt_close($stmt2);

/*
  To generate a server-side PDF using FPDF:
  - install FPDF into vendor/fpdf
  - require 'vendor/fpdf/fpdf.php'
  - create PDF, loop items, add 'DELIVERED' stamp if $bill['status'] === 'Delivered'.
  For now we offer an HTML printable page (use browser Print -> Save as PDF).
*/
?>
<?php include './includes/header.php'; ?>

<div class="card p-4">
  <h4>Bill #<?= esc($bill['bill_number']) ?></h4>
  <p><strong>Campus:</strong> <?= esc($bill['campus_name']) ?></p>
  <p><strong>Date:</strong> <?= date('d M Y, h:i A', strtotime($bill['created_at'])) ?></p>
  <p><strong>Created by:</strong> <?= esc($bill['creator_name'] ? $bill['creator_name'] : $bill['creator_email']) ?></p>
  <p><strong>Status:</strong> <span class="badge <?= $bill['status']==='Delivered'?'bg-success':'bg-warning text-dark' ?>"><?= esc($bill['status']) ?></span></p>

  <?php if ($bill['status'] === 'Delivered'): ?>
    <div class="text-danger fw-bold fs-4">DELIVERED</div>
  <?php endif; ?>

  <h5 class="mt-3">Items</h5>
  <table class="table table-bordered">
    <thead><tr><th>Item</th><th>Quantity</th></tr></thead>
    <tbody>
      <?php if ($items_res && mysqli_num_rows($items_res)>0): while ($it = mysqli_fetch_assoc($items_res)): ?>
        <tr>
          <td><?= esc($it['item_name']) ?></td>
          <td><?= (int)$it['quantity'] ?></td>
        </tr>
      <?php endwhile; else: ?>
        <tr><td colspan="2" class="text-center text-muted">No items</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="mt-3">
    <button class="btn btn-primary" onclick="window.print()">Print / Save as PDF</button>
    <a href="billing.php" class="btn btn-secondary">Back</a>
  </div>
</div>

<?php include './includes/footer.php'; ?>
