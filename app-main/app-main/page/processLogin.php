<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $emailOrId = htmlspecialchars($_POST['emailOrId']);
    $password = htmlspecialchars($_POST['password']);
    $privacyPolicy = isset($_POST['privacyPolicy']) ? true : false;

    // Simulate login validation (you can replace this with a database query)
    if ($privacyPolicy && $emailOrId === "admin" && $password === "password123") {
        echo "Login successful. Welcome, Admin!";
        // Redirect to the dashboard or another page
        header("Location: adminDashboard.php");
    } else {
        echo "Invalid credentials or privacy policy not accepted.";
    }
} else {
    echo "Invalid request.";
}
?>
