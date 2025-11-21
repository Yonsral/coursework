<h2>Manage Posts</h2>
<table class="table">
<thead><tr><th>ID</th><th>Title</th><th>User</th><th>Module</th><th>Created</th><th>Action</th></tr></thead>
<tbody>
<?php foreach($posts as $p): ?>
  <tr>
    <td><?= e($p['post_id']) ?></td>
    <td><?= e($p['title']) ?></td>
    <td><?= e($p['username']) ?></td>
    <td><?= e($p['module_name']) ?></td>
    <td><?= e($p['created_at']) ?></td>
    <td>
      <a class="btn btn-sm btn-primary" href="/post_detail.php?id=<?= e($p['post_id']) ?>">View</a>
      <a class="btn btn-sm btn-warning" href="/edit_post.php?id=<?= e($p['post_id']) ?>">Edit</a>
      <a class="btn btn-sm btn-danger" href="manage_posts.php?delete=<?= e($p['post_id']) ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
  </tr>
<?php endforeach; ?>
</tbody>
</table>
