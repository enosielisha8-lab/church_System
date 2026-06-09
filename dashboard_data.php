<?php
require "db.php";

// MEMBERS
$m = $conn->query("SELECT COUNT(*) AS total FROM members")->fetch();

// DONATIONS
$d = $conn->query("SELECT SUM(amount) AS total FROM donations")->fetch();

// SERVICES
$s = $conn->query("SELECT COUNT(*) AS total FROM services")->fetch();

// ATTENDANCE
$a = $conn->query("SELECT COUNT(*) AS total FROM attendance")->fetch();

echo json_encode([
    "members" => $m['total'],
    "donations" => $d['total'] ?? 0,
    "services" => $s['total'],
    "attendance" => $a['total']
]);
?>
