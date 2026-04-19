#!/usr/local/bin/php
<?
// ---------------------------------------------------------------------
// FORM_USERDETAILS.PHP: Käyttäjät pystyvät päivittämään omia tietojaan.
// ---------------------------------------------------------------------

// Tarkastellaan istuntomuuttujia --> jos userid:tä ei ole asetettu --> ohjataan pääsivulle ja annetaan virheilmoitus.

session_start();
if(!isset($_SESSION['userid'])) {
	header("Location: index.php?error=1");
}
$userid = $_SESSION['userid'];

$sessid = session_id();
$usrin = $_SESSION['username'];
$usrlvl = $_SESSION['usrlvl'];

// Jos userlevel on 0/1 --> ohjataan pääsivulle ja annetaan virheilmoitus.

if($usrlvl == 0 || $usrlvl == 1) {
	header("Location: index.php?error=1");
}

?>
<?
// updatepassword-funktio: Käyttäjä haluaa päivittää salasanansa.

if($function == 'updatepassword') {

	// Karsitaan tekstikenttään syötetyistä arvoista kaikki HTML-tagit pois.

	$form_changepassword = strip_tags($form_changepassword);
	$form_veritypassword = strip_tags($form_veritypassword);

		// Jos tekstikenttien tiedot poikkeavat toisistaan --> annetaan käyttäjälle virheilmoitus ja passok-muuttuja saa arvon "no".

		if($form_changepassword != $form_verifypassword) {
			$message[] = "Passwords does not match";
			$passok = "no";
		}

	// Jos tekstikentät ovat tyhjänä --> annetaan käyttäjälle virheilmoitus ja passok-muuttuja saa arvon "no".

	if($form_changepassword == "") {                                                            
		$message[] = "Empty New Password";
		$passok = "no";   
	}

	if($form_verifypassword == "") {
		$message[] = "Empty Verify Password";
		$passok = "no";
	}

	// Jos tekstikentät on täytetty oikein --> passok-muuttuja saa arvon "ok".

	if($form_changepassword == $form_verifypassword && $form_changepassword != "" && $form_verifypassword != "") {
		$passok = "ok";
	}

	// Jos passok-muuttujan arvo on "ok" --> päivitetään salasana tietokantaan.

	if($passok == "ok") {

		require "dbconnect.php";
		mysql_query("UPDATE users set password = '$form_changepassword' where id = '$userid'");
	}
}
?>
<?
// updateemail-funktio: Käyttäjä haluaa päivittää sähköpostiosoitteensa.

if($function == 'updateemail') { 

	// Karsitaan email-osoitteesta kaikki HTML-tagit.

	$form_email = strip_tags($form_email);

	// Tarkistetaan onko ennestään tietokannassa käyttäjää samalla sähköpostiosoitteella.

	require "dbconnect.php";
        $query = mysql_query("SELECT COUNT(*) as count from users where email = '$form_email'");
        	if($row = mysql_fetch_array($query))
                	{
                        do{
                        $count = $row["count"];
                        }while($row = mysql_fetch_array($query));
                }
	
	// Tarkistetaan sähköpostiosoitteen oikeellisuus ja suoritetaan päivitys.

	if(eregi( "^" .
        	   "[a-z0-9]+([_\\.-][a-z0-9]+)*" .
           	"@" .
           	"([a-z0-9]+([\.-][a-z0-9]+)*)+" .
           	"\\.[a-z]{2,}" .
           	"$", $form_email, $regs)
		&& $count == "0"   )
	{
		// Päivitään annettu sähköpostiosoite tietokantaan.

		require "dbconnect.php";
		mysql_query("UPDATE users set email = '$form_email' where id = '$userid'");
		$emailmsg = "E-mail changed!";
	}

	// Jos sähköpostiosoite on ennestään jo käytössä tai on virheellistä muotoa --> annetaan virheilmoitus.

	 else { if($count == '0') { $emailmsg = "E-mail not valid!"; } if($count == '1') { $emailmsg = "E-mail already in use!"; } }
}
?>
<?
// updatepersonal-funktio: Käyttäjä päivittää omia henkilökohtaisiatietojaan.

if($function == 'updatepersonal') {

	// Karsitaan kaikki HTML-tagit.
	$form_companyname = strip_tags($form_companyname);
	$form_phonenumber = strip_tags($form_phonenumber);
	$form_fullname = strip_tags($form_fullname);

	require "dbconnect.php";
	mysql_query("UPDATE users set company = '$form_companyname' where id = '$userid'");
	mysql_query("UPDATE users set phone = '$form_phonenumber' where id = '$userid'");
	mysql_query("UPDATE users set name = '$form_fullname' where id = '$userid'");
	$permsg = "Personal information updated!";
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Defect Manager <? echo $length; ?></title>
<link rel="StyleSheet" href="opr.css" type="text/css">
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<body bgcolor="#C0C0C0" text="#000000">
</head>
<? include ("menubar.php"); ?>
<br>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
<tr>
<td valign="top">
<form name="intralogin" action="<?echo $PHP_SELF; ?>" method="post">
<input type="hidden" name="function" value="updatepassword">
<table width="400" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
<td class="bg1">
<table width="400" cellspacing="0" cellpadding="3" border="0">
<?
// Tulostetaan virheilmoitukset (array).
if($passok == "no") {
	$delim = " - ";
	print "<tr>";
	print "<td class=\"bg1\" colspan=\"3\">";
	foreach($message as $msg) {
	print "$msg $delim";
	$delim = "";
}
	print "</td>";
	print "</tr>";
}
if($passok == "ok") {
	print "<tr>";
	print "<td class=\"bg1\" colspan=\"3\">Settings changed</td>";                                          
	print "</tr>";                                                                                                                                
}
?>
<?
// Haetaan käyttäjän tiedot tietokannasta.

require "dbconnect.php";
 
$query = mysql_query( "SELECT * FROM users WHERE id = '$userid'" );

if($row = mysql_fetch_array($query))
                {
                do{
                $id = $row["id"];
                $login = $row["login"];
                $email = $row["email"];
                $name = $row["name"];
                $oldpassword = $row["password"];
                $company = $row["company"];
                $phone = $row["phone"];

		// Vaihdetaan käyttäjätunnuksen ensimmäinen kirjain isoksi.
		$login = ucfirst($login);
  
}while($row = mysql_fetch_array($query));}
 
?>
<tr>
<td class="bg1" colspan="3"><b class="title">Password settings</b></td>
</tr>
<tr>
<td class="bg2"><font face="Verdana" 
size="2">Change password:</td>        
<td class="bg2"><input type="password" name="form_changepassword" 
maxlength="50" 
class="in"></td>
</tr>
<tr>
<td class="bg2"><font face="Verdana"
size="2">Verify new password:</td>
<td class="bg2"><input type="password" name="form_verifypassword"
maxlength="50"
class="in"></td>
</tr>
<tr>
<td class="bg1" colspan="3" align="center">
<input type="submit" value="Update">
</td>
</tr>
</form>
</table>
</table>
</td>

<!-- EMAIL //-->

<td valign="top">
<form name="intralogin" action="<?echo $PHP_SELF; ?>" method="post">
<input type="hidden" name="function" value="updateemail">
<table width="400" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
<td class="bg1">

<table width="400" cellspacing="0" cellpadding="3" border="0">
<?
// Tulostetaan mahdollinen virheilmoitus/ok-viesti sähköpostiosoitteen päivityksen yhteydessä.

if(isset($emailmsg)) {
	print "<tr>";
	print "<td class=\"bg1\" colspan=\"3\">$emailmsg</td>";
	print "</tr>";
}
?>
<tr>
<td class="bg1" colspan="3"><b class="title">Email settings</b></td>
</tr>
<tr>
<td class="bg2">Change Email</td>
<td class="bg2"><input type="text" name="form_email" value="<?echo $email; ?>"></td>
</tr>
<tr>
<td class="bg1" colspan="3" align="center">
<input type="submit" value="Update">
</td>
</tr>
</form>
</table>
</table>
</td>
</tr>
<tr>
<td height="10" valign="top">&nbsp;
</td>
</tr>
<tr>

<!-- PERSONAL //-->

<form name="intralogin" action="<?echo $PHP_SELF; ?>" method="post">
<input type="hidden" name="function" value="updatepersonal">
<table width="400" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
<td class="bg1">
<table width="400" cellspacing="0" cellpadding="3" border="0" bordercolorlight="#000000" bordercolordark="#A79E5F">
<?
// Tulostetaan mahdollinen virheilmoitus/ok-viesti henkilökohtaisten tietojen päivityksen yhteydessä.

if(isset($permsg)) {
	print "<tr>";
	print "<td class=\"bg1\" colspan=\"3\">$permsg</td>";
	print "</tr>";
} 
?>  
<tr>
<td class="bg1" colspan="3"><b class="title">Personal settings</b></td>
</tr>
<tr>
<td class="bg2">Full name</td>
<td class="bg2"><input type="text" name="form_fullname" value="<?echo $name; ?>"></td>
</tr>
<tr>
<td class="bg2">Name of Company</td>
<td class="bg2"><input type="text" name="form_companyname" value="<?echo $company ?>" maxlength="50" class="in"></td>
</tr>
<tr>
<td class="bg2"><font face="Verdana" size="2">Phonenumber</td>
<td class="bg2"><input type="text" name="form_phonenumber" value="<?echo $phone ?>" maxlength="50" class="in"></td>
</tr>

<tr>
<td class="bg1" colspan="3" align="center">
<input type="submit" value="Update">
</td>
</tr>
</form>
</table>
</table>
</td>
</tr>
</table>
</body>
</html>
