<?php
// Include the first file to get the variables
// This loads another PHP file (resp.projet.details.php) from the php folder.
require_once '../php/resp.projet.details.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Projets</title>
    <link rel="stylesheet" href="../css/resp.pro.details.css"> <!-- external CSS file -->
</head>
<body>

<div class="profile-container">
    <h1>Mes Projets</h1>
    <form method="POST" action="http://localhost/archlog/html/resp.projet.details.php" enctype="multipart/form-data">
  





        <!--Projects Display Section-->
    <div class="projects-container">
        <?php
        // Check if $projects_message is set and display it
        if (isset($projects_message) && $projects_message) {
            echo "<p>$projects_message</p>";
        } elseif ($result_projects && mysqli_num_rows($result_projects) > 0) {
            // Iterate through the projects
            while ($project = mysqli_fetch_assoc($result_projects)) {
                // Retrieve the list of donors for each project
                $project_id = $project['id_projet'];
                $query_donors = "SELECT d.nom, d.prenom, dp.montant_participation 
                                 FROM donateur AS d
                                 JOIN donateur_project AS dp ON d.id_donateur = dp.id_donateur
                                 WHERE dp.id_project = $project_id";
                $result_donors = mysqli_query($con, $query_donors);

                // Calculate total amount collected
                $total_collected = 0;
                while ($donor = mysqli_fetch_assoc($result_donors)) {
                    $total_collected += $donor['montant_participation'];
                }

                // Calculate the remaining amount to be collected
                $remaining_amount = $project['montant_total_a_collecter'] - $total_collected;
                
                echo "<div class='project-item'>";
                echo "<div class='project-title'>" . htmlspecialchars($project['titre']) . "</div>";
                echo "<div class='project-description'>" . htmlspecialchars($project['description']) . "</div>";
                echo "<div class='project-details'>
                          <p><strong>Montant Objectif: </strong>" . number_format($project['montant_total_a_collecter'], 2, ',', ' ') . " €</p>
                          <p><strong>Montant Collecté: </strong>" . number_format($total_collected, 2, ',', ' ') . " €</p>
                          <p><strong>Montant Restant à Collecter: </strong>" . number_format($remaining_amount, 2, ',', ' ') . " €</p>
                      </div>";

                // Display list of donors
                echo "<div class='donors-list'>";
                echo "<h3>Liste des Donateurs</h3>";
                echo "<table>";
                echo "<thead><tr><th>Nom</th><th>Prénom</th><th>Montant Donné (€)</th></tr></thead><tbody>";

                // Reset pointer to the beginning of donors list
                mysqli_data_seek($result_donors, 0);
                while ($donor = mysqli_fetch_assoc($result_donors)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($donor['nom']) . "</td>";
                    echo "<td>" . htmlspecialchars($donor['prenom']) . "</td>";
                    echo "<td>" . number_format($donor['montant_participation'], 2, ',', ' ') . " €</td>";
                    echo "</tr>";
                }
                echo "</tbody></table></div>";
                echo "</div>"; // End of project-item
            }
        }
        ?>
        
<a href="manager.dash.html" class="btn">go back </a>

    </div>
</div>

</body>
</html>
