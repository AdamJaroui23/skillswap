<?php 
require __DIR__.('/../config/db.php');

$information = [
  'name'=>'',
  'email'=>''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $information['name'] = trim($_POST['name']);
  $information['email'] = trim($_POST['email']);
  $hashed_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = 'membre';

  $stmt = $pdo->prepare('INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (:name, :email, :hashed_pass, :role)');

  $stmt->bindParam(':name', $information['name'], PDO::PARAM_STR);
  $stmt->bindParam(':email', $information['email'], PDO::PARAM_STR);
  $stmt->bindParam(':hashed_pass', $hashed_pass, PDO::PARAM_STR);
  $stmt->bindParam(':role', $role , PDO::PARAM_STR);

  $stmt->execute();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      background: #f2f4f7;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .card {
      background: #ffffff;
      width: 100%;
      max-width: 380px;
      padding: 36px 32px;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }

    h1 {
      font-size: 24px;
      color: #222;
      text-align: center;
      margin-bottom: 6px;
    }

    .subtitle {
      font-size: 14px;
      color: #777;
      text-align: center;
      margin-bottom: 28px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    label {
      display: block;
      font-size: 14px;
      color: #444;
      margin-bottom: 6px;
      font-weight: bold;
    }

    input {
      width: 100%;
      padding: 11px 12px;
      font-size: 15px;
      border: 1px solid #ccd1d9;
      border-radius: 8px;
      outline: none;
      transition: border-color 0.2s;
    }

    input:focus {
      border-color: #4a7cf6;
    }

    button {
      width: 100%;
      padding: 12px;
      margin-top: 8px;
      font-size: 16px;
      font-weight: bold;
      color: #ffffff;
      background: #4a7cf6;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.2s;
    }

    button:hover {
      background: #3864d6;
    }

    .footer {
      margin-top: 22px;
      text-align: center;
      font-size: 14px;
      color: #777;
    }

    .footer a {
      color: #4a7cf6;
      text-decoration: none;
      font-weight: bold;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    .error-list {
      margin-bottom: 18px;
      padding: 12px;
      color: #8b1d1d;
      background: #fff1f1;
      border: 1px solid #ffd0d0;
      border-radius: 8px;
    }

    .error-list p + p {
      margin-top: 6px;
    }
  </style>
</head>
<body>
  <main class="card">
    <h1>Create an account</h1>
    <p class="subtitle">Fill in the details below to get started</p>

    <form action="" method="POST">
      <div class="form-group">
        <label for="name">Full name</label>
        <input type="text" id="name" name="name" placeholder="John Doe" required>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Create a password" minlength="8" required>
      </div>

      <button type="submit">Sign Up</button>
    </form>

    <p class="footer">Already have an account? <a href="#">Log in</a></p>
  </main>
</body>
</html>