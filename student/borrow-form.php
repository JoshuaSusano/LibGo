<?php
// student/borrow-form.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
if (!isset($_SESSION['student_id'])) { header('Location: /index.php'); exit; }

$book_id = intval($_GET['book_id'] ?? 0);
$book = null;
if ($book_id) {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch();
    if (!$book) { header('Location: browse-books.php'); exit; }
}
$student_id = htmlspecialchars($_SESSION['student_id'], ENT_QUOTES);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Borrow Book</title><link href="/assets/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <a href="browse-books.php" class="btn btn-secondary mb-3">Back</a>
  <h4>Borrow Book</h4>

  <div id="alert"></div>

  <form id="borrowForm">
    <div class="mb-3">
      <label class="form-label">Book</label>
      <input class="form-control" value="<?php echo htmlspecialchars($book['title'] ?? ''); ?>" readonly>
    </div>

    <div class="mb-3">
      <label class="form-label">Book ID</label>
      <input id="book_id" class="form-control" value="<?php echo $book_id; ?>" readonly>
    </div>

    <div class="mb-3">
      <label class="form-label">Student ID</label>
      <input id="student_id" class="form-control" value="<?php echo $student_id; ?>" readonly>
    </div>

    <div class="mb-3">
      <label class="form-label">Borrow date</label>
      <input id="borrow_date" type="date" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Due date</label>
      <input id="due_date" type="date" class="form-control" readonly>
    </div>

    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" id="agreement">
      <label class="form-check-label">I agree to return the book in full condition and accept responsibility for loss/damage.</label>
    </div>

    <button id="submitBtn" class="btn btn-primary" type="submit" disabled>Confirm Borrow</button>
  </form>
</div>

<script>
(function(){
  const borrowDateInput = document.getElementById('borrow_date');
  const dueDateInput = document.getElementById('due_date');
  const agreement = document.getElementById('agreement');
  const submitBtn = document.getElementById('submitBtn');

  const today = new Date().toISOString().slice(0,10);
  borrowDateInput.value = today;
  function computeDue() {
    const b = borrowDateInput.value;
    const d = new Date(b);
    d.setDate(d.getDate() + 7);
    dueDateInput.value = d.toISOString().slice(0,10);
  }
  computeDue();

  borrowDateInput.addEventListener('change', computeDue);
  agreement.addEventListener('change', () => { submitBtn.disabled = !agreement.checked; });

  document.getElementById('borrowForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const book_id = document.getElementById('book_id').value;
    const borrow_date = borrowDateInput.value;
    const agreed = agreement.checked;
    if (!agreed) { document.getElementById('alert').innerHTML = '<div class="alert alert-danger">You must agree to the terms.</div>'; return; }

    try {
      const res = await fetch('../api/borrow/borrow-book.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ book_id: book_id, borrow_date: borrow_date, agreed: true })
      });
      const text = await res.text();
      const data = (() => { try { return JSON.parse(text); } catch { return null; } })();
      if (data && data.success) {
        window.location.href = 'my-borrowed.php';
      } else {
        document.getElementById('alert').innerHTML = '<div class="alert alert-danger">' + (data?.message || 'Borrow failed') + '</div>';
      }
    } catch (err) {
      document.getElementById('alert').innerHTML = '<div class="alert alert-danger">Network error</div>';
      console.error(err);
    }
  });
})();
</script>
</body>
</html>