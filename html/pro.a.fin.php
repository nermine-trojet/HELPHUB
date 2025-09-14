
<?php
require_once '../php/projet.a.fin.php'; // INCLUDE your PHP logic first
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<link rel="stylesheet" href="../css/proj.a.fin.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rechercher des projets</title>

</head>

<body>

<div class="container">
    <h1>Rechercher des projets d'aide</h1>

    <div class="search-form">
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="search_keyword" placeholder="Rechercher par titre..." value="<?php echo htmlspecialchars($search_keyword); ?>" />
        <button type="submit">Rechercher</button>
    </form>
</div>


    <?php
    // Check if any projects exist
    if (mysqli_num_rows($result) > 0) {
        // Display each project
        while ($project = mysqli_fetch_assoc($result)) {
            echo "<div class='project-item'>";
            echo "<h3>" . htmlspecialchars($project['titre']) . "</h3>";
            echo "<p>" . htmlspecialchars($project['description']) . "</p>";
             echo "<a href='details_proj_don.php?project_id=" . $project['id_projet'] . "'>Afficher les détails du projet</a>";
             echo "</div>";
        }
    } else {
        echo "<p>Aucun projet trouvé.</p>";
    }
    ?>
</div>

</body>
</html>






















