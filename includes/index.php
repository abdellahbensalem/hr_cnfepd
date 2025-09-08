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

        // ✅ Vérification sécurisée du mot de passe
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
  <!-- Font Awesome pour les icônes -->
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
    }
    .login-box {
      width: 380px;
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
      text-align: center;
      animation: fadeIn 0.7s ease;
    }
    .login-box h2 {
      margin-bottom: 25px;
      color: #2c3e50;
      font-weight: bold;
    }
    .login-box img {
      width: 80px;
      margin-bottom: 15px;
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
    .toggle-password:hover {
      color: #2980b9;
    }
    .btn {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      background: #2980b9;
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }
    .btn:hover {
      background: #1f6391;
    }
    .error {
      margin-top: 15px;
      padding: 10px;
      border-radius: 8px;
      background: #ffe6e6;
      color: #c0392b;
      font-size: 14px;
    }
    .footer {
      margin-top: 20px;
      font-size: 13px;
      color: #888;
    }
    .footer a {
      color: #2980b9;
      text-decoration: none;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="login-box">
    <img src="https://cdn-icons-png.flaticon.com/512/295/295128.png" alt="Logo GRH">
    <h2>Connexion GRH</h2>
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
      <p>Pas de compte ? <a href="#">Contactez l’administrateur</a></p>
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
  </script>
</body>
</html>




