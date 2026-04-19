#!/usr/local/bin/php
<?

// FORM_ALIST.PHP: Listataan kaikkien analyysiraporttien kaikki tiedot. 
//-----------------------------------------------------------------------------------------------------

// Tarkastellaan istuntomuuttujia, jos userid:tä ei ole asetettu -> ohjataan käyttäjä pääsivulle ja näytetään 
// virheilmoitus.

session_start();
if(!isset($_SESSION['userid'])) {
  header("Location: index.php?error=1");
}
$sessid = session_id();
$usrin = $_SESSION['username'];
$usrlvl = $_SESSION['usrlvl']; 


// Jos käyttäjätaso on eri kuin '3' ja '4', ohjataan käyttäjä pääsivulle (josta on ohjaus form_blank.php, jos käyttäjä on     
// kirjautunut).

if(($usrlvl != 3) AND ($usrlvl != 4)) {
  header("Location: index.php?error=1"); 
}
?>

<?
// Jos tietokannassa ei ole analyyseja, ohjataan käyttäjä blank-sivulle.

require "dbconnect.php";
        $sql = mysql_query("SELECT COUNT(*) as count from analyse");
        if($row = mysql_fetch_array($sql))
                {
                        do{
                        $count = $row["count"];
                        }while($row = mysql_fetch_array($sql));
                }
?>
<html>
<SCRIPT language="Javascript">
<!--

function remove($raport_id) {	
if (confirm('Are you SURE that you want to DELETE\n \nDefect ID:'+$raport_id+'?')) 
{ 
      location.href="db.php?function=deleteanalyze&raport_id="+$raport_id+""; }

	}

function analyze(id) { 
       location.href="form_analyze.php?defid="+id+""; 
}

//-->
</SCRIPT> 
<body bgcolor="#FFFFFF" 
text="#000000"> <link rel="StyleSheet" href="opr.css" type="text/css">
<? include("menubar.php"); ?>
<form action="db.php" name="deleteraport" method="post">
<input type="hidden" name="function" value="deleteraport">
<table width="100%" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">                         
<tr>
<td class="bg1">

<table width="100%" cellspacing="0" cellpadding="3" border="0" bordercolorlight="#000000" bordercolordark="#A79E5F">

<tr>
<td class="bg1" align="center">Number of Analyzes (<font color="#FFC601"><?echo 
$count ?></font>).</td>
</tr>
<tr>
<td class="bg1">&nbsp;</td>
</tr>
</table>
<!--
<table width="100%" height="2" cellpadding="0" cellspacing="0">
<tr><td bgcolor="#000000" width="100%"></td></tr>
</table>
-->

<table width="100%" cellspacing="0" cellpadding="3" border="0" bordercolorlight="#000000" 
bordercolordark="#A79E5F">

<?
require "dbconnect.php";
$result = mysql_query(" SELECT * from analyse order by id");

        if($row = mysql_fetch_array($result))
                {
                        do{
                $id =             $row["id"];
                $devdesc =        $row["devdesc"];  
                $classification = $row["classification"];
                $dateoriginated = $row["dateoriginated"];
                $phase =          $row["phase"];   
                $actoriginated =  $row["actoriginated"];
                $deliverable =    $row["deliverable"];
                $whattodo =       $row["whattodo"];
                $submitted =      $row["submitted"];
                $assigned =       $row["assigned"];
                $uniqueness =     $row["uniqueness"];
                $severity =       $row["severity"];
                $priority =       $row["priority"];
                $workaround =     $row["workaround"];
                $proposedfix =    $row["proposedfix"];
                $status =         $row["status"];
                $fixdesc =        $row["fixdesc"];
                $fixstarted =     $row["fixstarted"];
                $fixcomplete =    $row["fixcomplete"];
                $fiximpact =      $row["fiximpact"];
                $fixeffort =      $row["fixeffort"];
                $fixcost =        $row["fixcost"];
                $resodesc =       $row["resodesc"];
                $resocomplete =   $row["resocomplete"];
                $resoclosed =     $row["resoclosed"];
                $costofdefect =   $row["costofdefect"];
                $actfound =       $row["actfound"];

$result2 = mysql_query(" SELECT * from raport WHERE ID='$id'");
if($row = mysql_fetch_array($result2)) {
  $product        =    $row["Product"];
}

?>

<tr>
<td class="bg1" width="30%"><b>ID</b></td>
<td class="bg2"><b><? echo $id; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Product and release</b></td>
<td class="bg2"><? echo $product; ?></b></td>
</tr>   
<tr>
<td class="bg1"><b>Defect description by developer</b></td>
<td class="bg2"><? echo $devdesc; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Classification of defect</b></td>
<td class="bg2"><? echo $classification; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Date defect originated</b></td>
<td class="bg2"><? echo $dateoriginated; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Phase originated</b></td>
<td class="bg2"><? echo $phase; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Activity which originated the defect</b></td>
<td class="bg2"><? echo $actoriginated; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Deliverable originated</b></td>
<td class="bg2"><? echo $deliverable; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Activity that should have found defect</b></td>
<td class="bg2"><? echo $actfound; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Date submitted</b></td>
<td class="bg2">
<? 
print "$submitted - ";
$timestmp = strtotime($submitted); $timestmp2 = strtotime(date("Y-m-d"));
$timestmp3 = floor(($timestmp2-$timestmp)/86400);  
if ($timestmp3=="0") {
  print " today"; 	
} elseif ($timestmp3=="1") {
  print "$timestmp3 day";
} else {
  print "$timestmp3 days";
}

?>
</b></td>
</tr>
<tr>
<td class="bg1"><b>Date assigned</b></td>
<td class="bg2"><? echo $assigned; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Uniqueness</b></td>
<td class="bg2"><? echo $uniqueness; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Severity by developer</b></td>
<td class="bg2"><? echo $severity; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Priority by developer</b></td>
<td class="bg2"><? echo $priority; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Work around</b></td>
<td class="bg2"><? echo $workaround; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Proposed fix</b></td>
<td class="bg2"><? echo $proposedfix; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Problem status</b></td>
<td class="bg2"><? echo $status; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Description of fix</b></td>
<td class="bg2"><? echo $fixdesc; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Date work started on fix</b></td>
<td class="bg2"><? echo $fixstarted; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Date work completed on fix</b></td>
<td class="bg2"><? echo $fixcomplete; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Deliverables impacted by fix</b></td>
<td class="bg2"><? echo $fiximpact; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Effort expended on fix</b></td>
<td class="bg2"><? echo $fixeffort; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Cost of fix</td>
<td class="bg2"><? echo $fixcost; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Description of resolution</b></td>
<td class="bg2"><? echo $resodesc; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Date of resolution</b></td>
<td class="bg2"><? echo $resocomplete; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Date closed</b></td>
<td class="bg2"><? echo $resoclosed; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Cost of defect</b></td>
<td class="bg2"><? echo $costofdefect; ?></b></td>
</tr>

<tr>
<td class="bg1"><b>Submitted - assigned</b></td>
<?
if ( $assigned != '' ) {  
  $timestmp = strtotime($submitted); $timestmp2 = strtotime($assigned);
  print "<td class=\"bg2\">";
  $timestmp3 = floor(($timestmp2-$timestmp)/86400);
  if ($timestmp3=="0") {
    print " the same day</td>";
  } elseif ($timestmp3=="1") {
    print "$timestmp3 day</td>";
  } else {
    print "$timestmp3 days</td>";
  }
} else {
  print "<td class=\"bg2\">n/a</td>";
} 
?>
</tr>

<tr>
<td class="bg1"><b>Submitted - fixed</b></td>
<?
if ( $fixcomplete != '' ) {
  $timestmp = strtotime($submitted); $timestmp2 = strtotime($fixcomplete);
  print "<td class=\"bg2\">";
  $timestmp3 = floor(($timestmp2-$timestmp)/86400);
  if ($timestmp3=="0") {
    print " the same day</td>";                                                                                                              
  } elseif ($timestmp3=="1") {
    print "$timestmp3 day</td>";                                                                                                             
  } else {
    print "$timestmp3 days</td>";
  }
} else {
  print "<td class=\"bg2\">n/a</td>";
}
?>
</tr>            

<tr>                                                                                                                                         
<td class="bg1"><b>Submitted - resolved</b></td>
<?
if ( $resocomplete != '' ) { 
  $timestmp = strtotime($submitted); $timestmp2 = strtotime($resocomplete);
  print "<td class=\"bg2\">";
  $timestmp3 = floor(($timestmp2-$timestmp)/86400);
  if ($timestmp3=="0") {
    print " the same day</td>";
  } elseif ($timestmp3=="1") {
    print "$timestmp3 day</td>";
  } else {
    print "$timestmp3 days</td>";
  } 
} else {
  print "<td class=\"bg2\">n/a</td>";
}
?>
</tr>

<tr>
<td class="bg1"><b>Assigned - fixed</b></td>
<?
if ( $fixcomplete != '' && $assigned != '' ) {                                             
  $timestmp = strtotime($assigned); $timestmp2 = strtotime($fixcomplete);
  print "<td class=\"bg2\">";
  $timestmp3 = floor(($timestmp2-$timestmp)/86400);
  if ($timestmp3=="0") {
    print " the same day</td>"; 
  } elseif ($timestmp3=="1") {
    print "$timestmp3 day</td>";
  } else {
  print "$timestmp3 days</td>";
  }
} else {
  print "<td class=\"bg2\">n/a</td>";
}
?>
</tr>              

<tr>
<td class="bg1"><b>Assigned - resolved</b></td>
<?
if ( $resocomplete != '' && $assigned != '' ) {
  $timestmp = strtotime($assigned); $timestmp2 = strtotime($resocomplete);
  print "<td class=\"bg2\">";
  $timestmp3 = floor(($timestmp2-$timestmp)/86400);
  if ($timestmp3=="0") {
    print " the same day</td>";
  } elseif ($timestmp3=="1") {
    print "$timestmp3 day</td>";
  } else {
  print "$timestmp3 days</td>";
  }
} else {
  print "<td class=\"bg2\">n/a</td>";
}
?>
</tr>




<?
print "<tr>";
print "<td class=\"bg1\">&nbsp;</td>";
print "<td class=\"bg1\">&nbsp;</td>";
print "</tr>";
                        }while($row = mysql_fetch_array($result));
                }

?>
</table>
<table width="100%" cellspacing="0" cellpadding="3" border="0" bordercolorlight="#000000" bordercolordark="#A79E5F">
</table>
</td></tr></table>
</form>
</html>


