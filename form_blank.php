#!/usr/local/bin/php
<?

// FORM_BLANK.PHP: sivu joka näyttää pelkän menun käyttäjälle.

// Jos istuntomuuttujaa ei löydy ohjataan käyttäjä etusivulle ja näytetään virheilmoitus.

session_start();
if(!isset($_SESSION['userid'])) {
header("Location: index.php?error=1");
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
<? include("menubar.php"); ?>
</html>
