<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		$user=$_SESSION['username'];
		
		$container=$POST_['container'];
		$order_id=$POST_['order_id'];
		$productname=$POST_['prod'];
		$producenumber=$POST_['producenumber'];
		$prodA=$POST_['prodA'];
		$placeqty=$POST_['placeqty'];
		$measurement=$POST_['measurement'];
		$weight=$POST_['weight'];
		$danweitiji="";
		$danweizhongliang="";
		$baozhuang="";
		$EXhaoma="";

		
		$query= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$prodA'");
		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$EXhaoma=$row['EXhaoma'];
			$baozhuang=$row['baozhuang'];
			$danweitiji=$row['danweitiji'];
			$danweizhongliang=$row['danweizhongliang'];
		}
		
		$havemoney=true;
		if($havemoney){

			$logintime=date("Y-m-d H:i:s", time());

			//mysqli_query($conn,"UPDATE price SET ok=ok+'$placeqty' WHERE order_id='$order_id' and prod='$productname'");
			mysqli_query($conn,"UPDATE price SET qtym=qtym+'$placeqty' WHERE order_id='$order_id' and prod='$productname'");
			//mysqli_query($conn,"UPDATE buyer SET lineofcredit=lineofcredit-'$removemoney' WHERE username='$buyername'");
			
			$query1= mysqli_query($conn,"select * from price WHERE order_id='$order_id'");
			if(!$query1){
				exit('find error');
			}
			while ($row1=mysqli_fetch_assoc($query1)){
				if($row1['qtym']>=$row1['qty']){
					$rid=$row1['id'];
					$qty=$row1['qty'];
					mysqli_query($conn,"UPDATE price SET ok=1 WHERE id='$rid'");
					mysqli_query($conn,"UPDATE price SET status=5 WHERE id='$rid'");
					mysqli_query($conn,"UPDATE price SET qtym='$qty' WHERE id='$rid'");
				}
			}

			$sql = "INSERT INTO place (producenumber,container,order_id,productname,prodA,placeqty,measurement,weight,baozhuang,danweitiji,danweizhongliang,EXhaoma,time)
			VALUES ('$producenumber','$container','$order_id','$productname','$prodA','$placeqty','$measurement','$weight','$baozhuang','$danweitiji','$danweizhongliang','$EXhaoma','$logintime')";
			mysqli_query($conn, $sql);
			
			
			mysqli_query($conn,"UPDATE container_cache SET toreal=2 WHERE containercode='$container'");
			mysqli_query($conn,"UPDATE place_cache SET toreal=2 WHERE container='$container'");
			
			$arr = array ();
			array_push($arr, array('code' => 'add place Success'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$arr = array ();
			array_push($arr, array('code' => 'lineofcredit not enough '));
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