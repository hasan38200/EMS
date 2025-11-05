<?php
require_once './includes/functions.php';
require_login();
require_once './config/db.php';

$campuses = mysqli_query($conn, "SELECT id,campus_name FROM campuses");
$filter = isset($_GET['campus_id']) ? intval($_GET['campus_id']) : 0;

if ($filter > 0) {
  $stmt = mysqli_prepare($conn, "
    SELECT bi.item_name, SUM(bi.quantity) AS total_qty
    FROM bill_items bi
    JOIN bills b ON bi.bill_id = b.id
    WHERE b.campus_id = ?
    GROUP BY bi.item_name
    ORDER BY bi.item_name ASC
  ");
  mysqli_stmt_bind_param($stmt, 'i', $filter);
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);
} else {
  $res = mysqli_query($conn, "SELECT item_name, SUM(quantity) AS total_qty FROM bill_items GROUP BY item_name ORDER BY item_name ASC");
}
?>
<?php include './includes/header.php'; ?>
<div class="card p-4">
  <h4>Items Summary</h4>
  <form method="get" class="row mb-3 g-2">
    <div class="col-md-4">
      <label>Campus</label>
      <select name="campus_id" class="form-select" onchange="this.form.submit()">
        <option value="">All Campuses</option>
        <?php while ($c = mysqli_fetch_assoc($campuses)): ?>
          <option value="<?= $c['id'] ?>" <?= $filter==$c['id'] ? 'selected' : '' ?>><?= esc($c['campus_name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
  </form>

  <table class="table table-striped">
    <thead><tr><th>Item</th><th>Total Quantity</th></tr></thead>
    <tbody>
      <?php if ($res && mysqli_num_rows($res) > 0): while ($row = mysqli_fetch_assoc($res)): ?>
        <tr><td><?= esc($row['item_name']) ?></td><td><?= (int)$row['total_qty'] ?></td></tr>
      <?php endwhile; else: ?>
        <tr><td colspan="2" class="text-center text-muted">No items found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php include './includes/footer.php'; ?>
