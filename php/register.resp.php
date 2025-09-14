<?php
session_start();

require_once 'C:/xampp/htdocs/archlog/config/config.php';

if (isset($_POST["submit"])) {                                              // Check if the form is submitted

                                                                                              // File upload handling
    $file = $_FILES['logo']['name'];                                        // Original file name
    $tempname = $_FILES['logo']['tmp_name'];
    // Sets the final location for the uploaded file, inside the images folder
    $folder = __DIR__ . '/../images/' . $file;                                // Path to the Images folder

                                                                               // Retrieve form data
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $cin = $_POST["cin"];
    $email = $_POST["email"];
    $nom_association = $_POST["nom_association"];
    $adresse_association = $_POST["adresse_association"];
    $matricule_fiscal = $_POST["matricule_fiscal"];
    $pseudo = $_POST["pseudo"];
    $pwrd = $_POST["pwrd"];

    // Check for duplicate email or username
    $duplicate = mysqli_query($con, "SELECT * FROM responsable_association WHERE nom = '$nom' OR email = '$email' OR pseudo = '$pseudo'");

    if (mysqli_num_rows($duplicate) > 0) {
        // Duplicate found
        echo "<script>alert('Username or email has already been taken');</script>";
    } else {
        // No duplicates found, proceed with file upload and database insertion
        if (move_uploaded_file($tempname, $folder)) { // Upload file
            // Insert data into the database
            $query = "INSERT INTO responsable_association (nom, prenom, CIN, email, nom_association, adresse_association, matricule_fiscal, logo, pseudo, pwrd) 
                      VALUES ('$nom', '$prenom', '$cin', '$email', '$nom_association', '$adresse_association', '$matricule_fiscal', '$folder', '$pseudo', '$pwrd')";
            
            if (mysqli_query($con, $query)) {
                echo "<script>alert('User registered successfully');</script>";
                // Redirect to the index page after successful registration
                header("Location: ../index.php");
                exit();
            } else {
                echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
            }
        } else {
            echo "<script>alert('File upload failed');</script>";
        }
    }
}
?>













