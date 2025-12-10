<?php
require_once "User.php";
session_start();

$userObj = new User();
$error = "";

// HANDLE SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === "" || $password === "") {
        $error = "Oops! Please fill in both fields.";
    } else {
        $result = $userObj->login($username, $password);

        if ($result === "Login Successful") {
            $_SESSION['user'] = $username;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "ERROR!" . $result;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Event Planner</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
    margin:0;
    padding:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Roboto Mono', monospace;
    background-image:url('hj.jpg');
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-color:#141e30;
    background-blend-mode: overlay;
    color:#fff;
    animation: fadeIn 1s ease-in;
}

@keyframes fadeIn {
    0% { opacity:0; transform:translateY(20px); }
    100% { opacity:1; transform:translateY(0); }
}

.container {
    width: 90%;
    max-width: 380px;
    padding: 50px 40px;
    border-radius: 20px;
    background: rgba(91, 89, 89, 0.15);
    backdrop-filter: blur(18px);
    border:1px solid rgba(255,255,255,0.3);
    box-shadow:0 14px 40px rgba(0,0,0,0.5);
    display:flex;
    flex-direction:column;
    align-items:center;
    text-align:center;
    animation: fadeIn 1s ease forwards;
}

h2 {
    margin-bottom:15px;
    font-size:2rem;
    color:#fffae0;
}

p.lead {
    opacity:0.85;
    margin-bottom:25px;
}

form {
    width:100%;
    display:flex;
    flex-direction:column;
    align-items:center;
}

input {
    width: 90%;
    max-width: 320px;
    padding:12px 15px;
    margin-bottom:18px;
    border-radius:10px;
    border:none;
    background:#403e3eff;
    color:#FFFAF0;
    font-size:1rem;
}

input::placeholder { color:#ddd; }

button {
    margin-top:10px;
    width: 90%;
    max-width: 320px;
    padding:14px;
    background: linear-gradient(135deg,#ff7f00,#ffae63);
    border:none;
    border-radius:12px;
    font-weight:600;
    font-size:1rem;
    cursor:pointer;
    transition: all 0.3s ease;
    box-shadow:0 6px 18px rgba(21, 1, 1, 0.35);
}

button:hover {
    background: linear-gradient(135deg,#ffae63,#ffc87c);
    transform: translateY(-2px);
    box-shadow:0 8px 22px rgba(0,0,0,0.45);
}

.error {
    color:#ff8080;
    margin-top:15px;
    font-weight:600;
}

p.link {
    margin-top:20px;
    font-size:0.9rem;
    opacity:0.85;
}

p.link a {
    color:#ffae63;
    text-decoration:none;
    font-weight:600;
}

p.link a:hover { text-decoration:underline; }

@media(max-width:400px){
    .container {padding:40px 30px;}
    h2{font-size:1.7rem;}
    input, button {max-width:100%;}
}
</style>
</head>

<body>
<div class="container">
    <h2>Welcome Back!</h2>
    <p class="lead">Log in to access your events and start planning your day.</p>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <p class="link">Don't have an account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
