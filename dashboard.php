<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background: #f0f2f5;
            text-align: center;
        }
        .box {
            margin: 120px auto;
            width: 400px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #ffb3c6; /* pink soft */
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-weight: bold;
            transition: 0.3s;
        }

        a:hover {
            background: #ff85a2;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Dashboard</h2>
    <p>Selamat datang, <b><?= $_SESSION['username']; ?></b> 🎉</p>
    <p>Kamu berhasil login!</p>

    <a href="logout.php">Logout</a>
</div>

</body>
</html>