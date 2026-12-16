<link rel="stylesheet" href="styles.css">
<?php 
$cnx=mysqli_connect(getenv("DB_HOST") ?: "localhost", getenv("DB_USER") ?: "root", getenv("DB_PASSWORD") ?: "", getenv("DB_NAME") ?: "assassinscreed_database") or die("Unable To Locate The Data_Base");
?>