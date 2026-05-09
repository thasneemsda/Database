<?php
// Database connection
$conn = new mysqli("localhost", "root", "Haya@2016", "simple_form");

// Variables for UI state
$status = "";
$message = "";

// Check connection
if ($conn->connect_error) {
    $status = "error";
    $message = "Connection failed: " . $conn->connect_error;
} else {
    // Only process POST requests
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Sanitize input
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $age = $conn->real_escape_string($_POST['age'] ?? '');
        $email = $conn->real_escape_string($_POST['email'] ?? '');
        $profession = $conn->real_escape_string($_POST['profession'] ?? '');
        $gender = $conn->real_escape_string($_POST['gender'] ?? '');
        $school = $conn->real_escape_string($_POST['school'] ?? '');
        $consent = isset($_POST['consent']);

        // Server-side validation
        if (empty($name) || empty($age) || empty($email) || empty($gender) || empty($school)) {
            $status = "error";
            $message = "Please fill in all required fields (Name, Age, Email, Gender, and School).";
        } elseif (!$consent) {
            $status = "error";
            $message = "You must tick the 'I consent to data collection' checkbox to submit.";
        } else {
            // Insert into database
            $sql = "INSERT INTO users (name, age, email, profession, gender, school)
                    VALUES ('$name', '$age', '$email', '$profession', '$gender', '$school')";

            if ($conn->query($sql) === TRUE) {
                $status = "success";
                $message = "Account created successfully! Welcome aboard, $name.";
            } else {
                $status = "error";
                $message = "Error: " . $conn->error;
            }
        }
    } else {
        $status = "error";
        $message = "Invalid request method.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="background-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <div class="form-container">
        <div class="result-box <?php echo $status; ?>">
            <h2><?php echo $status === 'success' ? 'Success!' : 'Oops!'; ?></h2>
            <p><?php echo $message; ?></p>
            <a href="index.html" class="back-link">Go Back</a>
        </div>
    </div>
</body>
</html>
