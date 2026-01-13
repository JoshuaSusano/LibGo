<?php
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['student_id'])) { header('Location: /index.php'); exit; }
$studentIdForJs = htmlspecialchars($_SESSION['student_id'] ?? '', ENT_QUOTES);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Browse Books</title>
  <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
  <style>.book-card{margin-bottom:.75rem}</style>
</head>
<body class="p-4">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Browse Books</h3>
    <div>
      <a class="btn btn-secondary" href="dashboard.php">Dashboard</a>
      <a class="btn btn-outline-secondary" href="my-borrowed.php">My Borrowed</a>
    </div>
  </div>

  <div class="mb-3">
    <input id="searchInput" class="form-control" placeholder="Search by title, author or ISBN">
  </div>

  <div id="blockedAlert"></div>
  <div id="booksList">Loading books...</div>
</div>

<!-- (Modal removed — using `borrow-form.php` redirect instead) -->

<!-- Use a relative path so the asset resolves when this page is under /student/ -->
<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script>
const STUDENT_ID = '<?php echo $studentIdForJs; ?>';

function escapeHtml(s){ return (s+'').replace(/[&<>"']/g,(c)=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

let searchTimer = null;

// load() fetches books (optionally with query) and shows them
async function load(q='') {
  document.getElementById('booksList').innerHTML = 'Loading...';
  try {
    // Check blocked
    try {
      const statusResp = await fetch('../api/status/check-overdue.php', { credentials: 'same-origin' });
      const statusText = await statusResp.text();
      let statusObj = null;
      try { statusObj = JSON.parse(statusText); } catch {}
      const blocked = statusObj && statusObj.blocked;
      if (blocked) document.getElementById('blockedAlert').innerHTML = '<div class="alert alert-warning">You have overdue books. Please return them first.</div>';
      else document.getElementById('blockedAlert').innerHTML = '';
    } catch (err) {
      console.warn('status check failed', err);
    }

    // fetch books (with optional query)
    const url = '../api/books/read.php' + (q ? '?q=' + encodeURIComponent(q) : '');
    const res = await fetch(url, { credentials: 'same-origin' });
    const text = await res.text();
    let data;
    try { data = JSON.parse(text); } catch (e) {
      document.getElementById('booksList').innerHTML = '<div class="alert alert-danger">Server error loading books.</div>';
      console.error('books raw response:', text);
      return;
    }

    const books = data.books || [];
    if (!books.length) {
      document.getElementById('booksList').innerHTML = '<p>No books match your search.</p>';
      return;
    }

    // render book cards
    const html = books.map(book => `
      <div class="card book-card p-2">
        <div class="d-flex justify-content-between">
          <div>
            <strong>${escapeHtml(book.title)}</strong><br/>
            <small class="text-muted">by ${escapeHtml(book.author)} — ISBN: ${escapeHtml(book.isbn || '')}</small><br/>
            <span>Available: ${book.available_copies}</span>
          </div>
          <div>
            <button class="btn btn-primary btn-borrow" data-id="${book.id}" ${book.available_copies <= 0 ? 'disabled' : ''}>Borrow</button>
          </div>
        </div>
      </div>
    `).join('');
    document.getElementById('booksList').innerHTML = html;

    // attach click handlers that navigate to borrow form
    document.querySelectorAll('.btn-borrow').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        // navigate to the borrow form which auto-fills Book ID and Student ID
        window.location.href = `borrow-form.php?book_id=${encodeURIComponent(id)}`;
      });
    });

  } catch (err) {
    console.error(err);
    document.getElementById('booksList').innerHTML = '<div class="alert alert-danger">Network error loading books.</div>';
  }
}

// search input with debounce
const input = document.getElementById('searchInput');
input.addEventListener('input', () => {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => { load(input.value.trim()); }, 300);
});

// initial load
load();
</script>
</body>
</html>