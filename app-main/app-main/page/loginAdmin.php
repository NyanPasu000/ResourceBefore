<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="login-container">
        <h1>Login Admin</h1>
        <form action="processLogin.php" method="POST">
            <div class="form-group">
                <label for="emailOrId">Email or ID:</label>
                <input type="text" id="emailOrId" name="emailOrId" placeholder="Enter your email or ID" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="form-group privacy-checkbox">
                <input type="checkbox" id="privacyPolicy" name="privacyPolicy" required>
                <label for="privacyPolicy">I agree to the <a href="#">privacy policy</a>.</label>
            </div>
            <button type="submit" class="login-button">Login</button>
        </form>
    </div>
</body>
</html>
