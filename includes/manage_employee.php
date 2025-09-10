<?php
session_start();
include 'db.php';

// Vérifier rôle admin/DRH
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $action = $_POST['action'];

    // Charger l'employé
    $stmt = $conn->prepare("SELECT id, nom, prenom, salaire, grade, solde_conge FROM employees WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $emp = $stmt->get_result()->fetch_assoc();
    if (!$emp) {
        die("Employé introuvable !");
    }

    $nom = $emp['nom'];
    $prenom = $emp['prenom'];
    $salaire = $emp['salaire'];
    $grade = $emp['grade'];
    $solde_conge = $emp['solde_conge'];

    $message = "";

    // 🔹 Actions manuelles
    if ($action === "increase_salary") {
        $salaire *= 1.05;
        $message = "💰 Salaire augmenté de 5% pour $prenom $nom.";
    } elseif ($action === "decrease_salary") {
        $salaire *= 0.95;
        $message = "📉 Salaire diminué de 5% pour $prenom $nom.";
    } elseif ($action === "increase_conge") {
        $solde_conge += 2;
        $message = "➕ 2 jours de congé ajoutés pour $prenom $nom.";
    } elseif ($action === "decrease_conge") {
        $solde_conge = max(0, $solde_conge - 2);
        $message = "➖ 2 jours de congé retirés pour $prenom $nom.";
    } elseif ($action === "change_grade" && !empty($_POST['new_grade'])) {
        $grade = $_POST['new_grade'];
        $message = "🎓 Grade changé en $grade pour $prenom $nom.";
    }

    // 🔹 Mise à jour en BDD
    $stmt = $conn->prepare("UPDATE employees SET salaire=?, grade=?, solde_conge=? WHERE id=?");
    $stmt->bind_param("dsdi", $salaire, $grade, $solde_conge, $id);
    $stmt->execute();

    // ✅ Redirection avec message de confirmation
    $_SESSION['flash_message'] = $message;
    header("Location: update_hr.php");
    exit;
} else {
    header("Location: update_hr.php");
    exit;
}

