<?
include("head.php");
include('dbconnect.php');
include('chksession.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>Sortable table example</title>
	<link rel="stylesheet" type="text/css" href="example.css"/>
	<script type="text/javascript" src="sortable.js"></script>
	<script language="JavaScript" type="text/JavaScript"> window.opener=""; </script>
<style type="text/css">
<!--
body,td,th {
	font-family: MS Reference Sans Serif;
	font-size: 12px;
}
-->
</style>
 <script type="text/javascript">
	function popup(url,name,windowWidth,windowHeight){    
	myleft=(screen.width)?(screen.width-windowWidth)/2:100;	
	mytop=(screen.height)?(screen.height-windowHeight)/2:100;	
	properties = "width="+windowWidth+",height="+windowHeight;
	properties +=",scrollbars=yes, top="+mytop+",left="+myleft;   
	window.open(url,name,properties);
	}

</script> 
<script language="JavaScript">

	function fncShow(ctrl)
	{
		document.getElementById(ctrl).style.display = '';
	}

	function fncHide(ctrl)
	{
		document.getElementById(ctrl).style.display = 'none';
	}

</script>
<script language="JavaScript">

	function fncShow(ctrl)
	{
		document.getElementById(ctrl).style.display = '';
	}

	function fncHide(ctrl)
	{
		document.getElementById(ctrl).style.display = 'none';
	}

</script>
</head>

<body>

<p><span class="style6">
</span></p>
<form name="form1" id="form1" method="post" action="Employee.php">
<table width="100%"  border="0">
  <tr>
    <td width="11%"><div align="right">Sup Code : </div></td>
    <td width="89%">
      <span class="style6">
      <select name="sup_code" id="select2">
        <option value="<? echo $sup_code; ?>"><? echo $sup_code; ?></option>
        <option value=""></option>
<?
$sql = "SELECT Supervisor  FROM employee where  Dept='OPERATIONS1'  and  Supervisor  like '%$sess_supervisor%'  and level='YES' group by Supervisor ORDER BY Supervisor ASC   ";
$results = mysql_query($sql);
While($rows= mysql_fetch_array($results))
{
	$Supervisor=$rows[Supervisor];
?>
<option value="<? echo $Supervisor; ?>"><? echo $Supervisor; ?></option>
<? 
}
?>
      </select>
      <input type="submit" name="Submit" value="Submit" />
<script language="javascript">
function printpr()
{
var OLECMDID = 7;
/* OLECMDID values:
* 6 - print
* 7 - print preview
* 1 - open window
* 4 - Save As
*/
var PROMPT = 1; // 2 DONTPROMPTUSER
var WebBrowser = '<OBJECT ID="WebBrowser1" WIDTH=0 HEIGHT=0 CLASSID="CLSID:8856F961-340A-11D0-A96B-00C04FD705A2"></OBJECT>';
document.body.insertAdjacentHTML('beforeEnd', WebBrowser);
WebBrowser1.ExecWB(OLECMDID, PROMPT);
WebBrowser1.outerHTML = "";
}
</script>
<input name="btnPrint" type="button" id="btnPrint" value="Print" onClick="JavaScript:this.style.display='none';printpr();">

      </span>    </td>
    </tr>
</table>
</form>

<table cellpadding="0" cellspacing="0" class="sortable" id="anyid">
<tr bgcolor="#FFFF00">
	<th height="36" class="unsortable"><div align="center"><strong>No.</strong></div></th>
	<th><div align="center"><strong>E/N</strong></div></th>
	<th><div align="center"><strong>Thai_name</strong></div></th>
	<th><div align="center" ><strong>Group</strong></div></th>
	<th><div align="center"><strong>Position</strong></div></th>
    <th><div align="center"><strong>Mobile</strong></div></th>
    <th><div align="center"><strong>Soi.</strong></div></th>
	<th><div align="center">Road.</div></th>
	<th>District</th>
	<th>Zone</th>
	<th>Province</th>
	<th><div align="center"><strong>Emergency</strong></div></th>
	<th><div align="center"><strong>Tel.</strong></div></th>
	<th><div align="center"><strong>Action</strong></div></th>
</tr>
<?
if($sess_supervisor<>""){ $sup_code=$sess_supervisor ;}
$count=0;
$sql = "select * from employee  where  Dept='OPERATIONS1'  and   Supervisor like '%$sup_code%'  and level='YES'  order by Supervisor ASC ,en ASC";
$result = mysql_query($sql);
While($row= mysql_fetch_array($result))
{
	$ens=$row[en]; 
	$thai_name=$row[thai_name];
	$firstname=$row[firstname];
	$position=$row[position];
	
	$all='NO';
	$nums=0;
	$sqls = "select * from employees  where  en='$ens' ";
	$results = mysql_query($sqls);
	$nums=mysql_num_rows($results);
	if($nums>0)
	{
		$all='YES';
	}

$count++;
?>
<tr>
	<td>&nbsp;<? echo $count; ?></td>
	<td><div align="center"><a href="javascript:popup('add_delail.php?en=<?=$row[en]; ?>&title=<?=$arr[title]; ?>','',400,450)" onclick="return confirm('Edit Data  <?=$row[thai_name]; ?>')"><?=$row[en]; ?></a></td>
	<td>&nbsp;<a href="javascript:popup('add_delail.php?en=<?=$row[en]; ?>&title=<?=$arr[title]; ?>','',400,450)" onclick="return confirm('Edit Data  <?=$row[thai_name]; ?>')"><? if($thai_name==""){ echo $firstname ;}else{ echo $thai_name ; } ?></a></td>
	<td>&nbsp;<?=$row[Groups]; ?>&nbsp;&nbsp;</td>
	<td>&nbsp;<? echo $position; ?>&nbsp;&nbsp;</td>
    <td>&nbsp;<?=$row[Mobile]; ?>&nbsp;&nbsp;</td>
    <td>&nbsp;<?=$row[Soi]; ?>&nbsp;&nbsp;</td>
	<td>&nbsp;<?=$row[Road]; ?>&nbsp;&nbsp;</td>
	<td>&nbsp;<?=$row[District]; ?>&nbsp;&nbsp;</td>
	<td>&nbsp;<?=$row[Zone]; ?>&nbsp;&nbsp;</td>
	<td>&nbsp;<?=$row[Province]; ?>&nbsp;&nbsp;</td>
	<td>&nbsp;<?=$row[Name_Emergency]; ?>&nbsp;&nbsp;</td>
	<td>&nbsp;<?=$row[Mobile_Emergency]; ?>&nbsp;&nbsp;</td>
	<td><div align="center"><a href="javascript:popup('resize.php?en=<?=$row[en]; ?>','',650,380)" onclick="return confirm('Delete Data  <?=$row[thai_name]; ?>')">up</a></td>
</tr>
<?
	 }
	$detaillog="View  Data  Profile  Sup : $sup_code  , By  : $sess_username  ";
	mysql_query("INSERT INTO employees_log (en,name,email,detail,pc_ip)values('$sess_useren','$sess_username','$sess_username_log','$detaillog','$sess_ip')") or die (error);	
?>
</table>
<?
if($di==2)
{
	/*
	include('dbconnect_training.php');
	$d=0;
	$sqlt = "select * from ctis   group by en";
	$resultt = mysql_query($sqlt);
	While($rows= mysql_fetch_array($resultt))
	{
		$ene=$rows[en];
		$superdesce=$rows[superdesce];
		$personfnams=$rows[personfnam];
		$personlnam=$rows[personlnam];
		$empgrpcode=$rows[empgrpcode];
		$postnameen=$rows[postnameen];
		$orgnameeng=$rows[orgnameeng];
		$plant=$rows[plant];
		
		$personfnam="$personfnams &nbsp;&nbsp;&nbsp;&nbsp; $personlnam";
		
		include('dbconnect.php');
		$nums=0;
		$sql = "select * from employee  where  en='$ene' ";
		$re= mysql_query($sql);
		$nums=mysql_num_rows($re);
		if($nums>0)
		{
			$sql = "update employee  set  Supervisor='$superdesce' ,Dept ='$plant'  ,firstname='$personfnam' where  en='$ene' ";		
			$flgSend=mysql_query($sql) or die('Error Update'); 
		}
		else
		{
			mysql_query("INSERT INTO employee (en,Supervisor,firstname,lastname,Groups,Dept)values('$ene','$superdesce','$personfnam','$personlnam','$empgrpcode','$orgnameeng')") or die (error);	
			$results = mysql_query($sql);	
		}
	}
	*/
	include('dbcon.php');
	$d=0;
	$ene=0;
	$sqlt = "select * from history   group by en";
	$resultt = mysql_query($sqlt);
	While($rows= mysql_fetch_array($resultt))
	{
		$ene=$rows[en];
		$superdesce=$rows[supervisor];
		$personfnam=$rows[e_name];
		$empgrpcode=$rows[shift];
		$thai_name=$rows[thai_name];
		$orgnameeng=$rows[dept];
		$position=$rows[position];
		$doh=$rows[doh];
		$dept=$rows[dept];
		
		include('dbconnect.php');
		$nums=0;
		$sql = "select * from employee  where  en='$ene' ";
		$re= mysql_query($sql);
		$nums=mysql_num_rows($re);
		if($nums>0)
		{
			$sql = "update employee  set  thai_name='$thai_name' , position='$position'   where  en='$ene' ";		
			$flgSend=mysql_query($sql) or die('Error Update'); 
		}
		else
		{
			//mysql_query("INSERT INTO employee (en,Supervisor,firstname,Groups,Dept,thai_name,doh)values('$ene','$superdesce','$personfnam','$empgrpcode','$orgnameeng','$thai_name','$doh')") or die (error);	
			//$results = mysql_query($sql);	
		}
	}
	
}
?>
</body>
</html>
