<?php
require_once './includes/functions.php';
require_login();
require_once './config/db.php';

// totals
$total_campuses = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM campuses"))['c'];
$total_bills    = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM bills"))['c'];
$total_users    = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c'];
$total_delivered= (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM bills WHERE status='Delivered'"))['c'];
?>
<?php include './includes/header.php'; ?>

<h2 class="mt-4 mb-3 text-center">Usman Public School System — EMS Dashboard</h2>

<div class="row mb-4">
  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h5>Total Campuses</h5>
      <h2 class="text-primary"><?php echo $total_campuses; ?></h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h5>Total Bills</h5>
      <h2 class="text-success"><?php echo $total_bills; ?></h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h5>Delivered</h5>
      <h2 class="text-success"><?php echo $total_delivered; ?></h2>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h5>Total Users</h5>
      <h2 class="text-info"><?php echo $total_users; ?></h2>
    </div>
  </div>
</div>

<div class="card p-3">
  <h5>Recent Bills</h5>
  <table class="table table-striped">
    <thead><tr><th>#</th><th>Bill No</th><th>Campus</th><th>Status</th><th>Created At</th><th>Actions</th></tr></thead>
    <tbody>
      <?php
        $res = mysqli_query($conn, "
          SELECT b.id,b.bill_number,b.status,b.created_at,c.campus_name
          FROM bills b
          JOIN campuses c ON b.campus_id = c.id
          ORDER BY b.created_at DESC
          LIMIT 6
        ");
        if ($res && mysqli_num_rows($res) > 0) {
          while ($r = mysqli_fetch_assoc($res)) {
            echo '<tr>';
            echo '<td>' . (int)$r['id'] . '</td>';
            echo '<td>' . esc($r['bill_number']) . '</td>';
            echo '<td>' . esc($r['campus_name']) . '</td>';
            echo '<td><span class="badge ' . ($r['status']==='Delivered'?'bg-success':'bg-warning text-dark') . '">' . esc($r['status']) . '</span></td>';
            echo '<td>' . date('d M Y', strtotime($r['created_at'])) . '</td>';
            echo '<td><a class="btn btn-sm btn-primary" href="view_bill.php?id=' . (int)$r['id'] . '">View</a></td>';
            echo '</tr>';
          }
        } else {
          echo '<tr><td colspan="6" class="text-center text-muted">No bills yet.</td></tr>';
        }
      ?>
    </tbody>
  </table>
</div>

<?php include './includes/footer.php'; ?>
