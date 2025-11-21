<div class="d-flex mb-3">
  <form class="flex-grow-1 me-2" method="get" action="index.php">
    <div class="input-group">
      <input type="text" class="form-control" name="q" placeholder="Search by keyword" value="<?= e($q) ?>">
      <select name="module" class="form-select" style="max-width:200px">
        <option value="">All modules</option>
        <?php foreach($mods as $m): ?>
          <option value="<?= e($m['module_id']) ?>" <?= $module_filter == $m['module_id'] ? 'selected' : '' ?>><?= e($m['module_name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-outline-secondary">Search</button>
    </div>
  </form>
  <?php if(is_logged_in()): ?>
    <a class="btn btn-primary" href="pages/posts/add_post.php">Create Post</a>
  <?php endif; ?>
</div>

<div class="row">
<?php if(!$posts): ?>
  <div class="col-12"><div class="alert alert-info">No posts available.</div></div>
<?php endif; ?>
<?php foreach($posts as $p): ?>
  <div class="col-md-6 mb-3">
    <div class="card h-100">
      <?php if($p['image_path']): ?>
        <img src="<?= e($p['image_path']) ?>" class="card-img-top" style="max-height:200px; object-fit:cover">
      <?php endif; ?>
      <div class="card-body">
        <h5 class="card-title"><?= e($p['title']) ?></h5>
        <p class="card-text"><?= e(substr($p['content'],0,200)) ?>...</p>
        <p class="card-text"><small class="text-muted">By <?= e($p['username']) ?> in <?= e($p['module_name']) ?> — <?= e($p['created_at']) ?></small></p>
        <a href="pages/posts/post_detail.php?id=<?= e($p['post_id']) ?>" class="btn btn-sm btn-outline-primary">View</a>
        <?php if(is_logged_in() && ($_SESSION['user_id']==$p['user_id'] || is_admin())): ?>
          <a href="pages/posts/edit_post.php?id=<?= e($p['post_id']) ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="pages/posts/delete_post.php?id=<?= e($p['post_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
