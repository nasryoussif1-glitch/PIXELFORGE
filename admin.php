<?php
session_start();

$password = "PixelForge@2026";

if (isset($_POST["logout"])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if (isset($_POST["password"])) {

    if (hash_equals($password, $_POST["password"])) {
        session_regenerate_id(true);
        $_SESSION["admin"] = true;
    } else {
        $error = "Incorrect password!";
    }
}

if (!isset($_SESSION["admin"])):

?>

<!DOCTYPE html>
<html>
<head>
<title>PIXELFORGE ADMIN</title>

<style>
body {
    background:#09090f;
    color:white;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.login {
    background:#151521;
    padding:40px;
    border-radius:15px;
    width:300px;
    text-align:center;
}

input,button {
    width:100%;
    padding:14px;
    margin-top:15px;
    border:0;
    border-radius:7px;
    box-sizing:border-box;
}

button {
    background:#9333ea;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.error {
    color:#ef4444;
}
</style>

</head>

<body>

<div class="login">

<h2>PIXELFORGE</h2>
<p>ADMIN DASHBOARD</p>

<form method="POST">

<input
type="password"
name="password"
placeholder="Admin Password"
required
>

<button type="submit">LOGIN</button>

</form>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

</div>

</body>
</html>

<?php
exit;
endif;

$file = __DIR__ . "/messages.json";

$messages = [];

if (file_exists($file)) {
    $messages = json_decode(file_get_contents($file), true) ?? [];
}

usort($messages, function($a, $b) {
    return strcmp($b["date"], $a["date"]);
});

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PIXELFORGE | Admin Dashboard</title>

<style>

* {
    box-sizing:border-box;
}

body {
    margin:0;
    background:#09090f;
    color:white;
    font-family:Arial;
}

header {
    padding:25px 5%;
    background:#12121d;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #29293a;
}

.logo {
    font-size:24px;
    font-weight:bold;
}

.logo span {
    color:#a855f7;
}

.container {
    max-width:1200px;
    margin:auto;
    padding:40px 20px;
}

.stats {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.stat {
    background:#151521;
    border:1px solid #29293a;
    padding:25px;
    border-radius:12px;
}

.stat h2 {
    color:#a855f7;
    font-size:35px;
}

.messages {
    margin-top:40px;
}

.message {
    background:#151521;
    border:1px solid #29293a;
    border-radius:12px;
    padding:25px;
    margin-bottom:15px;
    overflow-wrap:anywhere;
}

.message h3 {
    color:#c084fc;
}

.message p {
    color:#aaa;
    line-height:1.7;
}

.delete {
    background:#dc2626;
    color:white;
    border:0;
    padding:10px 18px;
    border-radius:6px;
    cursor:pointer;
}

.logout {
    background:#9333ea;
    color:white;
    padding:12px 20px;
    border:0;
    border-radius:7px;
    cursor:pointer;
}

@media(max-width:650px) {

    .stats {
        grid-template-columns:1fr;
    }

    header {
        padding:20px;
    }

}

</style>

</head>

<body>

<header>

<div class="logo">
PIXEL<span>FORGE.</span>
</div>

<form method="POST">
<button class="logout" name="logout">Logout</button>
</form>

</header>

<div class="container">

<h1>Admin Dashboard</h1>

<p style="color:#888">
Manage your customer messages.
</p>

<div class="stats">

<div class="stat">
<h2><?= count($messages) ?></h2>
<p>Total Messages</p>
</div>

<div class="stat">
<h2><?= count(array_filter($messages, fn($m) => empty($m["read"]))) ?></h2>
<p>Unread Messages</p>
</div>

<div class="stat">
<h2>ONLINE</h2>
<p>System Status</p>
</div>

</div>

<div class="messages">

<h2>Customer Messages</h2>

<?php if(empty($messages)): ?>

<p style="color:#888">No messages received yet.</p>

<?php endif; ?>

<?php foreach($messages as $m): ?>

<div class="message">

<h3>
<?= htmlspecialchars($m["name"]) ?>
</h3>

<p>
Email:
<?= htmlspecialchars($m["email"]) ?>
</p>

<p>
Project:
<?= htmlspecialchars($m["project"]) ?>
</p>

<p>
Message:
<br>
<?= nl2br(htmlspecialchars($m["message"])) ?>
</p>

<p>
Date:
<?= htmlspecialchars($m["date"]) ?>
</p>

<form method="POST" action="manage.php">

<input type="hidden" name="id"
value="<?= htmlspecialchars($m["id"]) ?>">

<button class="delete" name="delete">
Delete Message
</button>

</form>

</div>

<?php endforeach; ?>

</div>

</div>

</body>
</html>