<?php
session_start();
include 'db.php';

// Vérifier si un utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$message = "";
$editing = false;
$edit_employee = null;

// Ajouter ou Modifier employé
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'] ?? null; // Si modification
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $poste = $_POST['poste'];
    $departement = $_POST['departement'];
    $date_embauche = $_POST['date_embauche'];
    $statut = $_POST['statut'];
    $salaire = $_POST['salaire'];
    $grade = $_POST['grade'];
    $solde_conge = $_POST['solde_conge'];

    if ($id) {
        // Modifier
        $stmt = $conn->prepare("UPDATE employees 
            SET matricule=?, nom=?, prenom=?, email=?, telephone=?, poste=?, departement=?, date_embauche=?, statut=?, salaire=?, grade=?, solde_conge=? 
            WHERE id=?");
        $stmt->bind_param("sssssssssdssi", $matricule, $nom, $prenom, $email, $telephone, $poste, $departement, $date_embauche, $statut, $salaire, $grade, $solde_conge, $id);
        if ($stmt->execute()) $message = "✏️ Employé modifié avec succès.";
        else $message = "⚠️ Erreur lors de la modification : " . $conn->error;
    } else {
        // Ajouter
        $stmt = $conn->prepare("INSERT INTO employees 
            (matricule, nom, prenom, email, telephone, poste, departement, date_embauche, statut, salaire, grade, solde_conge) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssssssdss", $matricule, $nom, $prenom, $email, $telephone, $poste, $departement, $date_embauche, $statut, $salaire, $grade, $solde_conge);
        if ($stmt->execute()) $message = "✅ Employé ajouté avec succès.";
        else $message = "⚠️ Erreur lors de l'ajout : " . $conn->error;
    }
}

// Supprimer employé
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $message = "🗑️ Employé supprimé.";
}

// Préparer la modification si on clique sur éditer
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $res = $stmt->get_result();
    $edit_employee = $res->fetch_assoc();
    if ($edit_employee) $editing = true;
}

// Recherche
$search = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM employees 
        WHERE nom LIKE ? OR prenom LIKE ? OR matricule LIKE ? OR email LIKE ? OR departement LIKE ?");
    $like = "%".$search."%";
    $stmt->bind_param("sssss", $like, $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM employees ORDER BY id ASC");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des employés</title>
<style>
/* Thème clair */
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; padding:20px; color:#2c3e50;}
.container { margin:auto; width:95%; background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);}
h2,h3{text-align:center;color:#2980b9;}
.message{margin:15px auto;padding:10px;width:70%;text-align:center;border-radius:8px;font-size:14px;}
.success{background:#e6ffed;color:#2e7d32;}
.error{background:#ffe6e6;color:#c0392b;}
table {width:100%; border-collapse:collapse;margin-top:10px;}
th,td {border:1px solid #ddd;padding:10px;text-align:center;font-size:14px;}
th {background:#2980b9;color:white;}
input,select,button {padding:6px;margin:5px;border-radius:6px;border:1px solid #ccc;}
.btn{padding:6px 10px;border-radius:6px;font-size:13px; cursor:pointer;}
.btn-add{background:#27ae60;color:white;}
.btn-edit{background:#f39c12;color:white;}
.btn-delete{background:#c0392b;color:white;}
.btn:hover{opacity:0.9;}
.search-bar{text-align:center;margin:15px 0;}
.btn-retour{display:inline-block;padding:8px 15px;margin:10px 0;background:#3498db;color:white;text-decoration:none;border-radius:6px;font-size:14px;transition:0.3s;}
.btn-retour:hover{background:#2980b9;}

/* Thème sombre */
body.dark {background:#1f1f1f;color:#f0f0f0;}
body.dark .container{background:#2c2c2c;}
body.dark table, body.dark th, body.dark td{background:#3a3a3a;color:#f0f0f0;border-color:#555;}
body.dark input, body.dark select, body.dark button{background:#3a3a3a;color:#f0f0f0;border:1px solid #555;}
body.dark .btn-add{background:#1a5a8a;}
body.dark .btn-edit{background:#d68910;}
body.dark .btn-delete{background:#8b0000;}
body.dark .btn-retour{background:#145173;}
</style>
</head>
<body>

<h2>Gestion des employés</h2>

<?php if (!empty($message)): ?>
<div class="message <?= strpos($message,'⚠️')!==false ? 'error':'success' ?>">
<?= $message ?>
</div>
<?php endif; ?>

<div class="container">
<h3><?= $editing ? "Modifier l'employé" : "Ajouter un employé" ?></h3>
<form method="post">
<?php if($editing): ?>
<input type="hidden" name="id" value="<?= $edit_employee['id'] ?>">
<?php endif; ?>
<input type="text" name="matricule" placeholder="Matricule" required value="<?= $edit_employee['matricule']??'' ?>">
<input type="text" name="nom" placeholder="Nom" required value="<?= $edit_employee['nom']??'' ?>">
<input type="text" name="prenom" placeholder="Prénom" required value="<?= $edit_employee['prenom']??'' ?>">
<input type="email" name="email" placeholder="Email" required value="<?= $edit_employee['email']??'' ?>">
<input type="text" name="telephone" placeholder="Téléphone" required value="<?= $edit_employee['telephone']??'' ?>">
<input type="text" name="poste" placeholder="Poste" required value="<?= $edit_employee['poste']??'' ?>">
<input type="text" name="departement" placeholder="Département" required value="<?= $edit_employee['departement']??'' ?>">
<input type="date" name="date_embauche" required value="<?= $edit_employee['date_embauche']??'' ?>">
<select name="statut">
<option value="ACTIF" <?= ($edit_employee['statut']??'')==='ACTIF'?'selected':'' ?>>ACTIF</option>
<option value="INACTIF" <?= ($edit_employee['statut']??'')==='INACTIF'?'selected':'' ?>>INACTIF</option>
</select>
<input type="number" step="0.01" name="salaire" placeholder="Salaire" required value="<?= $edit_employee['salaire']??'' ?>">
<input type="text" name="grade" placeholder="Grade" required value="<?= $edit_employee['grade']??'' ?>">
<input type="number" step="0.01" name="solde_conge" placeholder="Solde congé" required value="<?= $edit_employee['solde_conge']??'' ?>">
<button type="submit" class="btn <?= $editing?'btn-edit':'btn-add' ?>"><?= $editing ? 'Modifier':'Ajouter' ?></button>
</form>

<div class="search-bar">
<form method="get">
<input type="text" name="search" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
<button type="submit" class="btn btn-add">Rechercher</button>
</form>
</div>

<h3>Liste des employés</h3>
<table>
<tr>
<th>ID</th><th>Matricule</th><th>Nom</th><th>Prénom</th><th>Email</th>
<th>Téléphone</th><th>Poste</th><th>Département</th><th>Date embauche</th>
<th>Statut</th><th>Salaire</th><th>Grade</th><th>Solde Congé</th><th>Action</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['matricule']) ?></td>
<td><?= htmlspecialchars($row['nom']) ?></td>
<td><?= htmlspecialchars($row['prenom']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['telephone']) ?></td>
<td><?= htmlspecialchars($row['poste']) ?></td>
<td><?= htmlspecialchars($row['departement']) ?></td>
<td><?= $row['date_embauche'] ?></td>
<td><?= $row['statut'] ?></td>
<td><?= $row['salaire'] ?></td>
<td><?= $row['grade'] ?></td>
<td><?= $row['solde_conge'] ?></td>
<td>
<a href="employees.php?edit=<?= $row['id'] ?>" class="btn btn-edit">Modifier</a>
<a href="employees.php?delete=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Supprimer cet employé ?')">Supprimer</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<a href="dashboard.php" class="btn-retour">⬅ Retour</a>
</div>

<script>
// Appliquer thème sombre si activé
if(localStorage.getItem('theme')==='dark') document.body.classList.add('dark');
</script>

</body>
</html>







