#!/usr/local/bin/php
<?

// ----------------------------------------------------------------------------------------------------------------------------------
// FORM_USERMANAGEMENT.PHP: Vain Admin-k‰ytt‰j‰t p‰‰sev‰t sivulle. Admin-k‰ytt‰j‰t n‰kev‰t kaikki ohjelman k‰ytt‰j‰t ja niiden
//                          yhteystiedot. Admin-k‰ytt‰j‰t pystyv‰t t‰ll‰ sivulla myˆs hylk‰‰m‰‰n/hyv‰ksym‰‰n k‰ytt‰j‰tunnushakemuksia
//                          sek‰ poistamaan jo ennest‰‰n vanhoja k‰ytt‰j‰tunnuksia.
// 
// ----------------------------------------------------------------------------------------------------------------------------------


// Tarkastellaan istuntomuuttujia --> jos userid:t‰ ei ole asetettu --> ohjataan k‰ytt‰j‰ p‰‰sivulle ja annetaan virheilmoitus.

session_start();
if(!isset($_SESSION['userid'])) {
	header("Location: index.php?error=1");
}
$sessid = session_id();
$usrin = $_SESSION['username'];
$usrlvl = $_SESSION['usrlvl'];

// Jos userlevel eli k‰ytt‰j‰n k‰yttˆoikeudet eiv‰t ole 4 (admin-oikeudet) --> ohjataan k‰ytt‰j‰ p‰‰sivulle ja annetaan virheilmoitus

if($usrlvl != 4) {
	header("Location: index.php?error=1");
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<SCRIPT language="Javascript">
<!--
// remove-funktio: Admin-k‰ytt‰j‰ haluaa poistaa halutun k‰ytt‰j‰n tietokannasta --> kutsutaan ko. funktiota --> kysyy 
// 	           varmistuksen poistamisesta. 

function remove(id, login) {
	if (confirm('Are you SURE that you want to DELETE\nUser: '+login+'?'))
	{
	      	location.href="db.php?function=delete&id="+id+""; 
	}
}
// decline-funktio: Admin-k‰ytt‰j‰ haluaa hyl‰t‰ uuden k‰ytt‰j‰tunnushakemuksen --> kutsutaan ko. funktiota --> kysyy
//		    varmistuksen hylk‰‰misest‰.

function decline(id, login) {
	if (confirm('Are you SURE that you want to DECLINE\nUser: '+login+'?'))
	{
		location.href="db.php?function=delete&id="+id+"";
	}
}

// useraccept-funktio: Admin-k‰ytt‰j‰ haluaa hyv‰ksy‰ uuden k‰ytt‰j‰tunnushakemuksen --> kutsutaan ko. funktiota --> kysyy 
//		       varmistuksen hyv‰ksymisest‰.

function useraccept(id, login) {
	if (confirm('Are you SURE that you want to ACCEPT\nUser: '+login+'?'))
	{
		location.href="db.php?function=accept&id="+id+"";
	}
}

//-->
</SCRIPT> 
<head>
<title>DefMan</title>
<link rel="StyleSheet" href="opr.css" type="text/css">
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<body>
</head>
<? include ("menubar.php"); ?>
<form action="db.php" name="delete" method="post">
<input type="hidden" name="function" value="delete">
<table width="900" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
<td class="bg1">

<table width="900" cellspacing="0" cellpadding="1" border="0">

<tr>
<td class="bg1" colspan="3"><b class="title">User management</b></td>
</tr>
<tr>
<td class="bg1" align="center"><b>ID</td>
<td class="bg1"><b>Username</td>
<td class="bg1"><b>Full name</td>
<td class="bg1"><b>Email</td>
<td class="bg1"><b>Company</td>
<td class="bg1"><b>Phonenumber</td>
<td class="bg1"><b>Userlevel</td>

<td class="bg1"><b>Status</td>
<td class="bg1"><b>Delete user</td>

</tr>
<?
// Haetaan kaikki k‰ytt‰j‰t tietokannasta, joiden userlevel > 0 ja listataan ne n‰kyviin.

$tmprank = 0;
require "dbconnect.php";

$query = mysql_query( "SELECT * from users WHERE userlevel > 0 order by userlevel ASC" );

if($row = mysql_fetch_array($query))
                {
                do{
                $id = $row["id"];
                $login = $row["login"];
                $email = $row["email"];
		$name = $row["name"];
		$company = $row["company"];
		$phone = $row["phone"];
		$userlevel = $row["userlevel"];
		$logged = $row["logged"];
?>
<?
// Tarkastellaan eri k‰ytt‰jien k‰yttˆoikeuksia (Userlevel 1-4: public, customer, analyzer, admin).

if($userlevel == 1) {
	$rank = 'Public'; 
}
if($userlevel == 2) {
	$rank = 'Customer'; 
}
if($userlevel == 3) {
	$rank = 'Analyzer'; 
}
if($userlevel == 4) {
	$rank = 'Admin'; 
}  

?>
<?
if($tmprank != $rank) {
	print "<tr>";
	print "<td class=\"bg1\" colspan=\"10\">&nbsp;</td>";
	print "</tr>";
}

print "<tr>\n";
print "<td class=\"bg2\" align=\"center\">$id</td>\n";
print "<td class=\"bg2\">$login</td>\n";
print "<td class=\"bg2\"><font class=\"font3\">$name</font></td>\n";
print "<td class=\"bg2\">$email</td>\n";
print "<td class=\"bg2\">$company</td>\n";
print "<td class=\"bg2\">$phone</td>\n";
print "<td class=\"bg2\" align=\"left\">$rank</td>\n";

// Tarkastellaan onko k‰ytt‰j‰ kirjautunut sis‰lle ja tulostetaan sen mukaan Online/Offline.
// (kirjautunut: Online, uloskirjautunut: Offline)

if($logged == 1) { print "<td class=\"bg2\"><font class=\"loggedin\">Online</font></td>\n"; }
if($logged == 0) { print "<td class=\"bg2\"><font class=\"loggedout\">Offline</font></td>\n"; }
$login = strtoupper($login);

// Sivulle lis‰t‰‰n Delete-painike kaikkien niiden k‰yt‰jien per‰‰n, joiden userlevel on < 4 (public/customer/analyzer). Admin-k‰ytt‰j‰
// voi poistaa n‰it‰ k‰ytt‰ji‰. Delete-painiketta painaessa kutsutaan remove-funktiota.
 
if($userlevel != 4) { 
print "<td class=\"bg2\" align=\"left\"><input type=\"button\" value=\"Delete\" onClick=\"javascript:remove('$id','$login');\"></td>\n"; 
} 
if($userlevel == 4) { print "<td class=\"bg2\">&nbsp;</td>"; }
print "</tr>\n";
$tmprank = $rank;

}while($row = mysql_fetch_array($query));}
?>  
</tr>
</table>
<table width="900" cellspacing="0" cellpadding="3" border="0" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
</tr>
<tr> 
<td class="bg1" colspan="3"><b class="title">Applying users</b></td>
</tr> 
<tr>
<td class="bg1" align="center"><b>ID</td>
<td class="bg1"><b>Username</td>
<td class="bg1"><b>Full name</td>
<td class="bg1"><b>Email</td>
<td class="bg1"><b>Company</td>
<td class="bg1"><b>Phonenumber</td>
<td class="bg1"><b>Userlevel</td>

<td class="bg1"><b>Decline</td>
<td class="bg1"><b>Accept</td>

</tr> 
<?

// Haetaan kaikki k‰ytt‰j‰t tietokannasta, joiden userlevel = 0  eli uudet k‰ytt‰j‰tunnushakemukset ja listataan ne n‰kyviin.

$tmprank = 0;
require "dbconnect.php";

$query = mysql_query( "SELECT * from users WHERE userlevel = 0 order by userlevel ASC" );

if($row = mysql_fetch_array($query))
                {
                do{
                $id = $row["id"];
                $login = $row["login"];
                $email = $row["email"];
                $name = $row["name"];
                $company = $row["company"];
                $phone = $row["phone"];
                $userlevel = $row["userlevel"];
?>   
<?
if($userlevel == 0) {
	$rank = 'Applying'; 
}   
?>
<?
if($tmprank != $rank) {
	print "<tr>";
	print "<td class=\"bg1\" colspan=\"10\">&nbsp;</td>";
	print "</tr>";
}
print "<tr>\n";
print "<td class=\"bg2\" align=\"center\">$id</td>\n";
print "<td class=\"bg2\">$login</td>\n";
print "<td class=\"bg2\"><font color=\"#E0CD60\">$name</font></td>\n";
print "<td class=\"bg2\">$email</td>\n";
print "<td class=\"bg2\">$company</td>\n";
print "<td class=\"bg2\">$phone</td>\n";
print "<td class=\"bg2\" align=\"left\">$rank</td>\n";
$login = strtoupper($login);
if($userlevel == 0) { 
	print "<td class=\"bg2\" align=\"left\"><input type=\"button\" value=\"Decline\"
		onClick=\"javascript:decline('$id','$login');\"></td>\n";
	print "<td class=\"bg2\" align=\"left\"><input type=\"button\" value=\"Accept\"
		onClick=\"javascript:useraccept('$id','$login');\"></td>\n"; 
}
print "</tr>\n";
$tmprank = $rank;
                   
}while($row = mysql_fetch_array($query));}
?>
</tr>
</table>
</form>
</html>


