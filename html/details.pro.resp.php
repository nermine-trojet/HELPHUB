<?php
require_once '../php/details.project.resp.php'; // INCLUDE your PHP logic first
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<link rel="stylesheet" href="../css/details.pro.resp.css">
    <meta charset="UTF-8">
    <title>Mes Projets</title>
</head>
<body>

<div class="profile-container">
    <h1>Mes Projets</h1>

    <div class="projects-container">
        <?php
        if (!empty($projects_message)) {
            echo "<p>$projects_message</p>";
        } else {
            while ($project = mysqli_fetch_assoc($result_projects)) {
                echo "<div class='project-item'>";
                echo "<div class='project-title'>" . htmlspecialchars($project['titre']) . "</div>";
                echo "<div class='project-description'>" . htmlspecialchars($project['description']) . "</div>";
                echo "<div class='project-details'></div>";
                echo "</div>";
            }
        }
          ?>  <a href="manager.dash.html" class="btn">go back </a>
       
    </div>
</div>

</body>
</html>

