<?php
session_start();

require_once 'C:/xampp/htdocs/archlog/config/config.php';
if (!isset($_SESSION['id_donateur'])) {
    echo "Please log in to view your donation history.";
    exit;
}

$donateur_id = $_SESSION['id_donateur'];

$sql = "
    SELECT p.id_projet, p.titre, SUM(dp.montant_participation) AS total_don
    FROM projet p
    JOIN donateur_project dp ON p.id_projet = dp.id_project
    
    WHERE dp.id_donateur = ?
    GROUP BY p.id_projet
";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $donateur_id);

$stmt->execute();

$result = $stmt->get_result();

?>
