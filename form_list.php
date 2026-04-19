#!/usr/local/bin/php
<?

// FORM_LIST.PHP: Listataan kaikkien virheraporttien kaikki tiedot.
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

if(($usrlvl != 3) AND ($usrlvl != 4)) {
  header("Location: index.php?error=1"); 
}
?>
<?
require "dbconnect.php";
        $sql = mysql_query("SELECT COUNT(*) as count from raport");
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
      location.href="db.php?function=deleteraport&raport_id="+$raport_id+""; }

	}

function analyze(id) { 
       location.href="form_analyze.php?defid="+id+""; 
}

//-->
</SCRIPT> 



<body> <link rel="StyleSheet" href="opr.css" type="text/css">
<? include("menubar.php"); ?>
<br>
<!--
<form action="db.php" name="deleteraport" method="post">
<input type="hidden" name="function" value="deleteraport">
-->
<table width="100%" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
<td class="bg1">

<table width="100%" cellspacing="0" cellpadding="3" border="0" bordercolorlight="#000000" bordercolordark="#A79E5F">

<tr>
<td class="bg1" align="center">Number of Defects (<font color="#FFC601"><?echo $count ?></font>).</td>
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
$result = mysql_query(" SELECT * from raport order by ID");
        if($row = mysql_fetch_array($result))
                {
                        do{
                $id             =    $row["ID"];
                $product        =    $row["Product"];
                $who            =    $row["Who"];
                $contact        =    $row["Contactemail"];
                $whenreported   =    $row["Whenreported"];
                $title          =    $row["Title"];
                $description    =    $row["Description"];
                $discoveredby   =    $row["Discoveredby"];
                $persontype     =    $row["Persontype"];
                $location       =    $row["Location"];
                $occured        =    $row["Occured"];
                $environment    =    $row["Environment"];
                $severity       =    $row["Severity"];
                $priority       =    $row["Priority"];
                $submitted      =    $row["Submitted"];
                $add_info       =    $row["Addinfo"];
if ($add_info == "") { $add_info = "&nbsp;"; }
if ($priority == "l_urgent") { $priority = "less urgent"; }
if ($priority == "m_urgent") { $priority = "most urgent"; } 
?>
<tr>
<td class="bg1" width="30%"><b>ID</td>
<td class="bg2"><b><? echo $id; ?></b></td>
</tr>
<tr>
<td class="bg1"><b>Product and release</td>
<td class="bg2"><? echo $product; ?></td>
</tr>
<tr>
<td class="bg1"><b>Who reported the problem</td>
<td class="bg2"><? echo $who; ?></td>
</tr>
<tr>
<td class="bg1"><b>Contact email</td>
<td class="bg2"><? echo $contact; ?></td>
</tr>
<tr>
<td class="bg1"><b>When the problem was reported</b></td>
<td class="bg2"><? echo $whenreported; ?></td>
</tr>
<tr>
<td class="bg1"><b>Title</td>
<td class="bg2"><? echo $title; ?></td>
</tr>
<tr>
<td class="bg1"><b>Description of the problem</td>
<td class="bg2"><? echo $description; ?></td>
</tr>
<tr>
<td class="bg1"><b>Date problem occurred</td>
<td class="bg2"><? echo $occured; ?></td>
</tr>
<tr>
<td class="bg1"><b>Who discovered the defect</td>
<td class="bg2"><? echo $discoveredby; ?></td>
</tr>
<tr>
<td class="bg1"><b>Type of person who discovered defect</td>
<td class="bg2"><? echo $persontype; ?></td>
</tr>
<tr>
<td class="bg1"><b>Location where it was found</td>
<td class="bg2"><? echo $location; ?></td>
</tr>
<tr>
<td class="bg1"><b>Technical environment</td>
<td class="bg2"><? echo $environment; ?></td>
</tr>
<tr>
<td class="bg1"><b>Severity</td>
<td class="bg2"><? echo $severity; ?></td>
</tr>
<tr>
<td class="bg1"><b>Priority</td>
<td class="bg2"><? echo $priority; ?></td>
</tr>
<tr>
<td class="bg1"><b>Date submitted</td>
<td class="bg2"><? echo $submitted; ?> - 
<? 
$timestmp = strtotime($submitted); $timestmp2 = strtotime(date("Y-m-d")); 
$timestmp3 = floor(($timestmp2-$timestmp)/86400); 
if ($timestmp3 == "0") {
  print " today"; 
} elseif ($timestmp3 == "1") {
  print "$timestmp3 day";
} else {
  print "$timestmp3 days";
}

?>
</td>

</tr>
<tr>
<td class="bg1"><b>Additional Information</td>
<td class="bg2"><? echo $add_info; ?></td>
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


