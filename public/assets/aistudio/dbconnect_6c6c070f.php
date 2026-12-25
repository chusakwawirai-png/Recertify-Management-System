<?

$host="172.26.2.168";
$username="optn";
$password="0per1tion";
$db="organization";


$host="10.158.19.14";  //utltrain1    172.26.2.168
$username="optn";
$password="ml2f7adt";
$db="organization";

/*
mysql_pconnect( $host,$username,$password) or die ("Can't  Connect Mysql  database ");
mysql_select_db($db) or die("can't  Connect  DBPO"); 
//mysql_query("SET NAMES UTF8");
//mysql_query("SET character_set_results=utf8");
//mysql_query("SET character_set_client=utf8");
mysql_query("SET NAMES TIS620");
*/
/*
$host="172.16.44.70";
$username="optn";
$password="optn1";
$db="organization";
*/
mysql_pconnect( $host,$username,$password) or die ("Can't  Connect Mysql  database ");
mysql_select_db($db) or die("can't  Connect  DBPO"); 
mysql_query("SET NAMES TIS620");
?> 