
<?php
// Database connection
$servername = "localhost";
$username = "root";  // Default XAMPP MySQL username
$password = "";      // Default XAMPP MySQL password
$dbname = "medtrack_db"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = trim(mysqli_real_escape_string($conn, $_POST['password']));
    $phone = trim(mysqli_real_escape_string($conn, $_POST['phone']));
    $dob = trim(mysqli_real_escape_string($conn, $_POST['dob']));

    // Validation flags
    $errors = [];

    // Validate name (letters and spaces only)
    if (!preg_match("/^[A-Za-z\s]+$/", $name)) {
        $errors[] = "Invalid name. Only letters and spaces allowed.";
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Validate phone (exactly 10 digits)
    if (!preg_match("/^\d{10}$/", $phone)) {
        $errors[] = "Invalid phone number. Must be exactly 10 digits.";
    }

    // Validate password (at least 8 characters, including one uppercase, one lowercase, and one digit)
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{8,}$/", $password)) {
        $errors[] = "Password must be at least 8 characters, with at least one uppercase letter, one lowercase letter, and one digit.";
    }

    // Check age (user must be at least 18)
    $today = new DateTime();
    $birthDate = new DateTime($dob);
    $age = $today->diff($birthDate)->y;

    if ($age < 18) {
        $errors[] = "You must be at least 18 years old to register.";
    }

    // If there are errors, display them and stop processing
    if (count($errors) > 0) {
        // Display errors as an alert
        echo "<script>alert('" . implode("\\n", $errors) . "'); window.history.back();</script>";
        exit;
    }

    // Password hash for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert data into the database if all validations pass
    $sql = "INSERT INTO users (name, email, password, phone, dob) VALUES ('$name', '$email', '$hashed_password', '$phone', '$dob')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Account created successfully!'); window.location.href='signin.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedTrack - Sign Up</title>
    <link rel="stylesheet" href="Style1.css">
</head>
<body>
    <div class="page-container">
        <div class="content-wrap">
            <div class="container">
                <div class="form-container">
                    <h1>MedTrack</h1>
                    <h2>Create an Account</h2>

                    <!-- Error message display -->
                    <div id="error-message" style="color: red; text-align: center; margin-top: 10px;"></div>

                    <!-- Form with correct action -->
                    <form method="POST" action="signup.php" id="signup-form" autocomplete="on">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" placeholder="Full Name" required autocomplete="name"><br>

                        <label for="email">Email</label>
                        <input type="email" name="email" placeholder="Email" required autocomplete="email"><br>

                        <label for="password">Password</label>
                        <input type="password" name="password" placeholder="Password" required id="password" autocomplete="new-password"><br>

                        <label for="phone">Phone</label>
                        <input type="text" name="phone" placeholder="Phone" id="phone" required autocomplete="tel"><br>

                        <label for="dob">Date of Birth</label>
                        <input type="date" name="dob" placeholder="Date of Birth" required id="dob" onchange="checkAge()" autocomplete="bday"><br>

                        <button type="submit">Sign Up</button>
                    </form>

                    <p>Already have an account? <a href="signin.php">Log in</a></p>
                </div>
            </div>
        </div>
        <footer class="footer">
            <p>&copy; 2024 MedTrack. All rights reserved.</p>
        </footer>
    </div>

<script>

    // Password visibility toggle
    const passwordInput = document.getElementById('password');
    const togglePasswordCheckbox = document.getElementById('toggle-password');
    
    togglePasswordCheckbox.addEventListener('change', () => {
        passwordInput.type = togglePasswordCheckbox.checked ? 'text' : 'password';
    });

    // Form validation logic
    const signupForm = document.getElementById('signup-form');
    signupForm.addEventListener('submit', (e) => {
        e.preventDefault(); // Prevent form submission until validations are passed

        const name = document.querySelector('[name="name"]').value.trim();
        const phone = document.querySelector('[name="phone"]').value.trim();
        const email = document.querySelector('[name="email"]').value.trim();
        const password = document.querySelector('[name="password"]').value.trim();
        const dob = document.querySelector('[name="dob"]').value.trim();

        let errors = [];  // Collect validation errors

        // Name validation: only letters and spaces allowed
        const namePattern = /^[A-Za-z\s]+$/;
        if (!namePattern.test(name)) {
            errors.push('Name must contain only letters and spaces.');
        }

        // Email validation: check for a valid email format
        const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        if (!emailPattern.test(email)) {
            errors.push('Please enter a valid email address.');
        }

        // Phone validation: exactly 10 digits
        const phonePattern = /^\d{10}$/;
        if (!phonePattern.test(phone)) {
            errors.push('Phone number must be exactly 10 digits.');
        }

        // Password validation: minimum 8 characters, at least 1 uppercase, 1 lowercase, and 1 number
        const passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{8,}$/;
        if (!passwordPattern.test(password)) {
            errors.push('Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, and one digit.');
        }

        // Date of birth validation: user must be at least 18 years old
        const today = new Date();
        const birthDate = new Date(dob);
        const age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        if (age < 18) {
            errors.push('You must be at least 18 years old to sign up.');
        }

        // Display errors or submit the form
        if (errors.length > 0) {
            // Join errors into one alert message
            alert(errors.join('\n'));
        } else {
            // All validations passed, submit the form
            signupForm.submit();
        }
    });
</script>

</body>
</html>



