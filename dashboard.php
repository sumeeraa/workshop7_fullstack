<?php

session_start();


if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
}

$theme = $_COOKIE['theme'] ?? 'light';
?>


<body style="
background-color: <?php echo $theme == 'dark' ? '#000' : '#fff'; ?>;
color: <?php echo $theme == 'dark' ? '#fff' : '#000'; ?>;
">

<h2>Welcome to Student Dashboard</h2>

<!-- Navigation -->
<a href="preference.php">Change Theme</a> |
<a href="logout.php">Logout</a>

</body>
