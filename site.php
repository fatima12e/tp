<?php
require "connexion.php";

if(isset($_GET['supprimer'])){
  $id = $_GET['supprimer'];
  mysqli_query($connexion, "DELETE FROM utilisateurs WHERE id=$id");
}

if(isset($_POST['ajouter'])){
  $nom = $_POST['nom'];
  $filiere = $_POST['filiere'];
  $moyenne = $_POST['moyenne'];
  $passe = $_POST['passe'];
  mysqli_query($connexion, "INSERT INTO utilisateurs(nom, filiere, moyenne, passe) VALUES('$nom','$filiere','$moyenne','$passe')");
}

if(isset($_POST['modifier'])){
  $id = $_POST['id'];
  $nom = $_POST['nom'];
  $filiere = $_POST['filiere'];
  $moyenne = $_POST['moyenne'];
  $passe = $_POST['passe'];
  mysqli_query($connexion, "UPDATE utilisateurs SET nom='$nom', filiere='$filiere', moyenne='$moyenne', passe='$passe' WHERE id=$id");
}

$resultat = mysqli_query($connexion, "SELECT * FROM utilisateurs");
?>

<h1>Mon Site - UADB Cours</h1>

<h2>Ajouter dans utilisateurs</h2>
<form method="POST">
  Nom: <input name="nom" required>
  Filiere: <input name="filiere" required>
  Moyenne: <input type="number" name="moyenne" required>
  Passe: <input name="passe" required>
  <button name="ajouter">Ajouter</button>
</form>

<hr>

<h2>Liste - uadb.cours / utilisateurs</h2>
<table border="1" cellpadding="8">
<tr><th>Nom</th><th>Filiere</th><th>Moyenne</th><th>Passe</th><th>Action</th></tr>

<?php while($u = mysqli_fetch_assoc($resultat)){ ?>
<tr>
  <td><?php echo $u['nom']; ?></td>
  <td><?php echo $u['filiere']; ?></td>
  <td><?php echo $u['moyenne']; ?></td>
  <td><?php echo $u['passe']; ?></td>
  <td>
    <a href="site.php?modifier=<?php echo $u['id']; ?>">Modifier</a> |
    <a href="site.php?supprimer=<?php echo $u['id']; ?>">Supprimer</a>
  </td>
</tr>
<?php } ?>
</table>

<?php
if(isset($_GET['modifier'])){
  $id = $_GET['modifier'];
  $r = mysqli_query($connexion, "SELECT * FROM utilisateurs WHERE id=$id");
  $m = mysqli_fetch_assoc($r);
?>
<hr>
<h2>Modifier <?php echo $m['nom']; ?></h2>
<form method="POST">
  <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
  Nom: <input name="nom" value="<?php echo $m['nom']; ?>">
  Filiere: <input name="filiere" value="<?php echo $m['filiere']; ?>">
  Moyenne: <input name="moyenne" value="<?php echo $m['moyenne']; ?>">
  Passe: <input name="passe" value="<?php echo $m['passe']; ?>">
  <button name="modifier">Enregistrer</button>
</form>
<?php } ?>