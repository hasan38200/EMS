<?php
require_once './includes/functions.php';
require_login();
require_once './config/db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['campus_name'])) {
    $name = trim($_POST['campus_name']);
    if ($name !== '') {
        $stmt = mysqli_prepare($conn, "INSERT INTO campuses (campus_name, created_at, updated_at) VALUES (?, NOW(), NOW())");
        mysqli_stmt_bind_param($stmt, 's', $name);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $msg = 'Campus added.';
    }
}

if (isset($_GET['delete']) && ctype_digit($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM campuses WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: campuses.php'); exit;
}

$res = mysqli_query($conn, "SELECT * FROM campuses ORDER BY id DESC");
?>
<?php include './includes/header.php'; ?>
<div class="card p-4">
  <h4>Manage Campuses</h4>
  <?php if ($msg): ?><div class="alert alert-success"><?= esc($msg) ?></div><?php endif; ?>
  <form method="post" class="row g-2 mb-3">
    <div class="col-md-8"><input name="campus_name" class="form-control" placeholder="Campus name" required></div>
    <div class="col-md-4"><button class="btn btn-primary w-100">Add Campus</button></div>
  </form>

  <table class="table">
    <thead><tr><th>ID</th><th>Campus</th><th>Created</th><th>Action</th></tr></thead>
    <tbody>
      <?php while ($r = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td><?= esc($r['campus_name']) ?></td>
          <td><?= $r['created_at'] ?></td>
          <td><a href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include './includes/footer.php'; ?>
