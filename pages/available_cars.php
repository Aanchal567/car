<?php
session_start();
include("../config/db.php");

// 🔥 IMPORTANT: query likhna zaroori hai
$sql = "SELECT * FROM cars";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Cars</title>
</head>
<body>

<h2>Available Cars</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div style="border:1px solid black; padding:10px; margin:10px;">
    
    <p>Model: <?php echo $row['model']; ?></p>
    <p>Vehicle Number: <?php echo $row['vehicle_number']; ?></p>
    <p>Seating: <?php echo $row['seating_capacity']; ?></p>
    <p>Rent per day: <?php echo $row['rent_per_day']; ?></p>

    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'customer') { ?>

        <form action="../actions/rent_car_action.php" method="POST">
            
            <input type="hidden" name="car_id" value="<?php echo $row['id']; ?>">

            Days:
            <select name="days">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
            </select>

            <br><br>

            Start Date:
            <input type="date" name="start_date" required>

            <br><br>

            <button type="submit">Rent Car</button>

        </form>

    <?php } ?>

</div>

<?php } ?>

</body>
</html>