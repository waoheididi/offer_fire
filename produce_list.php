<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 		$username = $POST_['username'];
		$goodsnumber = $POST_['goodsnumber'];
		$pages = $POST_['pages'];
		$pagemax = $POST_['pagemax'];
		
		$pages=$pages-1;
		$pages1=$pages*$pagemax;
		$limit =' limit '.$pages1.','.$pagemax;
		$ASCDESCTYPE="DESC";

		if($goodsnumber=="" && $username==""){
			//$query= mysqli_query($conn,"select *, count(distinct goodsnumber) from productionschedule group by goodsnumber ORDER BY id $ASCDESCTYPE $limit");
			$query= mysqli_query($conn,"select *, count(distinct goodsnumber) from productionschedule group BY goodsnumber $ASCDESCTYPE $limit");
		
			$query1= mysqli_query($conn,"select *, count(distinct goodsnumber) from productionschedule group BY goodsnumber $ASCDESCTYPE $limit");
		}else if($username!="" && $goodsnumber==""){
			$query= mysqli_query($conn,"select *, count(distinct goodsnumber) from productionschedule WHERE username='$username' group BY goodsnumber $ASCDESCTYPE $limit");
		
			$query1= mysqli_query($conn,"select *, count(distinct goodsnumber) from productionschedule WHERE username='$username' group BY goodsnumber $ASCDESCTYPE $limit");
		}else if($goodsnumber!="" && $username==""){
			$query= mysqli_query($conn,"select *, count(distinct goodsnumber) from productionschedule WHERE goodsnumber='$goodsnumber' group BY goodsnumber $ASCDESCTYPE $limit");
		
			$query1= mysqli_query($conn,"select *, count(distinct goodsnumber) from productionschedule WHERE goodsnumber='$goodsnumber' group BY goodsnumber $ASCDESCTYPE $limit");
		}else{
			$query= mysqli_query($conn,"select *, count(distinct goodsnumber) from productionschedule WHERE username='$username' and goodsnumber='$goodsnumber' group BY goodsnumber $ASCDESCTYPE $limit");
		
			$query1= mysqli_query($conn,"select *, count(distinct goodsnumber) from productionschedule WHERE username='$username' and goodsnumber='$goodsnumber' group by goodsnumber ORDER BY goodsnumber $ASCDESCTYPE $limit");
		}
		if(!$query){
			exit('find error');
		}

		$selectdbnum = 0;
		while ($row1=mysqli_fetch_assoc($query1)){
			$selectdbnum=$selectdbnum+1;
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('page' => $selectdbnum,'id' => $row['id'],'goodsnumber' => $row['goodsnumber']));
		}
			
		$json = json_encode((object)$arr);
		echo $json;
		
		mysqli_close($conn);

?>