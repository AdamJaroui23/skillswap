<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logged out</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
      background: #f1f5f9;
      color: #0f172a;
      line-height: 1.5;
      min-height: 100vh;
    }

    a { color: #4f46e5; text-decoration: none; }
    a:hover { text-decoration: underline; }

    .auth-page {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    }

    .auth-card {
      background: #ffffff;
      width: 100%;
      max-width: 420px;
      border-radius: 16px;
      padding: 36px 32px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
    }

    .auth-card.center { text-align: center; }

    .auth-card h1 { font-size: 1.6rem; margin-bottom: 6px; }
    .auth-card .subtitle { color: #64748b; margin-bottom: 24px; font-size: 0.95rem; }

    .logout-icon {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: #ede9fe;
      color: #4f46e5;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28px;
      font-weight: 700;
      margin: 0 auto 20px;
    }

    .btn {
      display: inline-block;
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #4f46e5;
      color: #fff;
      font-size: 1rem;
      font-weight: 600;
      font-family: inherit;
      cursor: pointer;
      text-align: center;
      transition: background 0.2s;
    }

    .btn:hover { background: #4338ca; text-decoration: none; }

    .auth-footer {
      text-align: center;
      margin-top: 20px;
      font-size: 0.9rem;
      color: #64748b;
    }

    @media (max-width: 480px) {
      .auth-card { padding: 28px 22px; }
    }
  </style>
</head>
<body>

<div class="auth-page">
  <div class="auth-card center">
    <div class="logout-icon">&#10003;</div>
    <h1>You have been logged out</h1>
    <p class="subtitle">Thanks for visiting. Your session has ended securely.</p>

    <a href="login.php" class="btn">Sign in again</a>

    <p class="auth-footer">
      New here? <a href="register.php">Create an account</a>
    </p>
  </div>
</div>

</body>
</html>