<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		$user=$_SESSION['username'];

		$data1=$POST_['data1'];
		$data2=$POST_['data2'];
		$containercode=$POST_['containercode'];
		$counttime=0;
		//echo $data[0]["timeid"];

		$logintime=date("Y-m-d H:i:s", time());

		mysqli_query($conn, "UPDATE container SET status='3' WHERE containercode='$containercode'");

		$sql = "delete from container_place where containercode='$containercode'"; 
		mysqli_query($conn, $sql);
		
		for ($i = 0; $i < count($data1); $i++) {
			//$containercode=$data[$i]['containercode'];
			$order_id=$data1[$i]['order_id'];
			$date1=$data1[$i]['date1'];
			$date2=$data1[$i]['date2'];
			$meixiangshangpinrongliang=$data1[$i]['meixiangshangpinrongliang'];
			$timeid=$data1[$i]['timeid'];
			$producenumber=$data1[$i]['producenumber'];
			$prodA=$data1[$i]['prodA'];
			$content=$data1[$i]['baozhuang'];
			$qty=$data1[$i]['qty'];
			$qtym=$data1[$i]['qtym'];
			$CBM=$data1[$i]['cbm'];
			$ALLCBM=$data1[$i]['allcbm'];
			$weight=$data1[$i]['weight'];
			$allweight=$data1[$i]['allweight'];
			$batch=$data1[$i]['batch'];
			$storehouse=$data1[$i]['storehouse'];
			$notes=$data1[$i]['notes'];

			$sql = "INSERT INTO container_place (adduser,addtime,order_id,date1,date2,meixiangshangpinrongliang,containercode,timeid,producenumber,prodA,content,qty,qtym,CBM,ALLCBM,weight,allweight,batch,storehouse,notes)
			VALUES ('$user','$logintime','$order_id','$date1','$date2','$meixiangshangpinrongliang','$containercode','$timeid','$producenumber','$prodA','$content','$qty','$qtym','$CBM','$ALLCBM','$weight','$allweight','$batch','$storehouse','$notes')";
			if(mysqli_query($conn, $sql)){
				$counttime=$counttime+1;
			}
		}
		
		if(count($data1)==$counttime){
			
			for ($i = 0; $i < count($data2); $i++) {
				$microtime = microtime(true);
				$producenumber=$data2[$i]['producenumber'];
				$prodA=$data2[$i]['prodA'];
				$query2= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$prodA'");
				if(!$query2){
				}
				while ($row2=mysqli_fetch_assoc($query2)){
						$productname=$row2['shangpinmingcheng'];
				}
				mysqli_free_result($query2);

				$meixiangshangpinrongliang=$data2[$i]['meixiangshangpinrongliang'];
				$quantity=$data2[$i]['qtym'];
				$detectiontime=round($microtime * 1000);
				$warehousingtime=round($microtime * 1000);

				$content=$data2[$i]['baozhuang'];
				$CBM=$data2[$i]['cbm'];
				$ALLCBM=$data2[$i]['allcbm'];
				$weight=$data2[$i]['weight'];
				$allweight=$data2[$i]['allweight'];
				$batch=$data2[$i]['batch'];
				$storehouse=$data2[$i]['storehouse'];
				$notes=$data2[$i]['notes'];

				$sql = "INSERT INTO storehouse (target,production,productname,prodA,storehousename,position,quantity,testedby,detectiontime,warehousingtime,CIQ,batch,status,baozhuang,CBM,ALLCBM,weight,allweight,meixiangshangpinrongliang,box,notes)
				VALUES ('$producenumber','0','$productname','$prodA','$storehouse','待确认','$quantity','$user','$detectiontime','$warehousingtime','','$batch','$containercode','$content','$CBM','$ALLCBM','$weight','$allweight','$meixiangshangpinrongliang','$batch','$notes')"; 
				mysqli_query($conn, $sql);
			}

			$arr = array ();
			array_push($arr, array('code' => 'add container_place_over Success'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$arr = array ();
			array_push($arr, array('code' => 'add container_place_over Error'));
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