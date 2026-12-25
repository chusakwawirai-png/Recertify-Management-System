<?php
/*
 * Rename or copy your existing intranet `dbconnect.php` into `php4-utlnet/dbconnect.php`.
 * Do NOT commit real database credentials into source control.
 */
$host = "YOUR_MYSQL_HOST";
$username = "YOUR_MYSQL_USERNAME";
$password = "YOUR_MYSQL_PASSWORD";
$db = "organization";

mysql_pconnect($host, $username, $password) or die("Can't Connect Mysql database");
mysql_select_db($db) or die("Can't Connect DB");
mysql_query("SET NAMES TIS620");
?>
