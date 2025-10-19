
<?php

global $conn;

$username = "root"; 
$password = "";
$host = "localhost";
$dbname = "gestion_scolarite"; 


$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
} else {
    echo "Connexion réussie <br>";
}
?>