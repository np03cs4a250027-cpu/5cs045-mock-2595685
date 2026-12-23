<?php
require 'connect.php';
$name=' ';
$page=' ';


if($_SERVER['REQUEST_METHOD']=="POST"){
	$name=trim($_POST['title']);
	$page=trim($_POST['pages']);

	$stmt=$pdo->prepare('
		INSERT INTO exam_books (title,pages) VALUES (?,?)');
	$stmt->execute([$name,$page]);

	header('Location: index.php');
	exit;

}
?>

<!DOCTYPE html>
<html>
<head>
	<title> Add </title>
</head>
<body>
	<h1> Add books </h1>
	<form method="post">
		Title : <input type="text" name="title" value="<?=htmlspecialchars($name)?>">
		<br><br>
		Pages: <input type="number" name="pages" value="<?=htmlspecialchars($page)?>">
		<br><br>
		<button type="submit"> Add </button>
		<a href="index.php"> Back </a>
	</form>
</body>
</html>