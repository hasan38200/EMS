<?php
require_once './includes/functions.php';
require_login();
require_once './config/db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $role = trim($_POST['role'] ?? 'user');

    if ($email && $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (email,password,name,role,created_at,updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
        mysqli_stmt_bind_param($stmt, 'ssss', $email, $hash, $name, $role);
        if (mysqli_stmt_execute($stmt)) {
            $msg = 'User created.';
        } else {
            $msg = 'Error: ' . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        $msg = 'Provide email and password.';
    }
}

$res = mysqli_query($conn, "SELECT id,email,name,role,created_at FROM users ORDER BY id DESC");
?>
<?php include './includes/header.php'; ?>
<div class="card p-4">
  <h4>Manage Users</h4>
  <?php if ($msg): ?><div class="alert alert-info"><?= esc($msg) ?></div><?php endif; ?>
  <form method="post" class="row g-2 mb-3">
    <div class="col-md-4"><input name="email" class="form-control" placeholder="Email" required></div>
    <div class="col-md-3"><input name="password" type="password" class="form-control" placeholder="Password" required></div>
    <div class="col-md-3"><input name="name" class="form-control" placeholder="Full name"></div>
    <div class="col-md-2">
      <select name="role" class="form-select">
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>
    </div>
  </form>

  <table class="table">
    <thead><tr><th>ID</th><th>Email</th><th>Name</th><th>Role</th><th>Created</th></tr></thead>
    <tbody>
      <?php while ($u = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?= (int)$u['id'] ?></td>
          <td><?= esc($u['email']) ?></td>
          <td><?= esc($u['name']) ?></td>
          <td><?= esc($u['role']) ?></td>
          <td><?= $u['created_at'] ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include './includes/footer.php'; ?>
