#!/usr/local/bin/php
<?

// FORM_DEFRAP.PHP: K‰ytt‰j‰ analysoi virheen muuttamalla kenttien tietoja.
// Lomake sis‰lt‰‰ virheen kent‰t.                                                                   
// K‰ytt‰j‰ voi p‰ivitt‰‰ virheraporttia 
// tietokannassa.                                                                                                                             
//-----------------------------------------------------------------------------------------------------

// Tarkastellaan istuntomuuttujia, jos userid:t‰ ei ole asetettu -> ohjataan k‰ytt‰j‰ p‰‰sivulle ja n‰ytet‰‰n virheilmoitus.

session_start();
if(!isset($_SESSION['userid'])) {
  header("Location: index.php?error=1");
}
$sessid = session_id();
$usrin = $_SESSION['username'];
$usrlvl = $_SESSION['usrlvl'];

// Jos k‰ytt‰j‰taso on eri kuin '3' ja '4', ohjataan k‰ytt‰j‰ p‰‰sivulle (josta on ohjaus form_blank.php, jos k‰ytt‰j‰ on 
// kirjautunut).

if( ($usrlvl != 3) AND ($usrlvl != 4) ) { 
  header("Location: index.php?error=1");
}

// Jos tietokannassa ei ole analyyseja, ohjataan k‰ytt‰j‰ blank-sivulle.

require "dbconnect.php";
        $sql = mysql_query("SELECT COUNT(*) as count from raport");
        if($row = mysql_fetch_array($sql))
                {
                        do{
                        $count = $row["count"];
                        }while($row = mysql_fetch_array($sql));
                }   
if ( $count == 0 ) {
  header("Location: form_blank.php");
}

?>
<?

require "dbconnect.php";
 
//defid-parametria ei ole asetettu, joten asetetaan se, jotta voidaan hakea defectraport tietokannasta.

if ( !isset($defid) ) {
 $query = mysql_query( "SELECT * FROM raport ORDER BY id ASC;");
 if ($row = mysql_fetch_array($query)) {
  $defid = $row[0];
 }
}

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>DefMan</title>
<link rel="StyleSheet" href="opr.css" type="text/css">
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<SCRIPT LANGUAGE="JavaScript">
<!--

// Kun k‰ytt‰j‰ on valinnut listasta toisen tuotteen, ladataan formi uudestaan.

function freload(frm,addr) {
        location.href=""+addr+"?defid="+frm.form_selectraport.value+"";
}

// Lataa formin uudestaan. T‰m‰ funktio suoritetaan silloin, kun k‰ytt‰j‰ painaa 'Reset'-nappia                                              
// sen j‰lkeen, kun k‰ytt‰j‰ on ensin yritt‰nyt syˆtt‰‰ tietokantaan virheellisi‰ tietoja.

function freset(id) {
  location.href="form_defrap.php?defid="+id+"";
}

// N‰ytet‰‰n kenttien t‰yttˆohje popup-ikkunassa.
     
function popupanalyzeexample() {
        
window2=open('helpanalyze.html','OpenWindow','alwaysRaised=1,width=480,height=480,left=520,top=184,scrollbars=yes,menubar=no,status=no,resizeable=no');

}
  
<!-- end script -->
</SCRIPT>

</head>
<body>

<? include("menubar.php"); ?>
<?
$defid=strip_tags($defid);

if ($submit) {

 require "dbconnect.php";
 $invalidinfo = strip_tags($invalidinfo);
 $form_environment = strip_tags($form_environment);
 $form_title = strip_tags($form_title);
 $form_description = strip_tags($form_description);
 $form_discoveredby = strip_tags($form_discoveredby);
 $form_occured = strip_tags($form_occured);
 $form_location = strip_tags($form_location);
 $form_addinfo = strip_tags($form_addinfo);
 $form_submitted = strip_tags($form_submitted);

 //if($form_environment == "") { $message[] = "Empty Environment!"; }
 if($form_title == "") { $message[] = "Empty Title!"; }
 if($form_description == "") { $message[] = "Empty Description!"; }
 //if($form_location == "") { $message[] = "Empty Problem location!"; }
 if($form_occured == "") { $message[] = "Empty Date Problem occurred!"; }
 if($form_product == "") { $message[] = "Empty Product!"; }
 if($form_severity == "") { $message[] = "Empty Severity!"; }
 if($form_priority == "") { $message[] = "Empty Priority!"; }
 if($form_persontype == "") { $message[] = "Empty Type of person!"; }
 if($form_submitted == "") { $message[] = "Empty Date Submitted!"; }

 $dateok = true;

 // P‰iv‰m‰‰r‰n tarkistus.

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
 if ( strtotime($form_submitted) == -1) {
   $message[] = "Invalid Date Submitted!";
   $dateok = false;
 } else {
   list($year, $month, $day) = explode('-', $form_submitted);
   if ( $year > 1980 && $year < 2100 && $day > 0 && $day < 32 && $month > 0 && $month < 13 ) {
   } else {
     $message[] = "Invalid Date Submitted!";
     $dateok = false;
   }
 }


 if($dateok && $form_title != "" && $form_description != ""
 && $form_occured != "" && $form_product != "" && $form_severity != "" && $form_priority != "" 
 && $form_persontype != "" && $form_submitted != "") {

  mysql_query("UPDATE raport SET
   Product='$form_product',
   Environment='$form_environment',
   CustomerID='$form_customerid',
   Who='$form_who',
   Whenreported='$form_whenreported',
   Title='$form_title',
   Description='$form_description',
   Discoveredby='$form_discoveredby',
   Persontype='$form_persontype',
   Occured='$form_occured',
   Location='$form_location',
   Severity='$form_severity',
   Priority='$form_priority',
   Submitted='$form_submitted',
   Addinfo='$form_addinfo' WHERE id='$defid'"
  );
  $amessage = "You updated the defect raport #$defid in the database.";
  $invalidinfo=false;
 } else {
  $invalidinfo=true;
 }


}
   
?>

<?      
//Jos tiedot hyv‰ksyttiin k‰ytt‰j‰n painettua update-nappia ja ne tallennettiin tietokantaan, haetaan kenttien arvot tietokannasta.
//Muuten annetaan k‰ytt‰j‰n korjata antamiaan ep‰kelpoja tietoja.

if (!$invalidinfo) {
 require "dbconnect.php";
 $query = mysql_query( "SELECT * FROM raport WHERE id='$defid'");
 if ($row = mysql_fetch_array($query)) {
        $form_product = $row[1];
        $form_environment = $row[2];
        $form_customerid = $row[3];
        $form_who = $row[4];
        $form_contactemail = $row[5];
        $form_whenreported = $row[6];
        $form_title = $row[7]; 
        $form_description = $row[8];
        $form_discoveredby = $row[9];
        $form_persontype = $row[10];
        $form_occured = $row[11];
        $form_location = $row[12];
        $form_severity = $row[13];
        $form_priority = $row[14];
        $form_submitted = $row[15];
        $form_addinfo = $row[16];
 } else {
        $form_product = "";
        $form_environment = ""; 
        $form_customerid = "";
        $form_who = "";
        $form_contactemail = "";
        $form_whenreported = "";
        $form_title = "";
        $form_description = "";
        $form_discoveredby = "";
        $form_persontype = "";
        $form_occured = "";
        $form_location = "";
        $form_severity = "";
        $form_priority = "";
        $form_submitted = "";
        $form_addinfo = "";
 }
}
?>

<br>
<form name="defectraport" action="<?php echo $PHP_SELF ?>?defid=<? echo $defid ?>&reload=1" method="post">
<table width="500" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
<td class="bg1">

<!-- <input type="hidden" name="submit" value="submit"> -->
<table width="500" cellspacing="0" cellpadding="1" border="0">
<?
// Virheilmoitusten tulostus (array).

if(isset($message)) {
  $delim = "";
  print "<tr>";
  print "<td class=\"bg1\" colspan=\"3\"><font class=\"message\"><font class=\"message\">";
  foreach($message as $msg) {
    $msg=strip_tags($msg);
    print "$delim $msg";                                                                                  
    $delim = " - ";
  }
  print "</td>";
  print "</tr>";
}

// Kaikki ok, tulostetaan viesti.
    
if(isset($amessage)) {
  print "<tr>";
  print "<td class=\"bg1\" colspan=\"3\"><font class=\"message\">";

  $amessage=strip_tags($amessage);
  print "$amessage</font><br>";
  print "</td>";
  print "</tr>";

}       

?>      

<tr>
<td class="bg1" colspan="3">

<?
print "<a href=\"form_analyze.php?defid=$defid\">Defect analysis</a> - ";
print "<a href=\"form_deffix.php?defid=$defid\">Defect fix</a> - ";
print
  "<a href=\"form_defreso.php?defid=$defid\">Defect resolution</a> - ";
print "<font class=\"passivelink\">Defect report</font>";
print "<br><br>";

?>
<table border="0" width="100%" cellspacing="0" cellpadding="0"><tr><td>                                                                       
  <b class="title">Defect report - defect id #<? print "$defid"; ?></b>                                                                     
  </td><td align="right">                                                                                                                     
  <a href="#" onClick="javascript:popupanalyzeexample();" class="faulttypes">Help</a>                                                         
</td></tr></table>

</tr>

<tr>
<td class="bg2"></td>
<td class="bg2">
<font class="note">
Fields marked with (<font class="rednote">*</font>) are required.
</font>
</td>
</tr>


<tr>
<td class="bg2"></td>
<td class="bg2"><select name="form_selectraport" style="WIDTH: 200px;"
onChange="javascript:freload(this.form,'<? echo $PHP_SELF ?>');">

<?
require "dbconnect.php";

$result = mysql_query( "SELECT * FROM raport ORDER BY product, id ASC;");
if($row = mysql_fetch_array($result))
{
  do {
   $id             =    $row["ID"];
   $product        =    $row["Product"];
   if ( $defid == $id ) {
     $selected="selected";
   } else {
     $selected="";
   }
   print "<option value=\"$id\" $selected>ID:$id, P:$product</option>";
  
  } while($row = mysql_fetch_array($result));
}
?>
</select><p>
</td>
</tr>

<tr>
<td class="bg2" height="18">Customer ID</td>
<td class="bg2"><? echo $form_customerid; ?>
<input type="hidden" name="form_customerid" value="<? echo $form_customerid ?>">
</td>
</tr>

<tr>
<td class="bg2" height="18">Who reported the defect</td>
<td class="bg2"><? echo $form_who; ?>
<input type="hidden" name="form_who" value="<? echo $form_who ?>">
</td>
</tr>

<tr>
<td class="bg2" height="18">Contact email</td>
<td class="bg2"><? echo $form_contactemail; ?>
<input type="hidden" name="form_contactemail" value="<? echo $form_contactemail ?>">
</td>
</tr>

<tr>
<td class="bg2" height="18">When the problem was reported</td>
<td class="bg2"><? echo $form_whenreported; ?>
<input type="hidden" name="form_whenreported" value="<? echo $form_whenreported ?>">
</td>
</tr>

<tr>
<td class="bg2" align="left">Product and release<font class="red">*</font></td>
<td class="bg2" border="0"><select name="form_product" style="WIDTH: 200px;">
<?
require "dbconnect.php";
$query = mysql_query( "SELECT * from product order by name ASC" );
if($row = mysql_fetch_array($query))
  $productfound=false;
                {  
                do{
                $id = $row["id"];
                $name = $row["name"];

  if ( strlen($name) > 0 &&  strcmp($name,$form_product) == 0 ) {
    $selected="selected";
    $productfound=true;
  } else {
    $selected="";
  }
  print "<option value=\"$name\" $selected>$name</option>";

}while($row = mysql_fetch_array($query));}
//tuote ei ollut tietokannassa, joten lis‰t‰‰n tuote:
if (!$productfound) {
  print "<option value=\"$form_product\" select>$form_product</option>";
}

?>
</select>
</td>
</tr>

<tr>
<td class="bg2">Title<font class="red">*</font></td>
<td class="bg2"><input type="text" name="form_title" style="WIDTH: 200px;" value="<? echo $form_title; ?>"></td>
</tr>

<tr>
<td class="bg2" valign="top">Description of the problem<font class="red">*</font></td>
<td class="bg2"><textarea name="form_description" rows="5" style="WIDTH: 200px;" class="textarea"><? echo 
$form_description; ?></textarea></td>
</tr>

<tr>
<td class="bg2">Who discovered the defect</td>
<td class="bg2"><input type="text" name="form_discoveredby" style="WIDTH: 200px;" value="<? echo 
$form_discoveredby; ?>"></td>
</tr>

<tr>
<td class="bg2">Type of person who discovered defect<font class="red">*</font></td>
<td class="bg2" border="0">
<?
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
<td class="bg2">Location where it was found</td>
<td class="bg2" border="0"><input style="WIDTH: 200px;" type="text" name="form_location" size="35" value="<? echo $form_location; 
?>"></td>
</tr>


<tr>
<td class="bg2">Date Problem occurred<font class="red">*</font></td>
<td class="bg2"><input type="text" name="form_occured" value="<? echo $form_occured; ?>" style="WIDTH: 
200px;"></td>
</tr>

<tr>
<td class="bg2" valign="top">Technical environment</td>
<td class="bg2"><textarea name="form_environment" rows="5" style="WIDTH: 200px;" class="textarea"><? echo $form_environment; 
?></textarea></td>
</tr>

<tr>
<td class="bg2">Severity<font class="red">*</font></td>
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
<td class="bg2">Priority<font class="red">*</fnt></td>   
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
</select></td>
</tr>

<tr> 
<td class="bg2" height="22">Submitted<font class="red">*</font></td>
<td class="bg2"><? //echo $form_submitted; ?>
<input type="text" style="WIDTH: 200px;" name="form_submitted" value="<? echo $form_submitted ?>">
</td>
</tr>

<tr> 
<td class="bg2" valign="top">Additional information</td>
<td class="bg2">
<textarea name="form_addinfo" style="WIDTH: 200px;" rows="3" class="textarea">
<? echo $form_addinfo; ?>
</textarea>
</td>
</tr>

<tr>
<td colspan="3" class="bg1"><input type="submit" name="submit" value="Update Report"> 
<?
//Jos k‰ytt‰j‰ on yritt‰nyt syˆtt‰‰ tietokantaan virheellisi‰ tietoja lomakkeen kautta
//reset-nappi toimii eri logiikalla kuin normaalisti:

if ($invalidinfo) {
  print "<input value=\"Reset\" type=\"button\" onClick=\"freset($defid)\">";
} else {
  print "<input value=\"Reset\" type=\"reset\"
        onClick=\"//return confirm('Are you sure you want to reset the form?')\">";
} 
?>
</td>

</tr>



</table>
</body>
</html>

