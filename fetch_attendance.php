<?php
require "db.php";

$sql = "SELECT attendance.*, members.fullname, services.service_name
        FROM attendance
        JOIN members ON attendance.member_id = members.id
        JOIN services ON attendance.service_id = services.id
        ORDER BY attendance.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>Member</th>
        <th>Service</th>
        <th>Status</th>
        <th>Date</th>
      </tr>";

foreach($data as $a){
    echo "<tr>
        <td>{$a['fullname']}</td>
        <td>{$a['service_name']}</td>
        <td>{$a['status']}</td>
        <td>{$a['attendance_date']}</td>
    </tr>";
}

echo "</table>";
?>