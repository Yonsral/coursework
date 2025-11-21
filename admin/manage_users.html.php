<h2>Manage Users</h2>
<table class="table">
  <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th>Action</th></tr></thead>
  <tbody>
    <?php foreach($users as $u): ?>
      <tr>
        <td><?= e($u['user_id']) ?></td>
        <td><?= e($u['username']) ?></td>
        <td><?= e($u['email']) ?></td>
        <td><?= e($u['role']) ?></td>
        <td><?= e($u['created_at']) ?></td>
        <td><a class="btn btn-sm btn-danger" href="manage_users.php?delete=<?= e($u['user_id']) ?>" onclick="return confirm('Delete?')">Delete</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
