<?php
require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		$user=$_SESSION['username'];

		$qty=$POST_['qty'];
		$order_id=$POST_['order_id'];
		$prod=$POST_['prod'];

		$query= mysqli_query($conn,"select * from price WHERE order_id='$order_id'");
		if(!$query){
		}
		while ($row=mysqli_fetch_assoc($query)){
			$status=$row['status'];
			$shop=$row['shop'];
			$user=$row['user'];

			$pay_id=$row['pay_id'];
			$orderinformation=$row['orderinformation'];
			$contactperson=$row['contactperson'];
			$phone=$row['phone'];
			$email=$row['email'];
			$date1=$row['date1'];
			$date2=$row['date2'];
			$importmode=$row['importmode'];
			$transportaddress=$row['transportaddress'];
			$description=$row['description'];
		}
		mysqli_free_result($query);
		
		$arr_id = explode(',', $prod);
		$arr_qty = explode(',', $qty);
		$logintime=date("Y-m-d H:i:s", time());
		for ($i = 0; $i < count($arr_id); $i++) {
			$id_=$arr_id[$i];
			$qty_=$arr_qty[$i];
			$query= mysqli_query($conn,"select * from basedata WHERE C='$id_'");
			if(!$query){
			}
			while ($row=mysqli_fetch_assoc($query)){
				$sql_ins = "INSERT INTO price (ok,status,order_id,shop,user,prod,prodA,image,price,qty,time,orderinformation,contactperson,phone,email,date1,date2,importmode,transportaddress,description)
				VALUES ('0','$status','$order_id','$shop','$user','$row[D]','$row[A]','$row[J]','$row[F]','$qty_','$logintime','$orderinformation','$contactperson','$phone','$email','$date1','$date2','$importmode','$transportaddress','$description')";
				if (mysqli_query($conn, $sql_ins)) {}
			}
		}
		
		$arr = array ();
		array_push($arr, array('code' => 'add order2 Success','order_id' => $order_id));
		$json = json_encode((object)$arr);
		echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>