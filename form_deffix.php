#!/usr/local/bin/php
<?

// FORM_DEFFIX.PHP: Käyttäjä analysoi virheen täyttämällä lisätietoja.
// Lomake sisältää analyysin 'Defect Fix' -kentät. 
// Käyttäjä voi lisätä uuden analyysin tietokantaan tai päivittää vanhaa analyysia 
// tietokannassa.                                           
//-----------------------------------------------------------------------------------------------------  

// Tarkastellaan istuntomuuttujia, jos userid:tä ei ole asetettu -> ohjataan käyttäjä pääsivulle ja näytetään virheilmoitus.

session_start();
if(!isset($_SESSION['userid'])) {
  header("Location: index.php?error=1");                                                                                                      
  $userid = $_SESSION['userid'];
}
$sessid = session_id();
$usrin = $_SESSION['username'];
$usrlvl = $_SESSION['usrlvl'];

// Jos käyttäjätaso on eri kuin '3' ja '4', ohjataan käyttäjä pääsivulle (josta on ohjaus form_blank.php, jos käyttäjä on             
// kirjautunut).

if( ($usrlvl != 3) AND ($usrlvl != 4) ) { 
  header("Location: index.php?error=1");                                                                                                      
}  

// Jos tietokannassa ei ole analyyseja, ohjataan käyttäjä blank-sivulle.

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
<!DOCTYPE HTML PUBLIC "-//W3C/DTD HTML 4.01 Transitional//EN">
<?
if ($function == 'newanalyze')  {

  require "dbconnect.php";

  $invalidinfo = strip_tags($invalidinfo);
  $form_fixdesc = strip_tags($form_fixdesc);
  $form_fixstarted = strip_tags($form_fixstarted);
  $form_fixcomplete = strip_tags($form_fixcomplete);
  $form_fiximpact = strip_tags($form_fiximpact);
  $form_fixeffort = strip_tags($form_fixeffort);
  $form_fixcost = strip_tags($form_fixcost);

  if($form_fixdesc == "") { $message[] = "Empty Description of fix!"; }
  if($form_fixstarted == "") { $message[] = "Empty Date work started!"; }
  if($form_fixcomplete == "") { $message[] = "Empty Date work completed!"; }
  if($form_fixeffort == "") { $message[] = "Empty Effort expended!"; }
  if($form_fixcost == "") { $message[] = "Empty Cost of fix!"; }

  $dateok = true;
 
 // Päivämäärän tarkistus.

 if ( strtotime($form_fixstarted) == -1) {
   $message[] = "Invalid Date work started!";
   $dateok = false;
 } else {
   list($year, $month, $day) = explode('-', $form_fixstarted);
   if ( $year > 1980 && $year < 2100 && $day > 0 && $day < 32 && $month > 0 && $month < 13 ) {
   } else {
     $message[] = "Invalid Date work started!";
     $dateok = false;
   }
 }
 if ( strtotime($form_fixcomplete) == -1) {
   $message[] = "Invalid Date work completed!";
   $dateok = false;
 } else {
   list($year, $month, $day) = explode('-', $form_fixcomplete);
   if ( $year > 1980 && $year < 2100 && $day > 0 && $day < 32 && $month > 0 && $month < 13 ) {
   } else {
     $message[] = "Invalid Date work completed!";
     $dateok = false;
   }
 }

  
  if( $dateok && $form_fixdesc != "" && $form_fixstarted != "" && $form_fixcomplete != "" && 
  $form_fixeffort != "" && $form_fixcost != "" ) {

    //Tarkistetaan onko tietokannassa jo DefID:n analyysi.
    $check = mysql_query ("SELECT * FROM analyse WHERE id='$defid'");
    if (mysql_num_rows($check) == 0) {
      //Tietokannassa ei ole DefID:n analyysiä
        
      mysql_query("INSERT INTO analyse
      (id,fixdesc,fixstarted,fixcomplete,
      fiximpact,fixeffort,fixcost)
      values
      ($defid,'$form_fixdesc','$form_fixstarted','$form_fixcomplete',
      '$form_fiximpact','$form_fixeffort','$form_fixcost')");
      $amessage = "You added new analyze report #$defid in the database.";
  
      } else {
      //Tietokannassa on jo DefID:n analyysi, joten päivitetään sitä
      mysql_query("UPDATE analyse SET
       fixdesc='$form_fixdesc',
       fixstarted='$form_fixstarted',
       fixcomplete='$form_fixcomplete',
       fiximpact='$form_fiximpact',
       fixeffort='$form_fixeffort',
       fixcost='$form_fixcost'
       WHERE id='$defid'"
      );
      $amessage = "You updated the analyze report #$defid in the database.";
    }
    $invalidinfo=false;
  } else {
    $invalidinfo=true;
    $fixdesc=$form_fixdesc;
    $fixstarted=$form_fixstarted;
    $fixcomplete=$form_fixcomplete;
    $fiximpact=$form_fiximpact;
    $fixeffort=$form_fixeffort;
    $fixcost=$form_fixcost;
  }

}

?>
<html>
<head>
<title>DefMan</title>
<link rel="StyleSheet" href="opr.css" type="text/css">  
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<SCRIPT LANGUAGE="JavaScript">
<!--


//function reload(rel) {
//        location.href=rel+"";
//}

// Tyhjennetään kentät.
         
function fclear(frm) {
 //if (confirm('Are you sure you want to clear the form?'))
 //{
   frm.form_fixdesc.value = "";
   frm.form_fixstarted.value = "yyyy-mm-dd";
   frm.form_fixcomplete.value = "yyyy-mm-dd";
   frm.form_fiximpact.value = "";
   frm.form_fixeffort.value = "";
   frm.form_fixcost.value = "";
 //}
}

// Lataa formin uudestaan. Tämä funktio suoritetaan silloin, kun käyttäjä painaa 'Reset'-nappia
// sen jälkeen, kun käyttäjä on ensin yrittänyt syöttää tietokantaan virheellisiä tietoja.

function freset(id) {
  location.href="form_deffix.php?defid="+id+"";                                                                                               
}

// Näytetään kenttien täyttöohje popup-ikkunassa.
     
function popupanalyzeexample() {
        
window2=open('helpanalyze.html','OpenWindow','alwaysRaised=1,width=480,height=480,left=520,top=184,scrollbars=yes,menubar=no,status=no,resizeable=no');

}


<!-- end script -->
</SCRIPT>

</head>
<body>
<? include "menubar.php" ?>

<?
$random = strip_tags(md5(rand(0,400))); 
$defid = strip_tags($defid);

require "dbconnect.php";

$tarkistus = mysql_query ("SELECT * FROM analyse WHERE id='$defid'");
if (mysql_num_rows($tarkistus) == 0) {
  $analyzebutton="Add analyze";
} else {
  $analyzebutton="Update analyze";
} 
?>

<br>
<form name="deffix" action="<? echo $PHP_SELF; ?>?defid=<? echo $defid 
?>&reload=<? echo $random ?>" method="post">
<input type="hidden" name="function" value="newanalyze">

<?
//Jos tiedot hyväksyttiin käyttäjän painettua update-nappia ja ne tallennettiin tietokantaan, haetaan kenttien arvot tietokannasta.
//Muuten annetaan käyttäjän korjata antamiaan epäkelpoja tietoja.

if (!$invalidinfo) {
  require "dbconnect.php";
  $query = mysql_query( "SELECT * FROM analyse WHERE id='$defid'");
  if ($row = mysql_fetch_array($query)) {
        $fixdesc = $row[16];
        $fixstarted = $row[17];
        $fixcomplete = $row[18];
        $fiximpact = $row[19];
	$fixeffort = $row[20];
	$fixcost = $row[21];
  } else {
	$fixdesc = "";     
        $fiximpact = "";  
        $fixeffort = "";
        $fixcost = "";  
  }
}

?>
<table cellspacing="0" cellpadding="3" width="500" border="1" 
bordercolorlight="#6B6B6B" bordercolordark="#949494">

<?
// Virheilmoitusten tulostus (array).

if(isset($message)) {
  $delim = "";
  print "<tr>";
  print "<td class=\"bg1\" colspan=\"3\"><font class=\"message\">";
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
  print "<font color=\"#E0CD60\">$amessage</font><br>";
  print "</td>";
  print "</tr>";
}       

?>      

<tr>
<td class="bg1">

<table width="500" cellspacing="0" cellpadding="1" border="0">

<tr>
<td class="bg1" colspan="3">
<?
print "<a href=\"form_analyze.php?defid=$defid\">Defect analysis</a> - ";
print "<font class=\"passivelink\">Defect fix</font> - ";
print "<a href=\"form_defreso.php?defid=$defid\">Defect resolution</a> - ";
print "<a href=\"form_defrap.php?defid=$defid\">Defect report</a>";
print "<br><br>";

?>  


<table border="0" width="100%" cellspacing="0" cellpadding="0"><tr><td>                                                                       
  <b class="title">Defect fix - defect id #<? print "$defid"; ?></b>                                                                     
  </td><td align="right">                                                                                                                     
  <a href="#" onClick="javascript:popupanalyzeexample();" class="faulttypes">Help</a>                                                         
</td></tr></table>


</td>

</td>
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
<td class="bg2">Description of fix<font 
class="red">*</font></td>
<td class="bg2"><textarea class="textarea" name="form_fixdesc" 
value="" style="WIDTH: 180px;" class="in"><? print "$fixdesc"; ?></textarea></td>
</tr>

<tr>
<td class="bg2">Date work started on fix<font 
class="red">*</font></td>
<td class="bg2"><input type="text" name="form_fixstarted" style="WIDTH: 180px;" 
value="<? 
  if ( isset($fixstarted) ) {
    echo $fixstarted;
  } else {
    echo "yyyy-mm-dd";  
  }
?>"></td>
</tr>


<tr>
<td class="bg2">Date work completed on fix<font 
class="red">*</font></td>
<td class="bg2"><input type="text" name="form_fixcomplete" style="WIDTH: 180px;" 
value="<? 
  if ( isset($fixcomplete) ) {
    echo $fixcomplete;
  } else {
    echo "yyyy-mm-dd";
  }    
?>"></td>
</tr>

<tr>
<td class="bg2">Deliverables impacted by fix</td>
<td class="bg2"><textarea class="textarea" type="textarea" name="form_fiximpact"                      
value="" style="WIDTH: 180px;" 
class="in"><? print "$fiximpact"; ?></textarea></td>
</tr>


<tr>
<td class="bg2">Effort expended by fix<font class="red">*</font></td>
<td class="bg2"><input type="text" name="form_fixeffort" style="WIDTH: 180px;" value="<? echo $fixeffort; ?>"> hours</td>
</tr> 

<tr>
<td class="bg2">Cost of fix<font class="red">*</font></td>
<td class="bg2"><input type="text" style="WIDTH: 180px;" value="<? echo $fixcost; ?>" 
name="form_fixcost"> &euro;</td>
</tr>

<tr>
<td class="bg1" colspan="3" align="left"><input 
value="<? echo $analyzebutton ?>" type="submit"> 
<?
//Jos käyttäjä on yrittänyt syöttää tietokantaan virheellisiä tietoja lomakkeen kautta
//reset-nappi toimii eri logiikalla kuin normaalisti:
if ($invalidinfo) {
  print "<input value=\"Reset\" type=\"button\" onClick=\"freset($defid)\">";
} else {
  print "<input value=\"Reset\" type=\"reset\"
        onClick=\"//return confirm('Are you sure you want to reset the form?')\">";
}
?>
 <input value="Clear" type="button" onclick="fclear(this.form);">
</td>
</tr>
</table>
</td></tr></table>
</form>
</body>
</html>

