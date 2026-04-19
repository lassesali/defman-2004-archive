#!/usr/local/bin/php
<?
// INSTALL.PHP: Säädetään config.php ja luodaan taulut tietokantaan
//----------------------------------------------------------------------
?>
<html>
<?
if($allok == "1") {
print "<center>\n";
print "<h3>Database settings OK, Empty tables created with default user.</h3>";
print "<a href=\"../index.php\">DefMan mainpage</a>";
$part = 99999; // Ei haluta mitään includea 
print "</html>";
}


if(!isset($part)) {
include("install-part1.php");
}
if($part == "1") {
include("install-part1.php");
}
if($part == "2") {
include("install-part2.php");
}
?>
