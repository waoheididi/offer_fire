<?php
 
 require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
if (isset($_SESSION['username'])) {
	
		$find_=0;
		
		$user=$_SESSION['username'];
		$shop=$POST_['shop'];
		$image=$POST_['image'];
		$prod=$POST_['prod'];
		$prodA=$POST_['prodA'];
		$price=$POST_['price'];
		$qty=$POST_['qty'];
	
	
		$prod = trim ($prod);
		$prod = strip_tags ($prod);
		$prod = htmlspecialchars ($prod);
		$prod = addslashes ($prod);

		
		$query= mysqli_query($conn,"select * from cart WHERE user='$user' AND prod='$prod' AND shop='$shop'");
		if(!$query){
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find_=1;
			mysqli_query($conn,"UPDATE cart SET qty=qty+'$qty' WHERE user='$user' AND prod='$prod' AND shop='$shop'");
		}
		if($find_==0){
			$logintime=date("Y-m-d H:i:s", time());
			$sql = "INSERT INTO cart (shop,user,prod,prodA,image,price,qty,time)
			VALUES ('$shop','$user','$prod','$prodA','$image','$price','$qty','$logintime')";
			if (mysqli_query($conn, $sql)) {
			}
		}
		$arr = array ();
		array_push($arr, array('code' => 'add cart Success'));
		$json = json_encode((object)$arr);
		echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}
?>