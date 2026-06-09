<?php
require "db.php";

$sql = "SELECT SUM(amount) AS total FROM donations";
$stmt = $conn->prepare($sql);
$stmt->execute();

$result = $stmt->fetch(PDO::FETCH_ASSOC);

echo $result['total'] ?? 0;
?>