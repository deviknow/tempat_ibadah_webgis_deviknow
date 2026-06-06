<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['login'])) {

  $username = $_POST['username'];
  $password = md5($_POST['password']);

  $query = pg_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

  $cek = pg_num_rows($query);

  $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
  echo "Query: " . $query . "<br>";
  echo "Username: " . $username . "<br>";
  echo "Password MD5: " . $password . "<br>";

  $result = pg_query($conn, $query);
  $cek = pg_num_rows($result);
  echo "Jumlah hasil: " . $cek . "<br>";

  if ($cek > 0) {

    $_SESSION['admin'] = $username;

    header("Location: dashboard/index.php");
    exit;
  } else {

    echo "
        <script>
            alert('Username atau Password salah!');
        </script>
        ";
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <title>Login Admin</title>

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial;
      background: #f5f5f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-box {
      width: 350px;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #0f172a;
    }

    .input-group {
      margin-bottom: 20px;
    }

    .input-group label {
      display: block;
      margin-bottom: 8px;
    }

    .input-group input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-sizing: border-box;
    }

    .btn-login {
      width: 100%;
      padding: 12px;
      background: #0f172a;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
    }

    .btn-login:hover {
      background: #1e293b;
    }

    .back {
      text-align: center;
      margin-top: 15px;
    }

    .back a {
      color: #0f172a;
      text-decoration: none;
    }
  </style>

</head>

<body>

  <div class="login-box">

    <h2>Login Admin</h2>

    <form method="POST">

      <div class="input-group">
        <label>Username</label>
        <input type="text" name="username" required>
      </div>

      <div class="input-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>

      <button type="submit" name="login" class="btn-login">
        Login
      </button>

    </form>

    <div class="back">
      <a href="index.php">
        ← Kembali ke Website
      </a>
    </div>

  </div>

</body>

</html>