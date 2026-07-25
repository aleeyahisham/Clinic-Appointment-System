<?php 
include("db_connect.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Check Appointment Status</title>
</head>
<body>
    <div class="container" style="margin-top: 20px;">
        <div class="search-form">
            <h5 class="mb-4" style="text-align: center;">Check Appointment Status</h5>
            <form method="POST">
                <div class="form-group">
                    <label for="searchID">Enter Your ID</label>
                    <input type="text" class="form-control" id="searchID" name="searchID" required>
                </div><br>
                <button type="submit" name="searchSubmit" class="btn btn-primary">Check Status</button>
            </form>
        </div>
        <?php
        if(isset($_POST['searchSubmit'])) {
            if (isset($_POST['searchID']) && !empty($_POST['searchID'])) {
                $searchID = mysqli_real_escape_string($connect, $_POST['searchID']);

                // Correct column name is used here
                $searchQuery = "SELECT * FROM appointment WHERE patientID='$searchID'";
                $searchResult = mysqli_query($connect, $searchQuery);

                if(mysqli_num_rows($searchResult) > 0){
                    echo "<div class='result'>";
                    echo "<table class='table' style='width:1105px;'>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>";
                    while($row = mysqli_fetch_assoc($searchResult)) {
                        $name = isset($row['full_name']) ? htmlspecialchars($row['full_name']) : 'N/A';
                        $phone = isset($row['phone']) ? htmlspecialchars($row['phone']) : 'N/A';
                        $department = isset($row['department']) ? htmlspecialchars($row['department']) : 'N/A';
                        $doctor = isset($row['doctor']) ? htmlspecialchars($row['doctor']) : 'N/A';
                        $date = isset($row['appointment_date']) ? htmlspecialchars($row['appointment_date']) : 'N/A';
                        $time = isset($row['time']) ? htmlspecialchars($row['time']) : 'N/A';
                        $status = isset($row['status']) ? htmlspecialchars($row['status']) : 'N/A';

                        echo "<tr>
                            <td>$name</td>
                            <td>$phone</td>
                            <td>$department</td>
                            <td>$doctor</td>
                            <td>$date</td>
                            <td>$time</td>
                            <td>$status</td>
                        </tr>";
                    }
                    echo "</table></div>";
                } else {
                    echo "<p>No appointments found for the provided ID.</p>";
                }
            } else {
                echo "<p>Please enter a valid ID.</p>";
            }
        }
        mysqli_close($connect);
        ?>
    </div>
    <footer style="text-align: center; padding: 20px; background-color: #f0f0f0; margin-top: 50px;">
        <?php include('footer.php'); ?>
    </footer>
</body>
</html>
