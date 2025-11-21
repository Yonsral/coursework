<h2>Create Post</h2>
<?php if($errors): ?><div class="alert alert-danger"><?= e(implode('<br>', $errors)) ?></div><?php endif; ?>
<form method="post" action="add_post.php" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input class="form-control" name="title" required value="<?= e($_POST['title'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Module</label>
    <select name="module_id" class="form-select" required>
      <option value="">Choose</option>
      <?php foreach($mods as $m): ?>
        <option value="<?= e($m['module_id']) ?>" <?= (isset($_POST['module_id']) && $_POST['module_id']==$m['module_id']) ? 'selected' : '' ?>><?= e($m['module_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Content</label>
    <textarea class="form-control" name="content" rows="6" required><?= e($_POST['content'] ?? '') ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Image (optional)</label>
    <input type="file" class="form-control" name="image" accept="image/*">
  </div>
  <button class="btn btn-success">Create</button>
</form>
