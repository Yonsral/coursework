<h2>Edit Post</h2>
<?php if($errors): ?><div class="alert alert-danger"><?= e(implode('<br>', $errors)) ?></div><?php endif; ?>
<form method="post" action="edit_post.php?id=<?= e($id) ?>" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input class="form-control" name="title" required value="<?= e($_POST['title'] ?? $post['title']) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Module</label>
    <select name="module_id" class="form-select" required>
      <?php foreach($mods as $m): ?>
        <option value="<?= e($m['module_id']) ?>" <?= ($post['module_id']==$m['module_id']) ? 'selected' : '' ?>><?= e($m['module_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Content</label>
    <textarea class="form-control" name="content" rows="6" required><?= e($_POST['content'] ?? $post['content']) ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Image (leave empty to keep current)</label>
    <input type="file" class="form-control" name="image" accept="image/*">
    <?php if($post['image_path']): ?>
      <div class="mt-2"><img src="<?= e($post['image_path']) ?>" style="max-width:200px"></div>
    <?php endif; ?>
  </div>
  <button class="btn btn-primary">Save</button>
</form>
