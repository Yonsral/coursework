<div class="card mb-3">
  <?php if($post['image_path']): ?>
    <img src="<?= e($post['image_path']) ?>" class="card-img-top" style="max-height:400px;object-fit:cover">
  <?php endif; ?>
  <div class="card-body">
    <h3><?= e($post['title']) ?></h3>
    <p class="text-muted">By <?= e($post['username']) ?> in <?= e($post['module_name']) ?> — <?= e($post['created_at']) ?></p>
    <p><?= nl2br(e($post['content'])) ?></p>
  </div>
</div>

<h5>Comments</h5>
<?php foreach($comments as $c): ?>
  <div class="border rounded p-2 mb-2">
    <strong><?= e($c['username']) ?></strong> <small class="text-muted"><?= e($c['created_at']) ?></small>
    <p><?= nl2br(e($c['comment_text'])) ?></p>
    <?php if(is_logged_in() && ($_SESSION['user_id']==$c['user_id'] || is_admin())): ?>
      <a href="/admin/manage_comments.php?delete=<?= e($c['comment_id']) ?>" class="text-danger">Delete</a>
    <?php endif; ?>
  </div>
<?php endforeach; ?>

<?php if(is_logged_in()): ?>
  <?php if($errors): ?>
    <div class="alert alert-danger"><?= e(implode('<br>', $errors)) ?></div>
  <?php endif; ?>
  <form method="post" action="post_detail.php?id=<?= e($id) ?>">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <div class="mb-3">
      <textarea name="comment_text" class="form-control" rows="3" required></textarea>
    </div>
    <button class="btn btn-primary">Post Comment</button>
  </form>
<?php else: ?>
  <div class="alert alert-info">You need to <a href="../auth/login.php">login</a> to comment.</div>
<?php endif; ?>
