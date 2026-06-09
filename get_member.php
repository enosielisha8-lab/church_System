<?php
require "db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM members WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
?>


<?php
require "db.php";

$id = $_POST['id'];
$fullname = $_POST['fullname'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$date = $_POST['date_of_joining'];

$sql = "UPDATE members 
        SET fullname=:fullname,
            phone=:phone,
            gender=:gender,
            date_of_joining=:date
        WHERE id=:id";

$stmt = $conn->prepare($sql);

$stmt->bindParam(':id', $id);
$stmt->bindParam(':fullname', $fullname);
$stmt->bindParam(':phone', $phone);
$stmt->bindParam(':gender', $gender);
$stmt->bindParam(':date', $date);

if($stmt->execute()){
    echo "Member updated successfully";
} else {
    echo "Update failed";
}
?>