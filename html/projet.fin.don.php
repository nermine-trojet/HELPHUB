
<?php
require_once '../php/proj.fin.don.php'; // INCLUDE your PHP logic first
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<link rel="stylesheet" href="../css/projet.fin.don.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Dons - Projets</title>
    
</head>
<body>

<div class="container">
    <h1>Mes Dons aux Projets</h1>

    <?php
    // Check if the donateur has donated to any projects
    if ($result->num_rows > 0) {
        echo '<table>';
        echo '<tr><th>Titre du Projet</th><th>Montant Total des Dons (€)</th></tr>';
        
        // Output the project details and total donations for each project
        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['titre']) . '</td>';
            echo '<td>' . number_format($row['total_don'], 2, ',', ' ') . ' €</td>';
            echo '</tr>';
        }

        echo '</table>';
    } else {
        echo "<p>Aucun don trouvé pour vos projets.</p>";
    }
    ?>
     <a href="don.dash.html" class="btn">go back </a>
</div> 

</body>
</html>
