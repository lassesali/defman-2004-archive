#!/usr/local/bin/php
<?
// ---------------------------------------------------------------------------------------------------------------
// FORM_PRODUCTDETAILS.PHP: Admin-käyttäjät saavat kaikista tuotteista listauksen sekä voivat lisätä tai poistaa
// 			    tuotteita tietokannasta.
//
// Jos istunto on käynnissä ja käyttöoikeudet riittävät --> käyttäjä pääsee sivulle.
// Vain admin-käyttäjä pääsee sivulle ja kaikki muut käyttäjät ohjataan pääsivulle ja annetaan virheilmoitus.
// ---------------------------------------------------------------------------------------------------------------


session_start();
if(!isset($_SESSION['userid'])) {
	header("Location: index.php?error=1");
}
$sessid = session_id();
$usrin = $_SESSION['username'];
$usrlvl = $_SESSION['usrlvl'];

if($usrlvl != 4) {
	header("Location: index.php?error=1");
}
?>
<?
// newproduct-funktio: Lisää tuotteen tietokantaan. 
  
if ($function == 'newproduct')  {
	require "dbconnect.php";
	$form_productname = strip_tags($form_productname);

		if($form_productname == "") { $message_add = "Empty Product name!"; }

		else {
			mysql_query("INSERT INTO product (id,name) values (null,'$form_productname')");
			$message_add = "You added new product: $form_productname in database.";
		}
}

// deleteproduct-funktio: Poistaa halutun tuotteen tietokannasta.

if ($function == 'deleteproduct')  {
	require "dbconnect.php";

	$sql = mysql_query("SELECT name from product where id = '$product_id'");	
		if($row = mysql_fetch_array($sql)) {
       			do{
				$name = $row["name"];        
			}while($row = mysql_fetch_array($sql)); 
		}  	

	mysql_query("DELETE FROM product WHERE id = $product_id");	
	$message_del = "You deleted product: $name from the database.";
} 

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<SCRIPT language="Javascript">
<!--
// Remove-funktio: Kysyy käyttäjältä varmistuksen tuotteen poistamisesta ja kutsuu deleteproduct-funktiota, joka suorittaa 
// kyseisen tuotteen poistamisen tietokannasta.

function remove(product_id,name) {
        if (confirm('Are you SURE that you want to DELETE\nProduct: '+name+' ?'))
        {
                location.href="<? echo $PHP_SELF; ?>?function=deleteproduct&product_id="+product_id+"";
        }
}
//-->
</SCRIPT>

<head>
<title>DefMan</title>
<link rel="StyleSheet" href="opr.css" type="text/css">
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<? include("menubar.php"); ?>
<br>
<table width="820" cellspacing="0" cellpadding="0">
<tr>
<td valign="top">
<table width="400" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
<td class="bg1">

<table width="400" cellspacing="0" cellpadding="1" border="0">
<?
// Jos tuote poistetaan tietokannasta --> annetaan käyttäjälle ilmoitus poistamisesta.

if(isset($message_del)) {                                                                                                                       
	print "<tr>";
	print "<td class=\"bg1\" width=\"400\" colspan=\"3\"><font color=\"#E0CD60\">$message_del</font></TD>";                                      
	print "</tr>";
}
?>
<?
// Jos tuote on lisätty tietokantaan --> annetaan käyttäjälle ilmoitus lisäyksestä.

if(isset($message_add)) {                                                                                                                  
	print "<tr>";
	print "<td class=\"bg1\" width=\"400\" colspan=\"3\"><font color=\"#E0CD60\">$message_add</font></TD>";                                       
	print "</tr>";
}
?>
<tr>
<td class="bg1" colspan="3"><b class="title">All products</b></td>
</tr>
<tr>
<td class="bg1" align="center"><b>ID</td>
<td class="bg1"><b>Product name</td>
<td class="bg1" align="center"><b>Delete</td>
  
</tr>


<?
// Kaikki tuotteet haetaan tietokannasta ja listataan käyttäjälle näkyviin.

require "dbconnect.php";
$query = mysql_query( "SELECT * FROM product ORDER BY name ASC" );
if($row = mysql_fetch_array($query))
                {
                do{
                $product_id = $row["id"];
                $name = $row["name"];

		print "<tr>\n";
		print "<td class=\"bg2\" align=\"center\">$product_id</td>\n";
		print "<td class=\"bg2\">$name</td>\n";   
		print "<td class=\"bg2\" align=\"center\"><input type=\"button\" value=\"Delete\"
		onClick=\"javascript:remove('$product_id','$name');\"></td>\n"; 

		}while($row = mysql_fetch_array($query));
}
?>
</table>
</table>
</td>
<td valign="top" width="20">&nbsp;</td>
</td>
<td valign="top" width="400">

<form name="intralogin" action="<? echo $PHP_SELF; ?>?reload=1" method="post">
<input type="hidden" name="function" value="newproduct">

<table width="400" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
<td class="bg1">
<table width="400" cellspacing="0" cellpadding="1" border="0">
<tr>
<td class="bg1" colspan="3"><b class="title">Add new product</b></td>
</tr>
<tr>
<td class="bg2" width="100"><font face="Verdana" size="2">Product 
name:</td>
<td class="bg2" width="300"><input type="text" name="form_productname" 
maxlength="20" class="in"></td>
</tr>
<tr>
<td class="bg1" colspan="3" align="left">
<input type="submit" value="Add product">
<input type="reset" value="Clear">
</td>
</tr>
</form>
</table>
</table>
</table>
</body>
</html>
