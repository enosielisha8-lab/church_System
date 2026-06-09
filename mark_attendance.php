<?php
require "db.php";

$member_id = $_POST['member_id'];
$service_id = $_POST['service_id'];
$status = $_POST['status'];

$sql = "INSERT INTO attendance (member_id, service_id, status, attendance_date)
        VALUES (:member_id, :service_id, :status, CURDATE())";

$stmt = $conn->prepare($sql);

$stmt->bindParam(':member_id', $member_id);
$stmt->bindParam(':service_id', $service_id);
$stmt->bindParam(':status', $status);

if($stmt->execute()){
    echo "✅ Attendance recorded";
} else {
    echo "❌ Failed";
}
?>