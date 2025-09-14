
<?php
require_once '../php/delete.projet.resp.php'; // INCLUDE your PHP logic first
?>



<!DOCTYPE html>
<html lang="fr">
<head>
<link rel="stylesheet" href="../css/delete.resp.pro.css">
    <meta charset="UTF-8">
    <title>Projets Supprimables</title>
  
    <script>
        function confirmDelete(projectId) {
            if (confirm("Êtes-vous sûr de vouloir supprimer ce projet ?")) {
                document.getElementById('deleteForm-' + projectId).submit();
            }
        }
    </script>

</head>
<body>

<div class="container">
    <h1>Projets sans dons (supprimables)</h1>

    <?php if (isset($success_message)): ?>
        <div class="message success"><?= htmlspecialchars($success_message) ?></div>
    <?php endif; ?>

    <?php if (isset($error_message)): ?>
        <div class="message error"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <?php
    if (mysqli_num_rows($result_projects) === 0) {
        echo "<p style='text-align:center;'>Aucun projet supprimable trouvé.</p>";
    } else {
        while ($project = mysqli_fetch_assoc($result_projects)) {
            $project_id = $project['id_projet'];

            echo "<div class='project'>";
            echo "<div class='project-title'>" . htmlspecialchars($project['titre']) . "</div>";
            echo "<div class='project-description'>" . htmlspecialchars($project['description']) . "</div>";
            echo "<form id='deleteForm-$project_id' method='POST'>
                    <input type='hidden' name='delete_project_id' value='$project_id'>
                    <button type='button' class='delete-button' onclick='confirmDelete($project_id)'>Supprimer le projet</button>
                  </form>";
            echo "</div>";
        }
    }
    ?>
</div>

</body>
</html>
