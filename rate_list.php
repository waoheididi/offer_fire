<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
		
	$find=false;

	$forder_id = $POST_['order_id'];
	$nu = $POST_['nickname'];
	$pages = $POST_['pages'];
	$pagemax = $POST_['pagemax'];
	
	$pages=$pages-1;
	$pages1=$pages*$pagemax;
	$limit =' limit '.$pages1.','.$pagemax;
	$ASCDESCTYPE="DESC";
	
	$pagecount=0;
	$query= mysqli_query($conn,"select * from rate");
	while ($row=mysqli_fetch_assoc($query)){
		$pagecount=$pagecount+1;
	}
	mysqli_free_result($query);
	if($forder_id!=""){
		$query= mysqli_query($conn,"select * from rate WHERE order_id='$forder_id'");	

	}else{
		$query= mysqli_query($conn,"select * from rate ORDER BY id $ASCDESCTYPE $limit");	

	}
	if(!$query){
	}
	$arr = array ();
	while ($row=mysqli_fetch_assoc($query)){
		$order_id=$row['order_id'];
		$nickname='';
		$user='';
		$date1='';
	
		$query1= mysqli_query($conn,"select * from price WHERE ok='0' and order_id='$order_id'");	
		$find2=false;
		if($query1){
			while ($row1=mysqli_fetch_assoc($query1)){
				$user=$row1['user'];
				$date1 = $row1['date1'];
				$find=true;
				$find2=true;
			}
			mysqli_free_result($query1);
		}
		
		if($user!=''){
		
			$query1= mysqli_query($conn,"select * from buyer WHERE username='$user'");
			if (!$query1) {
			}
			while ($row1 = mysqli_fetch_assoc($query1)) {
				$nickname=$row1['nickname'];
			}
			mysqli_free_result($query1);
			
		}
		
		if($find2){
			if($nu==''){
				array_push($arr, array('id' => $row['id'],'pagecount' => $pagecount,'order_id' => $row['order_id'],'user' => $user,'nickname' => $nickname,'type' => $row['type'],'date' => $row['date'],'measurement' => $row['measurement'],'weight' => $row['weight'],'status' => $row['status'],'rate' => $row['rate'],'money' => $row['money'],'date1' => $date1));
			}else{
				if (strpos($nu, $nickname) !== false) {
					array_push($arr, array('id' => $row['id'],'pagecount' => $pagecount,'order_id' => $row['order_id'],'user' => $user,'nickname' => $nickname,'type' => $row['type'],'date' => $row['date'],'measurement' => $row['measurement'],'weight' => $row['weight'],'status' => $row['status'],'rate' => $row['rate'],'money' => $row['money'],'date1' => $date1));
				}
			}

		}
	}
	mysqli_free_result($query);
	if($find){
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'not data'));
		$json = json_encode((object)$arr);
		echo $json;
	}

	mysqli_close($conn);

?>