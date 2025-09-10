<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'] ?? 'employe';

// 🔹 Si directeur/admin → accès à toutes les demandes
if ($role === 'directeur' || $role === 'admin') {
    // Traitement POST (approuver/refuser)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['leave_id'])) {
        $id = intval($_POST['leave_id']);
        $action = $_POST['action'];

        if ($action === 'APPROUVE' || $action === 'REFUSE') {
            $update = $conn->prepare("UPDATE leaves SET statut = ? WHERE id = ?");
            $update->bind_param("si", $action, $id);
            $ok = $update->execute();
            header("Location: affiche.php?msg=" . ($ok ? "updated" : "update_error"));
            exit;
        }
    }

    // Traitement suppression
    if (isset($_GET['delete_id'])) {
        $delete_id = intval($_GET['delete_id']);
        $stmt = $conn->prepare("DELETE FROM leaves WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        $ok = $stmt->execute();
        header("Location: affiche.php?msg=" . ($ok ? "deleted" : "delete_error"));
        exit;
    }

    // Récupérer tous les congés
    $sql = "
        SELECT l.id, e.nom, e.prenom, l.date_debut, l.date_fin, l.raison, l.statut
        FROM leaves l
        JOIN employees e ON l.employee_id = e.id
        ORDER BY l.date_debut DESC
    ";
    $result = $conn->query($sql);
    $leaves = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

} else {
    // 🔹 Employé → uniquement ses propres congés
    $stmt = $conn->prepare("
        SELECT l.id, e.nom, e.prenom, l.date_debut, l.date_fin, l.raison, l.statut
        FROM leaves l
        JOIN employees e ON l.employee_id = e.id
        WHERE e.email = ?
        ORDER BY l.date_debut DESC
    ");
    $stmt->bind_param("s", $user['username']); // username = email
    $stmt->execute();
    $result = $stmt->get_result();
    $leaves = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Liste des Congés</title>
  <style>
    body {font-family:'Segoe UI',sans-serif;background:#f4f6f9;margin:0;padding:20px;display:flex;justify-content:center;}
    .card {background:#fff;padding:25px;border-radius:12px;box-shadow:0 6px 15px rgba(0,0,0,0.1);width:95%;max-width:1000px;}
    h2 {text-align:center;color:#2980b9;margin-bottom:20px;}
    table {width:100%;border-collapse:collapse;}
    th, td {border:1px solid #ddd;padding:10px;text-align:center;font-size:14px;}
    th {background:#2980b9;color:white;}
    tr:nth-child(even){background:#f9f9f9;}
    .btn {padding:6px 10px;border-radius:6px;text-decoration:none;color:white;cursor:pointer;}
    .btn-approve {background:#27ae60;}
    .btn-approve:hover {background:#1e8449;}
    .btn-reject {background:#e74c3c;}
    .btn-reject:hover {background:#c0392b;}
    .btn-delete {background:#7f8c8d;}
    .btn-delete:hover {background:#616a6b;}
    .btn-retour {display:inline-block;padding:8px 15px;margin-top:15px;background:#3498db;color:white;text-decoration:none;border-radius:6px;}
    .btn-retour:hover {background:#2980b9;}
  </style>
</head>
<body>
  <div class="card">
    <h2>📋 Liste des Congés</h2>

    <?php if ($msg === 'updated'): ?>
      <p style="color:green;text-align:center;">✔ Congé mis à jour avec succès</p>
    <?php elseif ($msg === 'deleted'): ?>
      <p style="color:red;text-align:center;">🗑 Congé supprimé avec succès</p>
    <?php endif; ?>

    <table>
      <tr>
        <th>ID</th>
        <th>Employé</th>
        <th>Date début</th>
        <th>Date fin</th>
        <th>Raison</th>
        <th>Statut</th>
        <?php if ($role === 'directeur' || $role === 'admin'): ?>
          <th>Action</th>
        <?php endif; ?>
      </tr>
      <?php if (count($leaves) > 0): ?>
        <?php foreach ($leaves as $leave): ?>
          <tr>
            <td><?= $leave['id'] ?></td>
            <td><?= htmlspecialchars($leave['prenom']." ".$leave['nom']) ?></td>
            <td><?= htmlspecialchars($leave['date_debut']) ?></td>
            <td><?= htmlspecialchars($leave['date_fin']) ?></td>
            <td><?= htmlspecialchars($leave['raison']) ?></td>
            <td><?= htmlspecialchars($leave['statut']) ?></td>
            <?php if ($role === 'directeur' || $role === 'admin'): ?>
              <td>
                <?php if ($leave['statut'] === 'EN_ATTENTE'): ?>
                  <form method="post" style="display:inline;">
                    <input type="hidden" name="leave_id" value="<?= $leave['id'] ?>">
                    <button type="submit" name="action" value="APPROUVE" class="btn btn-approve">✔ Approuver</button>
                    <button type="submit" name="action" value="REFUSE" class="btn btn-reject">❌ Refuser</button>
                  </form>
                <?php endif; ?>
                <a href="affiche.php?delete_id=<?= $leave['id'] ?>" class="btn btn-delete" onclick="return confirm('Supprimer ce congé ?')">🗑 Supprimer</a>
              </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="<?= ($role === 'directeur' || $role === 'admin') ? 7 : 6 ?>">Aucun congé trouvé.</td></tr>
      <?php endif; ?>
    </table>

    <div style="text-align:center;">
      <a href="dashboard.php" class="btn-retour">⬅ Retour</a>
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
    body.dark .card { background:#2c2c2c; color:#f1f1f1; }
    body.dark table { border-color:#444; }
    body.dark th { background:#111; color:#f1f1f1; }
    body.dark tr:nth-child(even){ background:#2b2b2b; }
    body.dark .btn-retour { background:#555; }
    body.dark .btn-retour:hover { background:#777; }
    body.dark .btn-approve { background:#2ecc71; }
    body.dark .btn-reject { background:#e74c3c; }
    body.dark .btn-delete { background:#7f8c8d; }
  `;
  document.head.appendChild(style);
  </script>
</body>
</html>




