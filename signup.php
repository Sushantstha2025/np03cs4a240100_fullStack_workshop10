<?php

require 'db.php';

$message = '';

try {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = $_POST['email'];
        $password = $_POST['password'];

        if(!$password){
            die("Empty password field!!");
        }

        if (strlen($password) < 6) {
            $errors["password"] = "Minimum 6 characters required.";
        } elseif (!preg_match("/[@$!%*?&#]/", $password)) {
            $errors["password"] = "Must contain at least one special character.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
            die("Invalid Email Format!");
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (email, password) VALUES (?, ?)";
        
        // PREPARED STATEMENT
        $stmt = $pdo->prepare($sql);

        // EXECUTE
        $stmt->execute([$email,$hashedPassword]);

        $message = "User signed up successfully";
        header('refresh: 2; url=login.php');
    }

} catch (Exception $e) {
    $message = "Something went wrong.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
</head>
<body>

<h2>Signup</h2>

<?php if ($message): ?>
    <p><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email:</label><br>
    <input type="text" name="email"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Signup</button>
</form>

<br>
<a href="login.php">Go to Login</a>

</body>
</html>
