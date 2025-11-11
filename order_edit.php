<?php

require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	$mode = $POST_['mode'];
	$order_id = $POST_['order_id'];
	$qty = $POST_['qty'];
	$prod = $POST_['prod'];
	// $privateLabel=$POST_['privateLabel'];
	// $privateLabelRemarks=$POST_['privateLabelRemarks'];
	$find2 = false;
	if ($mode == 1) {
		$_id = $POST_['_id'];
		$sql = "delete from price where  order_id='$order_id' and id='$_id'";
		mysqli_query($conn, $sql);

		$arr = array();
		array_push($arr, array('code' => 'order change success'));
		$json = json_encode((object) $arr);
		echo $json;

		$prodA = $POST_['prodA'];
		$logintime = date("Y-m-d H:i:s", time());
		$un=$_SESSION['username'];
		$sql = "INSERT INTO order_edit_list (username,mode,orderid,prodA,qty,time)
		VALUES ('$un','$mode','$order_id','$prodA','$qty','$logintime')";
		mysqli_query($conn, $sql);
	} else if ($mode == 2) {
		$_id = $POST_['_id'];
		$_qty = $POST_['_qty'];
		$_privateLabel=$POST_['_privateLabel'];
		$_privateLabelRemarks=$POST_['_privateLabelRemarks'];

		mysqli_query($conn, "UPDATE price SET qty='$_qty' WHERE order_id='$order_id' and id='$_id'");
		mysqli_query($conn, "UPDATE price SET privateLabel='$_privateLabel' WHERE order_id='$order_id' and id='$_id'");
		mysqli_query($conn, "UPDATE price SET privateLabelRemarks='$_privateLabelRemarks' WHERE order_id='$order_id' and id='$_id'");

		$arr = array();
		array_push($arr, array('code' => 'order change success'));
		$json = json_encode((object) $arr);
		echo $json;
		
		$prodA = $POST_['prodA'];
		$logintime = date("Y-m-d H:i:s", time());
		$un=$_SESSION['username'];
		$sql = "INSERT INTO order_edit_list (username,mode,orderid,prodA,qty,time)
		VALUES ('$un','$mode','$order_id','$prodA','$qty','$logintime')";
		mysqli_query($conn, $sql);
	} else {
		$query = mysqli_query($conn, "select * from price WHERE order_id='$order_id'");
		if (!$query) {
		}
		while ($row = mysqli_fetch_assoc($query)) {
			$status = $row['status'];
			$shop = $row['shop'];
			$user = $row['user'];

			$pay_id = $row['pay_id'];
			$orderinformation = $row['orderinformation'];
			$contactperson = $row['contactperson'];
			$phone = $row['phone'];
			$email = $row['email'];
			$date1 = $row['date1'];
			$date2 = $row['date2'];
			$importmode = $row['importmode'];
			$transportaddress = $row['transportaddress'];
			$description = $row['description'];
			$find2 = true;
		}
		mysqli_free_result($query);

		
		$sql = "delete from price WHERE order_id='$order_id'"; 
		mysqli_query($conn, $sql);

		$arr_id = explode(',', $prod);
		$arr_qty = explode(',', $qty);
		// $arr_privateLabel = explode(',', $privateLabel);
		// $arr_privateLabelRemarks = explode(',', $privateLabelRemarks);
		$logintime = date("Y-m-d H:i:s", time());
		if ($find2) {
			for ($i = 0; $i < count($arr_id); $i++) {
				$id_ = $arr_id[$i];
				$qty_ = $arr_qty[$i];
				// $privateLabel_ = $arr_privateLabel[$i];
				// $privateLabelRemarks_ = $arr_privateLabelRemarks[$i];
				$privateLabel_ = "1";
				$privateLabelRemarks_ = "1";

				
				$query1 = mysqli_query($conn, "select * from basedata WHERE shangpinbianhao='$id_'");
				if (!$query1) {
				}
				while ($row1 = mysqli_fetch_assoc($query1)) {

					// echo $order_id.'<br>';
					// echo $id_.'<br>';
					// echo $date1.'<br>';
					// echo $date2.'<br>';


					$prodA = trim($row1['shangpinbianhao']);
					$prodA = strip_tags($prodA);
					$prodA = htmlspecialchars($prodA);
					$prodA = addslashes($prodA);
					
					$prodB = trim($row1['shangpinmingcheng']);
					$prodB = strip_tags($prodB);
					$prodB = htmlspecialchars($prodB);
					$prodB = addslashes($prodB);

					$price = preg_replace("/[^0-9]/", "", $row1['lianjiage']);


					$sql_ins = "INSERT INTO price (ok,status,order_id,shop,user,prod,prodA,image,price,qty,time,orderinformation,contactperson,phone,email,date1,date2,importmode,transportaddress,description,privateLabel,privateLabelRemarks)
					VALUES ('0','0','$order_id','$shop','$user','$prodB','$prodA','$row1[shangpintupian]','$price','$qty_','$logintime','$orderinformation','$contactperson','$phone','$email','$date1','$date2','$importmode','$transportaddress','$description','$privateLabel_','$privateLabelRemarks_')";
					
					if (mysqli_query($conn, $sql_ins)) {
							
						$logintime = date("Y-m-d H:i:s", time());
						$un=$_SESSION['username'];
						$sql = "INSERT INTO order_edit_list (username,mode,orderid,prodA,qty,time)
						VALUES ('$un','$mode','$order_id','$prodA','$qty_','$logintime')";
						mysqli_query($conn, $sql);
					}

					// $sql_ins = "INSERT INTO price (pay_id,qtym,list,ok,status,order_id,shop,user,prod,prodA,image,price,qty,time,
					// orderinformation,contactperson,phone,email,date1,date2,importmode,transportaddress,description,
					// privateLabel,privateLabelRemarks)
					// VALUES (0,0,'0','0','$status','$order_id','$shop','$user','$row1[shangpinmingcheng]','$row1[shangpinbianhao]',
					// '$row1[shangpintupian]','$row1[lianjiage]','$qty_','$logintime','$orderinformation','$contactperson',
					// '$phone','$email','$date1','$date2','$importmode','$transportaddress','$description','$privateLabel_',
					// '$privateLabelRemarks_')";
					// if (mysqli_query($conn, $sql_ins)) {
					// 	$arr = array();
					// 	array_push($arr, array('code' => 'order change success2'));
					// 	$json = json_encode((object) $arr);
					// 	echo $json;
					// }


				}
			}

			$arr = array();
			array_push($arr, array('code' => 'order change success'));
			$json = json_encode((object) $arr);
			echo $json;
		} else {

			$arr = array();
			array_push($arr, array('code' => 'order loading error'));
			//array_push($arr, array('fid' => $fid));
			$json = json_encode((object) $arr);
			echo $json;
		}
	}



} else {
	$arr = array();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object) $arr);
	echo $json;
	exit;
}
?>