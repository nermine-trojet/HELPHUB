<?php
session_start();
require_once 'C:/xampp/htdocs/archlog/config/config.php';  

$project_id = '';
if (isset($_GET['project_id'])) {
    $project_id = mysqli_real_escape_string($con, $_GET['project_id']);
}


if ($project_id == '') {
    echo "<p>Aucun projet spécifié.</p>";
    exit();
} else {
    
    $sql = "SELECT * 
            FROM projet 
            WHERE id_projet = $project_id 
                AND date_limite >= CURDATE() 
                AND montant_total_collecte < montant_total_a_collecter";
}

$result = mysqli_query($con, $sql);
?>
