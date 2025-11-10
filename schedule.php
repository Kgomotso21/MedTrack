<?php
// Start the session to access logged-in user information
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header('Location: signin.php'); // Redirect to login page if not logged in
    exit();
}

// Include the database connection file
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medtrack_db"; // Correct database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the logged-in user's name from session
$user_name = $_SESSION['user_name'];

// Fetch appointments for the logged-in user from the database
$sql = "SELECT * FROM appointments WHERE user_name = '$user_name' ORDER BY appointment_date DESC";
$result = $conn->query($sql);

// Check for database query errors
if (!$result) {
    die("Error in query: " . $conn->error);
}

?>
<style>
    /* General Body and Layout */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    background-color: #f4f4f9;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background-color: #333;
    color: #fff;
    padding: 20px;
    position: fixed;
    height: 100%;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 20px;
}

.sidebar .user-profile {
    text-align: center;
    margin-bottom: 20px;
}

.sidebar .user-profile img {
    border-radius: 50%;
    width: 80px;
    height: 80px;
}

.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li {
    margin: 10px 0;
}

.sidebar ul li a {
    color: #fff;
    text-decoration: none;
    padding: 10px;
    display: block;
    font-size: 16px;
    transition: background-color 0.3s;
}

.sidebar ul li a:hover {
    background-color: #575757;
}

/* Main Content */
.main-content {
    margin-left: 260px;
    padding: 20px;
    flex: 1;
    background-color: #fff;
}

h1 {
    color: #333;
    font-size: 28px;
    margin-bottom: 20px;
}

/* Appointments Section */
.appointments-section {
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

/* Appointments Table */
.appointments-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.appointments-table th, .appointments-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.appointments-table th {
    background-color: #f7f7f7;
    color: #333;
}

.appointments-table tr:hover {
    background-color: #f1f1f1;
}

/* Success Message */
.success-message {
    background-color: #4CAF50;
    color: #fff;
    padding: 15px;
    text-align: center;
    border-radius: 5px;
    display: none;
}

/* Footer */
footer {
    text-align: center;
    padding: 10px;
    background-color: #333;
    color: #fff;
    position: fixed;
    bottom: 0;
    width: 100%;
}

footer script {
    color: #fff;
    font-size: 14px;
}

</style>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedTrack - My Schedule</title>
    <link rel="stylesheet" href="style.css"> <!-- Add your CSS file link here -->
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
    

    <!-- Main Content -->
    <div class="main-content">
        <h1>My Scheduled Appointments</h1>

        <!-- Display Appointments -->
        <div class="appointments-section">
            <?php if ($result->num_rows > 0): ?>
                <table class="appointments-table">
                    <thead>
                        <tr>
                            <th>Appointment Date</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                                <td><?php echo htmlspecialchars($row['details']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>You have no scheduled appointments.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; <script>document.write(new Date().getFullYear());</script> MedTrack Service
    </footer>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
