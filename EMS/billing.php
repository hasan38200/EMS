<?php
require_once './includes/functions.php';
require_login();
require_once './config/db.php';

$is_admin = is_admin();

// fetch bills with campus and creator name/email
$sql = "
  SELECT b.id, b.bill_number, b.created_at, b.status, c.campus_name, u.name AS creator_name, u.email as creator_email
  FROM bills b
  JOIN campuses c ON b.campus_id = c.id
  JOIN users u ON b.created_by = u.id
  ORDER BY b.created_at DESC
";
$res = mysqli_query($conn, $sql);
?>
<?php include './includes/header.php'; ?>

<div class="card p-4">
  <div class="d-flex justify-content-between mb-3">
    <h4>All Bills</h4>
    <a href="bills.php" class="btn btn-primary">+ Create Bill</a>
  </div>

  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Bill No</th><th>Campus</th><th>Creator</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if ($res && mysqli_num_rows($res) > 0): while ($row = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?= (int)$row['id'] ?></td>
          <td><?= esc($row['bill_number']) ?></td>
          <td><?= esc($row['campus_name']) ?></td>
          <td><?= esc($row['creator_name'] ? $row['creator_name'] : $row['creator_email']) ?></td>
          <td><span class="badge <?= $row['status']==='Delivered' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= esc($row['status']) ?></span></td>
          <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
          <td>
            <a class="btn btn-sm btn-info" href="view_bill.php?id=<?= (int)$row['id'] ?>">View</a>
            <?php if ($is_admin): ?>
              <a class="btn btn-sm btn-danger" href="delete_bill.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Delete bill?')">Delete</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; else: ?>
        <tr><td colspan="7" class="text-center text-muted">No bills found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include './includes/footer.php'; ?>
