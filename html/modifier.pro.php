
<?php
require_once '../php/modifier.php'; // INCLUDE your PHP logic first
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<link rel="stylesheet" href="../css/modifier.pro.css">
    <meta charset="UTF-8">
    <title>Modifier Profil</title>
    
</head>
<body>

<h1>Modifier mon Profil</h1>

<form method="POST" action="" enctype="multipart/form-data">
    <label for="nom">Nom:</label>
    <input type="text" name="nom" value="<?php echo htmlspecialchars($user['nom']); ?>" required>

    <label for="prenom">Prénom:</label>
    <input type="text" name="prenom" value="<?php echo htmlspecialchars($user['prenom']); ?>" required>

    <label for="CIN">CIN:</label>
    <input type="text" name="CIN" value="<?php echo htmlspecialchars($user['CIN']); ?>" required>

    <label for="email">Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

    <label for="nom_association">Nom de l'Association:</label>
    <input type="text" name="nom_association" value="<?php echo htmlspecialchars($user['nom_association']); ?>" required>

    <label for="adresse_association">Adresse de l'Association:</label>
    <input type="text" name="adresse_association" value="<?php echo htmlspecialchars($user['adresse_association']); ?>" required>

    <label for="matricule_fiscal">Matricule Fiscal:</label>
    <input type="text" name="matricule_fiscal" value="<?php echo htmlspecialchars($user['matricule_fiscal']); ?>" required>

    <label for="pseudo">Pseudo:</label>
    <input type="text" name="pseudo" value="<?php echo htmlspecialchars($user['pseudo']); ?>" required>

    <label for="logo">Logo de l'Association:</label>
    <input type="file" name="logo" accept="image/*" onchange="previewLogo(this)">
    <img id="logo-preview" src="<?php echo $user['logo'] ? $user['logo'] : ''; ?>" alt="Logo actuel">

    <button type="submit" name="update">Mettre à jour</button>
    <a href="manager_dash.php" class="btn">Retour</a>
</form>

<script>
    function previewLogo(input) {
        const preview = document.getElementById('logo-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => preview.src = e.target.result;
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

</body>
</html>



