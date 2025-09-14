<?php


session_start();

require_once 'C:/xampp/htdocs/archlog/config/config.php';

if (isset($_POST["submit"])) {

  
    

   
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $cin = $_POST["cin"];
    $email = $_POST["email"];
      $pseudo = $_POST["pseudo"];
    $pwrd = $_POST["pwrd"];

    
    $duplicate = mysqli_query($con, "SELECT * FROM donateur WHERE nom = '$nom' OR email = '$email'   OR pseudo = '$pseudo' ");

    if (mysqli_num_rows($duplicate) > 0) {
        echo "<script>alert('Username or email has already been taken');</script>";
    } else {
     
        $query = "INSERT INTO donateur (nom, prenom, email, CIN, pseudo, pwrd) 
        VALUES ('$nom', '$prenom',  '$email','$cin',  '$pseudo', '$pwrd')";

  
if (mysqli_query($con, $query)) {
    
    header("Location: ../index.php");
    exit(); 
} else {
    echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
}
}
}
?>