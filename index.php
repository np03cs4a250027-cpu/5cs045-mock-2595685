<?php
require 'connect.php';

$stmt=$pdo->prepare(
'SELECT * FROM exam_books');
$stmt->execute();
$list=$stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head> 
	<title> Index </title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header>
		<nav>
			<ul>
				<li> <a href="add.php"> Add </a> </li>
			</ul>
		</nav>
	</header>
	<h1 class="main"> List of books </h1>
	<div class="card-content">
	

	<?php foreach($list as $row): ?>
		<div class=card>
		<p> Title :  <?=htmlspecialchars($row['title'])?> </p>
		<br><br>
		<p> Pages : <?=htmlspecialchars($row['pages'])?> </p> 
		</div>
	

	<?php endforeach; ?>
</div>
</body>

</html>

