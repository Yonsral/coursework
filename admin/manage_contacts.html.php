<h2>Contact Messages</h2>
<table class="table">
<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Sent</th><th>Action</th></tr></thead>
<tbody>
<?php foreach($msgs as $m): ?>
  <tr>
    <td><?= e($m['message_id']) ?></td>
    <td><?= e($m['name']) ?></td>
    <td><?= e($m['email']) ?></td>
    <td><?= e($m['message']) ?></td>
    <td><?= e($m['sent_at']) ?></td>
    <td><a class="btn btn-sm btn-danger" href="manage_contacts.php?delete=<?= e($m['message_id']) ?>" onclick="return confirm('Delete?')">Delete</a></td>
  </tr>
<?php endforeach; ?>
</tbody>
</table>
