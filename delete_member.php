<?php
require "db.php";

$id = $_POST['id'];

$sql = "DELETE FROM members WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);

if($stmt->execute()){
    echo "Member deleted successfully";
} else {
    echo "Delete failed";
}
?>