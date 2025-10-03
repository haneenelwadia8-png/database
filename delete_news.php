<?php
session_start();
include 'content.php';

$id = $_GET['id'];
$connection->query("UPDATE news SET deleted=1 WHERE id=$id");
header("Location: view_news.php");

?>