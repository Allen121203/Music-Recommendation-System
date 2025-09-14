<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';
requireLogin();
if ($_SESSION['role'] !== 'superadmin') { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Superadmin Dashboard - Recostify</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <!-- REQUIRED: Bootstrap JS bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="d-flex">
  <div class="sidebar p-3">
    <h3>SUPERADMIN</h3>
    <ul class="nav flex-column mt-3">
      <li><a class="nav-link" href="logout.php" onclick="return confirm('Logout?')">🚪 Logout</a></li>
    </ul>
  </div>
  <div class="flex-fill p-3">
    <div class="d-flex justify-content-between align-items-center">
      <h4 class="mb-0">Manage Admin Accounts</h4>
      <button class="btn btn-primary" id="newAdminBtn">+ New Admin</button>
    </div>
    <div id="adminList" class="mt-3"></div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="adminModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content"></div></div>
</div>

<script>
function loadAdmins() {
  $.post('ajax/superadmin_actions.php', { action: 'list_admins' }, function (data) {
    let html = '<table class="table table-bordered table-sm align-middle"><thead><tr><th>Name</th><th>Email</th><th>Username</th><th width="140">Actions</th></tr></thead><tbody>';
    data.forEach(a => {
      html += `
        <tr>
          <td>${a.name}</td>
          <td>${a.email || ''}</td>
          <td>${a.username || ''}</td>
          <td class="d-flex gap-1">
            <button class="btn btn-secondary btn-sm editAdmin" data-id="${a.id}">Edit</button>
            <button class="btn btn-danger btn-sm delAdmin" data-id="${a.id}">Delete</button>
          </td>
        </tr>`;
    });
    html += '</tbody></table>';
    $('#adminList').html(html);
  }, 'json');
}

$(function () {
  loadAdmins();

  if (!window.bootstrap) {
    console.error('Bootstrap bundle not loaded.');
    return;
  }
  const adminModalEl = document.getElementById('adminModal');
  let adminModal = new bootstrap.Modal(adminModalEl);

  // Create Admin
  $('#newAdminBtn').on('click', function () {
    $('#adminModal .modal-content').html(`
      <div class="modal-header">
        <h5 class="modal-title">Create Admin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="adminErr" class="alert alert-danger d-none"></div>
        <form id="createAdminForm">
          <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
          <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
          <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
          <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
          <button class="btn btn-primary w-100">Create</button>
        </form>
      </div>
    `);
    adminModal.show();
  });

  // Submit Create
  $(document).on('submit', '#createAdminForm', function (e) {
    e.preventDefault();
    const $form = $(this);
    $.post('ajax/superadmin_actions.php', $form.serialize() + '&action=create_admin', function (res) {
      if (res && res.success) {
        adminModal.hide(); loadAdmins();
      } else {
        $('#adminErr').text(res?.error || 'Failed to create admin.').removeClass('d-none');
      }
    }, 'json');
  });

  // NEW: Open Edit modal (prefill)
  $(document).on('click', '.editAdmin', function () {
    const id = $(this).data('id');
    $.post('ajax/superadmin_actions.php', { action: 'get_admin', id }, function (admin) {
      if (!admin || !admin.id) return;
      $('#adminModal .modal-content').html(`
        <div class="modal-header">
          <h5 class="modal-title">Edit Admin</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div id="adminEditErr" class="alert alert-danger d-none"></div>
          <form id="editAdminForm">
            <input type="hidden" name="id" value="${admin.id}">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control mb-2" value="${admin.name ?? ''}" required>
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-2" value="${admin.email ?? ''}" required>
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control mb-2" value="${admin.username ?? ''}" required>
            <label class="form-label">Password <span class="text-muted">(leave blank to keep current)</span></label>
            <input type="password" name="password" class="form-control mb-3" placeholder="New password (optional)">
            <button class="btn btn-primary w-100">Save Changes</button>
          </form>
        </div>
      `);
      adminModal.show();
    }, 'json');
  });

  // NEW: Submit Edit
  $(document).on('submit', '#editAdminForm', function (e) {
    e.preventDefault();
    const data = $(this).serialize() + '&action=update_admin';
    $.post('ajax/superadmin_actions.php', data, function (res) {
      if (res && res.success) {
        adminModal.hide(); loadAdmins();
      } else {
        $('#adminEditErr').text(res?.error || 'Failed to update admin.').removeClass('d-none');
      }
    }, 'json');
  });

  // Delete Admin
  $(document).on('click', '.delAdmin', function () {
    if (!confirm('Delete this admin?')) return;
    $.post('ajax/superadmin_actions.php', { action: 'delete_admin', id: $(this).data('id') }, function (res) {
      if (res && res.success) loadAdmins();
    }, 'json');
  });
});
</script>
</body>
</html>
