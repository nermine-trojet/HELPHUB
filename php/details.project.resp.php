<?php
session_start();
require_once 'C:/xampp/htdocs/archlog/config/config.php';

if (!isset($_SESSION["login"]) || !isset($_SESSION["id_responsable"])) {
    header("Location: ../html/login.resp.html");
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


$query_projects = "SELECT * FROM projet WHERE id_responsable_association = $id";
$result_projects = mysqli_query($con, $query_projects);

$projects_message = null; 

if (!$result_projects) {
    $projects_message = "Erreur lors de la récupération des projets.";
} elseif (mysqli_num_rows($result_projects) == 0) {
    $projects_message = "Aucun projet trouvé.";
}
?>
