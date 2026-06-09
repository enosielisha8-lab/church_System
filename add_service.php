<?php
require "db.php";

$name = $_POST['service_name'];
$date = $_POST['service_date'];
$time = $_POST['service_time'];
$preacher = $_POST['preacher'];

$sql = "INSERT INTO services (service_name, service_date, service_time, preacher)
        VALUES (:name, :date, :time, :preacher)";

$stmt = $conn->prepare($sql);

$stmt->bindParam(':name', $name);
$stmt->bindParam(':date', $date);
$stmt->bindParam(':time', $time);
$stmt->bindParam(':preacher', $preacher);

if($stmt->execute()){
    echo "✅ Service added successfully";
} else {
    echo "❌ Failed to add service";
}
?>