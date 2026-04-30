<?php
include 'db.php';

$result = $conn->query("SELECT * FROM guides");

echo "<h2>Available Guides</h2>";

while($g = $result->fetch_assoc()){
    echo "
    <div>
        <h3>{$g['specialty']}</h3>
        📍 {$g['location']} <br>
        📞 {$g['phone']}
    </div><hr>";
}
?>