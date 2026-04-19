#!/usr/local/bin/php
<?

// FORM_NEWUSER.PHP: Lomake jossa voi lisätä uusia käyttäjiä järjestelmään.
//----------------------------------------------------------------------------

// Tarkastellaan istuntomuuttujia, jos userid:tä ei ole asetettu -> ohjataan käyttäjä pääsivulle ja näytetään virheilmoitus.
  
session_start();
if(!isset($_SESSION['userid'])) {
	header("Location: index.php?error=1");
}
$sessid = session_id();
$usrin = $_SESSION['username'];
$usrlvl = $_SESSION['usrlvl'];

// Jos käyttäjätaso on eri kuin '4' niin ohjataan käyttäjä pääsivulle (josta on ohjaus form_blank.php, jos käyttäjä on kirjautunut).

if($usrlvl != 4) {	
	header("Location: index.php?error=1");
}

?>
<?

// Tarkistetaan onko e-mail/username jo käytössä.

if ($function == 'newuser')  {
require "dbconnect.php";
        $query = mysql_query("SELECT COUNT(*) as count from users where email = '$form_email'");
        if($row = mysql_fetch_array($query))
                {
                        do{
                        $count = $row["count"];
                        }while($row = mysql_fetch_array($query));
                }
	if($count == '1') {
		$message = "There is user with that e-mail already.";
	}
        $query = mysql_query("SELECT COUNT(*) as count from users where login = '$form_username'");
        if($row = mysql_fetch_array($query))
                {
                        do{
                        $count2 = $row["count"];
                        }while($row = mysql_fetch_array($query));
        }

	if($count2 == '1') {
		$message = "There is user with that username already.";	
	}

	// Virheilmoituksia.

	if($form_email == "") { $message = "Empty E-mail!"; }
	if($form_username == "") { $message = "Empty Username!"; }

	// Jos yllä olevat testit menee läpi niin siirrytään seuraaviin.

	if($count == '0' && $count2 == '0' && $form_email != "" && $form_username != "") {

		// Tarkistetaan haluttu username, validit merkit: a-z / A-Z / 0-9.

		if  (ereg('[^A-Za-z0-9]', $form_username)) {
			$userok = 0; 
			$message = "Illegal characters in username or too short username";
		} else { $userok = 1; }

		if ($count == 0 && $userok == 1 && $count2 == 0) {

			// Tarkistetaan e-mailin oikeellisuus.

			if(eregi( "^" .
           		"[a-z0-9]+([_\\.-][a-z0-9]+)*" .    
           		"@" .
           		"([a-z0-9]+([\.-][a-z0-9]+)*)+" .   
          		"\\.[a-z]{2,}" .                    
           		"$", $form_email, $regs)
   		) 
	{

	// Jos kaikki OK niin lisätään käyttäjä järjestelmään ja lähetetään e-mail.
  
	mysql_query("INSERT INTO users (id,login,password,email,userlevel,company,phone,name,activate) values
	(null,'$form_username','$form_password','$form_email','$userlevel',null,null,null,1)");

	mail("$form_email","[DefMan New User]","Welcome New User to Defect Manager!\nUsername: $form_username \nPassword: $form_password 
	\n\nDon't forget to change your password when you log in first time!\nhttp://katiska.uku.fi/~opr0413/cgi-bin/opr/index.php", "From: 
	Def@Man-DO-NOT-REPLY.def");

	$message = "User added. Mail sent.";
	}
	else { $errormail = "1"; }	
	}
	if ($errormail == "1") {
	$message = "Bad e-mail address.";
	}
	}
}
?>
<?
$random = md5(rand(0,400));
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Defect Manager</title>
<link rel="StyleSheet" href="opr.css" type="text/css">
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<body>
</head>
<? include ("menubar.php"); ?>
<form name="newuser" action="form_newuser.php?reload=<?echo $random; ?>" method="post">
<input type="hidden" name="function" value="newuser">

<table width="400" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
<td class="bg1">

<table width="400" cellspacing="0" cellpadding="1" border="0">
<?
if(isset($message)) {
	print "<tr>";
	print "<td class=\"bg1\" colspan=\"3\"><font 
	color=\"#E0CD60\">$message</font></td>";
	print "</tr>";
}
?>
<tr>
<td class="bg1" colspan="3"><b class="title">Add new user</b></td>
</tr>
<tr>
<td class="bg2" width="100"><font face="Verdana" size="2">Username:</td>
<td class="bg2" width="300"><input type="text" name="form_username" 
maxlength="6" class="in"></td>
</tr>
<tr>
<td class="bg2" width="100"><font face="Verdana" size="2">Password:</td>
<td class="bg2" width="300"><input type="password" name="form_password"
maxlength="6" class="in" value="<? require "randompassword.php"; $passwd = randompassword(8); echo $passwd; ?>"></td>
</tr>
<tr>
<td class="bg2" width="100"><font face="Verdana" size="2">Email:</td>
<td class="bg2" width="300"><input type="text" name="form_email" class="in"></td>
</tr>
<?
if ($usrlvl != 0) {
	print "<tr>\n";
	print "<td class=\"bg2\" width=\"100\"><font face=\"Verdana\" size=\"2\">Userlevel</td>";
	print "<td class=\"bg2\" width=\"300\">
	<input type=\"radio\" name=\"userlevel\" value=\"1\" maxlength=\"6\" class=\"in\">Public
	<input type=\"radio\" name=\"userlevel\" value=\"2\" maxlength=\"6\" class=\"in\">Customer
	<input type=\"radio\" name=\"userlevel\" value=\"3\" maxlength=\"6\" class=\"in\">Analyzer
	<input type=\"radio\" name=\"userlevel\" value=\"4\" maxlength=\"6\" class=\"in\">Admin</td>";
	print "</tr>";
}
?>
<tr>
<td class="bg1" colspan="3"><input type="submit" value="Add user"></td>
</tr>
</form>
</table>
</body>
</html>
