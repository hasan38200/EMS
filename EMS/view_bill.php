<?php
require_once './includes/functions.php';
require_login();
require_once './config/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: billing.php'); exit;
}
$bill_id = (int)$_GET['id'];

$bill_q = mysqli_prepare($conn, "
  SELECT b.id,b.bill_number,b.status,b.created_at,c.campus_name,u.name AS creator_name,u.email as creator_email
  FROM bills b
  JOIN campuses c ON b.campus_id = c.id
  JOIN users u ON b.created_by = u.id
  WHERE b.id = ? LIMIT 1
");
mysqli_stmt_bind_param($bill_q, 'i', $bill_id);
mysqli_stmt_execute($bill_q);
$bill_res = mysqli_stmt_get_result($bill_q);
$bill = mysqli_fetch_assoc($bill_res);
mysqli_stmt_close($bill_q);

if (!$bill) {
    echo "Bill not found."; exit;
}

$items_res = mysqli_prepare($conn, "SELECT item_name, quantity, created_at FROM bill_items WHERE bill_id = ?");
mysqli_stmt_bind_param($items_res, 'i', $bill_id);
mysqli_stmt_execute($items_res);
$items_result = mysqli_stmt_get_result($items_res);
?>
<?php include './includes/header.php'; ?>

<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center">
    <h4>Bill #<?php echo esc($bill['bill_number']); ?></h4>
    <a href="billing.php" class="btn btn-secondary">Back</a>
  </div>

  <p><strong>Campus:</strong> <?php echo esc($bill['campus_name']); ?> | <strong>Created:</strong> <?php echo date('d M Y, h:i A', strtotime($bill['created_at'])); ?></p>
  <p><strong>Creator:</strong> <?php echo esc($bill['creator_name'] ? $bill['creator_name'] : $bill['creator_email']); ?></p>
  <p><strong>Status:</strong> <span class="badge <?= $bill['status']==='Delivered' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= esc($bill['status']) ?></span></p>

  <h5 class="mt-4">Items</h5>
  <table class="table table-bordered">
    <thead><tr><th>#</th><th>Item</th><th>Quantity</th><th>Added</th></tr></thead>
    <tbody>
      <?php $i=1; if ($items_result && mysqli_num_rows($items_result)>0): while ($it = mysqli_fetch_assoc($items_result)): ?>
        <tr>
          <td><?= $i++; ?></td>
          <td><?= esc($it['item_name']) ?></td>
          <td><?= (int)$it['quantity'] ?></td>
          <td><?= date('d M Y', strtotime($it['created_at'])) ?></td>
        </tr>
      <?php endwhile; else: ?>
        <tr><td colspan="4" class="text-center text-muted">No items.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="mt-3">
    <a href="generate_pdf.php?bill_id=<?= (int)$bill['id'] ?>" class="btn btn-danger">Generate PDF</a>
  </div>
</div>

<?php include './includes/footer.php'; ?>
