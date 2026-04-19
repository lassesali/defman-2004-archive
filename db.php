#!/usr/local/bin/php
<?

// DB.PHP: Tietokannan käsittelyfunkioita joita kutsutaan käyttäjähallinnasta ja raportti/analyysi listauksista.
//----------------------------------------------------------------------------------------

if ($function == 'delete') {

$random = strip_tags(md5(rand(0,400)));

require "dbconnect.php";
mysql_query("DELETE FROM users WHERE id = ('$id')");
header("Location: form_usermanagement.php?reload=$random&status=1");
}
?>
<?
if ($function == 'deleteraport') {

 $random = strip_tags(md5(rand(0,400)));
 require "dbconnect.php";

 mysql_query("DELETE FROM raport WHERE id = ('$raport_id')");
 mysql_query("DELETE FROM analyse WHERE id = ('$raport_id')");

 header("Location: form_raportlist.php?reload=$random&status=1");
}
else if ($function == 'deleteanalyze') {

 $random = strip_tags(md5(rand(0,400)));                                                                                                      
 require "dbconnect.php";                                                                                                                     

 mysql_query("DELETE FROM analyse WHERE id = ('$raport_id')");                                                                                 

 header("Location: form_analyzed.php?reload=$random&status=1");     
}
?>
<?
if($function == 'accept') {

require "dbconnect.php";
mysql_query("UPDATE users set userlevel = 2 where id = '$id'");
mysql_query("UPDATE users set activate = 1 where id = '$id'");
$now = date("D j M Y, H:i:s");

        $query = mysql_query("SELECT * from users where id = '$id'");
        if($row = mysql_fetch_array($query))
                {
                        do{
                        $un = $row["login"];
                        $pw = $row["password"];
                        $em = $row["email"];
			$na = $row["name"];
                        }while($row = mysql_fetch_array($query));
                }
mail("$em","[DefMan Request Accepted]","Welcome $na to Defect Manager!\nUsername: $un \nPassword: $pw \n\nMessage generated: $now", "From: Def@Man-DO-NOT-REPLY.def");
header("Location: form_usermanagement.php");
}
?>

