<?php
require "db.php";

$sql = "SELECT * FROM services ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Date</th>
        <th>Time</th>
        <th>Preacher</th>
      </tr>";

foreach($data as $s){
    echo "<tr>
        <td>{$s['id']}</td>
        <td>{$s['service_name']}</td>
        <td>{$s['service_date']}</td>
        <td>{$s['service_time']}</td>
        <td>{$s['preacher']}</td>
    </tr>";
}

echo "</table>";
?>