<?php
session_start();
require_once 'C:/xampp/htdocs/archlog/config/config.php';

if (!isset($_SESSION["login"]) || !isset($_SESSION["id_responsable"])) {
    header("Location: ../html/login.resp.html");
    exit();
}


$id = $_SESSION["id_responsable"];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_project_id"])) {
    $delete_id = intval($_POST["delete_project_id"]);


    $check_owner = "SELECT * FROM projet WHERE id_projet = $delete_id AND id_responsable_association = $id";
    $res_owner = mysqli_query($con, $check_owner);

    if ($res_owner && mysqli_num_rows($res_owner) > 0) {
        $check_donations = "SELECT COUNT(*) AS count FROM donateur_project WHERE id_project = $delete_id";
        $res_donations = mysqli_query($con, $check_donations);
        $don_count = mysqli_fetch_assoc($res_donations)['count'];

        if ($don_count == 0) {
            mysqli_query($con, "DELETE FROM projet WHERE id_projet = $delete_id");
            $success_message = "Projet supprimé avec succès.";
        } else {
            $error_message = "Ce projet ne peut pas être supprimé car il a reçu des dons.";
        }
    }
}

$query_projects = "
    SELECT p.* 
    FROM projet p 
    LEFT JOIN donateur_project dp ON p.id_projet = dp.id_project 
    WHERE p.id_responsable_association = $id
    GROUP BY p.id_projet
    HAVING COUNT(dp.id_donateur) = 0
";

$result_projects = mysqli_query($con, $query_projects);
?>