<?php
include 'config.php';

if(isset($_POST['ajouter'])) {
    $sql = "INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id) VALUES (?,?,?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['titre'], $_POST['isbn'], $_POST['annee'], $_POST['quantite'], $_POST['auteur_id'], $_POST['categorie_id']]);
    header("Location: livres.php");
}

if(isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM livres WHERE id = ?");
    $stmt->execute([$_GET['supprimer']]);
    header("Location: livres.php");
}

if(isset($_POST['modifier'])) {
    $sql = "UPDATE livres SET titre=?, isbn=?, annee=?, quantite=?, auteur_id=?, categorie_id=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['titre'], $_POST['isbn'], $_POST['annee'], $_POST['quantite'], $_POST['auteur_id'], $_POST['categorie_id'], $_POST['id']]);
    header("Location: livres.php");
}

$sql = "SELECT l.*, a.nom as auteur_nom, a.prenom, c.libelle 
        FROM livres l
        LEFT JOIN auteurs a ON l.auteur_id = a.id
        LEFT JOIN categories c ON l.categorie_id = c.id
        ORDER BY l.titre";
$livres = $pdo->query($sql)->fetchAll();

$auteurs = $pdo->query("SELECT * FROM auteurs ORDER BY nom")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY libelle")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Livres</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Livres</h1>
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
                <h3>Ajouter un livre</h3>
                <form method="POST">
                    <div><label>Titre:</label> <input type="text" name="titre" required></div>
                    <div><label>ISBN:</label> <input type="text" name="isbn"></div>
                    <div><label>Année:</label> <input type="number" name="annee"></div>
                    <div><label>Quantité:</label> <input type="number" name="quantite" value="1"></div>
                    <div><label>Auteur:</label> 
                        <select name="auteur_id">
                            <option value="">Sélectionner</option>
                            <?php foreach($auteurs as $a): ?>
                                <option value="<?= $a['id'] ?>"><?= $a['prenom'] . ' ' . $a['nom'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div><label>Catégorie:</label>
                        <select name="categorie_id">
                            <option value="">Sélectionner</option>
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= $c['libelle'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" name="ajouter">Enregistrer</button>
                    <a href="livres.php" class="btn-retour">Annuler</a>
                </form>
            <?php endif; ?>
            
            <?php if(isset($_GET['modifier'])): 
                $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
                $stmt->execute([$_GET['modifier']]);
                $livre = $stmt->fetch();
            ?>
                <h3>Modifier le livre</h3>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $livre['id'] ?>">
                    <div><label>Titre:</label> <input type="text" name="titre" value="<?= $livre['titre'] ?>" required></div>
                    <div><label>ISBN:</label> <input type="text" name="isbn" value="<?= $livre['isbn'] ?>"></div>
                    <div><label>Année:</label> <input type="number" name="annee" value="<?= $livre['annee'] ?>"></div>
                    <div><label>Quantité:</label> <input type="number" name="quantite" value="<?= $livre['quantite'] ?>"></div>
                    <div><label>Auteur:</label> 
                        <select name="auteur_id">
                            <option value="">Sélectionner</option>
                            <?php foreach($auteurs as $a): ?>
                                <option value="<?= $a['id'] ?>" <?= $a['id'] == $livre['auteur_id'] ? 'selected' : '' ?>>
                                    <?= $a['prenom'] . ' ' . $a['nom'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div><label>Catégorie:</label>
                        <select name="categorie_id">
                            <option value="">Sélectionner</option>
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $c['id'] == $livre['categorie_id'] ? 'selected' : '' ?>>
                                    <?= $c['libelle'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" name="modifier">Modifier</button>
                    <a href="livres.php" class="btn-retour">Annuler</a>
                </form>
            <?php endif; ?>
            
            <table>
                <tr>
                    <th>Titre</th><th>ISBN</th><th>Année</th><th>Auteur</th><th>Catégorie</th><th>Qte</th><th>Actions</th>
                </tr>
                <?php foreach($livres as $l): ?>
                <tr>
                    <td><?= $l['titre'] ?></td>
                    <td><?= $l['isbn'] ?></td>
                    <td><?= $l['annee'] ?></td>
                    <td><?= $l['prenom'] . ' ' . $l['auteur_nom'] ?></td>
                    <td><?= $l['libelle'] ?></td>
                    <td><?= $l['quantite'] ?></td>
                    <td>
                        <a href="?modifier=<?= $l['id'] ?>" class="btn btn-modifier">Modifier</a>
                        <a href="?supprimer=<?= $l['id'] ?>" class="btn btn-supprimer" onclick="return confirm('Supprimer?')">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>