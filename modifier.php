<?php 
require "connexion.php";
$id = $_GET["id"];
$resultat = mysqli_query($connexion ,"SELECT*FROM utilisateurs WHERE id=$id");
$user = mysqli_fetch_assoc($resultat);
?>
<h2> MODIFIER UTILISATEUR</h2>
<form action="modifier_traitement.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
    Nom : <input type="text" name="nom" value="<?php echo $user['nom']; ?>" required><br><br>
      Filiere : <input type="text" name="filiere" value="<?php echo $user['filiere']; ?>" required><br><br>
        Moyenne: <input type="number" name="moyenne" value="<?php echo $user['moyenne']; ?>" required><br><br>
          Code: <input type="password" name="passe" value="<?php echo $user['passe']; ?>" required><br><br>
          <button type="submit">Modifier</button>
</form>