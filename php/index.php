<?php
echo "<h1>Docker Swarm fonctionne ! ✅</h1>";
echo "<p>Version PHP : " . phpversion() . "</p>";

$conn = new mysqli("mariadb", "swarmuser", "swarmpassword", "swarmdb");
if ($conn->connect_error) {
    echo "<p>Connexion DB : ❌ " . $conn->connect_error . "</p>";
} else {
    echo "<p>Connexion DB : ✅ Connecté à MariaDB !</p>";
}
?>
