<?php
session_start();
require_once 'C:/xampp/htdocs/archlog/config/config.php';                       
                                                                          
$search_keyword = '';
if (isset($_POST['search_keyword'])) {
    $search_keyword = mysqli_real_escape_string($con, $_POST['search_keyword']);
}


if ($search_keyword == '') {
                                                                          
    $sql = "SELECT * 
            FROM projet 
            WHERE date_limite >= CURDATE() 
                AND montant_total_collecte < montant_total_a_collecter 
            ORDER BY date_limite DESC";
} else {
                                                                           
    $sql = "SELECT * 
    FROM projet 
    WHERE date_limite >= CURDATE() 
        AND montant_total_collecte < montant_total_a_collecter 
        AND titre LIKE '%$search_keyword%' 
    ORDER BY date_limite DESC";
}

                                                                             
$result = mysqli_query($con, $sql);
?>





