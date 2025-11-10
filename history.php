<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'medtrack_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from the tracker table
$sql = "SELECT id, prescription_name, dosage, duration, created_at FROM tracker";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription Tracker</title>
    <link rel="stylesheet" href="style.css">
    <!-- Include FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            padding: 20px;
        }
        .tracker-container {
            width: 80%;
            margin: auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #1d3557;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ccc;
        }
        th {
            background-color: #457b9d;
            color: white;
        }
        .complete {
            background-color: #a8e6cf;
        }
        .ongoing {
            background-color: #ffd3b6;
        }
        i {
            margin-right: 8px;
        }
    </style>
</head>
<body>
<!-- Sidebar -->
    <div class="sidebar">
        <h2>MedTrack</h2>
        <div class="user-profile">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user_name); ?>&size=80" alt="User Profile" class="profile-logo">
            <p>Welcome, <?php echo htmlspecialchars($user_name); ?></p>
        </div>
        <ul>
             <ul>
            <li><a href="homepage.html">Home</a></li>
            <li><a href="tracker.html">Tracker</a></li>
            <li><a href="appointments.html">Appointments</a></li>
            <li><a href="billing.php">Billing</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    <div class="tracker-container">
        <h1><i class="fas fa-pills"></i> Prescription Tracker</h1>
        <table>
            <thead>
                <tr>
                    <th><i class="fas fa-file-medical"></i> Prescription</th>
                    <th><i class="fas fa-prescription-bottle-alt"></i> Dosage</th>
                    <th><i class="fas fa-clock"></i> Duration (Days)</th>
                    <th><i class="fas fa-calendar-check"></i> Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // Calculate prescription status
                        $start_date = strtotime($row['created_at']);
               $current_date = new DateTime(); // Current date
               $end_date = new DateTime('2024-12-30'); // Example end date

                        $status = ($current_date >= $end_date) ? 'complete' : 'ongoing';
                        $status_text = ($current_date >= $end_date) ? 'Completed' : 'Ongoing';
                        echo "<tr class='{$status}'>
                                <td>{$row['prescription_name']}</td>
                                <td>{$row['dosage']}</td>
                                <td>{$row['duration']}</td>
                                <td>{$status_text}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No prescriptions recorded.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
