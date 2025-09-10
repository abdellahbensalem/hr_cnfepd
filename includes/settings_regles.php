<?php
session_start();
include 'db.php';

// Vérifier si c’est bien un admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Valeurs par défaut (tu peux les stocker en base dans une table "settings")
$regles = [
    'augmentation_salaire' => 3,  // % annuel
    'conge_mensuel' => 2.5,      // jours
    'changement_grade' => 3      // années
];

// Si formulaire soumis → mettre à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $regles['augmentation_salaire'] = floatval($_POST['augmentation_salaire']);
    $regles['conge_mensuel'] = floatval($_POST['conge_mensuel']);
    $regles['changement_grade'] = intval($_POST['changement_grade']);
    // ⚡ Ici tu peux enregistrer en DB (table settings)
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>⚙ Paramètres des règles</title>
<style>
body { font-family:'Segoe UI',sans-serif; background:#f4f6f9; padding:20px; }
.container { max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#2980b9; }
label { display:block; margin-top:15px; font-weight:bold; }
input { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px; }
button { margin-top:20px; padding:10px 20px; background:#27ae60; color:white; border:none; border-radius:6px; cursor:pointer; transition:0.3s; }
button:hover { background:#1e8449; }
</style>
</head>
<body>
<div class="container">
  <h2>⚙ Paramètres des règles</h2>
  <form method="post">
    <label>Augmentation Salaire (%)</label>
    <input type="number" step="0.1" name="augmentation_salaire" value="<?= $regles['augmentation_salaire'] ?>">

    <label>Congé Mensuel (jours)</label>
    <input type="number" step="0.1" name="conge_mensuel" value="<?= $regles['conge_mensuel'] ?>">

    <label>Changement de Grade (années)</label>
    <input type="number" name="changement_grade" value="<?= $regles['changement_grade'] ?>">

    <button type="submit">💾 Enregistrer</button>
  </form>
</div>
</body>
</html>
