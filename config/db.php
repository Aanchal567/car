<?php
$conn = mysqli_connect("localhost", "root", "", "car_rental");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>