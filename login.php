<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    // Prepared statement to get hashed password from DB
    $sql = "SELECT password FROM Users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $user);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $hashedPass);

        if (mysqli_stmt_fetch($stmt)) {
            // Verify entered password against hashed password
            if (password_verify($pass, $hashedPass)) {
                $_SESSION["username"] = $user;
                header("Location: calculator.php");
                exit();
            } else {
                echo "❌ Invalid username or password!";
            }
        } else {
            echo "❌ Invalid username or password!";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "❌ Error in SQL preparation: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Enter Username" required><br>
        <input type="password" name="password" placeholder="Enter Password" required><br>
        <button type="submit">Login</button>
    </form>
    <p>Don’t have an account? <a href="register.php">Register</a></p>
</div>
</body>
</html>
<?php
session_start();

// If no number is set, generate one
if (!isset($_SESSION['number'])) {
    $_SESSION['number'] = rand(1, 20);
    $_SESSION['tries'] = 0;
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $guess = intval($_POST['guess']);
    $_SESSION['tries']++;

    if ($guess < $_SESSION['number']) {
        $message = "Too low! Try again ⬇️";
    } elseif ($guess > $_SESSION['number']) {
        $message = "Too high! Try again ⬆️";
    } else {
        $message = "🎉 Correct! You guessed the number in {$_SESSION['tries']} tries!";
        // Reset the game
        unset($_SESSION['number']);
        unset($_SESSION['tries']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guess the Number Game</title>
    <style>
        body {
            background: linear-gradient(to right, #ff9966, #ff5e62);
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .game-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            width: 400px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        h1 {
            margin-bottom: 20px;
            color: #333;
        }
        input {
            padding: 10px;
            width: 100px;
            font-size: 16px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            text-align: center;
        }
        button {
            padding: 10px 20px;
            background: #ff5e62;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }
        button:hover {
            background: #e24e52;
        }
        p {
            font-size: 18px;
            color: #444;
        }
    </style>
</head>
<body>
    <div class="game-box">
        <h1>🎲 Guess the Number (1–20)</h1>
        <form method="post">
            <input type="number" name="guess" min="1" max="20" required>
            <br>
            <button type="submit">Guess!</button>
        </form>
        <p><?php echo $message; ?></p>
    </div>
</body>
</html>
