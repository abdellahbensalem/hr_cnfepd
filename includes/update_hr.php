<?php
session_start();
include 'db.php';

// Vérifier si c’est bien un DRH ou admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$sql = "SELECT id, salaire, grade, date_embauche, solde_conge FROM employees";
$result = $conn->query($sql);

while ($emp = $result->fetch_assoc()) {
    $id = $emp['id'];
    $salaire = $emp['salaire'];
    $grade = $emp['grade'];
    $date_embauche = $emp['date_embauche'];
    $solde_conge = $emp['solde_conge'];

    // 🔹 Augmentation annuelle (+3%)
    $nouveauSalaire = $salaire * 1.03;

    // 🔹 Ancienneté en années
    $anciennete = floor((time() - strtotime($date_embauche)) / (365*24*60*60));

    // 🔹 Amélioration de grade chaque 3 ans
    if ($anciennete >= 3) {
        if ($grade == 'Junior') $grade = 'Confirmé';
        elseif ($grade == 'Confirmé') $grade = 'Senior';
        elseif ($grade == 'Senior') $grade = 'Expert';
    }

    // 🔹 Congés mensuels (+2,5 jours)
    $solde_conge += 2.5;

    // 🔹 Mise à jour en base
    $stmt = $conn->prepare("UPDATE employees SET salaire=?, grade=?, solde_conge=? WHERE id=?");
    $stmt->bind_param("dsdi", $nouveauSalaire, $grade, $solde_conge, $id);
    $stmt->execute();
}

header("Location: dashboard.php?success=update");
exit;
