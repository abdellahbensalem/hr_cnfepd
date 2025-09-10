<?php 
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    $sql = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $sql->bind_param("s", $user);
    $sql->execute();
    $res = $sql->get_result();

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();

        if (password_verify($pass, $row['password'])) {
            $_SESSION['user'] = $row;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "⚠️ Mot de passe incorrect";
        }
    } else {
        $error = "⚠️ Utilisateur introuvable";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion - GRH</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * {margin:0; padding:0; box-sizing:border-box;}
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #74ebd5, #9face6);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.3s;
    }
    body.dark {
      background: linear-gradient(135deg, #1c1c1c, #2c3e50);
      color: #f0f0f0;
    }
    .login-box {
      width: 400px;
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
      text-align: center;
      animation: fadeIn 0.8s ease;
      transition: background 0.3s, color 0.3s;
    }
    body.dark .login-box {
      background: #2c3e50;
      color: #f0f0f0;
    }
    .logo {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 20px;
    }
    .logo img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #2980b9;
      padding: 5px;
      background: #f4f6f9;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
    body.dark .logo img {
      background: #1c1c1c;
    }
    .logo h1 {
      margin-top: 15px;
      font-size: 20px;
      font-weight: bold;
    }
    .logo span {
      font-size: 14px;
      color: #7f8c8d;
    }
    body.dark .logo span {
      color: #bbb;
    }
    .input-group {
      position: relative;
      margin: 15px 0;
    }
    .input-group input {
      width: 100%;
      padding: 12px 40px 12px 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      font-size: 15px;
      transition: all 0.3s;
    }
    body.dark .input-group input {
      background: #444;
      border: 1px solid #777;
      color: #fff;
    }
    .input-group input:focus {
      border-color: #2980b9;
      box-shadow: 0 0 8px rgba(41, 128, 185, 0.3);
    }
    .toggle-password {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 16px;
      color: #555;
    }
    body.dark .toggle-password {
      color: #ddd;
    }
    .btn {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      background: linear-gradient(135deg, #2980b9, #3498db);
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: transform 0.2s, background 0.3s;
    }
    .btn:hover {
      background: linear-gradient(135deg, #1f6391, #2471a3);
      transform: scale(1.03);
    }
    .error {
      margin-top: 15px;
      padding: 10px;
      border-radius: 8px;
      background: #ffe6e6;
      color: #c0392b;
      font-size: 14px;
    }
    body.dark .error {
      background: #ffcccc;
      color: #900;
    }
    .footer {
      margin-top: 20px;
      font-size: 13px;
      color: #888;
    }
    body.dark .footer {
      color: #bbb;
    }
    .footer a {
      color: #2980b9;
      text-decoration: none;
      font-weight: bold;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    .theme-toggle {
      position: absolute;
      top: 20px;
      right: 20px;
      cursor: pointer;
      font-size: 20px;
      color: #fff;
    }
    body.dark .theme-toggle {
      color: #f1c40f;
    }
  </style>
</head>
<body>
  <!-- 🌙 Toggle Dark Mode -->
  <i class="fa-solid fa-moon theme-toggle" id="themeToggle"></i>

  <div class="login-box">
    <div class="logo">
      <img src="/GRH/images/logo.png" alt="Logo GRH">
      <h1>GRH</h1>
      <span>Gestion des Ressources Humaines</span>
    </div>

    <?php if (!empty($error)): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="input-group">
        <input type="text" name="username" placeholder="Nom d'utilisateur" required>
      </div>
      <div class="input-group">
        <input type="password" name="password" id="password" placeholder="Mot de passe" required>
        <i class="fa-solid fa-eye toggle-password" id="toggleIcon" onclick="togglePassword()"></i>
      </div>
      <button type="submit" class="btn">Se connecter</button>
    </form>

    <div class="footer">
      <p>Pas de compte ? <a href="register.php">Créer un nouveau compte</a></p>
    </div>
  </div>

  <script>
    function togglePassword() {
      const passwordInput = document.getElementById("password");
      const toggleIcon = document.getElementById("toggleIcon");
      if (passwordInput.type === "password") {
        passwordInput.type = "text";
        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
      } else {
        passwordInput.type = "password";
        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");
      }
    }

    // 🌙 Toggle Dark/Light Mode
    const themeToggle = document.getElementById("themeToggle");
    themeToggle.addEventListener("click", () => {
      document.body.classList.toggle("dark");
      if (document.body.classList.contains("dark")) {
        themeToggle.classList.remove("fa-moon");
        themeToggle.classList.add("fa-sun");
      } else {
        themeToggle.classList.remove("fa-sun");
        themeToggle.classList.add("fa-moon");
      }
    });
  </script>
</body>
</html>





