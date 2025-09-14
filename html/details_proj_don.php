
<?php
require_once '../php/details.projet.don.php'; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<link rel="stylesheet" href="../css/details.proj.don.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Projet</title>
  
</head>
<body>

<div class="container">
    <h1>Détails du Projet</h1>

    <?php
    // Check if any project exists with the specified project_id
    if (mysqli_num_rows($result) > 0) {
        // Display the project details
        $project = mysqli_fetch_assoc($result);
        echo "<div class='project-item'>";
        echo "<h3>" . htmlspecialchars($project['titre']) . "</h3>";
        echo "<p>" . htmlspecialchars($project['description']) . "</p>";
        echo "<p>Montant à collecter: €" . number_format($project['montant_total_a_collecter'], 2) . "</p>";
        echo "<p>Montant collecté: €" . number_format($project['montant_total_collecte'], 2) . "</p>";
        echo "<p>Date limite: " . htmlspecialchars($project['date_limite']) . "</p>";
        // Corrected the anchor link
        echo "<a href='donate.php?project_id=" . $project['id_projet'] . "'>Faire un don</a>";
        echo "</div>";
    } else {
        echo "<p>Aucun projet trouvé avec cet ID.</p>";
    }
    ?>
</div>

</body>
</html>
