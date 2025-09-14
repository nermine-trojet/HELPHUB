<?php
require_once '../php/donatee.php'; // INCLUDE your PHP logic first
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faire un Don</title>
    <link rel="stylesheet" href="../css/donate.css">

</head>
<body>

<div class="container">
    <h1>Faire un Don pour le Projet "<?php echo htmlspecialchars($project['titre']); ?>"</h1>

    <form method="POST" action="">
        <div class="form-group">
            <label for="montant_participation">Montant de la participation (€):</label>
            <input type="number" name="montant_participation" id="montant_participation" step="0.01" min="0.01" required />
        </div>

        <div class="form-group">
            <button type="submit">Faire un Don</button>
        </div>
    </form>

    <div class="back-button">
        <a href="donateur_dash.php">Retour au tableau de bord</a>
    </div>
</div>

<?php if ($show_alert): ?>
    <script>
        alert("<?php echo $message; ?>");
    </script>
<?php endif; ?>

</body>
</html>
