<?php
include 'config.php';

// Ajout
if(isset($_POST['ajouter'])) {
    $sql = "INSERT INTO auteurs (nom, prenom, nationalite) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['nom'], $_POST['prenom'], $_POST['nationalite']]);
    header("Location: auteurs.php");
}

// Suppression
if(isset($_GET['supprimer'])) {
    $sql = "DELETE FROM auteurs WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_GET['supprimer']]);
    header("Location: auteurs.php");
}

// Modification
if(isset($_POST['modifier'])) {
    $sql = "UPDATE auteurs SET nom=?, prenom=?, nationalite=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['nom'], $_POST['prenom'], $_POST['nationalite'], $_POST['id']]);
    header("Location: auteurs.php");
}

$auteurs = $pdo->query("SELECT * FROM auteurs ORDER BY nom")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Auteurs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Auteurs</h1>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="auteurs.php">Auteurs</a>
            <a href="categories.php">Catégories</a>
            <a href="livres.php">Livres</a>
            <a href="emprunts.php">Emprunts</a>
        </nav>
        <div class="content">
            <a href="?form=ajouter" class="btn btn-ajouter">+ Ajouter</a>
            
            <?php if(isset($_GET['form'])): ?>
                <?php if($_GET['form'] == 'ajouter'): ?>
                    <h3>Ajouter un auteur</h3>
                    <form method="POST">
                        <div><label>Nom:</label> <input type="text" name="nom" required></div>
                        <div><label>Prénom:</label> <input type="text" name="prenom" required></div>
                        <div><label>Nationalité:</label> <input type="text" name="nationalite" required></div>
                        <button type="submit" name="ajouter">Enregistrer</button>
                        <a href="auteurs.php" class="btn-retour">Annuler</a>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
            
             <?php if(isset($_GET['modifier'])): 
                $id = $_GET['modifier'];
                $sql = "SELECT * FROM auteurs WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id]);
                $auteur = $stmt->fetch();
            ?>
                <h3>Modifier l'auteur</h3>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $auteur['id'] ?>">
                    <div><label>Nom:</label> <input type="text" name="nom" value="<?= $auteur['nom'] ?>" required></div>
                    <div><label>Prénom:</label> <input type="text" name="prenom" value="<?= $auteur['prenom'] ?>" required></div>
                    <div><label>Nationalité:</label> <input type="text" name="nationalite" value="<?= $auteur['nationalite'] ?>" required></div>
                    <button type="submit" name="modifier">Modifier</button>
                    <a href="auteurs.php" class="btn-retour">Annuler</a>
                </form>
            <?php endif; ?>
            
            <table>
                <tr>
                    <th>ID</th><th>Nom</th><th>Prénom</th><th>Nationalité</th><th>Actions</th>
                </tr>
                <?php foreach($auteurs as $a): ?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><?= $a['nom'] ?></td>
                    <td><?= $a['prenom'] ?></td>
                    <td><?= $a['nationalite'] ?></td>
                    <td>
                        <a href="?modifier=<?= $a['id'] ?>" class="btn btn-modifier">Modifier</a>
                        <a href="?supprimer=<?= $a['id'] ?>" class="btn btn-supprimer" onclick="return confirm('Supprimer?')">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>