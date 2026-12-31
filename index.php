<?php
require_once __DIR__ .'/connect.php';
$name='';
$age='';
$city_id='';
$exam=$pdo->query("SELECT city_id,city_name FROM exam_cities ORDER BY city_name")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
	$name=trim($_GET['player_name']?? '');
	$age=(int)($_GET['age']?? 0);
	$city_id=(int)($_GET['city_id']?? 0);
$join="SELECT c.city_name ,p.player_id
FROM exam_cities
LEFT JOIN exam_player
ON c.city_id = p.city_id";
$countstmt=$pdo->prepare($join);
$countstmt->execute([$name,$age,$city_id]);
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title> Form </title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
<table method="POST" action="<?php echo htmlspecialchars($GET);?>">
  <tr>
    <th type="text" name="name" value="<?php echo htmlspecialchars($name);?>">Player Name</th>
    <th type="text" name="age" value="<?php echo htmlspecialchars($age);?> ">Age</th>
    <th type="text" name="city_id" value="<?php echo htmlspecialchars($city_id);?>">City ID</th>
  </tr>
</table>
</body>
</html>
