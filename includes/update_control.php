<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Contrôle des mises à jour</title>
<style>
body { font-family:'Segoe UI',sans-serif; background:#f4f6f9; margin:0; padding:20px; }
.container { max-width:600px; margin:auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); text-align:center; }
h2 { color:#2980b9; }
.btn { display:block; width:100%; margin:10px 0; padding:12px; font-size:16px; border:none; border-radius:8px; cursor:pointer; transition:0.3s; }
.auto { background:#2ecc71; color:white; }
.manual { background:#f39c12; color:white; }
.cancel { background:#e74c3c; color:white; }
.btn:hover { opacity:0.85; }
</style>
</head>
<body>
<div class="container">
  <h2>⚙️ Contrôle des mises à jour</h2>
  <form action="update_hr.php" method="GET">
    <button class="btn auto" type="submit">✅ Appliquer les mises à jour automatiques</button>
  </form>
  <form action="manage_employee.php" method="GET">
    <button class="btn manual" type="submit">✏️ Gérer les employés manuellement</button>
  </form>
  <form action="dashboard.php" method="GET">
    <button class="btn cancel" type="submit">❌ Annuler et revenir au Dashboard</button>
  </form>
</div>
</body>
</html>
