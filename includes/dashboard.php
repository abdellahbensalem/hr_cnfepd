<?php
session_start();
include 'db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$prenom = $user['prenom'] ?? 'Utilisateur';
$nom = $user['nom'] ?? '';
$role = $user['role'] ?? 'employe';

// --- Récupération des données réelles ---
$totalEmployees = $conn->query("SELECT COUNT(*) as total FROM employees")->fetch_assoc()['total'] ?? 0;
$pendingLeaves = $conn->query("SELECT COUNT(*) as total FROM leaves WHERE statut='EN_ATTENTE'")->fetch_assoc()['total'] ?? 0;
$totalSalaries = $conn->query("SELECT SUM(salaire) as total FROM employees")->fetch_assoc()['total'] ?? 0;
$totalSalariesFormatted = number_format($totalSalaries, 0, ',', ' ') . " DA";

// --- Data pour graphiques ---
$deptData = $conn->query("SELECT departement, COUNT(*) as total FROM employees GROUP BY departement");
$departements = [];
$deptCounts = [];
while ($row = $deptData->fetch_assoc()) {
    $departements[] = $row['departement'];
    $deptCounts[] = $row['total'];
}

$leaveData = $conn->query("SELECT statut, COUNT(*) as total FROM leaves GROUP BY statut");
$leaveStatus = [];
$leaveCounts = [];
while ($row = $leaveData->fetch_assoc()) {
    $leaveStatus[] = $row['statut'];
    $leaveCounts[] = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau de bord - GRH</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {margin:0; font-family:'Segoe UI',sans-serif; display:flex; background:#f4f6f9; transition:0.3s;}
body.dark {background:#1e1e2f; color:#eee;}
.sidebar {width:240px; padding:20px; height:100vh; position:fixed; background:#2980b9; color:white; display:flex; flex-direction:column; justify-content:space-between;}
body.dark .sidebar {background:#21233c;}
.sidebar h2 {text-align:center; margin-bottom:20px;}
.sidebar a {display:block; color:white; padding:12px; margin:8px 0; text-decoration:none; border-radius:6px; transition:0.3s;}
.sidebar a:hover {background:#3498db; transform:translateX(5px);}
body.dark .sidebar a:hover {background:#3a3c5a;}
.user-info {text-align:center; margin-bottom:25px;}
.user-info img {width:70px; height:70px; border-radius:50%; margin-bottom:10px; border:3px solid #fff;}
.user-info h3 {margin:5px 0 0; font-size:16px;}
.user-info p {margin:0; font-size:13px; color:#f0f0f0;}
.main {margin-left:260px; padding:20px; width:100%;}
h1 {color:#2980b9;}
body.dark h1 {color:#9face6;}
.cards {display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px; margin-top:20px;}
.card {background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); text-align:center; transition:0.3s; cursor:pointer; text-decoration:none; color:black; display:block;}
body.dark .card {background:#2b2b3a; color:#eee;}
.card:hover {transform:scale(1.05); box-shadow:0 8px 20px rgba(0,0,0,0.2);}
.card i {font-size:40px; color:#2980b9; margin-bottom:10px;}
.card h3 {margin:10px 0;}
.stats-summary {display:flex; gap:20px; margin-top:20px; flex-wrap:wrap;}
.stat-box {flex:1; min-width:150px; background:#fff; padding:15px; border-radius:10px; text-align:center; box-shadow:0 4px 12px rgba(0,0,0,0.1); transition:0.3s;}
body.dark .stat-box {background:#2b2b3a; color:#eee;}
.stat-box:hover {transform:translateY(-5px);}
.stat-box h2 {margin:0; font-size:24px; color:#2980b9;}
body.dark .stat-box h2 {color:#9face6;}
.stat-box p {margin:5px 0 0; font-size:14px; color:#666;}
body.dark .stat-box p {color:#ccc;}
.switch {position: relative; display: inline-block; width: 50px; height: 25px; margin:10px auto; display:block;}
.switch input {display:none;}
.slider {position:absolute; cursor:pointer; top:0; left:0; right:0; bottom:0; background:#ccc; transition:0.4s; border-radius:25px;}
.slider:before {position:absolute; content:""; height:19px; width:19px; left:3px; bottom:3px; background:white; transition:0.4s; border-radius:50%;}
input:checked + .slider {background:#2980b9;}
input:checked + .slider:before {transform:translateX(24px);}
.charts {margin-top:30px; display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:20px;}
.chart-box {background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);}
body.dark .chart-box {background:#2b2b3a;}
</style>
</head>
<body>

<div class="sidebar">
  <div>
    <h2>📊 GRH</h2>

    <div class="user-info">
      <img src="/GRH/images/logo.png" alt="LOGO">
      <h3><?= htmlspecialchars($prenom . ' ' . $nom) ?></h3>
      <p><?= ucfirst($role) ?></p>
    </div>

    <!-- 🔥 Dark mode switch placé plus haut -->
    <label class="switch">
      <input type="checkbox" id="themeSwitch" onchange="toggleTheme()">
      <span class="slider round"></span>
    </label>

    <?php if($role==='admin'): ?>
      <a href="employees.php"><i class="fa fa-users"></i> Employés</a>
      <a href="leave_request.php"><i class="fa fa-calendar"></i> Congés</a>
      <a href="affiche.php"><i class="fa fa-calendar-check"></i> Liste Congés</a>
      <a href="update_hr.php"><i class="fa fa-money-bill"></i> Salaires</a>
      <a href="settings_regles.php"><i class="fa fa-cogs"></i> Règles RH</a>
      <a href="update_control.php"><i class="fa fa-sliders"></i> Contrôle</a>
      <a href="stats.php"><i class="fa fa-chart-bar"></i> Statistiques</a>
      <a href="settings.php"><i class="fa fa-cog"></i> Paramètres</a>
    <?php else: ?>
      <a href="leave_request.php"><i class="fa fa-calendar"></i> Congés</a>
      <a href="settings.php"><i class="fa fa-cog"></i> Paramètres</a>
    <?php endif; ?>
  </div>

  <div>
    <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Déconnexion</a>
  </div>
</div>

<div class="main">
  <h1>Bienvenue <?= htmlspecialchars($prenom . ' ' . $nom) ?></h1>

  <!-- Résumé statistiques -->
  <div class="stats-summary">
    <div class="stat-box"><h2><?= $totalEmployees ?></h2><p>Employés</p></div>
    <div class="stat-box"><h2><?= $pendingLeaves ?></h2><p>Congés en attente</p></div>
    <div class="stat-box"><h2><?= $totalSalariesFormatted ?></h2><p>Salaires</p></div>
  </div>

  <!-- Cartes -->
  <div class="cards">
    <?php if($role==='admin'): ?>
      <a href="employees.php" class="card"><i class="fa fa-users"></i><h3>Employés</h3><p>Gérer et consulter les employés</p></a>
      <a href="leave_request.php" class="card"><i class="fa fa-calendar"></i><h3>Congés</h3><p>Suivi des demandes de congés</p></a>
      <a href="affiche.php" class="card"><i class="fa fa-calendar-check"></i><h3>Liste Congés</h3><p>Affiche les congés</p></a>
      <a href="update_hr.php" class="card"><i class="fa fa-money-bill"></i><h3>Salaires</h3><p>Gestion des salaires et primes</p></a>
      <a href="settings_regles.php" class="card"><i class="fa fa-cogs"></i><h3>Règles RH</h3><p>Définir les règles RH</p></a>
      <a href="update_control.php" class="card"><i class="fa fa-sliders"></i><h3>Contrôle</h3><p>Suivi et ajustements RH</p></a>
      <a href="stats.php" class="card"><i class="fa fa-chart-bar"></i><h3>Statistiques</h3><p>Rapports et analyses RH</p></a>
    <?php else: ?>
      <a href="leave_request.php" class="card"><i class="fa fa-calendar"></i><h3>Congés</h3><p>Demander un congé</p></a>
    <?php endif; ?>
  </div>

  <!-- Graphiques -->
  <div class="charts">
    <div class="chart-box">
      <h3>Répartition des employés par département</h3>
      <canvas id="deptChart"></canvas>
    </div>
    <div class="chart-box">
      <h3>Statut des congés</h3>
      <canvas id="leaveChart"></canvas>
    </div>
  </div>
</div>

<script>
if(localStorage.getItem('theme')==='dark') {
  document.body.classList.add('dark');
  document.getElementById('themeSwitch').checked = true;
}

function toggleTheme(){
  document.body.classList.toggle('dark');
  let theme = document.body.classList.contains('dark') ? 'dark' : 'light';
  localStorage.setItem('theme', theme);
}

// Chart.js
const deptCtx = document.getElementById('deptChart');
new Chart(deptCtx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($departements) ?>,
    datasets: [{
      label: 'Employés',
      data: <?= json_encode($deptCounts) ?>,
      backgroundColor: '#2980b9'
    }]
  },
  options: { responsive: true, plugins: { legend: { display: false } } }
});

const leaveCtx = document.getElementById('leaveChart');
new Chart(leaveCtx, {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($leaveStatus) ?>,
    datasets: [{
      data: <?= json_encode($leaveCounts) ?>,
      backgroundColor: ['#27ae60','#e67e22','#c0392b']
    }]
  },
  options: { responsive: true }
});
</script>

</body>
</html>



