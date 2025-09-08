<?php
session_start();
include 'db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Récupérer l'employé via son email
$sql = $conn->prepare("SELECT e.id, e.nom, e.prenom FROM employees e WHERE e.email = ?");
$sql->bind_param("s", $user['username']);
$sql->execute();
$res = $sql->get_result();
$employee = $res->fetch_assoc();

$message = "";

// Traitement POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && $employee) {
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $raison = trim($_POST['raison']);

    // Vérifier que la date de fin est >= date début
    if ($date_fin < $date_debut) {
        $message = "⚠️ La date de fin doit être postérieure ou égale à la date de début.";
    } else {
        $emp_id = $employee['id'];
        $stmt = $conn->prepare("INSERT INTO leaves (employee_id, date_debut, date_fin, raison) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $emp_id, $date_debut, $date_fin, $raison);
        if ($stmt->execute()) {
            // Redirection pour éviter le double POST
            header("Location: leave_request.php?success=1");
            exit;
        } else {
            $message = "⚠️ Erreur lors de l'envoi de la demande.";
        }
    }
}

// Message après redirection
if (isset($_GET['success'])) {
    $message = "✅ Votre demande de congé a été envoyée avec succès !";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Demande de congé</title>
  <style>
    body {font-family: 'Segoe UI', sans-serif; display:flex; align-items:center; justify-content:center; height:100vh; margin:0; transition:0.3s;}
    .form-container {background:#fff; padding:30px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); width:420px; transition:0.3s;}
    h2 {text-align:center;color:#2980b9;margin-bottom:10px;}
    .employee-name {text-align:center;font-size:16px;font-weight:bold;color:#2c3e50;margin-bottom:20px;}
    label {display:block;margin-top:10px;color:#2c3e50;font-weight:bold;}
    input,textarea,button {width:100%;padding:10px;margin-top:5px;border-radius:8px;border:1px solid #ccc;font-size:14px; transition:0.3s;}
    textarea {resize:none;height:80px;}
    button {margin-top:15px;background:#2980b9;border:none;color:white;font-size:16px;font-weight:bold;cursor:pointer;}
    button:hover {background:#1f6391;}
    .message {margin-top:15px;text-align:center;padding:10px;border-radius:8px;font-size:14px;}
    .success {background:#e6ffed;color:#2e7d32;}
    .error {background:#ffe6e6;color:#c0392b;}
    .btn-retour {display:inline-block;padding:8px 15px;margin:15px auto;background:#3498db;color:white;text-decoration:none;border-radius:6px;font-size:14px;text-align:center;}
    .btn-retour:hover {background:#2980b9;}

    /* Mode sombre */
    body.dark {background:#1f1f1f; color:#f0f0f0;}
    body.dark .form-container {background:#2c2c2c;}
    body.dark input, body.dark textarea {background:#3a3a3a; color:#f0f0f0; border:1px solid #555;}
    body.dark button {background:#1a5a8a;}
    body.dark button:hover {background:#145173;}
    body.dark .btn-retour {background:#1a5a8a;}
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Demande de congé</h2>

    <?php if ($employee): ?>
      <div class="employee-name">
        👤 Employé : <?= htmlspecialchars($employee['prenom']." ".$employee['nom']) ?>
      </div>
    <?php else: ?>
      <div class="employee-name error">⚠️ Employé introuvable</div>
    <?php endif; ?>

    <?php if (!empty($message)): ?>
      <div class="message <?= strpos($message,'✅') !== false ? 'success' : 'error' ?>">
        <?= $message ?>
      </div>
    <?php endif; ?>

    <form method="post">
      <label for="date_debut">Date début :</label>
      <input type="date" name="date_debut" required <?= $employee ? '' : 'disabled' ?>>

      <label for="date_fin">Date fin :</label>
      <input type="date" name="date_fin" required <?= $employee ? '' : 'disabled' ?>>

      <label for="raison">Raison :</label>
      <textarea name="raison" required <?= $employee ? '' : 'disabled' ?>></textarea>

      <button type="submit" <?= $employee ? '' : 'disabled' ?>>Envoyer la demande</button>
    </form>

    <div style="text-align:center;">
      <a href="dashboard.php" class="btn-retour">⬅ Retour</a>
    </div>
  </div>

  <script>
    // Appliquer le thème sombre si activé
    if(localStorage.getItem('theme')==='dark') document.body.classList.add('dark');
  </script>
</body>
</html>
