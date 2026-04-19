#!/usr/local/bin/php

<?

// FORM_APPLY.PHP: Käyttäjähakemus.
// Käyttäjä täyttää tietoja itsestään ja lähettää hakemuksen ylläpidon hyväksyttäväksi.
//--------------------------------------------------------------------------------------


// Tarkistetaan onko käyttäjän antama e-mail/käyttäjätunnus jo käytössä.

if ($function == 'applyuser')  {
require "dbconnect.php";
        $query = mysql_query("SELECT COUNT(*) as count from users where email = '$form_email'");
        if($row = mysql_fetch_array($query))
                {
                        do{
                        $count = $row["count"];
                        }while($row = mysql_fetch_array($query));
                }
if($count == '1') {
$message = "Someone has already selected the e-mail address you typed.";
}
        $query = mysql_query("SELECT COUNT(*) as count from users where login = '$form_username'");
        if($row = mysql_fetch_array($query))
                {
                        do{
                        $count2 = $row["count"];
                        }while($row = mysql_fetch_array($query));
                }
if($count2 == '1') {
$message = "Someone has already selected the username you typed.";
}

// Jos tekstikentät ovat tyhjiä tai salasanat eivät vastaa toisiaan --> virheilmoitus.

if($form_email =="") { $message = "Empty E-mail!"; }
if($form_username == "") { $message = "Empty Username!";}
if($form_password == "") { $message = "Empty Password!";}
if($form_verifypassword == "") { $message = "Empty Verify Password!";}
if($form_verifypassword != $form_password) { $message = "Passwords doesn't match!";}

if($count == '0' && $count2 == '0') {

	if($form_password == $form_verifypassword && $form_username != "" && $form_email != "") {

// E-mailin tarkistus, validi muoto: asdf@asdf.com, virhe esim. äsdf@.asdf.c tai vastaava.

if(eregi( "^" .
           "[a-z0-9]+([_\\.-][a-z0-9]+)*" .
           "@" .
           "([a-z0-9]+([\.-][a-z0-9]+)*)+" .
           "\\.[a-z]{2,}" .
           "$", $form_email, $regs)
	 ) {


	mysql_query("INSERT INTO users (id,login,password,email,userlevel,company,name,phone,activate) values
	(null,'$form_username','$form_password','$form_email',0,'$form_companyname','$form_fullname','$form_phonenumber',0)");
	$message = "Your application has been sent.";
	} else { $message = "E-mail is not valid"; }
}
}
}
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Defect Manager</title>
<link rel="StyleSheet" href="opr.css" type="text/css">
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<body bgcolor="#C0C0C0" text="#000000">
</head>
<form name="applyuser" action="<?echo $PHP_SELF; ?>" method="post">
<input type="hidden" name="function" value="applyuser">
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
<td class="bg1" colspan="3"><b class="title">Defect Manager - Application for new user</b></td>
</tr>  

<tr>
<td class="bg2"><font color="white">User information</font></td>
<td class="bg2">
<font class="note">
Fields marked with (<font class="rednote">*</font>) are required.
</font>
</td>
</tr>

<tr>
<td class="bg2">Username<font class="red">*</font></td>
<td class="bg2"><input type="text" name="form_username" size="15" maxlength="6" class="in"></td>
</tr>
<tr>
<td class="bg2">Password<font class="red">*</font></td>
<td class="bg2"><input type="password" name="form_password" size="14" maxlength="6" class="in"></td>
</tr>
<tr>
<td class="bg2">Verify password<font class="red">*</font></td>
<td class="bg2"><input type="password" name="form_verifypassword" size="14" maxlength="6" class="in"></td>
</tr>
<tr>
<td class="bg2">Email<font class="red">*</font></td>
<td class="bg2"><input type="text" name="form_email" size="25" class="in"></td>
</tr>
<tr>
<td class="bg2"><font color="white">Personal information</font></td>
<td class="bg2">&nbsp;</td>
</tr>
<tr>
<td class="bg2">Full name</td>
<td class="bg2"><input type="text" name="form_fullname" size="25" class="in"></td>
</tr>
<td class="bg2">Name of Company</td>
<td class="bg2"><input type="companyname" name="form_companyname" size="25" maxlength="50" class="in"></td>
</tr>
<tr>
<td class="bg2">Phonenumber</td>
<td class="bg2"><input type="phonenumber" name="form_phonenumber" size="15" maxlength="50" class="in"></td>
</tr>
<tr>
<td class="bg1" colspan="3" align="center">
<input type="submit" value="Send">
<input type="reset" value="Clear">
</td>
</tr>
</form>
</table>
<table width="400" cellspacing="0" cellpadding="3">
<tr>
<td class="bg1" align="left">
Back to <a href="index.php">main page</a>?
</td>
</tr>                                                                                                                                         
</table>
</body>
</html>
