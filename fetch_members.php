<?php
require "db.php";

$sql = "SELECT * FROM members ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();

$members = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Gender</th>
        <th>Date</th>
        <th>Action</th>
      </tr>";

foreach($members as $m){
    echo "<tr>
        <td>{$m['id']}</td>
        <td>{$m['fullname']}</td>
        <td>{$m['phone']}</td>
        <td>{$m['gender']}</td>
        <td>{$m['date_of_joining']}</td>
        <td>
            <button onclick='deleteMember({$m['id']})'>Delete</button>
        </td>
    </tr>";
}

echo "</table>";
?>

