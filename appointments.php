<?php
// Include database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medtrack_db"; // Correct database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle POST request (Add Appointment)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $date = $conn->real_escape_string($_POST['date']);
    $details = $conn->real_escape_string($_POST['details']);
    $created_at = date('Y-m-d H:i:s'); // Get current timestamp

    // SQL query to insert the appointment into the database
    $sql = "INSERT INTO appointments (user_name, appointment_date, details, created_at) 
            VALUES ('$name', '$date', '$details', '$created_at')";

    if ($conn->query($sql) === TRUE) {
        // Return a success response as JSON
        echo json_encode([
            'status' => 'success',
            'message' => 'Appointment scheduled successfully!'
        ]);
    } else {
        // Return an error response as JSON
        echo "<div class='success-message'>Your appointment has been scheduled successfully!</div>";
        echo json_encode([
            'status' => 'error',
            'message' => 'Error: ' . $conn->error
        ]);
    }
    exit; // End the script after processing the request
}

// Close the database connection
$conn->close();
?>

<style>

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
}

.sidebar {
    width: 200px;
    background-color: #333;
    color: #fff;
    padding: 20px;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 20px;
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
}

.main-content {
    flex: 1;
    padding: 20px;
}

form {
    width: 100%;
    max-width: 600px;
    margin: 0 auto;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    font-weight: bold;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    padding: 10px 20px;
    background-color: #4CAF50;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background-color: #45a049;
}
</style>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedTrack - Schedule Appointment</title>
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
        <h1>Schedule an Appointment</h1>

        <!-- Success Message -->
        <div id="success-message" class="success-message" style="display: none;">
            Your appointment has been scheduled!
        </div>

        <!-- Appointment Form -->
        <form id="appointmentForm" method="POST" action="appointments.php">
            <div class="form-group">
                <label for="appointment-name">Name:</label>
                <input type="text" id="appointment-name" name="name" required>
            </div>

            <div class="form-group">
                <label for="appointment-date">Date:</label>
                <input type="date" id="appointment-date" name="date" required>
            </div>

            <div class="form-group">
                <label for="appointment-details">Details:</label>
                <textarea id="appointment-details" name="details" rows="4" required></textarea>
            </div>

            <button type="submit">Schedule Appointment</button>
        </form>
    </div>

    <!-- Footer -->
    <footer>
        &copy; <script>document.write(new Date().getFullYear());</script> MedTrack Service
    </footer>

    <!-- JavaScript to handle form submission and AJAX -->
    <script>
        // Handle form submission
        document.getElementById('appointmentForm').addEventListener('submit', function (event) {
            event.preventDefault(); // Prevent default form submission

            // Collect form data
            const formData = new FormData(this);

            // Send form data via Fetch API
            fetch('appointments.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json()) // Expect JSON response from server
            .then(data => {
                if (data.status === 'success') {
                    // Display success message
                    const successMessage = document.getElementById('success-message');
                    successMessage.style.display = 'block';
                    successMessage.innerText = data.message;

                    // Reset the form
                    document.getElementById('appointmentForm').reset();
                } else {
                    // Handle errors (display error messages)
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while scheduling the appointment. Please try again later.');
            });
        });
    </script>
</body>
</html>



