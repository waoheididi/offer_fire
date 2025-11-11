<?php

$POST_ = json_decode(file_get_contents("php://input"),true);
require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$brand_add = 0;
$i_add = 0;
$brandsave = '';

$query = mysqli_query($conn, "select * from filler_buyer");
if (!$query) {
    //exit('find error');
}
while ($row = mysqli_fetch_assoc($query)) {
    $i_add = $i_add + 1;
    $brandsave_r=$row['brand'];
    if($brandsave_r!=$brandsave){
        $brandsave=$brandsave_r;
        $brand_add = $brand_add + 1;
        echo  $brandsave_r.'<br>';
    }
    echo  $i_add.'<br>';
}
mysqli_free_result($query);


exit;
