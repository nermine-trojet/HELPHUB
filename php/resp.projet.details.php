<?php
session_start(); // Must be at the top
require_once 'C:/xampp/htdocs/archlog/config/config.php';

if (!isset($_SESSION["login"]) || !isset($_SESSION["id_responsable"])) {
    header("Location: http://localhost/archlog/html/login.resp.html");
    exit();
}

// Retrieve profile of the user
$id = $_SESSION["id_responsable"];
$query = "SELECT * FROM responsable_association WHERE id_responsable = $id";
$result = mysqli_query($con, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<h2>Profil non trouvé</h2>";
    exit();
}

$user = mysqli_fetch_assoc($result);

// Retrieve projects submitted by this responsible association
$query_projects = "SELECT * FROM projet WHERE id_responsable_association = $id";
$result_projects = mysqli_query($con, $query_projects);

// Initialize the $projects_message variable to an empty string by default
$projects_message = '';

if ($result_projects === false) {
    // Handle query error
    echo "<h2>Error: Unable to retrieve projects.</h2>";
    exit();
}

if (mysqli_num_rows($result_projects) == 0) {
    $projects_message = "Aucun projet trouvé.";
}

?>