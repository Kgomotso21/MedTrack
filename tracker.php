<?php
// Database connection setup
$servername = "localhost";
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "medtrack_db"; // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prescription_name = $_POST['prescription_name'];
    $dosage = $_POST['dosage'];
    $duration = $_POST['duration'];

    $sql = "INSERT INTO tracker (prescription_name, dosage, duration) 
            VALUES ('$prescription_name', '$dosage', '$duration')";

    if ($conn->query($sql) === TRUE) {
        $success_message = "Prescription added successfully!";
    } else {
        $error_message = "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedTrack - Prescription Tracker</title>
    <link rel="stylesheet" href="style.css">
    <!-- Include Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
    <div class="container">
        <h1><i class="fas fa-pills"></i> Medical Prescription Tracker</h1>

        <?php if(isset($success_message)) echo "<p class='success'>$success_message</p>"; ?>
        <?php if(isset($error_message)) echo "<p class='error'>$error_message</p>"; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="prescription_name"><i class="fas fa-file-medical"></i> Prescription Name:</label>
                <input type="text" id="prescription_name" name="prescription_name" required>
            </div>

            <div class="form-group">
                <label for="dosage"><i class="fas fa-capsules"></i> Dosage:</label>
                <input type="text" id="dosage" name="dosage" required>
            </div>

            <div class="form-group">
                <label for="duration"><i class="fas fa-clock"></i> Duration:</label>
                <input type="text" id="duration" name="duration" required>
            </div>

            <button type="submit"><i class="fas fa-save"></i> Add Prescription</button>
        </form>
    </div>
</body>
</html>

<!-- Style (CSS) -->
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f9;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .container {
        background-color: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 400px;
        text-align: center;
    }

    h1 {
        color: #1d3557;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    label {
        display: block;
        margin-bottom: 5px;
        color: #457b9d;
        font-weight: bold;
    }

    input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button {
        background-color: #457b9d;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    button:hover {
        background-color: #1d3557;
    }

    .success {
        color: green;
    }

    .error {
        color: red;
    }

    i {
        margin-right: 8px;
    }
</style>
