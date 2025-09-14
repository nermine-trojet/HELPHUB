<?php
session_start();
require_once 'C:/xampp/htdocs/archlog/config/config.php';


if (isset($_POST["submit"])) {
    $titre = $_POST["titre"];
    $description = $_POST["description"];
    $date_limite = $_POST["date_limite"];
    $montant_total_a_collecter = $_POST["montant_total_a_collecter"];
    $montant_total_collecte = $_POST["montant_total_collecte"];
    $id_responsable_association = $_SESSION["id_responsable"];
     $check_responsable_query = "SELECT * FROM responsable_association WHERE id_responsable = '$id_responsable_association'";
    

    
    $check_responsable_result = mysqli_query($con, $check_responsable_query);

    if (mysqli_num_rows($check_responsable_result) == 0) {
        echo "<script>alert('Responsable does not exist. Please enter a valid ID.');</script>";
    } else {
        $query = "INSERT INTO projet (titre, description, date_limite, montant_total_a_collecter, montant_total_collecte, id_responsable_association)
                  VALUES ('$titre', '$description', '$date_limite', '$montant_total_a_collecter', '$montant_total_collecte', '$id_responsable_association')";

        if (mysqli_query($con, $query)) {
             header("Location: ../html/manager.dash.html");
        } else {
            echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
        }
    }
}
?>