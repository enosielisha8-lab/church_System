<?php
require "db.php";

$keyword = $_GET['keyword'];

$sql = "SELECT * FROM members 
        WHERE fullname LIKE :keyword 
        OR phone LIKE :keyword";

$stmt = $conn->prepare($sql);
$stmt->bindValue(':keyword', "%$keyword%");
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
            <button onclick='editMember({$m['id']})'>Edit</button>
            <button onclick='deleteMember({$m['id']})'>Delete</button>
        </td>
    </tr>";
}

echo "</table>";
?>