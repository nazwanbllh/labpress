<?php
error_reporting(0);
header("Content-Type: application/json");
require 'koneksi.php';

$sql = "SELECT nim FROM admin WHERE nim != ''";
$result = $conn->query($sql);

$admin_list = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $admin_list[] = $row['nim'];
    }
    echo json_encode(["status" => "success", "data" => $admin_list]);
} else {
    echo json_encode(["status" => "success", "data" => []]);
}

$conn->close();