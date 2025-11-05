<?php
// login.php
require_once './config/db.php';
require_once './includes/functions.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Provide email and password.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, password, name, role, email FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            // set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['name'] = $user['name'] ?? '';
            $_SESSION['role'] = $user['role'] ?? 'user';
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid password.';
        }
    }
}
?>
<?php include './includes/header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card mt-4 shadow-sm">
      <div class="card-body">
        <h4 class="card-title mb-3">Login</h4>
        <?php if ($error): ?><div class="alert alert-danger"><?php echo esc($error); ?></div><?php endif; ?>
        <form method="post">
          <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
          <button class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include './includes/footer.php'; ?>
