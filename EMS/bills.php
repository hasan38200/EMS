<?php
require_once './includes/functions.php';
require_login();
require_once './config/db.php';

$user_id = $_SESSION['user_id'];

// fetch campuses
$campuses_res = mysqli_query($conn, "SELECT id, campus_name FROM campuses ORDER BY campus_name ASC");

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $campus_id = intval($_POST['campus_id'] ?? 0);
    $items = $_POST['item_name'] ?? [];
    $qtys  = $_POST['quantity'] ?? [];

    if ($campus_id <= 0) {
        $err = 'Select a campus.';
    } elseif (count($items) === 0) {
        $err = 'Add at least one item.';
    } else {
        // create bill number and insert
        $bill_number = 'BILL-' . time();
        $stmt = mysqli_prepare($conn, "INSERT INTO bills (bill_number, campus_id, created_by, status, created_at, updated_at) VALUES (?, ?, ?, 'In Progress', NOW(), NOW())");
        mysqli_stmt_bind_param($stmt, 'sii', $bill_number, $campus_id, $user_id);
        mysqli_stmt_execute($stmt);
        $bill_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        // insert items
        $stmt2 = mysqli_prepare($conn, "INSERT INTO bill_items (bill_id, item_name, quantity, created_at) VALUES (?, ?, ?, NOW())");
        for ($i = 0; $i < count($items); $i++) {
            $item = trim($items[$i]);
            $q = intval($qtys[$i] ?? 0);
            if ($item !== '' && $q > 0) {
                mysqli_stmt_bind_param($stmt2, 'isi', $bill_id, $item, $q);
                mysqli_stmt_execute($stmt2);
            }
        }
        mysqli_stmt_close($stmt2);

        // redirect to billing page (list)
        header('Location: billing.php');
        exit;
    }
}
?>
<?php include './includes/header.php'; ?>

<div class="card p-4 mb-4">
  <h4>Create Bill</h4>
  <?php if ($err): ?><div class="alert alert-danger"><?= esc($err) ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Campus</label>
      <select name="campus_id" class="form-select" required>
        <option value="">Select Campus</option>
        <?php while ($c = mysqli_fetch_assoc($campuses_res)): ?>
          <option value="<?= $c['id'] ?>"><?= esc($c['campus_name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <h6>Items</h6>
    <div id="items-area">
      <div class="row g-2 mb-2">
        <div class="col-md-7"><input type="text" name="item_name[]" class="form-control" placeholder="Item name" required></div>
        <div class="col-md-3"><input type="number" name="quantity[]" class="form-control" min="1" value="1" required></div>
        <div class="col-md-2"><button type="button" class="btn btn-success" onclick="addRow()">+</button></div>
      </div>
    </div>

    <button class="btn btn-primary mt-3">Save Bill</button>
    <a href="billing.php" class="btn btn-secondary mt-3">Cancel</a>
  </form>
</div>

<script>
function addRow(){
  const area = document.getElementById('items-area');
  const div = document.createElement('div');
  div.className = 'row g-2 mb-2';
  div.innerHTML = `
    <div class="col-md-7"><input type="text" name="item_name[]" class="form-control" placeholder="Item name" required></div>
    <div class="col-md-3"><input type="number" name="quantity[]" class="form-control" min="1" value="1" required></div>
    <div class="col-md-2"><button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">−</button></div>
  `;
  area.appendChild(div);
}
</script>

<?php include './includes/footer.php'; ?>
