<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
		
		$select = $POST_['select'];
		
		$ASCDESCTYPE="DESC";
		
			$arr = array ();
			$bits = explode(',',$select);
			$query= mysqli_query($conn,"select * from basedata WHERE (id = '" .implode("' OR id= '",$bits)."') ORDER BY id $ASCDESCTYPE");
			
			if(!$query){
				exit('查询失败');
			}
			while ($row=mysqli_fetch_assoc($query)){
				array_push($arr, array('A' => $row['A'],'B' => $row['B'],'C' => $row['C'],'D' => $row['D'],'E' => $row['E'],'F' => $row['F'],'G' => $row['G'],'H' => $row['H'],'I' => $row['I'],'J' => $row['J'],'K' => $row['K'],'L' => $row['L'],'N' => $row['N'],'M' => $row['M'],'O' => $row['O'],'P' => $row['P'],'Q' => $row['Q'],'R' => $row['R'],'S' => $row['S'],'T' => $row['T'],'U' => $row['U'],'V' => $row['V'],'W' => $row['W'],'X' => $row['X'],'Y' => $row['Y'],'Z' => $row['Z'],'AA' => $row['AA'],'AB' => $row['AB'],'AC' => $row['AC'],'AD' => $row['AD'],'AE' => $row['AE']));
			}
				
			$json = json_encode((object)$arr);
			echo $json;
		
		
		
		mysqli_close($conn);

?>