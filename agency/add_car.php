<?php
session_start();

if ($_SESSION['role'] != 'agency') {
    die("Access Denied");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Car</title>
</head>
<body>

<h2>Add New Car</h2>

<form action="../actions/add_car_action.php" method="POST">

    Model: <input type="text" name="model" required><br><br>

    Vehicle Number: <input type="text" name="vehicle_number" required><br><br>

    Seating Capacity: <input type="number" name="seating_capacity" required><br><br>

    Rent per Day: <input type="number" name="rent_per_day" required><br><br>

    <button type="submit">Add Car</button>

</form>

</body>
</html>