<?php
session_start();
include 'db.php';

// Vérifier si l'admin est connecté
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

// Ajouter utilisateur
if (isset($_POST['add'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $password, $role);
        if ($stmt->execute()) {
            $message = "✅ Utilisateur ajouté avec succès.";
        } else {
            $message = "⚠️ Erreur lors de l'ajout.";
        }
    }
}

// Supprimer utilisateur
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id");
    $message = "🗑️ Utilisateur supprimé.";
}

// Recherche utilisateur
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE username LIKE ? ORDER BY id ASC");
    $like = "%$search%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM users ORDER BY id ASC");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des utilisateurs</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 20px;
    }
    h2 {
      text-align: center;
      color: #2980b9;
    }
    .message {
      margin: 15px auto;
      padding: 10px;
      width: 60%;
      text-align: center;
      border-radius: 8px;
      font-size: 14px;
    }
    .success { background: #e6ffed; color: #2e7d32; }
    .error { background: #ffe6e6; color: #c0392b; }
    .container {
      display: flex;
      gap: 20px;
      justify-content: center;
      margin-top: 20px;
    }
    .form-container, .table-container {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    .form-container {
      width: 300px;
    }
    .table-container {
      flex: 1;
    }
    label {
      font-weight: bold;
      color: #2c3e50;
    }
    input, select, button {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }
    button {
      background: #2980b9;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #1f6391;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    th {
      background: #2980b9;
      color: white;
    }
    a.delete {
      color: red;
      font-weight: bold;
      text-decoration: none;
    }
    .search-bar {
      margin-bottom: 15px;
      text-align: right;
    }
    .btn-retour {
      display: inline-block;
      padding: 8px 15px;
      margin: 10px 0;
      background: #3498db;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      font-size: 14px;
      transition: 0.3s;
    }
    .btn-retour:hover {
      background: #2980b9;
    }
  </style>
</head>
<body>
  <h2>Gestion des utilisateurs</h2>

  <?php if (!empty($message)): ?>
    <div class="message <?= strpos($message,'✅')!==false || strpos($message,'🗑️')!==false ? 'success':'error' ?>">
      <?= $message ?>
    </div>
  <?php endif; ?>

  <div class="container">
    <!-- Formulaire ajout -->
    <div class="form-container">
      <h3>Ajouter un utilisateur</h3>
      <form method="post">
        <label>Nom d'utilisateur</label>
        <input type="text" name="username" required>
        <label>Mot de passe</label>
        <input type="text" name="password" required>
        <label>Rôle</label>
        <select name="role">
          <option value="admin">Admin</option>
          <option value="manager">Manager</option>
          <option value="employee">Employé</option>
        </select>
        <button type="submit" name="add">Ajouter</button>
      </form>
    </div>

    <!-- Tableau des utilisateurs -->
    <div class="table-container">
      <h3>Liste des utilisateurs</h3>

      <!-- Barre de recherche -->
      <div class="search-bar">
        <form method="get">
          <input type="text" name="search" placeholder="Rechercher un utilisateur..." value="<?= htmlspecialchars($search) ?>">
          <button type="submit">🔍 Rechercher</button>
        </form>
      </div>

      <table>
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Mot de passe</th>
          <th>Rôle</th>
          <th>Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['password']) ?></td>
          <td><?= $row['role'] ?></td>
          <td>
            <a class="delete" href="users.php?delete=<?= $row['id'] ?>" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </div>

  <a href="dashboard.php" class="btn-retour">⬅ Retour</a>
</body>
</html>
<?php include 'header.php'; ?>


