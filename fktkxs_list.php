<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


	
if (isset($_SESSION['username'])) {
	
	
	$query= mysqli_query($conn,"select * from fktkxs");
	if (!$query) {
	}
	$arr = array();
	while ($row = mysqli_fetch_assoc($query)) {
		array_push($arr, array('id' => $row['id'],'title' => $row['title'],'tag' => $row['tag'],'note' => $row['note'],'time' => $row['time']
	));
	}
	mysqli_free_result($query);

	$json = json_encode((object) $arr);
	echo $json;

	mysqli_close($conn);

}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	
?>