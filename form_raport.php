#!/usr/local/bin/php
<?

// FORM_RAPORT.PHP: Tällä formilla kerätään virheilmoitukset.
//--------------------------------------------------------------


// Tarkistetaan istuntomuuttujasta onko istunto aktiivinen, jos ei niin ohjataan käyttäjä etusivulle ja näytetään virheilmoitus

session_start();
if(!isset($_SESSION['userid'])) {
	header("Location: index.php?error=1");
	$userid = $_SESSION['userid'];
}

// Otetaan istuntomuuttujia talteen paikallisiin muuttujiin

$sessid = session_id();
$usrin = $_SESSION['username'];
$usrlvl = $_SESSION['usrlvl'];

// Jos käyttäjätaso on 0 (apply) tai 1 (public) niin ohjataan käyttäjä pois tältä formilta.

if($usrlvl == 0 || $usrlvl == 1) {
	header("Location: index.php?error=1");
}

?>
<?

// Haetaan käyttäjän tiedot tietokannasta.

require "dbconnect.php";
$sql = mysql_query( "SELECT * FROM users WHERE id = '$userid'");
if($row = mysql_fetch_array($sql))
                {
                do{
                $Contactemail = $row["email"];
                $Who = $row["login"];;

}while($row = mysql_fetch_array($sql));}
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>DefMan</title>
<link rel="StyleSheet" href="opr.css" type="text/css">
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<SCRIPT LANGUAGE="JavaScript">
<!--

// Näytetään lomakkeen täyttöohje popup-ikkunassa.

function popupreportexample() {
        
window2=open('helpreport.html','OpenWindow','alwaysRaised=1,left=520,top=184,width=480,height=480,scrollbars=yes,menubar=no,status=no,resizeable=no');
}

// Tyhjennetään kentät

function fclear(frm) {
 //if (confirm('Are you sure you want to clear the form?'))
 //{   
   frm.form_environment.value = "";
   frm.form_title.value = "";
   frm.form_description.value = "";
   frm.form_location.value = "";
   frm.form_occured.value = "yyyy-mm-dd";
   frm.form_addinfo.value = "";
   frm.form_discoveredby.value = "";
 //}
}

<!-- end script -->
</SCRIPT>


</head>
<body bgcolor="#C0C0C0" text="#000000">

<? include("menubar.php"); ?>
<?
if ($submit) {

 $date = date("Y-m-d");
 $whenreported = date("Y-m-d G:i");

 require "dbconnect.php";

// Otetaan html-tagit pois talletettavista kentistä.

 $form_environment = strip_tags($form_environment);
 $form_whenreported = strip_tags($form_whenreported);
 $form_title = strip_tags($form_title);
 $form_description = strip_tags($form_description);
 $form_discoveredby = strip_tags($form_discoveredby);
 $form_occured = strip_tags($form_occured);
 $form_location = strip_tags($form_location);
 $form_addinfo = strip_tags($form_addinfo);

// Katsotaan onko tyhjiä kenttiä.

 //if($form_environment == "") { $message[] = "Empty Environment!"; } 
 if($form_title == "") { $message[] = "Empty Title!"; } 
 if($form_description == "") { $message[] = "Empty Description!"; }
 //if($form_location == "") { $message[] = "Empty Problem location!"; }
 if($form_occured == "") { $message[] = "Empty Date Problem occured!"; }
 if($form_product == "") { $message[] = "Empty Product!"; }
 if($form_severity == "") { $message[] = "Empty Severity!"; }
 if($form_priority == "") { $message[] = "Empty Priority!"; }
 if($form_persontype == "") { $message[] = "Empty Type of person!"; }

 $dateok = true;

// Päivämäärän tarkistus

 if ( strtotime($form_occured) == -1) {
   $message[] = "Invalid Date Problem occurred!";
   $dateok = false;
 } else {
   list($year, $month, $day) = explode('-', $form_occured);
   if ( $year > 1980 && $year < 2100 && $day > 0 && $day < 32 && $month > 0 && $month < 13 ) {                                                
   } else {
     $message[] = "Invalid Date Problem occurred!";
     $dateok = false;
   }
 }         


// Jos kaikki ok niin tallennetaan tiedot kantaan.

 if($dateok == true && $form_title != "" && $form_description != "" && $form_occured 
!= "" &&
 $form_product != "" && $form_severity != "" && $form_priority != "" && $form_persontype != "") {
   mysql_query("INSERT INTO raport 
    (ID,Product,Environment,CustomerID,Who,Contactemail,Whenreported,Title,Description,Discoveredby,
    Persontype,Occured,Location,Severity,Priority,Submitted,Addinfo)
    VALUES 
    ('$raport_id','$form_product','$form_environment','$userid','$Who','$Contactemail','$whenreported',
    '$form_title','$form_description','$form_discoveredby','$form_persontype','$form_occured','$form_location',
    '$form_severity','$form_priority','$date','$form_addinfo')"); 
   $allok = 1; 
   $form_environment="";
   $form_title="";
   $form_description="";
   $form_location="";
   $form_occured="yyyy-mm-dd";
   $form_product="";
   $form_severity="";
   $form_priority="";
   $form_persontype="";
   $form_addinfo="";
   $form_discoveredby="";
 } else {
   $allok = 0;
 }
}
?>

<form name="defectraport" action="<?php echo $PHP_SELF ?>?reload=1" method="post">
<table width="500" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">

<tr>
<td class="bg1">
<table width="500" cellspacing="0" cellpadding="1" border="0">
<?

// Virheilmoitusten tulostus (array).

if(isset($message)) {
	$delim = "";
	print "<tr>";
	print "<td class=\"bg1\" colspan=\"3\"><font class=\"message\">";
	foreach($message as $msg) {
		print "$delim $msg";
		$delim = " - ";
	}
	print "</td>";
	print "</tr>";
}

// Kaikki ok, tulostetaan viesti.

if($allok == 1) {
	print "<tr>";
	print "<td class=\"bg1\" colspan=\"3\"><font class=\"message\">";
	print "Report has been stored into the database</font>";
	print "</td>";
	print "</tr>";
}
?>


<tr>
<td class="bg1" colspan="3">
<table border="0" width="100%" cellspacing="0" cellpadding="0"><tr><td>
  <b class="title">New defect report</b>                                                                  
  </td><td align="right">
  <a href="#" onClick="javascript:popupreportexample();" class="faulttypes">Help</a>
</td></tr></table>
</td></tr>

<tr>
<td class="bg2"></td>
<td class="bg2">
<font class="note">
Fields marked with (<font class="rednote">*</font>) are required.
</font>
</td>
</tr>

<tr>
<td class="bg2">Customer ID</td>
<td class="bg2"><? echo $userid; ?></td>
</tr>

<tr>
<td class="bg2" align="left">Product and release<font class="red">*</font></td>
<td class="bg2" border="0"><select name="form_product" style="WIDTH: 200px;"> 
<?

// Haetaan tuotteet listaan.

require "dbconnect.php";
$query = mysql_query( "SELECT * from product order by name ASC" );
if($row = mysql_fetch_array($query))
{
          do {
            $id = $row["id"];
            $name = $row["name"];

            if ( strlen($form_product) > 0 &&  strcmp($name,$form_product) == 0 ) {
              $selected="selected";
            } else {
              $selected="";
            }  
            print "<option value=\"$name\" $selected>$name</option>";

          } while($row = mysql_fetch_array($query));
}
?>  
</select>
</td>
</tr>

<tr>
<td class="bg2" valign="top">Title<font class="red">*</font></td>
<td class="bg2"><input type="text" name="form_title" style="WIDTH: 200px;" value="<? echo $form_title ?>"></td>
</tr>

<tr>
<td class="bg2" valign="top">Description of the problem<font class="red">*</font></td>
<td class="bg2"><textarea name="form_description" rows="5" style="WIDTH: 200px;" class="textarea">
<? echo $form_description ?></textarea></td>
</tr>

<tr>
<td class="bg2" valign="top">Who discovered the defect</td>
<td class="bg2"><input type="text" name="form_discoveredby" style="WIDTH: 200px;" value="<? echo $form_discoveredby ?>"></td>
</tr>

<tr>
<td class="bg2" valign="top">Type of person who discovered defect<font class="red">*</font></td>
<td class="bg2" border="0">
<?

// Persontype listaus.

$persontype_array[0]="Customer";
$persontype_array[1]="Developer";
$persontype_array[2]="Tester";
print "<select name=\"form_persontype\" style=\"WIDTH: 200px;\">";
for ($z = 0; $z < count($persontype_array); ++$z)
{
  if ( strlen($form_persontype) > 0 &&  strcmp($persontype_array[$z],$form_persontype) == 0 ) {
    $selected="selected";
  } else {
    $selected="";
  }
  print "<option value=\"$persontype_array[$z]\" $selected>$persontype_array[$z]</option>";
}
?>
</select>
</tr>

<tr>
<td class="bg2" valign="top">Location where it was found</td>
<td class="bg2" border="0"><input type="text" name="form_location" style="WIDTH: 200px;" value="<? echo $form_location ?>"></td>
</tr>


<tr>
<td class="bg2" valign="top">Date Problem occurred<font class="red">*</font></td>
<td class="bg2"><input type="text" style="WIDTH: 200px;" name="form_occured" value="<?
if (isset($form_occured)) {
  print "$form_occured"; 
} else {
  print "yyyy-mm-dd";
}
?>"></td>
</tr>

<tr>
<td class="bg2" valign="top">Technical environment</td>
<td class="bg2"><textarea name="form_environment" rows="5" style="WIDTH: 200px;" class="textarea">
<? echo $form_environment ?></textarea></td>
</tr>

<tr>
<td class="bg2" valign="top">Severity<font class="red">*</font></td>
<?
$severity_array[0]="minor";
$severity_array[1]="major";
$severity_array[2]="critical";
print "<td class=\"bg2\"><select name=\"form_severity\" style=\"WIDTH:
200px;\">";
for ($z = 0; $z < count($severity_array); ++$z)
{
  if ( strcmp($severity_array[$z],$form_severity) == 0 ) {
    $selected="selected";
  } else {
    $selected="";
  }
  print "<option value=\"$severity_array[$z]\"
$selected>$severity_array[$z]</option>";
}
?>  
</select>
</td>
</tr>

<tr>
<td class="bg2" valign="top">Priority<font class="red">*</fnt></td>   
<?
$priority_array[0]="most urgent";
$priority_array[1]="average";
$priority_array[2]="less urgent";
$npriority_array[0]="m_urgent";
$npriority_array[1]="average";
$npriority_array[2]="l_urgent";
print "<td class=\"bg2\"><select
name=\"form_priority\" style=\"WIDTH:
200px;\">";
for ($z = 0; $z < count($priority_array); ++$z)
{
  if ( strcmp($npriority_array[$z],$form_priority) == 0 ) {
    $selected="selected";
  } else {
    $selected="";
  }
  print "<option value=\"$npriority_array[$z]\"
$selected>$priority_array[$z]</option>";
}
?>
</select>
</td>
</tr>

<tr> 
<td class="bg2" valign="top">Submitted</td>
<td class="bg2"><?echo date("Y-m-d"); ?></td>
</tr>

<tr> 
<td class="bg2" valign="top">Additional information</td>
<td class="bg2"><textarea name="form_addinfo" rows="3" style="WIDTH: 200px;" class="textarea">
<? echo $form_addinfo ?></textarea></td>
</tr>


<tr>
<td align="left" class="bg1"><input type="submit" name="submit" value="Submit Report">
 <?
//Jos käyttäjä on yrittänyt syöttää tietokantaan virheellisiä tietoja lomakkeen kautta                                                        
//clear-nappi toimii eri logiikalla kuin normaalisti:
if ( isset($allok) && $allok == 0 ) {
  print "<input value=\"Clear\" type=\"button\" onClick=\"javascript:fclear(this.form);\">";
} else {
  print "<input value=\"Clear\" type=\"reset\"
        onClick=\"//return confirm('Are you sure you want to reset the form?')\">";
} 
?>  
</td>
</tr>



</table>

