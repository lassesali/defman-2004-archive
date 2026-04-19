#!/usr/local/bin/php
<?

// LOGIN.PHP: index.php lähettää tiedot tänne ja tarkistetaan löytyykö ko. käyttäjä järjestelmästä.
//-----------------------------------------------------------------------------------------------------

// Ladataan tietokannan asetukset.
require "dbconnect.php";

// Jos count on 1 niin sit tunnus+salasana on ok, muuten jompi kumpi on väärä.
$query = mysql_query("SELECT COUNT(*) as count from users where login = '$form_username' AND password = '$form_password' AND activate 
= 1");
if($row = mysql_fetch_array($query))
		{
			do{
			$count = $row["count"];
                        }while($row = mysql_fetch_array($query));
  
                }


// Jos count on nolla niin ohjataan käyttäjä takaisin index.php ja näytetään virheviesti.
if($count == '0') {
header("Location: index.php?error=1");
}

// Jos count on yksi niin alustetaan istuntomuuttujat ja ohjataan käyttäjä järjestelmään.
if($count == '1') {

// Tietokannan asetukset
require "dbconnect.php";

// Haetaan kannasta käyttäjän tiedot 
$query = mysql_query("SELECT * from users where login = '$form_username' AND activate = 1");
if($row = mysql_fetch_array($query))
                {
                        do{
                        $id = $row["id"];
			$login = $row["login"];
                        $email = $row["email"];      
                        $userlevel = $row["userlevel"];
			$contact = $row["contact"];
                        }while($row = mysql_fetch_array($query));

                }
// Käyttäjä näkyy nyt vihreänä käyttäjähallinnassa
mysql_query("UPDATE users SET logged = 1 WHERE id = $id");

// Istunto alkaa, tunnus,id ja käyttäjätaso tallennetaan
session_start();
$_SESSION['username'] = "$login";
$_SESSION['userid'] = "$id";
$_SESSION['usrlvl'] = "$userlevel";
$sessid = session_id();

// Ohjataan käyttäjä form_blank.php:lle (pelkkä menubar)
if($userlevel != 2 && $userlevel != 3 && $userlevel != 4) {
header("Location: form_blank.php?PHPSESSID=$sessid"); }

else {
header("Location: form_blank.php?PHPSESSID=$sessid"); }


//header("Location: index.php?PHPSESSID=$sessid");
}
?>
