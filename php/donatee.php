<?php
session_start();

require_once 'C:/xampp/htdocs/archlog/config/config.php';  



if (!isset($_SESSION['id_donateur'])) {
 
    echo "Please log in to make a donation.";
    exit;
}


$project_id = isset($_GET['project_id']) ? $_GET['project_id'] : 0;

if ($project_id > 0) {
    
    $sql = "SELECT * FROM projet WHERE id_projet = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        
        $project = $result->fetch_assoc();
    } else {
        
        echo "Project not found!";
        exit;
    }
} else {
    echo "Invalid project ID!";
    exit;
}


$message = '';
$show_alert = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   
    $montant_participation = isset($_POST['montant_participation']) ? $_POST['montant_participation'] : 0;

    
    if ($montant_participation > 0) {
        
        $donateur_id = $_SESSION['id_donateur'];

        $sql_donation = "INSERT INTO donateur_project (id_donateur, id_project, montant_participation) VALUES (?, ?, ?)";
        $stmt_donation = $con->prepare($sql_donation);
        $stmt_donation->bind_param("iis", $donateur_id, $project_id, $montant_participation);
        $stmt_donation->execute();

      
        if ($stmt_donation->affected_rows > 0) {
            
            $sql_update_project = "UPDATE projet SET montant_total_collecte = montant_total_collecte + ? WHERE id_projet = ?";
            $stmt_update_project = $con->prepare($sql_update_project);
            $stmt_update_project->bind_param("di", $montant_participation, $project_id);
            $stmt_update_project->execute();

            $message = "Donation successful! Thank you for your contribution.";
            $show_alert = true;
        } else {
            $message = "Error: Unable to process your donation. Please try again.";
        }
    } else {
        $message = "Please enter a valid donation amount.";
    }
}
?>