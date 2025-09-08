<?php
session_start();
include 'db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Récupérer les informations sécurisées
$prenom = $user['prenom'] ?? 'Utilisateur';
$nom = $user['nom'] ?? '';
$role = $user['role'] ?? 'employe'; // rôle par défaut

?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau de bord - GRH</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {margin:0; font-family:'Segoe UI',sans-serif; display:flex; background:#f4f6f9;}
body.dark {background:#1e1e2f; color:#eee;}
.sidebar {
  width:220px; padding:20px; height:100vh; position:fixed;
  background:#2980b9; color:white;
}
body.dark .sidebar {background:#21233c;}
.sidebar h2 {text-align:center; margin-bottom:30px;}
.sidebar a {
  display:block; color:white; padding:12px; margin:8px 0; text-decoration:none; border-radius:6px;
}
.sidebar a:hover {background:#3498db;}
body.dark .sidebar a:hover {background:#3a3c5a;}
.main {margin-left:240px; padding:20px; width:100%;}
h1 {color:#2980b9;}
body.dark h1 {color:#9face6;}
.cards {display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px; margin-top:20px;}
.card {
  background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);
  text-align:center; transition:0.3s; cursor:pointer; text-decoration:none; color:black; display:block;
}
body.dark .card {background:#2b2b3a; color:#eee;}
.card:hover {transform:translateY(-5px); background:#f9fbff;}
body.dark .card:hover {background:#3a3c5a;}
.card i {font-size:40px; color:#2980b9; margin-bottom:10px;}
.card h3 {margin:10px 0;}
.theme-toggle {margin-top:20px; cursor:pointer; display:inline-block; padding:8px 15px; background:#3498db; color:white; border-radius:6px; text-decoration:none;}
</style>
</head>
<body>

<div class="sidebar">
  <h2>📊 GRH</h2>
  <?php if($role==='admin'): ?>
  <a href="employees.php"><i class="fa fa-users"></i> Employés</a>
  <a href="leave_request.php"><i class="fa fa-calendar"></i> Congés</a>
  <a href="salaries.php"><i class="fa fa-money-bill"></i> Salaires</a>
  <a href="stats.php"><i class="fa fa-chart-bar"></i> Statistiques</a>
  <a href="settings.php"><i class="fa fa-cog"></i> Paramètres</a>
  <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Déconnexion</a>
  <a class="theme-toggle" onclick="toggleTheme()">🌙 Mode sombre</a>
  <?php else: ?>
    <a href="leave_request.php"><i class="fa fa-calendar"></i> Congés</a>
    <a href="settings.php"><i class="fa fa-cog"></i> Paramètres</a>
  <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Déconnexion</a>
  <a class="theme-toggle" onclick="toggleTheme()">🌙 Mode sombre</a>
    <?php endif; ?>
</div>

<div class="main">
  <h1>Bienvenue <?= htmlspecialchars($prenom . ' ' . $nom) ?></h1>
  <div class="cards">
    <?php if($role==='admin'): ?>
      <a href="employees.php" class="card"><i class="fa fa-users"></i><h3>Employés</h3><p>Gérer et consulter les employés</p></a>
      <a href="leave_request.php" class="card"><i class="fa fa-calendar"></i><h3>Congés</h3><p>Suivi des demandes de congés</p></a>
      <a href="salaries.php" class="card"><i class="fa fa-money-bill"></i><h3>Salaires</h3><p>Gestion des salaires et primes</p></a>
      <a href="stats.php" class="card"><i class="fa fa-chart-bar"></i><h3>Statistiques</h3><p>Rapports et analyses RH</p></a>
    <?php else: ?>
      <a href="leave_request.php" class="card"><i class="fa fa-calendar"></i><h3>Congés</h3><p>Demander un congé</p></a>
    <?php endif; ?>
  </div>
</div>

<script>
// Gestion thème clair/sombre
if(localStorage.getItem('theme')==='dark') document.body.classList.add('dark');

function toggleTheme(){
  document.body.classList.toggle('dark');
  let theme = document.body.classList.contains('dark') ? 'dark' : 'light';
  localStorage.setItem('theme', theme);
}
</script>

</body>
</html>





