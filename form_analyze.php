#!/usr/local/bin/php
<?

// FORM_ANALYZE.PHP: Käyttäjä analysoi virheen täyttämällä lisätietoja. 
// Lomake sisältää analyysin 'Defect analysis' -kentät. Käyttäjä voi 
// lisätä uuden analyysiin tietokantaan tai päivittää vanhaa analyysia tietokannassa. 
//-----------------------------------------------------------------------------------------------------

// Tarkastellaan istuntomuuttujia, jos userid:tä ei ole asetettu -> ohjataan käyttäjä pääsivulle ja näytetään virheilmoitus.

session_start();
if(!isset($_SESSION['userid'])) {
  header("Location: index.php?error=1");                                                                                                      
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
  
  //Sijoitetaan $phase-merkkijonoon kaikki Phase originated
  //kohdan rastitetut checkboxit pilkuilla erotettuna.  

  $phase="";
  $separator="";
  for ($z = 0; $z < count($form_phase); ++$z)
  {
   $phase .= $separator . $form_phase[$z]; 
   $separator = ",";
  }
  $form_hphase = $phase;
    
  if (strlen($form_classification_other) == 0) {
    $classific=$form_classification;
  } else {
    $classific=$form_classification_other;
  }

  $date=date("Y-m-d");
  
  require "dbconnect.php";
  
  $invalidinfo = strip_tags($invalidinfo);
  $classific = strip_tags($classific);
  $form_devdesc = strip_tags($form_devdesc);
  $form_dateoriginated = strip_tags($form_dateoriginated);
  $form_actoriginated = strip_tags($form_actoriginated);
  $form_deliverable = strip_tags($form_deliverable);
  $form_whattodo = strip_tags($form_whattodo);
  $form_assigned = strip_tags($form_assigned);
  $form_uniqueness = strip_tags($form_uniqueness);
  $form_priority = strip_tags($form_priority);
  $form_severity = strip_tags($form_severity);
  $form_workaround = strip_tags($form_workaround);
  $form_proposedfix = strip_tags($form_proposedfix);
  $form_status = strip_tags($form_status);
  $form_actfound = strip_tags($form_actfound);

  if($form_devdesc == "") { $message[] = "Empty Defect description!"; }
  if($classific == "") { $message[] = "Empty Classification!"; }
  if($form_dateoriginated == "") { $message[] = "Empty Date defect originated!"; }
  if($form_actoriginated == "") { $message[] = "Empty Activity which originated!"; }
  if($form_deliverable == "") { $message[] = "Empty Deliverable originated!"; }
  if($form_actfound == "") { $message[] = "Empty Activity that should have found!"; }
  if($form_assigned == "") { $message[] = "Empty Date assigned!"; }
  if($form_proposedfix == "") { $message[] = "Empty Proposed fix!"; }
  if($phase == "") { $message[] = "Empty Phase originated!"; }

  $dateok = true;
  if ( strtotime($form_dateoriginated) == -1) {
    $message[] = "Invalid Date defect originated!";
    $dateok = false;
  }
  if ( strtotime($form_assigned) == -1) {   
    $message[] = "Invalid Date assigned!";
    $dateok = false;
  }

  //$classific = eregi_replace('[a-z]', '', $classific);

  if ( $dateok && $form_devdesc != "" && $classific != "" && $form_dateoriginated != "" &&
  $form_actoriginated != "" && $form_deliverable != "" && $form_actfound != "" &&
  $form_assigned != "" && $form_proposedfix != "" && $phase != "" ) {

    //Tarkistetaan onko tietokannassa jo DefID:n analyysi.

    $check = mysql_query ("SELECT * FROM analyse WHERE id='$defid'");
    if (mysql_num_rows($check) == 0) {
      //Tietokannassa ei ole DefID:n analyysiä
      mysql_query("INSERT INTO analyse
      (id,devdesc,classification,dateoriginated,
      phase,actoriginated,
      deliverable,whattodo,submitted,assigned,uniqueness,
      priority,severity,
      workaround,proposedfix,status,actfound)
      values
      ($defid,'$form_devdesc','$classific','$form_dateoriginated',
      '$phase','$form_actoriginated',
      '$form_deliverable','$form_whattodo','$form_submitted','$form_assigned','$form_uniqueness',
      '$form_priority','$form_severity',
      '$form_workaround','$form_proposedfix','$form_status','$form_actfound')");
      $amessage = "You added new analyze report #$defid in the database.";
    } else {
    
      //Tietokannassa on jo DefID:n analyysi, joten päivitetään sitä

      mysql_query("UPDATE analyse SET
       devdesc='$form_devdesc',
       classification='$classific',
       dateoriginated='$form_dateoriginated',
       phase='$phase',
       actoriginated='$form_actoriginated',
       deliverable='$form_deliverable',
       whattodo='$form_whattodo',
       submitted='$form_submitted',   
       assigned='$form_assigned',
       uniqueness='$form_uniqueness',
       priority='$form_priority',
       severity='$form_severity',
       workaround='$form_workaround',
       proposedfix='$form_proposedfix',
       status='$form_status',
       actfound='$form_actfound' WHERE id='$defid'"
      );
      $amessage = "You updated analyze report #$defid in the database.";
    }
    $invalidinfo = false; 
  } else {
    $invalidinfo = true;
    $devdesc = $form_devdesc;
    if ($form_classification_other == '') {
      $classification = $form_classification;
    } else {
      $classification = $form_classification_other; 
    }
    $phase = $form_hphase;
    $actoriginated = $form_actoriginated;
    $deliverable = $form_deliverable;
    $whattodo = $form_whattodo;
    $uniqueness = $form_uniqueness;                                                                                                                    
    $priority = $form_priority;
    $severity = $form_severity; 
    $workaround = $form_workaround;
    $proposedfix = $form_proposedfix;
    $status = $form_status;
    $actfound = $form_actfound;
    $assigned = $form_assigned;
    $dateoriginated = $form_dateoriginated;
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


//Jos Other-kentässä on tekstiä disabloidaan drop-down-lista, 
//ja jos Other-kentässä ei ole tekstiä enabloidaan drop-down-lista.

function toggleKentta(val) {
	var strPass = val.value;
	var strLength = strPass.length;

	if (strLength == 0)
	{
	   document.analyze.form_classification.disabled = false;
        }
        else
	{ 
           document.analyze.form_classification.disabled = true; 
           document.analyze.form_classification.value = "Other";  
        }  
}  


// Tyhjennetään kentät

function fclear(frm) {
 //if (confirm('Are you sure you want to clear the form?'))
 //{
   frm.form_devdesc.value = "";
   frm.form_classification_other.value = "";
   //frm.form_submitted.value = "yyyy-mm-dd";
   frm.form_dateoriginated.value = "yyyy-mm-dd";
   for (i = 0; i < 6; i++ ) {
     frm["form_phase[]"][i].checked = false;
   }	
   frm.form_actoriginated.value = "";
   frm.form_deliverable.value = "";
   frm.form_assigned.value = "yyyy-mm-dd";
   frm.form_workaround.value = "";
   frm.form_proposedfix.value = "";
   frm.form_actfound.value = "";
 //}
}

// Lataa formin uudestaan. Tämä funktio suoritetaan silloin, kun käyttäjä painaa 'Reset'-nappia                                              
// sen jälkeen, kun käyttäjä on ensin yrittänyt syöttää tietokantaan virheellisiä tietoja.
 
function freset(id) {
  location.href="form_analyze.php?defid="+id+"";
}

// Näytetään Fault Types popup-ikkunassa.

function popupfaulttypes() {
	
window3=open('faulttypes.html','OpenWindow','alwaysRaised=1,width=480,height=480,left=520,top=184,scrollbars=yes,menubar=no,status=no,resizeable=no');

}

// Näytetään kenttien täyttöohje popup-ikkunassa.

function popupanalyzeexample() {
        
window2=open('helpanalyze.html','OpenWindow','alwaysRaised=1,width=480,height=480,left=520,top=184,scrollbars=yes,menubar=no,status=no,resizeable=no');
}


<!-- end script -->
</SCRIPT>


</head>

<?
for ($z = 1; $z < 7; $z++)
  $phase_rasti[$z]="";
  
//Jos tiedot hyväksyttiin käyttäjän painettua submit- tai update- nappia ja ne tallennettiin tietokantaan, haetaan kenttien arvot 
//tietokannasta.           
//Muuten annetaan käyttäjän korjata antamiaan epäkelpoja tietoja.                                                                             

if (!$invalidinfo) {

  require "dbconnect.php";

  $query = mysql_query( "SELECT * FROM analyse WHERE id='$defid'");
  if ($row = mysql_fetch_array($query)) {

        $devdesc = $row[1];
        $classification = $row[2];
        $dateoriginated = $row[3];
        $phase = $row[4];
        $actoriginated = $row[5];
        $deliverable = $row[6];  
        $whattodo = $row[7];     
        $submitted = $row[8];    
        $assigned = $row[9];   
        $uniqueness = $row[10];
        $priority = $row[11];  
        $severity = $row[12];  
        $workaround = $row[13];
        $proposedfix = $row[14];
        $status = $row[15];
        $actfound = $row[26];
        $phase_array = explode(',',$phase);
        $checked="checked";
        
  } else {
        $devdesc = "";
        $classification = "";
        $phase = "";
        $actoriginated = "";
        $deliverable = "";
        $whattodo = "";
        $uniqueness = ""; 
        $priority = ""; 
        $severity = "";
        $workaround = "";
        $proposedfix = "";
        $status = "";
        $actfound = "";
  }
}
?>      


<body onload="javascript:toggleKentta(analyze.form_classification_other);">
<? include ("menubar.php"); ?>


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

<form name="analyze" action="<? echo $PHP_SELF; ?>?defid=<? echo $defid 
?>&reload=<? echo $random ?>" method="post">
<input type="hidden" name="function" value="newanalyze">
<table cellspacing="0" cellpadding="2" width="500" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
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
<td class="bg1" colspan="3">

<?
print "<font class=\"passivelink\">Defect analysis</font> - ";
print "<a href=\"form_deffix.php?defid=$defid\">Defect fix</a> - ";
print 
  "<a href=\"form_defreso.php?defid=$defid\">Defect resolution</a> - ";
print "<a href=\"form_defrap.php?defid=$defid\">Defect report</a>";
print "<br><br>"; 

?>

<table border="0" width="100%" cellspacing="0" cellpadding="0"><tr><td>
  <b class="title">Defect analysis - defect id #<? print "$defid"; ?></b>
  </td><td align="right">
  <a href="#" onClick="javascript:popupanalyzeexample();" class="faulttypes">Help</a>
</td></tr></table>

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
<td class="bg2">Defect description by developer<font class="red">*</font></td>
<td class="bg2"><input style="WIDTH: 200px;" type="text" name="form_devdesc" 
value="<? echo $devdesc ?>" 
class="in"></td>
</tr>

<tr>
<td class="bg2" valign="top">Classification of defect<font 
class="red">*</font>
<br><font class="faulttypes"> ( <a onclick="javascript:popupfaulttypes();" href="#" class="faulttypes">Classification of fault 
types</a> )</font></td>
<td class="bg2">
<table border="0" cellpadding="2" cellspacing="0"><tr><td>

<?
//Ladataan listan alkiot tekstitiedostosta:

if ( file_exists("defecttype.txt") ) {
  $classification_array = file("defecttype.txt");
}
//Jos tekstitiedosto oli tyhjä tai sitä ei ollut olemassa, listaan laitetaan default-alkiot:
if ( count($classification_array) == 0 ) {
  $classification_array[0]="Logic";
  $classification_array[1]="Computational";
  $classification_array[2]="Interface";
  $classification_array[3]="Data handling";
  $classification_array[4]="Data";
  $classification_array[5]="Documentation";
  $classification_array[6]="Document quality";
  $classification_array[7]="Enhancement";
  $classification_array[8]="Caused by a prev. fix";
  $classification_array[9]="Other";
}
print "<select name=\"form_classification\" style=\"WIDTH: 200px;\" 
onClick=\"javascript:toggleKentta(analyze.form_classification_other);\">";
$classification_dropdown_selected=FALSE;
for ($z = 0; $z < count($classification_array); ++$z)
{
 
  //seuraavat kaksi riviä varmistavat, että drop-down-lista toimii myös X-session/Netscape -ympäristössä.

  $specialevent = eregi_replace("([^a-zA-Z0-9\\ \\.])", '', $classification_array[$z]);                                                       
  if ( strlen($classification) > 0 && ( $classification_array[$z] == $classification || $specialevent == $classification ) ) {  
    $selected="selected";
    $classification_dropdown_selected=TRUE;
  } else {
    $selected="";
  }
  if ( (strlen($classification) > 0) && ($z == count($classification_array)-1) && (!$classification_dropdown_selected )) {
    $selected="selected";
  }

  $classification_array[$z] = eregi_replace("([^a-zA-Z0-9\\ \\.])", '', $classification_array[$z]);
  
  print "<option value=\"$classification_array[$z]\" $selected>$classification_array[$z]</option>";
}
?>
</select>
</td></tr>
<tr><td>
<table border="0"><tr>
 <td>
  Other:
 </td>
 <td>
  <input style="WIDTH: 150px" align="right" 
  name="form_classification_other" type="text" value="<? 
    if (! $classification_dropdown_selected ) {
      echo $classification;
    }
  ?>" onKeyUp="javascript:toggleKentta(analyze.form_classification_other);">
 </td>
</tr></table>
</td></tr>
</table>
</td>
</tr>

<tr>
<td class="bg2">Date defect originated<font class="red">*</font></td>
<td class="bg2"><input style="WIDTH: 200px;" type="text" name="form_dateoriginated" 
value="<? 
	if (isset($dateoriginated)) { 
	  echo $dateoriginated; 
	} else {
          echo "yyyy-mm-dd";
        }
?>"></td>
</tr>

<?
$phase_array = explode(',',$phase); // oli $form_hphase (joka bugasi)
$checked="checked";
for ($z = 0; $z < count($phase_array); ++$z)
{
   if (strcmp("$phase_array[$z]","Requirements")==0) $phase_check[1]=$checked;
   if (strcmp("$phase_array[$z]","Design")==0) $phase_check[2]=$checked;
   if (strcmp("$phase_array[$z]","Implementation")==0) $phase_check[3]=$checked;
   if (strcmp("$phase_array[$z]","Testing")==0) $phase_check[4]=$checked;
   if (strcmp("$phase_array[$z]","Deployment")==0) $phase_check[5]=$checked;
   if (strcmp("$phase_array[$z]","Maintenance")==0) $phase_check[6]=$checked;
}
?>

<tr>
<td class="bg2" valign="top">Phase originated<font class="red">*</font></td>
<td class="bg2">
<input type="hidden" name="form_hphase" value="<? echo $form_hphase ?>">
<table border="0"><tr>
  <td valign="top">
   <input type="checkbox" name="form_phase[]" value="Requirements" <? echo $phase_check[1]; ?>> 
   Requirements<br>
   <input type="checkbox" name="form_phase[]" value="Design" <? echo $phase_check[2]; ?>> 
   Design<br>
   <input type="checkbox" name="form_phase[]" value="Implementation" <? echo $phase_check[3]; ?>> 
   Implementation<br>
  </td>
  <td valign="top">
   <input type="checkbox" name="form_phase[]" value="Testing" <? echo $phase_check[4]; ?>> 
   Testing<br>
   <input type="checkbox" name="form_phase[]" value="Deployment" <? echo $phase_check[5]; ?>> 
   Deployment<br>
   <input type="checkbox" name="form_phase[]" value="Maintenance" <? echo $phase_check[6]; ?>> 
   Maintenance<br>
  </td>
</tr></table>
</td>
</tr>

<tr>
<td class="bg2" valign="top">Activity which originated the defect<font 
class="red">*</font></td>
<td class="bg2"><textarea class="textarea" style="WIDTH: 200px;" 
name="form_actoriginated" value=""><? print "$actoriginated"; ?></textarea></td>
</tr>

<tr>
<td class="bg2">Deliverable originated<font class="red">*</font></td>
<td class="bg2"><input style="WIDTH: 200px;" type="text" name="form_deliverable" value="<? echo $deliverable ?>"></td>
</tr>

<tr>   
<td class="bg2" valign="top">Activity that should have found defect<font
class="red">*</font></td>
<td class="bg2"><textarea class="textarea" style="WIDTH: 200px;"
name="form_actfound" value=""><? print "$actfound"; ?></textarea></td>
</tr>

<tr>
<td class="bg2">Date submitted<font class="red">*</font></td>
<td class="bg2"><input style="WIDTH: 200px;" type="text" name="form_submitted" value="<?
if (isset($submitted)) {
          echo $submitted;
        } else {                                                                                           
          echo date("Y-m-d");
        }
?>"></td>
</tr>

<tr>
<td class="bg2">Date assigned<font class="red">*</font></td>  
<td class="bg2"><input style="WIDTH: 200px;" type="text" name="form_assigned" value="<?
if (isset($assigned)) {
  echo $assigned;
} else {
  echo "yyyy-mm-dd";
}
?>"></td>
</tr>

<tr>
<td class="bg2">Uniqueness<font class="red">*</font></td>
<?
$uniqueness_array[0]="New defect";
$uniqueness_array[1]="Already submitted";
$uniqueness_array[2]="Critical";
print "<td class=\"bg2\"><select name=\"form_uniqueness\" style=\"WIDTH: 200px;\">";
for ($z = 0; $z < count($uniqueness_array); ++$z)
{
  if ( strcmp($uniqueness_array[$z],$uniqueness) == 0 ) {
    $selected="selected";
  } else {
    $selected="";
  }  
  print "<option value=\"$uniqueness_array[$z]\" $selected>$uniqueness_array[$z]</option>";
}
?>
</select></td>
</tr>

<tr>
<td class="bg2">Severity by developer<font class="red">*</font></td>                                                                                    
<?
$severity_array[0]="minor";
$severity_array[1]="major";
$severity_array[2]="critical";
print "<td class=\"bg2\"><select name=\"form_severity\" style=\"WIDTH: 200px;\">";
for ($z = 0; $z < count($severity_array); ++$z)
{
  if ( strcmp($severity_array[$z],$severity) == 0 ) {
    $selected="selected";
  } else {
    $selected="";
  }
  print "<option value=\"$severity_array[$z]\" $selected>$severity_array[$z]</option>";
}
?>
</select></td>
</tr>

<tr>
<td class="bg2">Priority by developer<font class="red">*</font></td>                                                                                    
<?
$priority_array[0]="most urgent";
$priority_array[1]="average";
$priority_array[2]="less urgent";
print "<td class=\"bg2\"><select name=\"form_priority\" style=\"WIDTH: 200px;\">";
for ($z = 0; $z < count($priority_array); ++$z)
{
  if ( strcmp($priority_array[$z],$priority) == 0 ) {
    $selected="selected";
  } else {
    $selected="";
  }
  print "<option value=\"$priority_array[$z]\" $selected>$priority_array[$z]</option>";
}
?>
</select></td>
</tr>

<tr>
<td class="bg2" valign="top">Work around</td>                                                                                                
<td class="bg2">                                                                                         
<textarea class="textarea" style="WIDTH: 200px" name="form_workaround"
class="in" value=""><? print "$workaround"; ?></textarea></td>
</tr>

<tr>
<td class="bg2" valign="top">Proposed fix<font class="red">*</font></td>
<td class="bg2"><textarea class="textarea" style="WIDTH: 200px" name="form_proposedfix" 
class="in" value=""><? print "$proposedfix"; ?></textarea></td>
</tr>

<tr>
<td class="bg2">Problem status<font class="red">*</font></td>                                                                                    
<?
$status_array[0]="submitted";
$status_array[1]="assigned";
$status_array[2]="postponed";
$status_array[3]="opened";
$status_array[4]="resolved";
$status_array[5]="closed";
print "<td class=\"bg2\"><select name=\"form_status\" style=\"WIDTH: 200px;\">";
for ($z = 0; $z < count($status_array); ++$z)
{
  if ( strcmp($status_array[$z],$status) == 0 ) {
    $selected="selected";
  } else {
    $selected="";
  }
  print "<option value=\"$status_array[$z]\" $selected>$status_array[$z]</option>";
}
?>
</select></td>
</tr>

<tr>
<td class="bg1" colspan="3" align="left"><input 
value="<? echo $analyzebutton; ?>" type="submit"> 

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
 <input value="Clear" type="button" onClick="fclear(this.form)">
</td>
</tr>

</table>
</td></tr></table>
</form>
</body>
</html>

