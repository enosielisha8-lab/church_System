<?php
require "db.php";

$member_id = $_POST['member_id'];
$amount = $_POST['amount'];
$type = $_POST['donation_type'];
$date = $_POST['donation_date'];

$sql = "INSERT INTO donations (member_id, amount, donation_type, donation_date)
        VALUES (:member_id, :amount, :type, :date)";

$stmt = $conn->prepare($sql);

$stmt->bindParam(':member_id', $member_id);
$stmt->bindParam(':amount', $amount);
$stmt->bindParam(':type', $type);
$stmt->bindParam(':date', $date);

if($stmt->execute()){
    echo "✅ Donation added successfully";
} else {
    echo "❌ Failed to add donation";
}
?>

