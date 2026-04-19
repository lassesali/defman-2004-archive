#!/usr/local/bin/php
<?

// INDEX.PHP: Pääsivu josta käyttäjä kirjautuu järjestelmään.

// Jos istunto on jo käynnissä, ohjataan käyttäjä suoraan sisään.

session_start();
if(isset($_SESSION['userid'])) {
header("Location: form_blank.php");
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>DefMan</title>
<link rel="StyleSheet" href="opr.css" type="text/css">
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<body bgcolor="#C0C0C0" text="#000000">
</head>
<form name="intralogin" action="login.php" method="post">
<table width="400" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
<td class="bg1">
<table width="400" cellspacing="0" cellpadding="3" border="0" bordercolorlight="#000000" bordercolordark="#A79E5F">
<tr>
<?if(isset($error)) {
if($error == '1') { 
print "<tr>"; 
print "<td class=\"bg1\" width=\"400\"><font color=\"#E0CD60\">Authentication failed</font></TD>";
print "<td class=\"bg1\" width=\"400\">&nbsp;</td>";
print "</tr>";
}
}
?>
<?if(isset($loggedout)) {
if($loggedout == '1') {  
print "<tr>";
print "<td class=\"bg1\" width=\"400\"><font 
color=\"#E0CD60\">Logged out</font></TD>";
print "<td class=\"bg1\" width=\"400\">&nbsp;</td>";
print "</tr>";
}
}
?>  

<td class="bg1" colspan="3"><b class="title">Defect 
Manager</b></td>
</tr>
<tr>
<td class="bg2" width="100"><font face="Verdana" 
size="2">Username:</td>
<td class="bg2" width="300"><input type="text" 
name="form_username" 
maxlength="6" class="in"></td>
</tr>
<tr>
<td class="bg2" width="100"><font face="Verdana" 
size="2">Password:</td>        
<td class="bg2" width="300"><input type="password" name="form_password" 
maxlength="50" 
class="in"></td>
</tr>
<tr>
<td class="bg1" colspan="3" align="center">
<input type="submit" value="Login >">
<input type="reset" value="Clear >">
</td>
</tr>
</form>
</table>
<table width="400" cellspacing="0" cellpadding="3">
<tr>
<td class="bg1" align="left">
Application for <a href="form_apply.php">new user</a>?
</td>
<td class="bg1" align="right">
Lost your <a href="form_lostpassword.php">password</a>?
</td>
</tr>
</table>
</table>
</body>
</html>

