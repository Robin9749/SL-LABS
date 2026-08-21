<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>

<body>

<h2>User Registration Form</h2>

<form method="post">

    Full Name:
    <input type="text" name="fullname" required>
    <br><br>

    Email:
    <input type="text" name="email" required>
    <br><br>

    Username:
    <input type="text" name="username" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    <input type="submit" name="submit" value="Register">

</form>

<?php

if (isset($_POST['submit'])) {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    
   $conn = new mysqli("localhost", "root", "", "lab7", 3306);

  
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if ($fullname == "") {
        echo "Full name cannot be empty.";
    }
    elseif (strlen($fullname) > 40) {
        echo "Full name must not exceed 40 characters.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Please enter a valid email address.";
    }
    elseif (!preg_match("/^[A-Za-z]+[0-9]+$/", $username)) {
        echo "Username must start with letters followed by numbers.";
    }
    elseif (strlen($password) <= 8) {
        echo "Password must be more than 8 characters.";
    }
    else {

        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        
        $sql = "INSERT INTO users (fullname, email, username, password)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param(
            "ssss",
            $fullname,
            $email,
            $username,
            $hashedPassword
        );

        if ($stmt->execute()) {
            echo "<p>Registration successful.</p>";
        }
        else {
            echo "<p>Insert failed: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }

    $conn->close();
}

?>

</body>
</html>