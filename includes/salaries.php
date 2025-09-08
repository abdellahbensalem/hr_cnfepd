<?php
session_start();
include 'db.php';

// Vérifier la connexion
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Récupérer les employés
$result = $conn->query("SELECT id, matricule, nom, prenom, poste, salaire, grade, solde_conge FROM employees ORDER BY id ASC");
$employees = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des salaires</title>
<style>
/* Thème clair */
body { font-family:'Segoe UI',sans-serif; background:#f4f6f9; margin:0; padding:20px; color:#2c3e50; }
.card { background:#fff; padding:25px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); width:95%; margin:auto; }
h2 { text-align:center; color:#2980b9; margin-bottom:20px; }
table { width:100%; border-collapse:collapse; }
th, td { border:1px solid #ddd; padding:10px; text-align:center; font-size:14px; }
th { background:#2980b9; color:white; }
tr:nth-child(even){background:#f9f9f9;}
.btn-retour { display:inline-block; padding:8px 15px; margin-top:15px; background:#3498db; color:white; text-decoration:none; border-radius:6px; font-size:14px; transition:0.3s; }
.btn-retour:hover { background:#2980b9; }

/* Thème sombre */
body.dark {background:#1f1f1f; color:#f0f0f0;}
body.dark .card {background:#2c2c2c;}
body.dark table, body.dark th, body.dark td {background:#3a3a3a; color:#f0f0f0; border-color:#555;}
body.dark tr:nth-child(even){background:#3a3a3a;}
body.dark .btn-retour {background:#145173;}
</style>
</head>
<body>

<div class="card">
<h2>💰 Gestion des Salaires</h2>
<table>
<tr>
<th>ID</th>
<th>Matricule</th>
<th>Nom</th>
<th>Prénom</th>
<th>Poste</th>
<th>Salaire</th>
<th>Grade</th>
<th>Solde Congés</th>
</tr>
<?php foreach ($employees as $emp): ?>
<tr>
<td><?= $emp['id'] ?></td>
<td><?= htmlspecialchars($emp['matricule']) ?></td>
<td><?= htmlspecialchars($emp['nom']) ?></td>
<td><?= htmlspecialchars($emp['prenom']) ?></td>
<td><?= htmlspecialchars($emp['poste']) ?></td>
<td><?= number_format($emp['salaire'], 2, ',', ' ') ?> DA</td>
<td><?= htmlspecialchars($emp['grade']) ?></td>
<td><?= $emp['solde_conge'] ?> jours</td>
</tr>
<?php endforeach; ?>
</table>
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

