<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Dashboard Admin</h2>

<hr>

<a href="skill/data_skill.php" class="btn btn-primary">
Kelola Skill
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</body>
</html>