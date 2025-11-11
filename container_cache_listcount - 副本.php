<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	$mode = $POST_['mode'];
	$fid = "";
	
	$arr = array ();
	if($mode==1){
		$queryA = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE (status=1 or status=2 or status=3 or status=4) group BY order_id");
		if($queryA){
		}
		while ($rowA=mysqli_fetch_assoc($queryA)){
			$arr2 = array ();
			$fid = $rowA['id'];
			$order_id=$rowA['order_id'];
			$user = $rowA['user'];
			$ordertime = $rowA['time'];
			$container_cache=0;
			$query1= mysqli_query($conn,"select * from container_cache WHERE orderID='$order_id'");
			if($query1){
				while ($row1=mysqli_fetch_assoc($query1)){
					$container_cache=$container_cache+1;
				}
			}
			mysqli_free_result($query1);
			$nickname = '';
			$query2= mysqli_query($conn,"select * from buyer WHERE username='$user'");
			if(!$query2){
			}
			while ($row2=mysqli_fetch_assoc($query2)){
				$nickname = $row2['nickname'];
			}
			mysqli_free_result($query2);
		
			
			array_push($arr2, array(
				'order_id' => $order_id,
				'user' => $user,
				'nickname' => $nickname,
				'ordertime' => $ordertime,
				'container_cache' => $container_cache
			)
			);
			
		}
		mysqli_free_result($queryA);
	}
	
	
	if ($fid == "") {
		$arr = array();
		array_push($arr, array('code' => 'not order'));
		$json = json_encode((object) $arr);
		echo $json;
	} else {
		array_push($arr, array('order' => $arr2));
		$json = json_encode((object) $arr);
		echo $json;
	}
	echo $json;
  
 
 mysqli_close($conn);

?>