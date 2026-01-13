<?php
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['student_id'])) { header('Location: /index.php'); exit; }
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Profile</title><link href="/assets/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>
  <div id="profile"></div>
</div>
<script>
async function load() {
  try {
    const res = await fetch('../api/students/read-profile.php', { credentials: 'same-origin' });
    const text = await res.text();
    let data;
    try { data = JSON.parse(text); } catch (e) { document.getElementById('profile').innerHTML = '<div class="alert alert-danger">Server response: <pre>'+ text.replace(/</g,'&lt;') +'</pre></div>'; return; }
    const p = data.profile || {};
    document.getElementById('profile').innerHTML = `
      <form id="form">
        <div class="mb-2"><input id="first" class="form-control" value="${p.first_name || ''}"></div>
        <div class="mb-2"><input id="last" class="form-control" value="${p.last_name || ''}"></div>
        <div class="mb-2"><input id="email" class="form-control" value="${p.email || ''}"></div>
        <button class="btn btn-primary">Save</button>
      </form>
    `;
    document.getElementById('form').addEventListener('submit', async (e)=> {
      e.preventDefault();
      const res = await fetch('../api/students/update-profile.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ first_name: document.getElementById('first').value, last_name: document.getElementById('last').value, email: document.getElementById('email').value})
      });
      const text = await res.text(); let d; try { d = JSON.parse(text); } catch (err) { alert('Unexpected response: ' + text); return; }
      alert(d.message);
    });
  } catch (err) {
    console.error(err);
    document.getElementById('profile').innerHTML = '<div class="alert alert-danger">Failed to load profile.</div>';
  }
}
load();
</script>
</body>
</html>