<?php
include 'config.php';

// Emprunter un livre
if(isset($_POST['emprunter'])) {
    $date = date('Y-m-d');
    $sql = "INSERT INTO emprunts (livre_id, emprunteur_nom, date_emprunt, statut) VALUES (?, ?, ?, 'en_cours')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['livre_id'], $_POST['nom'], $date]);
    
    // Diminuer la quantité
    $pdo->prepare("UPDATE livres SET quantite = quantite - 1 WHERE id = ?")->execute([$_POST['livre_id']]);
    header("Location: emprunts.php");
}

// Retourner un livre
if(isset($_GET['retour'])) {
    $date = date('Y-m-d');
    $stmt = $pdo->prepare("UPDATE emprunts SET date_retour = ?, statut = 'termine' WHERE id = ?");
    $stmt->execute([$date, $_GET['retour']]);
    
    // Récupérer livre_id
    $stmt = $pdo->prepare("SELECT livre_id FROM emprunts WHERE id = ?");
    $stmt->execute([$_GET['retour']]);
    $emprunt = $stmt->fetch();
    
    // Augmenter la quantité
    $pdo->prepare("UPDATE livres SET quantite = quantite + 1 WHERE id = ?")->execute([$emprunt['livre_id']]);
    header("Location: emprunts.php");
}

$sql = "SELECT e.*, l.titre FROM emprunts e JOIN livres l ON e.livre_id = l.id ORDER BY e.date_emprunt DESC";
$emprunts = $pdo->query($sql)->fetchAll();

$livres_dispo = $pdo->query("SELECT id, titre FROM livres WHERE quantite > 0 ORDER BY titre")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Emprunts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Emprunts</h1>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="auteurs.php">Auteurs</a>
            <a href="categories.php">Catégories</a>
            <a href="livres.php">Livres</a>
            <a href="emprunts.php">Emprunts</a>
        </nav>
        <div class="content">
            <a href="?form=emprunter" class="btn btn-ajouter">+ Nouvel Emprunt</a>
            
            <?php if(isset($_GET['form'])): ?>
                <h3>Nouvel emprunt</h3>
                <form method="POST">
                    <div><label>Livre:</label>
                        <select name="livre_id" required>
                            <option value="">Choisir un livre</option>
                            <?php foreach($livres_dispo as $l): ?>
                                <option value="<?= $l['id'] ?>"><?= $l['titre'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div><label>Nom emprunteur:</label> <input type="text" name="nom" required></div>
                    <button type="submit" name="emprunter">Valider l'emprunt</button>
                    <a href="emprunts.php" class="btn-retour">Annuler</a>
                </form>
            <?php endif; ?>
            
            <table>
                <tr>
                    <th>Livre</th><th>Emprunteur</th><th>Date emprunt</th><th>Date retour</th><th>Statut</th><th>Action</th>
                </tr>
                <?php foreach($emprunts as $e): ?>
                <tr>
                    <td><?= $e['titre'] ?></td>
                    <td><?= $e['emprunteur_nom'] ?></td>
                    <td><?= $e['date_emprunt'] ?></td>
                    <td><?= $e['date_retour'] ?: 'En cours' ?></td>
                    <td><?= $e['statut'] == 'en_cours' ? 'En cours' : 'Terminé' ?></td>
                    <td>
                        <?php if($e['statut'] == 'en_cours'): ?>
                            <a href="?retour=<?= $e['id'] ?>" class="btn btn-modifier" onclick="return confirm('Valider le retour?')">Retour</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>