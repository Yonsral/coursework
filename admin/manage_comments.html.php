<h2>Manage Comments</h2>
<table class="table">
<thead><tr><th>ID</th><th>Post</th><th>User</th><th>Comment</th><th>Created</th><th>Action</th></tr></thead>
<tbody>
<?php foreach($comments as $c): ?>
  <tr>
    <td><?= e($c['comment_id']) ?></td>
    <td><?= e($c['title']) ?></td>
    <td><?= e($c['username']) ?></td>
    <td><?= e($c['comment_text']) ?></td>
    <td><?= e($c['created_at']) ?></td>
    <td><a class="btn btn-sm btn-danger" href="manage_comments.php?delete=<?= e($c['comment_id']) ?>" onclick="return confirm('Delete?')">Delete</a></td>
  </tr>
<?php endforeach; ?>
</tbody>
</table>
