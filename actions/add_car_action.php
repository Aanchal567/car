<?php
session_start();
include("../config/db.php");

$model = $_POST['model'];
$vehicle_number = $_POST['vehicle_number'];
$seating_capacity = $_POST['seating_capacity'];
$rent_per_day = $_POST['rent_per_day'];

$agency_id = $_SESSION['user_id'];

$sql = "INSERT INTO cars (agency_id, model, vehicle_number, seating_capacity, rent_per_day)
VALUES ('$agency_id', '$model', '$vehicle_number', '$seating_capacity', '$rent_per_day')";

mysqli_query($conn, $sql);

echo "Car added successfully!";
?>