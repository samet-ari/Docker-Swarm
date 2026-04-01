<?php
echo "<h1>Docker Swarm Çalışıyor! ✅</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";

$conn = new mysqli("mariadb", "swarmuser", "swarmpassword", "swarmdb");
if ($conn->connect_error) {
    echo "<p>DB Bağlantısı: ❌ " . $conn->connect_error . "</p>";
} else {
    echo "<p>DB Bağlantısı: ✅ MariaDB'ye bağlandı!</p>";
}
?>
