
<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $ASCDESCTYPE="DESC";
 $ASCDESCTYPE="ASC";
 $containercode=$POST_['containercode'];
 $query= mysqli_query($conn,"select * from container_place WHERE containercode='$containercode' ORDER BY timeid $ASCDESCTYPE");

 if(!$query){
	exit('find error');
 }
 $buyer="";
 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){

	$prodA=$row['prodA'];
	$producenumber=$row['producenumber'];
	$QUANTITY=$row['qtym'];
	$query2= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$prodA'");
	if(!$query2){
	}
	while ($row2=mysqli_fetch_assoc($query2)){
			$EXhaoma=$row2['EXhaoma'];
			$DESCRIPTION=$row2['shangpinmingcheng'];
			$PACKING=$row2['baozhuang'];
			$CBM=$row2['danweitiji'];
			$CBMT=$row2['danweitiji']*$QUANTITY;
			$GW=$row2['danweizhongliang']*$QUANTITY;
			$NW=$row2['danweizhongliang']*$QUANTITY-$QUANTITY;
			$danjia=$row2['lianjiage'];
			$zongjia=$row2['lianjiage']*$QUANTITY;
	}
	mysqli_free_result($query2);

	array_push($arr, array('EXhaoma' => $EXhaoma,'producenumber' => $producenumber,'danjia' => $danjia,'zongjia' => $zongjia,'order_id' => $row['order_id'],'date1' => $row['date1'],'date2' => $row['date2'],'prodA' => $prodA,'DESCRIPTION' => $DESCRIPTION,'PACKING' => $PACKING,'qtym' => $QUANTITY,'CBM' => $CBM,'CBMT' => $CBMT,'GW' => $GW,'NW' => $NW));
 }
mysqli_free_result($query);
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>