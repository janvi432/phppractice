<?php
// Initialize variables
$name = $email = "";
$errors = [];
$success = "";

//When from submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];

    // 1. Validation
    if ($name == "") {
        $errors['name'] = "Name required";
    }

    if ($email == "") {
        $errors['email'] = "Email required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email";
    }

    if ($password == "") {
        $errors['password'] = "Password required";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be 6 characters";
    }
    if ($confirm == "") {
        $errors['confirm'] = "Confirm required";
    } elseif ($confirm != $password) {
        $errors['confirm'] = "Passwords do not match";
    }

    // If no errors → save user
    if (empty($errors)) {

        // Create file if not exists
        if (!file_exists("users.json")) {
            file_put_contents("users.json", "[]");
        }

        // Read file
        $data = file_get_contents("users.json");
        $users = json_decode($data, true);

        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // New user array
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashed
        ];

        // Add user
        $users[] = $newUser;

        // Save back to JSON
        file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));

        $success = "Registration Successful!";

    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
</head>
<body>

<h2>User Registration</h2>

<?php echo "<p style='color:green;'>$success</p>"; ?>

<form method="POST">

    Name: <br>
    <input type="text" name="name"><br>
    <span style="color:red;"><?php echo $errors['name'] ?? ""; ?></span><br><br>

    Email: <br>
    <input type="text" name="email"><br>
    <span style="color:red;"><?php echo $errors['email'] ?? ""; ?></span><br><br>

    Password: <br>
    <input type="password" name="password"><br>
    <span style="color:red;"><?php echo $errors['password'] ?? ""; ?></span><br><br>

    Confirm Password: <br>
    <input type="password" name="confirm"><br>
    <span style="color:red;"><?php echo $errors['confirm'] ?? ""; ?></span><br><br>

    <button type="submit">Register</button>

</form>

</body>
</html>