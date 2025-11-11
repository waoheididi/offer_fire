<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		$user=$_SESSION['username'];

		$batch=$POST_['batch'];
		$location=$POST_['location'];
		$orderID=$POST_['orderID'];
		$Inventoryid=$POST_['Inventoryid'];
		$productname=$POST_['productname'];
		$_id=$POST_['id'];
		$logintime=date("Y-m-d H:i:s", time());
		$find=false;

		if($_id!=""){
			$query= mysqli_query($conn,"select * from containerloadinglist WHERE id='$_id'");

			if(!$query){
				exit('find error');
			}
			while ($row=mysqli_fetch_assoc($query)){
				$find=true;
			}
		}
	 
		if($find){
			
			mysqli_query($conn, "UPDATE containerloadinglist SET batch='$batch' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE containerloadinglist SET location='$location' WHERE id='$_id'");

			$arr = array ();
			array_push($arr, array('code' => 'edit containerloadinglist Success'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{

			$sql = "INSERT INTO container (order_id,Inventoryid,productname,batch,location,time)
			VALUES ('$orderID','$Inventoryid','$productname','$batch','$location''$logintime')";
			mysqli_query($conn, $sql);
			
			$arr = array ();
			array_push($arr, array('code' => 'add containerloadinglist Success'));
			$json = json_encode((object)$arr);
			echo $json;
		}
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>