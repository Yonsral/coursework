<h2>Contact Admin</h2>
<?php if($success): ?><div class="alert alert-success">Message sent</div><?php endif; ?>
<?php if($errors): ?><div class="alert alert-danger"><?= e(implode('<br>', $errors)) ?></div><?php endif; ?>
<form method="post" action="pages/contact/contact.php">
  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
  <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
  <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
  <div class="mb-3"><label class="form-label">Message</label><textarea class="form-control" name="message" rows="5" required></textarea></div>
  <button class="btn btn-primary">Send</button>
</form>
