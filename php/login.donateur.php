<?php
// include your database connection
session_start();
require_once 'C:/xampp/htdocs/archlog/config/config.php';




if (isset($_POST["submit"])) {
    $pseudo = $_POST["pseudo"];
    $pwrd = $_POST["pwrd"];

    // Make sure you query the database for user details based on pseudo (or email)
    $result = mysqli_query($con, "SELECT * FROM donateur WHERE pseudo='$pseudo' OR email='$pseudo'");
    $row = mysqli_fetch_assoc($result);

    if (mysqli_num_rows($result) > 0) {
        if ($pwrd == $row["pwrd"]) {
            // If login is successful, set session variables
            $_SESSION["login"] = true;
            $_SESSION["id_donateur"] = $row["id_donateur"];  // Store the user's ID
            header("Location: ../html/don.dash.html");
        } else {
            echo "<script>alert('Wrong password, please try again!');</script>";
        }
    } else {
        echo "<script>alert('User not registered, please sign up!');</script>";
    }
}
?>

