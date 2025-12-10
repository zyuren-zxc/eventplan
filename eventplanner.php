<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Event Planner</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;600;700&display=swap" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Roboto Mono', monospace;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background-image: url('hj.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-color: #141e30;
    background-blend-mode: overlay;
    color: #fff;
}

.container {
    width: 90%;
    max-width: 380px;
    padding: 50px 40px;
    border-radius: 20px;
    background: #ffffff26;
    backdrop-filter: blur(18px);
    border: 1px solid #ffffff4d;
    box-shadow: 0 14px 40px #00000080;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s ease;
}

.container:hover {
    transform: scale(1.02);
}

h1 {
    font-size: 2.6rem;
    margin-bottom: 15px;
    text-shadow: 0 2px 6px #00000066;
}

p {
    font-size: 1.05rem;
    line-height: 1.6;
    opacity: 0.85;
    letter-spacing: 0.5px;
    margin-bottom: 35px;
    text-shadow: 0 2px 6px #0000004d;
}

.btn {
    display: flex;
    flex-direction: column;
    gap: 15px;
    width: 100%;
    align-items: center;
}

a.button {
    display: inline-block;
    min-width: 180px;
    padding: 14px 30px;
    background: linear-gradient(135deg, #ff7f00, #ffae63);
    color: #000;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1.05rem;
    transition: all 0.3s ease;
    box-shadow: 0 6px 18px #00000059;
    text-align: center;
}

a.button:hover {
    background: linear-gradient(135deg, #ffae63, #ffc87c);
    transform: translateY(-2px);
    box-shadow: 0 8px 22px #00000073;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

.container {
    animation: fadeIn 1s ease forwards;
}

@media (max-width: 400px) {
    h1 { font-size: 2rem; }
    p { font-size: 1rem; }
    a.button { min-width: 150px; padding: 12px 25px; }
}
</style>
</head>

<body>
<div class="container">
    <h1>Event Planner</h1>
    <p>Organize, schedule, and manage your events with ease. Your personal assistant for all your events, meetings, and tasks.</p>

    <div class="btn">
        <a href="login.php" class="button">Login</a>
        <a href="register.php" class="button">Register</a>
    </div>
</div>
</body>
</html>
