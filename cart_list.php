<?php
 require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
	
		
		$user=$_SESSION['username'];
		
		$query= mysqli_query($conn,"select * from cart WHERE user='$user'");
		if(!$query){
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			$prodA=$row['prodA'];
			$query1= mysqli_query($conn,"select * from basedata WHERE A='$prodA'");
			if(!$query1){
			}
			while ($row1=mysqli_fetch_assoc($query1)){
				$V=$row1['V'];
				$W=$row1['W'];
				$AE=$row1['AE'];
			}
			array_push($arr, array('id' => $row['id'],'shop' => $row['shop'],'user' => $row['user'],'prod' => $row['prod'],'prodA' => $row['prodA'],'image' => $row['image'],'price' => $row['price'],'qty' => $row['qty'],'V' => $V,'W' => $W,'AE' => $AE,'time' => $row['time']));
		}
		$json = json_encode((object)$arr);
		echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}

?>