<?php
// session_start();
require("getbase.php");

$connection = mysqli_connect($_servername, $_username, $_password, $_dbname);
// 检测连接
if (!$connection) {
			die("Connection failed: " . mysqli_connect_error());
}

$database = $POST_['databasename'];
// $database = '2023';
$databasename = 'basedata_'.$database;

$result = $connection->query("SHOW TABLES LIKE '$databasename'");
if ($result && $result->num_rows > 0) {
    // echo "表存在";

    $xiaoshouji='';
    $query = mysqli_query($connection, "select * from basedata");

    if (!$query) {
    }
    while ($row = mysqli_fetch_assoc($query)) {
        $xiaoshouji=$row['xiaoshouji'];
    }
    mysqli_free_result($query);


    $table_to_copy = "basedata";
    $new_table_name = "basedata_".$xiaoshouji;

    $result2 = $connection->query("SHOW TABLES LIKE '$new_table_name'");
    if ($result2 && $result2->num_rows > 0) {
        $sql = "DROP TABLE $new_table_name";
        $connection->query($sql);
    }
    $connection->query("CREATE TABLE $_dbname.$new_table_name LIKE $_dbname.$table_to_copy");
    $connection->query("INSERT INTO $_dbname.$new_table_name SELECT * FROM $_dbname.$table_to_copy");

    
    $sql = "DROP TABLE $table_to_copy";
    $connection->query($sql);
    $connection->query("CREATE TABLE $_dbname.$table_to_copy LIKE $_dbname.$databasename");
    $connection->query("INSERT INTO $_dbname.$table_to_copy SELECT * FROM $_dbname.$databasename");

    
	$arr = array ();
	$arr['code']=200;
	$arr['msg']='替换成功，当前表销季为：'.$xiaoshouji;
	$json = json_encode($arr);
	echo $json;

} else {
    // echo "表不存在";
    
	$arr = array ();
	$arr['code']=200;
	$arr['msg']='表不存在';
	$json = json_encode($arr);
	echo $json;
}


?>