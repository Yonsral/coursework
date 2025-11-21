<h2>Login</h2>
<?php if(isset($_GET['registered'])): ?>
  <div class="alert alert-success">Registration successful. Please login.</div>
<?php endif; ?>
<?php if($errors): ?>
  <div class="alert alert-danger"><?= e(implode('<br>', $errors)) ?></div>
<?php endif; ?>
<form method="post" action="login.php">
  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input class="form-control" name="email" type="email" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" name="password" type="password" required>
  </div>
  <button class="btn btn-primary">Login</button>
</form>
