<?php
session_start();
include 'db.php';

// Vérifier la connexion
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Statistiques
$total_employees = $conn->query("SELECT COUNT(*) AS total FROM employees")->fetch_assoc()['total'];
$total_conges = $conn->query("SELECT COUNT(*) AS total FROM leaves")->fetch_assoc()['total'];
$avg_salary = $conn->query("SELECT AVG(salaire) AS avg_salary FROM employees")->fetch_assoc()['avg_salary'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Statistiques RH</title>
<style>
/* Thème clair */
body { font-family:'Segoe UI',sans-serif; background:#f4f6f9; margin:0; padding:20px; color:#2c3e50; }
.container { max-width:900px; margin:auto; }
h2 { text-align:center; color:#2980b9; margin-bottom:20px; }
.cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:20px; }
.card { background:#fff; padding:25px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); text-align:center; }
.card h3 { font-size:20px; margin-bottom:10px; color:#2980b9; }
.card p { font-size:18px; font-weight:bold; }

/* Thème sombre */
body.dark {background:#1f1f1f; color:#f0f0f0;}
body.dark .card {background:#2c2c2c; color:#f0f0f0;}
body.dark .card h3 {color:#63c0f7;}
.btn-retour { display:inline-block; padding:8px 15px; margin:15px auto; background:#3498db; color:white; text-decoration:none; border-radius:6px; font-size:14px; transition:0.3s; }
body.dark .btn-retour {background:#145173;}
.btn-retour:hover {background:#2980b9;}
</style>
</head>
<body>

<div class="container">
<h2>📊 Statistiques RH</h2>
<div class="cards">
  <div class="card">
    <h3>Total employés</h3>
    <p><?= $total_employees ?></p>
  </div>
  <div class="card">
    <h3>Total congés</h3>
    <p><?= $total_conges ?></p>
  </div>
  <div class="card">
    <h3>Salaire moyen</h3>
    <p><?= number_format($avg_salary,2,',',' ') ?> DA</p>
  </div>
</div>
<div style="text-align:center;">
<a href="dashboard.php" class="btn-retour">⬅ Retour</a>
</div>
</div>

<script>
// Appliquer thème sombre si activé
if(localStorage.getItem('theme')==='dark') document.body.classList.add('dark');
</script>

</body>
</html>

