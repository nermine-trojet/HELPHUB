

<?php



session_start(); 



require_once 'C:/xampp/htdocs/archlog/config/config.php';



if (isset($_POST["submit"])) {

    
    $pseudo = $_POST["pseudo"];
    $pwrd = $_POST["pwrd"];
  

    $result = mysqli_query($con, "SELECT * FROM responsable_association WHERE pseudo='$pseudo'");
    $row = mysqli_fetch_assoc($result);


    if (mysqli_num_rows($result) > 0) {

        if ($pwrd == $row["pwrd"]) {
            $_SESSION["login"] = true;
            $_SESSION["id_responsable"] = $row["id_responsable"];
    
     header("Location: ../html/manager.dash.html");
     exit();
     
          
         
        } else {
            echo 
            "<script>alert('wrong password !!');</script>";
        }
    } else {
        echo 
        "<script>alert('User not registered  !!');</script>";
    }
}
?>

