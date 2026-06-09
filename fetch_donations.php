<?php
require "db.php";

$sql = "SELECT donations.*, members.fullname 
        FROM donations 
        JOIN members ON donations.member_id = members.id
        ORDER BY donations.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>ID</th>
        <th>Member</th>
        <th>Amount</th>
        <th>Type</th>
        <th>Date</th>
      </tr>";

foreach($data as $d){
    echo "<tr>
        <td>{$d['id']}</td>
        <td>{$d['fullname']}</td>
        <td>{$d['amount']}</td>
        <td>{$d['donation_type']}</td>
        <td>{$d['donation_date']}</td>
    </tr>";
}

echo "</table>";
?>