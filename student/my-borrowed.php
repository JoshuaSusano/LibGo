<?php
// student/my-borrowed.php
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['student_id'])) { header('Location: /index.php'); exit; }
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>My Borrowed</title><link href="/assets/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>
  <div id="list"></div>
</div>
<script>
async function load() {
  try {
    const res = await fetch('../api/borrow/my-borrowed.php', { credentials: 'same-origin' });
    const text = await res.text();
    let data;
    try { data = JSON.parse(text); } catch (e) {
      document.getElementById('list').innerHTML = '<div class="alert alert-danger">Server response:<pre>' + text.replace(/</g,'&lt;') + '</pre></div>';
      return;
    }
    const active = data.active || [];
    if (!active.length) { document.getElementById('list').innerHTML = '<p>No active borrows.</p>'; return; }
    document.getElementById('list').innerHTML = active.map(a=>`
      <div class="card p-2 mb-2">
        <strong>${a.title}</strong> by ${a.author} <br>
        Borrowed: ${a.borrow_date} • Due: ${a.due_date} • <button class="btn btn-sm btn-success ret" data-bid="${a.borrow_id}" data-book="${a.id}">Return</button>
      </div>
    `).join('');

    document.querySelectorAll('.ret').forEach(btn => btn.addEventListener('click', async (e) => {
      const bid = e.target.dataset.bid, book = e.target.dataset.book;
      try {
        const r = await fetch('../api/borrow/return-book.php', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ borrow_id: bid, book_id: book })
        });
        const t = await r.text();
        let d;
        try { d = JSON.parse(t); } catch (e) { alert('Unexpected response: ' + t); return; }
        alert(d.message); if (d.success) load();
      } catch (err) {
        console.error(err); alert('Network error while returning');
      }
    }));
  } catch (err) {
    console.error(err);
    document.getElementById('list').innerHTML = '<div class="alert alert-danger">Failed to load borrowed books.</div>';
  }
}
load();
</script>
</body>
</html>