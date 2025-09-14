<?php
session_start();
require_once 'C:/xampp/htdocs/archlog/config/config.php';


if (!isset($_SESSION["login"]) || !isset($_SESSION["id_responsable"])) {
    header("Location: ../html/afficherpro.php");
    exit();
}

$id = $_SESSION["id_responsable"];
$query = "SELECT * FROM responsable_association WHERE id_responsable = $id";
$result = mysqli_query($con, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<h2>Profil non trouvé</h2>";
    exit();
}

$user = mysqli_fetch_assoc($result);

if (isset($_POST["update"])) {
   
    $nom = mysqli_real_escape_string($con, $_POST["nom"]);
    $prenom = mysqli_real_escape_string($con, $_POST["prenom"]);
    $CIN = mysqli_real_escape_string($con, $_POST["CIN"]);
    $email = mysqli_real_escape_string($con, $_POST["email"]);
    $nom_association = mysqli_real_escape_string($con, $_POST["nom_association"]);
    $adresse_association = mysqli_real_escape_string($con, $_POST["adresse_association"]);
    $matricule_fiscal = mysqli_real_escape_string($con, $_POST["matricule_fiscal"]);
    $pseudo = mysqli_real_escape_string($con, $_POST["pseudo"]);

   
    $checkCin = mysqli_query($con, "SELECT * FROM responsable_association WHERE CIN='$CIN' AND id_responsable != $id");
    if (mysqli_num_rows($checkCin) > 0) {
        echo "<script>alert('Ce numéro CIN est déjà utilisé par un autre utilisateur.');</script>";
    } else {
       
        $logo = $user["logo"];
        if (!empty($_FILES["logo"]["name"])) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $logo = $target_dir . basename($_FILES["logo"]["name"]);
          
            move_uploaded_file($_FILES["logo"]["tmp_name"], $logo);
     
        }

       
        $updateQuery = "
            UPDATE responsable_association SET
                nom='$nom',
                prenom='$prenom',
                CIN='$CIN',
                email='$email',
                nom_association='$nom_association',
                adresse_association='$adresse_association',
                matricule_fiscal='$matricule_fiscal',
                pseudo='$pseudo',
                logo='$logo'
            WHERE id_responsable=$id
        ";

        if (mysqli_query($con, $updateQuery)) {
          
            echo  header("Location: ../html/afficherpro.php");        } else {
            echo "<script>alert('Erreur lors de la mise à jour.');</script>";
        }
    }
}
?>
