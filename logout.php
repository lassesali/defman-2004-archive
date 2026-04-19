#!/usr/local/bin/php
<?

// LOGOUT.PHP: Poistetaan istuntomuuttujat ja asetetaan käyttäjän tilaksi 'offline'.
//-----------------------------------------------------------------------------------

// Katsellaan istunnon asetuksii, jos userid:tä ei ole talletettu niin ohjataan käyttäjä pääsivulle ja näytetään virheilmoitus

session_start();
if(!isset($_SESSION['userid'])) {
header("Location: index.php?error=1");}

// Katsellaan istuntomuuttujia
$sessid = session_id();
$usrin = $_SESSION['username'];
$userid = $_SESSION['userid'];
$usrlvl = $_SESSION['usrlvl'];
$usrlogged = $_SESSION['usrlogged'];

// Asetetaan käyttäjän tilaksi 'offline'

require "dbconnect.php";
$sql = mysql_query("UPDATE users SET logged = 0 WHERE id = $userid");

// Istuntomuuttujien poisto ja ohjataan käyttäjä etusivulle ja näytetään viesti 'logged out'

session_unset();
session_destroy();
header("Location: index.php?loggedout=1");
?>
