<h2>Manage Modules</h2>
<?php if($errors): ?><div class="alert alert-danger"><?= e(implode('<br>', $errors)) ?></div><?php endif; ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
  <div class="input-group mb-3">
    <input class="form-control" name="module_name" placeholder="New module name">
    <button class="btn btn-primary">Add Module</button>
  </div>
</form>
<table class="table">
  <thead><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead>
  <tbody>
    <?php foreach($modules as $m): ?>
      <tr>
        <td><?= e($m['module_id']) ?></td>
        <td><?= e($m['module_name']) ?></td>
        <td><a class="btn btn-sm btn-danger" href="manage_modules.php?delete=<?= e($m['module_id']) ?>" onclick="return confirm('Delete?')">Delete</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
