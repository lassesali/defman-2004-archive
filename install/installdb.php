#!/usr/local/bin/php
<?

// INSTALLDB.PHP: Tietokantaoperaatiot joilla luodaan tyhjät taulut kantaan
//------------------------------------------------------------------------


// Tietokannan asetukset
require "dbconnect.php";
// Listataan kaikki taulut $dbname:sta joka on määritelty config.php:ssa
$query = mysql_query("SHOW TABLES;");
if($row = mysql_fetch_array($query))
                {
                        do{
                        $names[] = $row["Tables_in_$dbname"];
                        }while($row = mysql_fetch_array($query));

                }
$check = 0;
print "<b>";
print "Checking database: $dbname<br>\n";

// ANALYSE
if(!in_array("analyse",$names)) {

mysql_query("CREATE TABLE `analyse` (
  `id` smallint(6) NOT NULL default '0',
  `devdesc` text,
  `classification` text,
  `dateoriginated` date default NULL,
  `phase` text,
  `actoriginated` text,
  `deliverable` text,
  `whattodo` text,
  `submitted` date default NULL,
  `assigned` date default NULL,
  `uniqueness` text,
  `priority` text,
  `severity` text,
  `workaround` text,
  `proposedfix` text,
  `status` text,
  `fixdesc` text,
  `fixstarted` date default NULL,
  `fixcomplete` date default NULL,
  `fiximpact` text,
  `fixeffort` smallint(6) default NULL,
  `fixcost` smallint(6) default NULL,
  `resodesc` text,
  `resocomplete` date default NULL,
  `resoclosed` date default NULL,
  `costofdefect` text,
  `actfound` text
) TYPE=MyISAM "); 

print "Analyse table not found... Created OK<br>\n"; $check += 1; }
if(in_array("analyse",$names)) {
print "Analyse table found...<br>\n"; $check += 1; }

//USERS
if(!in_array("users",$names)) {

mysql_query("  CREATE TABLE `users` (
  `id` smallint(6) NOT NULL auto_increment,
  `login` text,
  `password` text,
  `email` text,
  `userlevel` smallint(1) default NULL,
  `company` text,
  `phone` text,
  `name` text,
  `activate` smallint(1) default NULL,
  `logged` smallint(1) default NULL,
  PRIMARY KEY  (`id`)
) TYPE=MyISAM ");

print "Users table not found... Created OK<br>\n";

$query = mysql_query("select count(*) as ifadmin from users;");                                                                            
if($row = mysql_fetch_array($query))
                {
                        do{
                        $ifadmin = $row["ifadmin"];                                                                                           
                        }while($row = mysql_fetch_array($query));
  
                }
  
if($ifadmin == '0') {
mysql_query("INSERT INTO users (id,login,password,email,userlevel,company,phone,name,activate,logged) values
(null,'$form_username','$form_password','$form_email','4',null,null,null,'1','0') ");
print "Created new user: (login: $form_username, password: $form_password)<br>\n"; $check += 1;
}
}
if(in_array("users",$names)) {
print "Users table found...<br>\n"; $check += 1; }

// REPORT
if(!in_array("raport",$names)) {

mysql_query(" CREATE TABLE `raport` (
  `ID` smallint(6) NOT NULL auto_increment,
  `Product` text,
  `Environment` text,
  `CustomerID` varchar(6) default NULL,
  `Who` text,
  `Contactemail` text,
  `Whenreported` text,
  `Title` text,
  `Description` text,
  `Discoveredby` text,
  `Persontype` text,
  `Occured` date default NULL,
  `Location` text,
  `Severity` text,
  `Priority` text,
  `Submitted` date default NULL,
  `Addinfo` text,
  PRIMARY KEY  (`ID`)
) TYPE=MyISAM ");
                                                                                                              
print "Raport table not found... Created OK<br>\n"; $check += 1; }

if(in_array("raport",$names)) {
print "Raport table found...<br>\n"; $check += 1; }

// PRODUCT
if(!in_array("product",$names)) {

mysql_query(" CREATE TABLE `product` (
  `id` smallint(6) NOT NULL auto_increment,
  `name` text,   
  PRIMARY KEY  (`id`)
) TYPE=MyISAM ");

                                                                                                              
print "Product table not found... Created OK<br>\n"; $check += 1;}
if(in_array("product",$names)) {
print "Product table found...<br>\n"; $check += 1;}
if($check == '4') { print "<br><br>ALL OK!</b> <a href=\"install.php?allok=1\">mainpage</a>"; }
?>
