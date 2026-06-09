<?php
require "db.php";

$fullname = $_POST['fullname'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$date = $_POST['date_of_joining'];

$sql = "INSERT INTO members (fullname, phone, gender, date_of_joining)
        VALUES (:fullname, :phone, :gender, :date_of_joining)";

$stmt = $conn->prepare($sql);

$stmt->bindParam(':fullname', $fullname);
$stmt->bindParam(':phone', $phone);
$stmt->bindParam(':gender', $gender);
$stmt->bindParam(':date_of_joining', $date);

if($stmt->execute()){
    echo "✅ Member added successfully";
} else {
    echo "❌ Failed to add member";
}
?>