<?php

require 'session.php';
if(!isset($_SESSION["csrf"])){
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

require 'db.php';

$error = '';

try {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = $_POST['email'];
        $password = $_POST['password'];

        if(empty($email) || empty($password)){
            header("$_SERVER('PHP_SELF')");
            die("Empty Feilds are not Accepted!");
        }


        $isCsrfValid = isset($_SESSION["csrf"]) && isset($_POST['csrf']) && hash_equals($_SESSION["csrf"],$_POST['csrf']);
        
        if(!$isCsrfValid){
            $error = "Invalid Request";
            die();
            header('refresh: 2; url=login.php'."$_SERVER('PHP_SELF')");
        }

        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt -> execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                header('Location: dashboard.php');
                session_regenerate_id(true);
                exit;
            } else {
                $error = "Invalid email or password";
            }
        } else {
            $error = "Invalid email or password";
        }
    }

} catch (Exception $e) {
    $error = "Something went wrong.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email:</label><br>
    <input type="text" name="email"><br><br>

    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf']) ?>">

    <label>Password:</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Login</button>
</form>
<br>
<a href="signup.php">Go to Signup</a>
</body>
</html>
