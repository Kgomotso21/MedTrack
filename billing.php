<?php
// Start PHP block to handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Connect to the database
    $conn = new mysqli('localhost', 'root', '', 'medtrack_db');

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Retrieve and sanitize input
    $service = trim($_POST['service']);
    $amount = floatval($_POST['amount']);
    $vat = 7.5; // VAT percentage
    $total = $amount + ($amount * $vat / 100);

    // Assume user is logged in and their ID is available via session
    session_start();
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('User not logged in. Redirecting to Sign In.'); window.location.href='signin.html';</script>";
        exit();
    }
    $user_id = $_SESSION['user_id'];

    // Insert billing data into the database
    $sql = "INSERT INTO billing (user_id, service, amount, vat, total) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('issdd', $user_id, $service, $amount, $vat, $total);

    if ($stmt->execute()) {
        echo "<script>alert('Billing record added successfully! Total: R" . number_format($total, 2) . "');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedTrack - Billing</title>
    <link rel="stylesheet" href="style2.css">
    <script>
        // JavaScript for form validation
        function validateForm(event) {
            const service = document.querySelector('[name="service"]').value.trim();
            const amount = parseFloat(document.querySelector('[name="amount"]').value.trim());

            if (!service || isNaN(amount) || amount <= 0) {
                alert("Please enter a valid service name and amount.");
                event.preventDefault();
            }
        }

        // Toggle sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }
    </script>
    <style>
        /* Sidebar styling */
        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
        }

        #sidebar {
            width: 250px;
            background: #2c3e50;
            color: #ecf0f1;
            position: fixed;
            height: 100%;
            transition: 0.3s;
            padding-top: 20px;
        }

        #sidebar.active {
            width: 60px;
        }

        #sidebar ul {
            list-style: none;
            padding: 0;
        }

        #sidebar ul li {
            padding: 15px;
            text-align: center;
        }

        #sidebar ul li a {
            text-decoration: none;
            color: #ecf0f1;
            display: block;
        }

        #sidebar ul li:hover {
            background: #34495e;
        }

        #content {
            margin-left: 250px;
            padding: 20px;
            width: 100%;
        }

        #sidebar-toggle {
            cursor: pointer;
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 20px;
        }

        /* Sidebar toggle active */
        #sidebar.active ~ #content {
            margin-left: 60px;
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

    <div id="content">
        <header>
            <h1>Billing</h1>
        </header>
        <main>
            <div class="form-container">
                <h2>Generate Billing Record</h2>
                <form id="billing-form" method="POST" onsubmit="validateForm(event)">
                    <input type="text" name="service" placeholder="Service Name" required><br>
                    <input type="number" name="amount" placeholder="Amount (Excluding VAT)" step="0.01" required><br>
                    <button type="submit">Generate Bill</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>

