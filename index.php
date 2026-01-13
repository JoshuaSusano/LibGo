<?php
// index.php - Login/Register (styled & fixed)
session_start();
if (isset($_SESSION['student_id'])) {
    header('Location: student/dashboard.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Library - Login</title>
  <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f5f7fb; }
    .auth-card { max-width: 920px; margin: 48px auto; }
    .auth-left { background: linear-gradient(135deg,#6c7ae0 0%,#8fd3f4 100%); color: #fff; display:flex; align-items:center; justify-content:center; }
    .auth-left h2 { font-weight:700; }
    @media (max-width: 767px) { .auth-left { display: none; } }
  </style>
</head>
<body>
<div class="container auth-card">
  <div class="card shadow-sm">
    <div class="row g-0">
      <div class="col-md-5 auth-left p-4 text-center">
        <div>
          <h2>Library System</h2>
          <p class="mb-0">Student portal — borrow and return books</p>
        </div>
      </div>

      <div class="col-md-7">
        <div class="card-body p-4">
          <div id="alertArea"></div>

          <!-- Nav tabs -->
          <ul class="nav nav-tabs mb-3" id="authTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="tab-login" data-target="#pane-login" type="button">Login</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-register" data-target="#pane-register" type="button">Register</button>
            </li>
          </ul>

          <!-- Tab panes -->
          <div id="pane-login" class="auth-pane">
            <h5 class="mb-3">Student Login</h5>
            <form id="loginForm" novalidate>
              <div class="mb-3">
                <label class="form-label">Student ID</label>
                <input id="student_id" class="form-control" placeholder="e.g. 2023-00012" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input id="password" type="password" class="form-control" placeholder="Password" required>
              </div>
              <button class="btn btn-primary w-100" type="submit">Log In</button>
            </form>
          </div>

          <div id="pane-register" class="auth-pane d-none">
            <h5 class="mb-3">Create an account</h5>
            <form id="registerForm" novalidate>
              <div class="mb-2">
                <input class="form-control" id="student_id_reg" placeholder="Student ID (unique)" required>
              </div>
              <div class="mb-2">
                <input class="form-control" id="first_name" placeholder="First name" required>
              </div>
              <div class="mb-2">
                <input class="form-control" id="last_name" placeholder="Last name" required>
              </div>
              <div class="mb-2">
                <input class="form-control" id="reg_email" placeholder="Email" type="email" required>
              </div>
              <div class="mb-2">
                <input class="form-control" id="reg_password" placeholder="Password" type="password" required>
              </div>
              <button class="btn btn-success w-100" type="submit">Register</button>
            </form>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<script src="/assets/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const alertArea = document.getElementById('alertArea');
  function showAlert(type, message) {
    alertArea.innerHTML = '<div class="alert alert-'+type+'">' + message + '</div>';
  }

  // Tab switching
  const tabLogin = document.getElementById('tab-login');
  const tabRegister = document.getElementById('tab-register');
  const paneLogin = document.getElementById('pane-login');
  const paneRegister = document.getElementById('pane-register');

  function showPane(pane) {
    paneLogin.classList.add('d-none');
    paneRegister.classList.add('d-none');
    pane.classList.remove('d-none');
  }

  tabLogin.addEventListener('click', () => { tabLogin.classList.add('active'); tabRegister.classList.remove('active'); showPane(paneLogin); alertArea.innerHTML=''; });
  tabRegister.addEventListener('click', () => { tabRegister.classList.add('active'); tabLogin.classList.remove('active'); showPane(paneRegister); alertArea.innerHTML=''; });

  // Safe JSON parse
  const safeParse = (text) => { try { return JSON.parse(text || '{}'); } catch { return null; } };

  // LOGIN
  const loginForm = document.getElementById('loginForm');
  loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const student_id = document.getElementById('student_id').value.trim();
    const password = document.getElementById('password').value;
    if (!student_id || !password) { showAlert('warning', 'Please fill Student ID and password'); return; }
    try {
      const res = await fetch('api/auth/login.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ student_id, password })
      });
      const text = await res.text();
      const data = safeParse(text);
      if (data && data.success) {
        // redirect on success
        window.location.href = 'student/dashboard.php';
      } else {
        showAlert('danger', data?.message || 'Invalid credentials');
      }
    } catch (err) {
      showAlert('danger', 'Network error. Please try again.');
      console.error(err);
    }
  });

  // REGISTER
  const registerForm = document.getElementById('registerForm');
  registerForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const payload = {
      student_id: document.getElementById('student_id_reg').value.trim(),
      first_name: document.getElementById('first_name').value.trim(),
      last_name: document.getElementById('last_name').value.trim(),
      email: document.getElementById('reg_email').value.trim(),
      password: document.getElementById('reg_password').value
    };
    // basic client validation
    if (!payload.student_id || !payload.first_name || !payload.last_name || !payload.email || !payload.password) {
      showAlert('warning', 'All registration fields are required');
      return;
    }
    try {
      const res = await fetch('api/auth/register.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const text = await res.text();
      const data = safeParse(text);
      showAlert(data?.success ? 'success' : 'danger', data?.message || 'Registration failed');
      if (data?.success) {
        // switch to login tab so user can sign in
        tabLogin.click();
      }
    } catch (err) {
      showAlert('danger', 'Network error. Please try again.');
      console.error(err);
    }
  });
});
</script>
</body>
</html>