<h2>Admin Dashboard</h2>
<div class="row">
  <div class="col-md-3"><div class="card p-3"><h4><?= e($total_users) ?></h4><p>Users</p></div></div>
  <div class="col-md-3"><div class="card p-3"><h4><?= e($total_posts) ?></h4><p>Posts</p></div></div>
  <div class="col-md-3"><div class="card p-3"><h4><?= e($total_modules) ?></h4><p>Modules</p></div></div>
  <div class="col-md-3"><div class="card p-3"><h4><?= e($total_contacts) ?></h4><p>Contacts</p></div></div>
</div>
<hr>
<p><a href="/admin/manage_users.php" class="btn btn-sm btn-outline-primary">Manage Users</a>
<a href="/admin/manage_posts.php" class="btn btn-sm btn-outline-primary">Manage Posts</a>
<a href="/admin/manage_modules.php" class="btn btn-sm btn-outline-primary">Manage Modules</a>
<a href="/admin/manage_comments.php" class="btn btn-sm btn-outline-primary">Manage Comments</a>
<a href="/admin/manage_contacts.php" class="btn btn-sm btn-outline-primary">Manage Contacts</a>
</p>
