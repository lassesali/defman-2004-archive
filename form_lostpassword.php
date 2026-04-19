#!/usr/local/bin/php
<?

// FORM_LOSTPASSWORD.PHP: Jos käyttäjä on kadottanut salasanansa, mutta muistaa e-mailinsa niin salasana voidaan palauttaa käyttäjän 
// antamaan osoitteeseen (jos ko. e-mail löytyy järjestelmästä).
// ------------------------------------------------------------------------------------

if($function == 'lostpass') {
require "dbconnect.php";

        $query = mysql_query("SELECT COUNT(*) as count from users where email = '$form_email' AND activate = '1' AND userlevel > '1' ");
        if($row = mysql_fetch_array($query))
                {
                        do{
                        $count = $row["count"];
                        }while($row = mysql_fetch_array($query));
                }

// Jos e-mail löytyy niin lähetetään maili

if($count == '1') {
$now = date("D j M Y, H:i:s");
        $query = mysql_query("SELECT * from users where email = '$form_email' AND activate = '1'");
        if($row = mysql_fetch_array($query))
                {
                        do{
			$un = $row["login"];
                        $pw = $row["password"];
                        }while($row = mysql_fetch_array($query));
                }
mail("$form_email","[DefMan Lost Password]","So you managed to lost your password? No worry, here it is.\nUsername: $un \nPassword: $pw 
\n\nDefect Manager\nhttp://katiska.uku.fi/~opr0413/cgi-bin/index.php\n\nMessage generated: $now", "From: Def@Man-DO-NOT-REPLY.def"); 
$message = "Information sent to given address.";

}

// Jos emailia ei löydy --> näytetään virheilmoitus.

if($count != '1') {
$message = "E-mail not found";
}
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Defect Manager</title>
<link rel="StyleSheet" href="opr.css" type="text/css">
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<body>
</head>
<form name="intralogin" action="<?echo $PHP_SELF; ?>" method="post">
<input type="hidden" name="function" value="lostpass">
<table width="400" cellspacing="0" cellpadding="3" border="0" bordercolorlight="#000000" bordercolordark="#A79E5F">
<?if(isset($message)) {
print "<tr>";
print "<td class=\"bg1\" colspan=\"3\"><font color=\"#E0CD60\">$message</font></TD>";
print "</tr>";
}
?>
<tr>
<td class="bg1" colspan="3"><b class="title">Defect Manager - Retrieve lost password</b></td>
</tr>
<tr>
<td class="bg2" width="100"><font face="Verdana" size="2">E-mail:</td>
<td class="bg2" width="300"><input type="text" name="form_email" 
maxlength="50" class="in"></td>
</tr>
<tr>
<td class="bg1" colspan="3" align="center">
<input type="submit" value="Send">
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
