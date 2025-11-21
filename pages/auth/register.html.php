<h2>Register</h2>
<?php if($errors): ?>
  <div class="alert alert-danger">
    <?php foreach($errors as $e) echo "<div>".e($e)."</div>"; ?>
  </div>
<?php endif; ?>
<form method="post" action="register.php" novalidate>
  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input class="form-control" name="username" required value="<?= e($_POST['username'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input class="form-control" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" type="password" name="password" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input class="form-control" type="password" name="confirm" required>
  </div>
  <button class="btn btn-primary">Register</button>
</form>
