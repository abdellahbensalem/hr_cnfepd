<?php 
session_start();
include 'db.php';

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);
    $role = $_POST['role']; // admin ou user

    // Vérification mots de passe
    if ($password !== $confirmPassword) {
        $error = "⚠️ Les mots de passe ne correspondent pas.";
    } else {
        // Vérifier si l'utilisateur existe déjà
        $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $error = "⚠️ Nom d'utilisateur déjà pris";
        } else {
            // Hachage du mot de passe
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashedPass, $role);

            if ($stmt->execute()) {
                $success = "✅ Compte créé avec succès. Vous pouvez vous connecter.";
            } else {
                $error = "❌ Erreur lors de la création du compte.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Créer un compte - GRH</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #74ebd5, #9face6);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .register-box {
      width: 420px;
      background: #fff;
      padding: 35px;
      border-radius: 15px;
      box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
      text-align: center;
      animation: fadeIn 0.7s ease;
    }
    .register-box img {
      width: 80px;
      margin-bottom: 15px;
    }
    h2 {
      margin-bottom: 20px;
      color: #2c3e50;
    }
    .input-group {
      margin: 12px 0;
      text-align: left;
      position: relative;
    }
    .input-group label {
      font-size: 14px;
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
    }
    .input-group input, .input-group select {
      width: 100%;
      padding: 10px 20px 10px 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
    }
    .toggle-password {
      position: absolute;
      top: 35px;
      right: 12px;
      cursor: pointer;
      color: #555;
      font-size: 16px;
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
    .message {
      margin-top: 15px;
      padding: 10px;
      border-radius: 8px;
      font-size: 14px;
    }
    .success { background: #e6ffe6; color: #27ae60; }
    .error { background: #ffe6e6; color: #c0392b; }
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
  <div class="register-box">
    <img src="/GRH/images/logo.png" alt="Logo GRH">
    <h2>Créer un compte</h2>

    <?php if (!empty($success)): ?>
      <div class="message success"><?= $success ?></div>
    <?php elseif (!empty($error)): ?>
      <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" onsubmit="return validatePassword()">
      <div class="input-group">
        <label for="username">Nom d'utilisateur :</label>
        <input type="text" name="username" id="username" required>
      </div>

      <div class="input-group">
        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" required>
        <i class="fa-solid fa-eye toggle-password" id="toggleIcon1" onclick="togglePassword('password','toggleIcon1')"></i>
      </div>

      <div class="input-group">
        <label for="confirm_password">Confirmer le mot de passe :</label>
        <input type="password" name="confirm_password" id="confirm_password" required>
        <i class="fa-solid fa-eye toggle-password" id="toggleIcon2" onclick="togglePassword('confirm_password','toggleIcon2')"></i>
      </div>

      <div class="input-group">
        <label for="role">Rôle :</label>
        <select name="role" id="role" required>
          <option value="user">Utilisateur</option>
          <option value="admin">Administrateur</option>
        </select>
      </div>

      <button type="submit" class="btn">Créer le compte</button>
    </form>

    <div class="footer">
      <p>Déjà un compte ? <a href="index.php">Se connecter</a></p>
    </div>
  </div>

  <script>
    function togglePassword(inputId, iconId) {
      const passwordInput = document.getElementById(inputId);
      const toggleIcon = document.getElementById(iconId);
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

    function validatePassword() {
      const pass = document.getElementById("password").value;
      const confirmPass = document.getElementById("confirm_password").value;
      if (pass !== confirmPass) {
        alert("⚠️ Les mots de passe ne correspondent pas !");
        return false;
      }
      return true;
    }
  </script>
</body>
</html>

