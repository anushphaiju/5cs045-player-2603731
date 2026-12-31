<?php 
require_once __DIR__ .'/connect.php';
$name='';
$age='';
$city_id='';
$error='';
$exam=$pdo->query("SELECT city_id,city_name FROM exam_cities ORDER BY city_name")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
	$name=trim($_POST['player_name']?? '');
	$age=(int)($_POST['age']?? 0);
	$city_id=(int)($_POST['city_id']?? 0);
if($name===''|| $age>1 || $city_id>1){
	$error="Please fill the form according to the requirement";
};
$sql="INSERT INTO exam_player ($name,$age,$city_id) VALUES (?,?,?)";
$stmt=$pdo->prepare($sql);
$stmt->execute([$name,$age,$city_id]);
header('Location:index.php');
exit;
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title> Form </title>
</head>
<body>
	<h1> Players</h1>
	PlayerName: <input type="text" name="name" placeholder=" "value="<?php echo htmlspecialchars($name);?>">
	<br>
	Age: <input type="number" name="age" value="<?php echo htmlspecialchars($age);?>">
	<br>
	CityID: <input type="number" name="city_id" value="<?php echo htmlspecialchars($city_id);?>">
	<br>
	<br>
	<button class ="button" href="index.php">Submit</button>
</body>
</html>


