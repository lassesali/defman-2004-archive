<?
if($function == 'setup') {

// Virhetilanteet
if($dbname == "") {
$message[] = "Empty database name"; }
if($dbuser == "") {
$message[] = "Empty database username"; }
if($dbpw == "") {
$message[] = "Empty database password"; }
if($dbhost == "") {
$message[] = "Empty database server"; }


// Jos kentät ei oo tyhjänä 
if($dbname != "" && $dbuser != "" && $dbpw != "" && $dbhost != "") {

// Avataan config.php kirjoitusta varten
$file = fopen("config.php", "w+");
$str = chr(36); // $
$str2 = chr(34); // "
$content[] = "<?\n " . $str . "dbname = " . $str2 . "$dbname" . $str2 . ";\n";
$content[] = " " . $str . "dbuser = " . $str2 . "$dbuser" . $str2 . ";\n";
$content[] = " " . $str . "dbpw = " . $str2 . "$dbpw" . $str2 . ";\n";
$content[] = " " . $str . "dbhost = " . $str2 . "$dbhost" . $str2 . ";\n?>";

// Tiedosto tyhjäks
$file = fopen("config.php", "w+");
$empty = "";
fwrite($file,$empty);
// Tiedostoon setupit
$file = fopen("config.php", "a+");
foreach($content as $line) {
fwrite($file,$line);
}
exec("chmod 755 config.php");

$message[] = "Created config.php, now go to <a href=\"install.php?part=2\">part 2</a>";

}
}
?>
<html>
<?
// Tulostetaan virheet.
if(isset($message)) {
foreach($message as $msg) {
print "$msg<br>\n";
}
}
?>
<h3>Database settings</h3>
<form action="<? echo $PHP_SELF; ?>" method="post" name="setup">
<input type="hidden" name="function" value="setup">
<table>
<tr>
 <td>Database name:</td>
 <td><input type="text" name="dbname"></td>
</tr>
<tr>   
 <td>Database username:</td>
 <td><input type="text" name="dbuser"></td>
</tr>
<tr>   
 <td>Database password:</td>
 <td><input type="text" name="dbpw"></td>
</tr>
<tr>   
 <td>Database server (localhost?):</td>
 <td><input type="text" name="dbhost"></td>
</tr>
<tr>
<td colspan="3"><input type="submit" value="go">
</tr>
</table>
</html>


