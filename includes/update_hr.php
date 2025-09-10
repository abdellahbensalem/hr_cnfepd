<?php
session_start();
include 'db.php';

// Vérifier rôle admin/DRH
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$sql = "SELECT id, nom, prenom, salaire, grade, date_embauche, solde_conge, 
               last_salary_update, last_conge_update 
        FROM employees";
$result = $conn->query($sql);

$updates = []; // Résultats pour affichage

while ($emp = $result->fetch_assoc()) {
    $id = $emp['id'];
    $nom = $emp['nom'];
    $prenom = $emp['prenom'];
    $salaire = $emp['salaire'];
    $grade = $emp['grade'];
    $date_embauche = $emp['date_embauche'];
    $solde_conge = $emp['solde_conge'];
    $lastSalaryUpdate = $emp['last_salary_update'];
    $lastCongeUpdate = $emp['last_conge_update'];

    $today = new DateTime();
    $embauche = new DateTime($date_embauche);

    $anciennete = $embauche->diff($today)->y; 
    $moisDepuisDernierConge = $lastCongeUpdate ? (new DateTime($lastCongeUpdate))->diff($today)->m : 99;
    $anneesDepuisDerniereAug = $lastSalaryUpdate ? (new DateTime($lastSalaryUpdate))->diff($today)->y : 99;

    $actions = [];

    // 🔹 Salaire : +3% par an (auto)
    if ($anneesDepuisDerniereAug >= 1) {
        $salaire *= 1.03;
        $lastSalaryUpdate = $today->format('Y-m-d');
        $actions[] = "✅ +3% Salaire (automatique)";
    }

    // 🔹 Grade : progression ou dégradation (auto)
    $oldGrade = $grade;
    if ($anciennete >= 9) {
        $grade = 'Expert';
    } elseif ($anciennete >= 6) {
        $grade = 'Senior';
    } elseif ($anciennete >= 3) {
        $grade = 'Confirmé';
    } else {
        $grade = 'Junior';
    }
    if ($grade !== $oldGrade) {
        $actions[] = "🎓 Grade mis à jour ($oldGrade → $grade)";
    }

    // 🔹 Congés : +2,5 jours par mois (auto)
    if ($moisDepuisDernierConge >= 1) {
        $ajout = 2.5 * $moisDepuisDernierConge;
        $solde_conge += $ajout;
        $lastCongeUpdate = $today->format('Y-m-d');
        $actions[] = "💤 +$ajout jours congé (automatique)";
    }

    // 🔹 Dégradation congés si >30 (auto)
    if ($solde_conge > 30) {
        $solde_conge -= 5;
        $actions[] = "⚠️ -5 jours congé (plafond dépassé)";
    }

    // Mise à jour en base
    $stmt = $conn->prepare("UPDATE employees 
        SET salaire=?, grade=?, solde_conge=?, last_salary_update=?, last_conge_update=? 
        WHERE id=?");
    $stmt->bind_param("dsdssi", $salaire, $grade, $solde_conge, $lastSalaryUpdate, $lastCongeUpdate, $id);
    $stmt->execute();

    // Stocker pour affichage
    $updates[] = [
        'id' => $id,
        'nom' => $nom,
        'prenom' => $prenom,
        'salaire' => number_format($salaire, 2, ',', ' ')." DA",
        'grade' => $grade,
        'solde_conge' => $solde_conge." jours",
        'actions' => implode("<br>", $actions) ?: "Aucune mise à jour"
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mises à jour Employés</title>
<style>
body { font-family:'Segoe UI',sans-serif; background:#f4f6f9; margin:0; padding:20px; }
.container { max-width:1100px; margin:auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#2980b9; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th, td { padding:12px; border:1px solid #ddd; text-align:center; vertical-align:middle; }
th { background:#3498db; color:white; }
tr:nth-child(even){ background:#f9f9f9; }
.btn-retour { display:inline-block; padding:10px 20px; margin-top:20px; background:#3498db; color:white; text-decoration:none; border-radius:6px; transition:0.3s; }
.btn-retour:hover { background:#2980b9; }
.action-btn { padding:5px 10px; margin:2px; font-size:12px; border:none; border-radius:5px; cursor:pointer; }
.plus { background:#2ecc71; color:white; }
.minus { background:#e74c3c; color:white; }
.edit { background:#f39c12; color:white; }
.flash-message { background:#dff0d8; color:#3c763d; padding:10px; border-radius:6px; margin-bottom:15px; text-align:center; }
</style>
</head>
<body>
<div class="container">

  <!-- ✅ Message de confirmation -->
  <?php if (isset($_SESSION['flash_message'])): ?>
    <div class="flash-message">
      <?= htmlspecialchars($_SESSION['flash_message']) ?>
    </div>
    <?php unset($_SESSION['flash_message']); ?>
  <?php endif; ?>

  <h2>📊 Résultats des mises à jour (Auto + Manuelle)</h2>

  <table>
    <tr>
      <th>Nom & Prénom</th>
      <th>Salaire</th>
      <th>Grade</th>
      <th>Solde Congés</th>
      <th>Actions Automatiques</th>
      <th>Actions Manuelles</th>
    </tr>
    <?php foreach($updates as $emp): ?>
    <tr>
      <td><?= htmlspecialchars($emp['prenom']." ".$emp['nom']) ?></td>
      <td><?= $emp['salaire'] ?></td>
      <td><?= $emp['grade'] ?></td>
      <td><?= $emp['solde_conge'] ?></td>
      <td><?= $emp['actions'] ?></td>
      <td>
        <form action="manage_employee.php" method="POST" style="display:inline;">
          <input type="hidden" name="id" value="<?= $emp['id'] ?>">
          <!-- Boutons manuels -->
          <button class="action-btn plus" name="action" value="increase_salary">+ Salaire</button>
          <button class="action-btn minus" name="action" value="decrease_salary">- Salaire</button>
          <button class="action-btn plus" name="action" value="increase_conge">+ Congés</button>
          <button class="action-btn minus" name="action" value="decrease_conge">- Congés</button>
          <br><br>
          <select name="new_grade">
            <option value="Junior" <?= ($emp['grade']=="Junior"?"selected":"") ?>>Junior</option>
            <option value="Confirmé" <?= ($emp['grade']=="Confirmé"?"selected":"") ?>>Confirmé</option>
            <option value="Senior" <?= ($emp['grade']=="Senior"?"selected":"") ?>>Senior</option>
            <option value="Expert" <?= ($emp['grade']=="Expert"?"selected":"") ?>>Expert</option>
          </select>
          <button class="action-btn edit" name="action" value="change_grade">Changer Grade</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>

  <div style="text-align:center;">
    <a href="dashboard.php" class="btn-retour">⬅ Retour au Dashboard</a>
  </div>
</div>

<script>
// Vérifier le thème enregistré depuis dashboard
if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark');
}

// Styles du mode sombre
const style = document.createElement('style');
style.innerHTML = `
  body.dark { background:#1e1e1e; color:#f1f1f1; }
  body.dark .container { background:#2c2c2c; color:#f1f1f1; }
  body.dark table { border-color:#444; }
  body.dark th { background:#111; color:#f1f1f1; }
  body.dark tr:nth-child(even){ background:#2b2b2b; }
  body.dark .btn-retour { background:#555; }
  body.dark .btn-retour:hover { background:#777; }
  body.dark .plus { background:#27ae60; }
  body.dark .minus { background:#c0392b; }
  body.dark .edit { background:#d35400; }
  body.dark .flash-message { background:#2d572c; color:#fff; }
`;
document.head.appendChild(style);
</script>

</body>
</html>













