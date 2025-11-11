<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		$user=$_SESSION['username'];
		$find=false;

		$name=$POST_['name'];

		$fullname=$POST_['fullname'];
		$nickname=$POST_['nickname'];
		$contact=$POST_['contact'];
		$phone=$POST_['phone'];
		$address=$POST_['address'];

		$arr_fullname = explode(',', $fullname);
		$arr_nickname = explode(',', $nickname);
		$arr_contact = explode(',', $contact);
		$arr_phone = explode(',', $phone);
		$arr_address = explode(',', $address);

		$query= mysqli_query($conn,"select * from storehouse_base WHERE name='$name'");

		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find=true;
		}
	 
		if($find){
			$arr = array ();
			array_push($arr, array('code' => 'have containerbasename'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			for ($i = 0; $i < count($arr_fullname); $i++) {
				$fullname_ = $arr_fullname[$i];
				$nickname_ = $arr_nickname[$i];
				$contact_ = $arr_contact[$i];
				$phone_ = $arr_phone[$i];
				$address_ = $arr_address[$i];

				$sql = "INSERT INTO storehouse_base (name,fullname,nickname,contact,phone,address)
				VALUES ('$name','$fullname_','$nickname_','$contact_','$phone_','$address_')";
				mysqli_query($conn, $sql);
				
				$arr = array ();
				array_push($arr, array('code' => 'add containerbase Success'));
				$json = json_encode((object)$arr);
				echo $json;
			}
		}
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>