#!/usr/local/bin/php
<?

// FORM_DEFRESO.PHP: Käyttäjä analysoi virheen täyttämällä lisätietoja. 
// Lomake sisältää analyysiraportin 'Defect Resolution' -kentät.                                                                   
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
  $form_resodesc = strip_tags($form_resodesc);
  $form_resocomplete = strip_tags($form_resocomplete);
  $form_resoclosed = strip_tags($form_resoclosed);
  $form_costofdefect = strip_tags($form_costofdefect);
    
  if($form_resodesc == "") { $message[] = "Empty Description of resolution!"; }
  if($form_resocomplete == "") { $message[] = "Empty Date of resolution!"; }
  if($form_resoclosed == "") { $message[] = "Empty Date closed!"; }
  if($form_costofdefect == "") { $message[] = "Empty Cost of defect!"; }

  $dateok = true;
 
 // Päivämäärän tarkistus.

 if ( strtotime($form_resocomplete) == -1) {
   $message[] = "Invalid Date of resolution!";
   $dateok = false;
 } else {
   list($year, $month, $day) = explode('-', $form_resocomplete);
   if ( $year > 1980 && $year < 2100 && $day > 0 && $day < 32 && $month > 0 && $month < 13 ) {
   } else {
     $message[] = "Invalid Date of resolution!";
     $dateok = false;
   }
 }
 if ( strtotime($form_resoclosed) == -1) {
   $message[] = "Invalid Date closed!";
   $dateok = false;
 } else {
   list($year, $month, $day) = explode('-', $form_resoclosed);
   if ( $year > 1980 && $year < 2100 && $day > 0 && $day < 32 && $month > 0 && $month < 13 ) {
   } else {
     $message[] = "Invalid Date closed!";
     $dateok = false;
   }
 }


  if( $dateok && $form_resodesc != "" && $form_resocomplete != "" &&
  $form_resoclosed != "" && $form_costofdefect != "" ) {
        
   //Tarkistetaan onko tietokannassa jo DefID:n analyysi.                                                                                      
   $check = mysql_query ("SELECT * FROM analyse WHERE id='$defid'");
   if (mysql_num_rows($check) == 0) {
     //Tietokannassa ei ole DefID:n analyysiä
        
     mysql_query("INSERT INTO analyse
     (id,resodesc,resocomplete,
     resoclosed,costofdefect)
     values
     ($defid,'$form_resodesc','$form_resocomplete',
     '$form_resoclosed','$form_costofdefect')");
     $amessage = "You added new analyze report #$defid in the database.";
  
    } else {
     //Tietokannassa on jo DefID:n analyysi, joten päivitetään sitä
     mysql_query("UPDATE analyse SET
      resodesc='$form_resodesc',
      resocomplete='$form_resocomplete',
      resoclosed='$form_resoclosed',
      costofdefect='$form_costofdefect'  
      WHERE id='$defid'"
     );  
      $amessage = "You updated the analyze report #$defid in the database.";
   }
   $invalidinfo = false;
  } else {
   $invalidinfo = true;
   $resodesc = $form_resodesc;
   $resocomplete = $form_resocomplete;
   $resoclosed = $form_resoclosed;
   $costofdefect = $form_costofdefect;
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
   frm.form_resodesc.value = "";
   frm.form_resoclosed.value = "yyyy-mm-dd";
   frm.form_resocomplete.value = "yyyy-mm-dd";
   frm.form_costofdefect.value = "";
   
 //}
}

// Lataa formin uudestaan. Tämä funktio suoritetaan silloin, kun käyttäjä painaa 'Reset'-nappia                                              
// sen jälkeen, kun käyttäjä on ensin yrittänyt syöttää tietokantaan virheellisiä tietoja.

function freset(id) {
  location.href="form_defreso.php?defid="+id+"";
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
<form name="defreso" action="<? echo $PHP_SELF; ?>?defid=<? echo $defid 
?>&reload=<? echo $random ?>" method="post">
<input type="hidden" name="function" value="newanalyze">

<?
//Jos tiedot hyväksyttiin käyttäjän painettua update-nappia ja ne tallennettiin tietokantaan, haetaan kenttien arvot tietokannasta.
//Muuten annetaan käyttäjän korjata antamiaan epäkelpoja tietoja.

if (!$invalidinfo) {
  require "dbconnect.php";
  $query = mysql_query( "SELECT * FROM analyse WHERE id='$defid'");
  if ($row = mysql_fetch_array($query)) {
        $resodesc = $row[22];
        $resocomplete = $row[23];
        $resoclosed = $row[24];
        $costofdefect = $row[25];
  } else {
        $resodesc = "";
        $costofdefect = "";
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
print "<a href=\"form_deffix.php?defid=$defid\">Defect fix</a> - ";
print "<font class=\"passivelink\">Defect resolution</font> - ";
print "<a href=\"form_defrap.php?defid=$defid\">Defect report</a>";

print "<br><br>";

?>  
<table border="0" width="100%" cellspacing="0" cellpadding="0"><tr><td>                                                                       
  <b class="title">Defect resolution - defect id #<? print "$defid"; ?></b>                                                                     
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
<td class="bg2">Description of resolution<font 
class="red">*</font></td>
<td class="bg2"><textarea name="form_resodesc" 
value="" class="textarea" style="WIDTH: 180px;" class="in"><? print "$resodesc"; ?></textarea></td>
</tr>

<tr>
<td class="bg2">Date of resolution<font 
class="red">*</font></td>
<td class="bg2"><input type="text" name="form_resocomplete"
style="WIDTH: 180px;" value="<? 
if ( isset($resocomplete) ) {
    echo $resocomplete;
  } else {
    echo "yyyy-mm-dd";
  }  
?>"></td>
</tr>

<tr>                                                                           
<td class="bg2">Date closed<font
class="red">*</font></td>
<td class="bg2"><input type="text" name="form_resoclosed" style="WIDTH: 180px;" 
value="<? 
if ( isset($resoclosed) ) {
    echo $resoclosed;
  } else {
    echo "yyyy-mm-dd";
  }
?>"></td>
</tr>

<tr>
<td class="bg2">Cost of defect<font 
class="red">*</font></td>
<td class="bg2"><input type="text" name="form_costofdefect" style="WIDTH: 180px;" 
value="<? echo $costofdefect; ?>"> &euro;</td>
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

