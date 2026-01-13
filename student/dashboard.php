<?php
// student/dashboard.php
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['student_id'])) { header('Location: /index.php'); exit; }
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Dashboard</title><link href="/assets/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Welcome</h3>
    <div>
      <a class="btn btn-secondary" href="browse-books.php">Browse Books</a>
      <a class="btn btn-danger" id="logoutBtn">Logout</a>
    </div>
  </div>

  <div id="statusAlert"></div>
  <h5>Your active borrowed books</h5>
  <div id="activeList"></div>
</div>

<script>
function escapeHtml(s) {
  return s.replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

async function load() {
  try {
    const s1 = await fetch('../api/status/check-overdue.php', { credentials: 'same-origin' });
    const txt1 = await s1.text();
    let status;
    try { status = JSON.parse(txt1); } catch(e) {
      console.error('check-overdue parse error:', txt1);
      document.getElementById('statusAlert').innerHTML = '<div class="alert alert-warning">Status check failed: <pre>'+escapeHtml(txt1)+'</pre></div>';
    }
    if (status && status.blocked) {
      document.getElementById('statusAlert').innerHTML = '<div class="alert alert-warning">You have overdue books. Please return them first.</div>';
    }
  } catch (err) {
    console.error('status check network error', err);
  }

  try {
    const s2 = await fetch('../api/borrow/my-borrowed.php', { credentials: 'same-origin' });
    const text = await s2.text();
    let data;
    try {
      data = JSON.parse(text);
    } catch (e) {
      console.error('my-borrowed parse error:', text);
      document.getElementById('activeList').innerHTML = '<div class="alert alert-danger">Failed to load borrowed books. Server response:<pre>' + escapeHtml(text) + '</pre></div>';
      return;
    }

    const active = data.active || [];
    if (active.length === 0) {
      document.getElementById('activeList').innerHTML = '<p>No active borrows.</p>';
    } else {
      const html = active.map(a => `<div class="card p-2 mb-2">
        <strong>${a.title}</strong> by ${a.author} <br />
        Borrowed: ${a.borrow_date} • Due: ${a.due_date} • Status: ${a.status}
      </div>`).join('');
      document.getElementById('activeList').innerHTML = html;
    }
  } catch (err) {
    console.error(err);
    document.getElementById('activeList').innerHTML = '<div class="alert alert-danger">Failed to load borrowed books (network).</div>';
  }
}
document.getElementById('logoutBtn').addEventListener('click', async () => {
  await fetch('../api/auth/logout.php', { credentials: 'same-origin' });
  window.location = '../index.php';
});
load();
</script>
</body>
</html>