<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: login.php");
    
}
include 'content.php';
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <center>
    <h2>welcome to dashboard</h2>
    <ul>
        <li><a href="add_category.php">add a category</a></li>
        <li><a href="view_categories.php">view a categories</a></li>
        <li><a href="add_news.php">add a news</a></li>
        <li><a href="view_news.php">view a news</a></li>
        <li><a href="deleted_news.php">deleted a news</a></li>
        <li><a href="logout.php">logout</a></li>
        

    </ul>
    </center>
</body>
</html>




