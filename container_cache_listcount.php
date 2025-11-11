<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	
	$mode = $POST_['mode'];
	$fid = "";
	if($mode==1){
		$arr = array();
		$query = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE (status=1 or status=2 or status=3 or status=4) group BY order_id");
		
		if(!$query){
		}
		while ($row = mysqli_fetch_assoc($query)) {
			$fid = $row['order_id'];
			$user = $row['user'];
			$nickname = '';
			$container_count=0;
			$query1= mysqli_query($conn,"select * from container_cache WHERE orderID='$fid'");
			if($query1){
				while ($row1=mysqli_fetch_assoc($query1)){
					$container_count=$container_count+1;
				}
			}
			mysqli_free_result($query1);
			$query2= mysqli_query($conn,"select * from buyer WHERE username='$user'");
			if(!$query2){
				//exit('find error');
			}
			while ($row2=mysqli_fetch_assoc($query2)){
				$nickname = $row2['nickname'];
			}
			mysqli_free_result($query2);
				
			array_push($arr, array(
				'order_id' => $fid,
				'container_count' => $container_count,
				'nickname' => $nickname,
				'time' => $row['time'],
				'user' => $row['user']
			)
			);
		}
		mysqli_free_result($query);
	}else if($mode==2){
		$arr = array();
		$query2= mysqli_query($conn,"select * from buyer");
		
		if(!$query2){
		}
		while ($row2=mysqli_fetch_assoc($query2)){
			$user = $row2['username'];
			$nickname = $row2['nickname'];
			$order_count=0;
			
			$query = mysqli_query($conn, "select * from price WHERE user='$user' and (status=1 or status=2 or status=3 or status=4)");
			

			while ($row = mysqli_fetch_assoc($query)) {
				$order_count=$order_count+1;
			}
			mysqli_free_result($query);
			
			$query = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE user='$user' and (status=1 or status=2 or status=3 or status=4) group BY order_id");
			

			while ($row = mysqli_fetch_assoc($query)) {
				$fid = $row['order_id'];
				$container_count=0;
				$query1= mysqli_query($conn,"select * from container_cache WHERE orderID='$fid'");
				if($query1){
					while ($row1=mysqli_fetch_assoc($query1)){
						$container_count=$container_count+1;
					}
				}
				mysqli_free_result($query1);
					
				array_push($arr, array(
					'order_id' => $fid,
					'container_count' => $container_count,
					'order_count' => $order_count,
					'nickname' => $nickname,
					'user' => $row['user']
				)
				);
			}
			mysqli_free_result($query);
			
		}
		mysqli_free_result($query2);
			
	
	}else if($mode==3){	
	
		$arr = array();
		$query2= mysqli_query($conn,"select * from container_cache");
		if(!$query2){
		}
		while ($row2=mysqli_fetch_assoc($query2)){
			$fid = $row2['orderID'];
			$containercode = $row2['containercode'];
			$nickname = '';
			
			
			$query = mysqli_query($conn, "select * from price WHERE order_id='$fid' and (status=1 or status=2 or status=3 or status=4)");
			
			if(!$query){
			}
			while ($row = mysqli_fetch_assoc($query)) {
				$prodA = $row['prodA'];
				$user = $row['user'];
				$query1= mysqli_query($conn,"select * from buyer WHERE username='$user'");
				while ($row1=mysqli_fetch_assoc($query1)){
					$nickname = $row1['nickname'];
				}
				mysqli_free_result($query1);
				
				$danweitiji=0;
				$danweizhongliang=0;
				$query1= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$prodA'");
				while ($row1=mysqli_fetch_assoc($query1)){
					$danweitiji=$danweitiji+$row1['danweitiji'];
					$danweizhongliang=$danweizhongliang+$row1['danweizhongliang'];
				}
				mysqli_free_result($query1);
				
			}
			mysqli_free_result($query);
		
			if($nickname!=''){
				array_push($arr, array(
					'order_id' => $fid,
					'containercode' => $containercode,
					'danweitiji' => $danweitiji,
					'danweizhongliang' => $danweizhongliang,
					'nickname' => $nickname,
					'user' => $row['user']
				)
				);
			}
			
			
		}
		mysqli_free_result($query2);
			
		
	
	}
	
	if ($fid == "") {
		$arr = array();
		array_push($arr, array('code' => 'not order'));
		$json = json_encode((object) $arr);
		echo $json;
	} else {
		$json = json_encode((object) $arr);
		echo $json;
	}

} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}
?>