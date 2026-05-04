<?php
include 'config.php';

if(isset($_POST['ajouter'])) {
    $stmt = $pdo->prepare("INSERT INTO categories (libelle) VALUES (?)");
    $stmt->execute([$_POST['libelle']]);
    header("Location: categories.php");
}

if(isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$_GET['supprimer']]);
    header("Location: categories.php");
}

if(isset($_POST['modifier'])) {
    $stmt = $pdo->prepare("UPDATE categories SET libelle=? WHERE id=?");
    $stmt->execute([$_POST['libelle'], $_POST['id']]);
    header("Location: categories.php");
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY libelle")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Catégories</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Catégories</h1>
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
                <h3>Ajouter une catégorie</h3>
                <form method="POST">
                    <div><label>Libellé:</label> <input type="text" name="libelle" required></div>
                    <button type="submit" name="ajouter">Enregistrer</button>
                    <a href="categories.php" class="btn-retour">Annuler</a>
                </form>
            <?php endif; ?>
            
            <?php if(isset($_GET['modifier'])): 
                $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
                $stmt->execute([$_GET['modifier']]);
                $categorie = $stmt->fetch();
            ?>
                <h3>Modifier la catégorie</h3>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $categorie['id'] ?>">
                    <div><label>Libellé:</label> <input type="text" name="libelle" value="<?= $categorie['libelle'] ?>" required></div>
                    <button type="submit" name="modifier">Modifier</button>
                    <a href="categories.php" class="btn-retour">Annuler</a>
                </form>
            <?php endif; ?>
            
            <table>
                <tr><th>ID</th><th>Libellé</th><th>Actions</th></tr>
                <?php foreach($categories as $c): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td><?= $c['libelle'] ?></td>
                    <td>
                        <a href="?modifier=<?= $c['id'] ?>" class="btn btn-modifier">Modifier</a>
                        <a href="?supprimer=<?= $c['id'] ?>" class="btn btn-supprimer" onclick="return confirm('Supprimer?')">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>