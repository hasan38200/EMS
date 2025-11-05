<?php
require_once './includes/functions.php';
require_login();
require_once './config/db.php';

$campuses = mysqli_query($conn, "SELECT id,campus_name FROM campuses ORDER BY campus_name");

$results = null;
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['campus_id']) && $_GET['campus_id'] !== '') {
    $campus_id = (int)$_GET['campus_id'];
    $from = !empty($_GET['from_date']) ? $_GET['from_date'] . ' 00:00:00' : '1970-01-01 00:00:00';
    $to = !empty($_GET['to_date']) ? $_GET['to_date'] . ' 23:59:59' : date('Y-m-d H:i:s');

    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) as cnt FROM bills WHERE campus_id = ? AND status = 'Delivered' AND created_at BETWEEN ? AND ?");
    mysqli_stmt_bind_param($stmt, 'iss', $campus_id, $from, $to);
    mysqli_stmt_execute($stmt); $del = mysqli_stmt_get_result($stmt)->fetch_assoc(); mysqli_stmt_close($stmt);

    $stmt2 = mysqli_prepare($conn, "SELECT COUNT(*) as cnt FROM bills WHERE campus_id = ? AND status = 'In Progress' AND created_at BETWEEN ? AND ?");
    mysqli_stmt_bind_param($stmt2, 'iss', $campus_id, $from, $to);
    mysqli_stmt_execute($stmt2); $pend = mysqli_stmt_get_result($stmt2)->fetch_assoc(); mysqli_stmt_close($stmt2);

    $results = ['delivered'=>$del, 'pending'=>$pend];
}
?>
<?php include './includes/header.php'; ?>

<div class="card p-4">
  <h4>Reports</h4>
  <form method="get" class="row g-2 mb-3">
    <div class="col-md-4">
      <label>Campus</label>
      <select name="campus_id" class="form-select" required>
        <option value="">-- Select Campus --</option>
        <?php while ($c = mysqli_fetch_assoc($campuses)): ?>
          <option value="<?= $c['id'] ?>" <?= (isset($_GET['campus_id']) && $_GET['campus_id']==$c['id']) ? 'selected' : '' ?>><?= esc($c['campus_name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-3"><label>From</label><input type="date" name="from_date" class="form-control" value="<?= esc($_GET['from_date'] ?? '') ?>"></div>
    <div class="col-md-3"><label>To</label><input type="date" name="to_date" class="form-control" value="<?= esc($_GET['to_date'] ?? '') ?>"></div>
    <div class="col-md-2 d-grid"><button class="btn btn-primary mt-2">Run</button></div>
  </form>

  <?php if ($results !== null): ?>
    <table class="table table-bordered">
      <thead><tr><th>Metric</th><th>Count</th></tr></thead>
      <tbody>
        <tr><td>Delivered</td><td><?= (int)$results['delivered']['cnt'] ?></td></tr>
        <tr><td>In Progress</td><td><?= (int)$results['pending']['cnt'] ?></td></tr>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php include './includes/footer.php'; ?>
