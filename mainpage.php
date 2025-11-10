<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Assuming you've already validated the user credentials
    // Retrieve user data from the database
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Replace this with your actual database connection and query
    $query = "SELECT full_name FROM users WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($full_name);
        $stmt->fetch();
        $_SESSION['full_name'] = $full_name;  // Store the user's name in session
        header("Location: dashboard.php");  // Redirect to the dashboard
        exit();
    } else {
        echo "Invalid credentials!";
    }
}
?>

<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedTrack - Dashboard</title>
    <!-- Include Font Awesome for icons -->
    <link rel="stylesheet1" href="style4.css">
</head>
<body>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            background-color: #f4f4f9;
            height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: #1d3557;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 0;
            height: 100vh;
            position: fixed;
        }

        .sidebar h2 {
            font-size: 26px;
            margin-bottom: 20px;
            color: #a8dadc;
        }

        .user-profile {
            text-align: center;
            margin-bottom: 20px;
        }

        .profile-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-bottom: 10px;
            border: 3px solid #a8dadc;
        }

        .sidebar ul {
            list-style-type: none;
            width: 100%;
            padding-top: 30px;
        }

        .sidebar ul li {
            width: 100%;
        }

        .sidebar ul li a {
            display: block;
            color: #ffffff;
            padding: 15px;
            text-decoration: none;
            font-size: 18px;
            transition: background-color 0.3s ease;
            border-left: 5px solid transparent;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: #457b9d;
            border-left: 5px solid #a8dadc;
        }

        /* Main Content */
        .main-content {
            margin-left: 270px; /* Adjusted to fit the sidebar */
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background-color: #ffffff;
        }

        /* Services Section */
        .services {
            margin-top: 40px;
            text-align: center;
        }

        .service-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            gap: 30px;
            margin: 0 auto;
            max-width: 900px;
        }

        .service-card {
            background-color: #ffffff;
            padding: 20px;
            width: calc(30% - 20px);
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .bottom-image {
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .bottom-image img {
            width: 100%;  /* Adjusted to fill horizontally */
            height: auto;  /* Maintain aspect ratio */
            max-height: 300px;
            object-fit: cover;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 10px;
            background-color: #1d3557;
            color: white;
        }
    </style>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>MedTrack</h2>
        <div class="user-profile">
            <img src="image2.jpg" alt="User Profile" class="profile-logo">
            <p>Welcome</p>
        </div>
        <ul>
            <li><h2><i>YOUR DASHBOARD</i></h2></li>
            <li><a href="appointments.php">Appointments</a></li>
            <li><a href="tracker.php">Medicine Tracker</a></li>
            <li><a href="history.php">Medical History</a></li>
             <li><a href="Exercise routine.html">Exercise Routine</a></li>
            <li><a href="logout.html">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <section class="services">
            <h2>Our Services</h2>
            <div class="service-container">
                <div class="service-card">
                    <i class="fa-solid fa-user-doctor"></i>
                    <h3>Book Appointments</h3>
                    <p>Be reminded to Connect with your expert medical professionals for guidance and support.</p>
                </div>
                <div class="service-card">
                    <i class="fa-solid fa-pills"></i>
                    <h3>Medication Tracking</h3>
                    <p>Keep track of your medications and receive timely reminders.</p>
                </div>
                <div class="service-card">
                    <i class="fa-solid fa-file-medical"></i>
                    <h3>Health Records</h3>
                    <p>Securely store and access your medical records anytime, anywhere.</p>
                </div>
            </div>
        </section>

        <!-- Bottom Image Section -->
        <div class="bottom-image">
            <img src="image3.jpg" alt="Bottom Image">
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; <script>document.write(new Date().getFullYear());</script> MedTrack Service
    </footer>
</body>
</html>
