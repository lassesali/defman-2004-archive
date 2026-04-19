#!/usr/local/bin/php 
<?

// FORM_ANALYZED.PHP: Listataan kaikki analyysiraportit. Raportteja voi lajitella eri järjestyksiin.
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
<html>
<head>
<SCRIPT language="Javascript">
<!--

function remove($raport_id) {	
  if (confirm('Are you SURE that you want to DELETE\n \nthe Analyze of Defect ID:'+$raport_id+'?')) { 
      location.href="db.php?function=deleteanalyze&raport_id="+$raport_id+""; 
  }
}

function editanalyze(id) { 
       location.href="form_defrap.php?defid="+id+""; 
}

//-->
</SCRIPT>
<?
require "dbconnect.php";
        $sql = mysql_query("SELECT COUNT(*) as count from analyse");
        if($row = mysql_fetch_array($sql))
                {
                        do{
                        $count = $row["count"];
                        }while($row = mysql_fetch_array($sql));
                }
?>
</head> 
<body> <link rel="StyleSheet" href="opr.css" type="text/css">

<!--<table width="100%" border="1"><tr><td>-->
<? include("menubar.php"); ?>
<?

if ( !isset($view) ) {
  $view="summary";
}
?>
<br>
<table width="100%" cellspacing="0" cellpadding="2" border="1"  bordercolorlight="#6B6B6B" 
bordercolordark="#949494">
<tr>
<td class="bg1">

<table width="100%" cellspacing="0" cellpadding="3" border="0" bordercolorlight="#000000" bordercolordark="#A79E5F">

<tr>
<td class="bg1" colspan="15"><b class="title">All analyze reports</b></td>
</tr>      

<tr>
<td class="bg1" align="left">sort by severity (<a href="<? echo $PHP_SELF ?>?sort=critical&view=<? echo $view ?>">critical</a> <a 
href="<? echo $PHP_SELF ?>?sort=major&view=<? echo $view ?>">major</a> <a
href="<? echo $PHP_SELF ?>?sort=minor&view=<? echo $view ?>">minor</a>)</td>
</tr>

<tr>
<td class="bg1" align="left">sort by priority (<a href="<? echo $PHP_SELF ?>?sort=most urgent&view=<? echo $view ?>">most urgent</a> <a 
href="<? echo $PHP_SELF ?>?sort=average&view=<? echo $view ?>">average</a> 
<a
href="<? echo $PHP_SELF ?>?sort=less urgent&view=<? echo $view ?>">less urgent</a>)</td>
</tr>

<tr>
<td class="bg1" align="left">sort by problem status 
(<a href="<? echo $PHP_SELF ?>?sort=submitted&view=<? echo $view ?>">submitted</a> 
<a href="<? echo $PHP_SELF ?>?sort=assigned&view=<? echo $view ?>">assigned</a>
<a href="<? echo $PHP_SELF ?>?sort=postponed&view=<? echo $view ?>">postponed</a>
<a href="<? echo $PHP_SELF ?>?sort=opened&view=<? echo $view ?>">opened</a>                                                                                 
<a href="<? echo $PHP_SELF ?>?sort=resolved&view=<? echo $view ?>">resolved</a>
<a href="<? echo $PHP_SELF ?>?sort=closed&view=<? echo $view ?>">closed</a>)</td>
</tr>


<tr>
<td class="bg1" align="left">sort by (<a href="<? echo $PHP_SELF ?>?sort=date&view=<? echo $view ?>">date</a>)</td>
</tr>

<tr>
<td class="bg1" align="left">show (<a href="<? echo $PHP_SELF ?>?sort=all&view=<? echo $view ?>">all</a>)</td>
</tr>

<?
if ( !isset($sort) ) { $sort="all"; }
?>
<tr>
<td class="bg1" align="left">view (<a href="<? echo $PHP_SELF ?>?sort=<? echo $sort ?>&view=summary">summary</a> <a 
href="<? echo $PHP_SELF ?>?sort=<? echo $sort ?>&view=detailed">detailed</a>)</td>
</tr>

<tr>
<td class="bg1" align="left">Number of Analyzes <font class="font2"><?echo 
$count 
?></font>: (<a
href="form_alist.php">Full details</a>).</td>
</tr>   

</table>

<?

require "dbconnect.php";
 
   
if (isset($sort)) {
 $sort = strip_tags($sort); 
 if ($sort == 'critical' || $sort == 'major' || $sort == 'minor') {
   $result = mysql_query(" SELECT * from analyse WHERE severity = '$sort' order by submitted DESC");
 }
 if ($sort == 'all') {
   $result = mysql_query(" SELECT * from analyse order by priority DESC");
 }
 if ($sort == 'date') {
   $result = mysql_query(" SELECT * from analyse order by submitted DESC");
 }
 if ($sort == 'most urgent' || $sort == 'less urgent' || $sort == 'average') {
  $result = mysql_query(" SELECT * from analyse WHERE priority = '$sort' order by submitted DESC");
 }
 if ($sort == 'submitted' || $sort == 'assigned' || $sort == 'postponed' ||
     $sort == 'opened' || $sort == 'resolved' || $sort == 'closed') {
   $result = mysql_query(" SELECT * from analyse WHERE status = '$sort' order by submitted DESC");
 }
}

if (!isset($sort) || $sort=='') {
  $result = mysql_query(" SELECT * from analyse order by submitted DESC");
}

                
        if($row = mysql_fetch_array($result)) { $analyzefound=true; } else { $analyzefound=false; }
                
                        do{
                if ($analyzefound == true) {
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
                $phase_array = explode(',',$phase);

$result2 = mysql_query(" SELECT * from raport WHERE ID='$id'");
if($row = mysql_fetch_array($result2)) {
  $product        =    $row["Product"];
}                 

}

//Tulostetaan 'summary':

if ( strcmp($view,"detailed") != 0 ) {
  if ( !$printedalready ) {
   print "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"3\" border=\"0\" bordercolorlight=\"#000000\"
   bordercolordark=\"#A79E5F\">";
   print "<tr>";
   print "<td class=\"bg1\" width=\"32\"><b>Product</td>";
   print "<td class=\"bg1\"><b>Description</td>";
   print "<td class=\"bg1\"><b>Classification</td>";
   
   if ($sort == 'submitted' || $sort == 'assigned' || $sort == 'postponed' || $sort == 'opened' || $sort == 'resolved' || 
   $sort == 'closed') {
     print "<td class=\"bg1\"><font class=\"font1\">Status</font></td>";
   } else {
     print "<td class=\"bg1\"><b>Status</td>";
   } 

   if ($sort == 'critical' || $sort == 'major' || $sort == 'minor') {
     print "<td class=\"bg1\"><font class=\"font1\">Severity</font></td>";
   } else {
     print "<td class=\"bg1\"><b>Severity</td>";
   }

   if ($sort == 'most urgent' || $sort == 'less urgent' || $sort == 'average') {
     print "<td class=\"bg1\"><font class=\"font1\">Priority</font></td>";
   } else {        
     print "<td class=\"bg1\"><b>Priority</td>";
   }
 
   if ($sort == 'date') {
    print "<td class=\"bg1\"><font class=\"font1\">Submitted</font></td>";
   } else {        
    print "<td class=\"bg1\"><b>Submitted</b></td>";
   }
   print "<td class=\"bg1\"><b>Assigned</b></td>";
   print "<td class=\"bg1\"><b>Submitted - Assigned</b></td>";
   print "<td class=\"bg1\"><b>Assigned - Resolved</b></td>";
   print "<td class=\"bg1\"><b>Delete</td>";
   print "<td class=\"bg1\"><b>Edit</td>";
   $printedalready=true;
 }
 if ( $analyzefound ) {
 print "<tr>";
 print "<td valign=\"top\" class=\"bg2\" width=\"32\">$product</td>";
 print "<td valign=\"top\" class=\"bg2\">$devdesc</td>";
 print "<td valign=\"top\" class=\"bg2\">$classification</td>";
 print "<td valign=\"top\" class=\"bg2\">$status</td>";
 print "<td valign=\"top\" class=\"bg2\">$severity</td>";
 print "<td valign=\"top\" class=\"bg2\">$priority</td>";
 print "<td valign=\"top\" class=\"bg2\">$submitted - ";
 $timestmp = strtotime($submitted); $timestmp2 = strtotime(date("Y-m-d"));
 $timestmp3= floor( ($timestmp2-$timestmp)/86400 );
 if ( $timestmp3 == 0 ) {
  print " today</td>";
 } elseif ( $timestmp3 == 1 ) {
  print "$timestmp3 day</td>";
 } else {
  print "$timestmp3 days</td>";
 }
 
 print "<td valign=\"top\" class=\"bg2\">$assigned</td>";
 
 if ( $assigned != '' ) {
   $timestmp = strtotime($submitted); $timestmp2 = strtotime($assigned);
   $timestmp3 = floor(($timestmp2-$timestmp)/86400);
   print "<td valign=\"top\" class=\"bg2\">";
   if ( $timestmp3 == 1 ) {
     print "$timestmp3 day</td>";
   } elseif ( $timestmp3 == 0 ) { 
     print "the same day";
   } else {
     print "$timestmp3 days</td>";
   }
 } else {  
  print "<td valign=\"top\" class=\"bg2\">n/a</td>";
 }  
 
 if ( $resocomplete != '' && $assigned != '' ) {
   $timestmp = strtotime($assigned); $timestmp2 = strtotime($resocomplete);
   $timestmp3 = floor(($timestmp2-$timestmp)/86400);
   print "<td valign=\"top\" class=\"bg2\">";
   if ( $timestmp3 == 1 ) {
     print "$timestmp3 day</td>";
   } elseif ( $timestmp3 == 0 ) {
     print "the same day"; 
   } else {
     print "$timestmp3 days</td>";
   }
 } else {  
   print "<td valign=\"top\" class=\"bg2\">n/a</td>";
 }  



 print "<td valign=\"top\" class=\"bg2\">";
 print "<input type=\"button\" value=\"Delete\" onClick=\"javascript:remove('$id');\">";
 print "</td>";
 print "<td valign=\"top\" class=\"bg2\">";
 print "<input type=\"button\" value=\"Edit\" onClick=\"javascript:editanalyze('$id');\">";
 print "</td>";
 print "</tr>";
}
}
  
//Tulostetaan 'detailed':

if ( strcmp($view,"detailed") == 0 ) {
 if ( $fixdesc == '' ) { $fixdesc="&nbsp;"; }
 if ( $resodesc == '' ) { $resodesc="&nbsp;<br><br>"; }
 if ( $printblackline ) {
    print "<table width=\"100%\" height=\"2\" cellpadding=\"0\" cellspacing=\"0\">";                                                           
    print "<tr>";                                                                                                                              
    print "<td class=\"bg1\" width=\"100%\">";                                                                                           
    print "</td>";                                                                                                                             
    print "</tr>";                                                                                                                             
    print "</table>";     
                 
    print "<table width=\"100%\" height=\"2\" cellpadding=\"0\" cellspacing=\"0\">";                                                          
    print "<tr>";                                                                                                                             
    print "<td class=\"bg1\" width=\"100%\" height=\"16\">";                                                                                 
    print "</td>";                                                                                                           
    print "</tr>";
    print "</table>";                                                                                                           
    
    print "<table width=\"100%\" height=\"2\" cellpadding=\"0\" cellspacing=\"0\">";                                                         
    print "<tr>";                                                                                                                            
    print "<td class=\"blackbar\" width=\"100%\">";                                                                                         
    print "</td>";                                                                                                                           
    print "</tr>";                                                                                                                           
    print "</table>";       
 }
 print "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" bordercolorlight=\"#000000\" 
 bordercolordark=\"#A79E5F\">";
 print "<tr><td class=\"bg2\">";

 print "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"3\" border=\"0\" bordercolorlight=\"#000000\" 
 bordercolordark=\"#A79E5F\">";
 print "<tr>";
 print "<td class=\"bg1\" width=\"32\"><b>Product</td>";
 print "<td class=\"bg1\"><b>Description</td>";
 print "<td class=\"bg1\"><b>Classification</td>";
 
 if ($sort == 'submitted' || $sort == 'assigned' || $sort == 'postponed' || $sort == 'opened' || $sort == 'resolved' ||
 $sort == 'closed') {  
   print "<td class=\"bg1\"><font class=\"font1\">Status</font></td>";
 } else {
   print "<td class=\"bg1\"><b>Status</td>";
 }       

 if ($sort == 'critical' || $sort == 'major' || $sort == 'minor' ) {
   print "<td class=\"bg1\"><font class=\"font1\">Severity</font></td>";
 } else {
   print "<td class=\"bg1\"><b>Severity</td>";
 }

 if ($sort == 'most urgent' || $sort == 'less urgent' || $sort == 'average') {
   print "<td class=\"bg1\"><font class=\"font1\">Priority</font></td>";
 } else {
   print "<td class=\"bg1\"><b>Priority</td>";
 }

 if ($sort == 'date') {
   print "<td class=\"bg1\"><font class=\"font1\">Submitted</font></td>";
 } else {
   print "<td class=\"bg1\"><b>Submitted</td>";
 }

 print "<td class=\"bg1\"><b>Assigned</b></td>";
 print "<td class=\"bg1\"><b>Submitted - Assigned</b></td>";
 print "<td class=\"bg1\"><b>Assigned - Resolved</b></td>";
 print "</tr>";

if ( $analyzefound ) {
 print "<tr>";
 print "<td valign=\"top\" class=\"bg2\">$product</td>";
 print "<td valign=\"top\" class=\"bg2\">$devdesc</td>";
 print "<td valign=\"top\" class=\"bg2\">$classification</td>";
 print "<td valign=\"top\" class=\"bg2\">$status</td>";
 print "<td valign=\"top\" class=\"bg2\">$severity</td>";
 print "<td valign=\"top\" class=\"bg2\">$priority</td>";
 print "<td valign=\"top\" class=\"bg2\">$submitted - ";
 $timestmp = strtotime($submitted); $timestmp2 = strtotime(date("Y-m-d")); 
 $timestmp3= floor( ($timestmp2-$timestmp)/86400 );
 if ( $timestmp3 == 0 ) {
   print " today</td>";
 } elseif ( $timestmp3 == 1 ) {
   print "$timestmp3 day</td>";
 } else {
   print "$timestmp3 days</td>";
 }

 print "<td valign=\"top\" class=\"bg2\">$assigned</td>";

 if ( $assigned != '' ) {
   $timestmp = strtotime($submitted); $timestmp2 = strtotime($assigned);                                            
   $timestmp3 = floor(($timestmp2-$timestmp)/86400);
   print "<td valign=\"top\" class=\"bg2\">";                                                                         
   if ( $timestmp3 == 1 ) {                                                                                            
     print "$timestmp3 day</td>";                                                                                     
   } elseif ( $timestmp3 == 0 ) {
     print "the same day";
   } else {
     print "$timestmp3 days</td>";
   }
 } else {
   print "<td valign=\"top\" class=\"bg2\">n/a</td>";
 }

 if ( $resocomplete != '' && $assigned != '' ) {
   $timestmp = strtotime($assigned); $timestmp2 = strtotime($resocomplete);                                            
   $timestmp3 = floor(($timestmp2-$timestmp)/86400);
   print "<td valign=\"top\" class=\"bg2\">";                                                                         
   if ( $timestmp3 == 1 ) {                                                                                            
     print "$timestmp3 day</td>";                                                                                     
   } elseif ( $timestmp3 == 0 ) {
     print "the same day";
   } else {
     print "$timestmp3 days</td>";
   }
 } else {
   print "<td valign=\"top\" class=\"bg2\">n/a</td>";
 }
 print "</tr>";
 print "</table>";
 print "<br>";

 print "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"3\" border=\"0\" bordercolorlight=\"#000000\"";
 print " bordercolordark=\"#A79E5F\">";
 print "<tr>";
 print "<td class=\"bg1\"><b>Submitted - resolved</td>";
 print "<td class=\"bg1\"><b>Submitted - fixed</td>";
 print "<td class=\"bg1\"><b>Assigned - fixed</td>";
 print "<td class=\"bg1\"><b>Date originated</td>";
 print "</tr>";
 print "<tr>";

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


 print "<td valign=\"top\" class=\"bg2\">$dateoriginated</td>"; 
 print "</tr>";
 print "</table>";
 print "<br>";


 print "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"3\" border=\"0\" bordercolorlight=\"#000000\"";
 print " bordercolordark=\"#A79E5F\">";
 print "<tr>";
 print "<td class=\"bg1\"><b>Phase orig.</td>";
 print "<td class=\"bg1\"><b>Uniqueness</td>";
 print "<td class=\"bg1\"><b>Activity orig.</td>";
 print "<td class=\"bg1\"><b>Deliverable orig.</td>";
 print "<td class=\"bg1\"><b>Activity found</td>";
 print "<td class=\"bg1\"><b>Work around</td>";
 print "<td class=\"bg1\"><b>Proposed fix</td>";
 print "</tr>";

 print "<tr>";
 print "<td valign=\"top\" class=\"bg2\">";
        $separator="";
        $a=0;
        for ($z = 0; $z < count($phase_array); ++$z)
        {       
          echo $separator . $phase_array[$z];
          $separator=", ";
          $a++;
          if ( $a==2 ) {
            $separator .= "<br>";
            $a=0;
          }   
        }

 print "</td>";
 print "<td valign=\"top\" class=\"bg2\">$uniqueness</td>";
 print "<td valign=\"top\" class=\"bg2\">$actoriginated</td>";
 print "<td valign=\"top\" class=\"bg2\">$deliverable</td>";
 print "<td valign=\"top\" class=\"bg2\">$actfound</td>";
 print "<td valign=\"top\" class=\"bg2\">$workaround</td>";
 print "<td valign=\"top\" class=\"bg2\">$proposedfix</td>";
 print "</tr>";
 print "</table>";
 print "<br>";


 print "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"3\" border=\"0\" bordercolorlight=\"#000000\"";
 print " bordercolordark=\"#A79E5F\">";
 print "<tr>";
 print "<td class=\"bg1\"><b>Description of fix</td>";
 print "<td class=\"bg1\"><b>Work started on fix</td>";
 print "<td class=\"bg1\"><b>Work completed</td>";
 print "<td class=\"bg1\"><b>Deliverables impacted by fix</td>";
 print "<td class=\"bg1\"><b>Effort expended by fix</td>";
 print "<td class=\"bg1\"><b>Cost of fix</td>";
 print "</tr>";
 print "<tr>";
 print "<td valign=\"top\" class=\"bg2\">$fixdesc</td>";
 print "<td valign=\"top\" class=\"bg2\">$fixstarted</td>";
 print "<td valign=\"top\" class=\"bg2\">$fixcomplete</td>";
 print "<td valign=\"top\" class=\"bg2\">$fiximpact</td>";
 print "<td valign=\"top\" class=\"bg2\">$fixeffort</td>";
 print "<td valign=\"top\" class=\"bg2\">$fixcost</td>";
 print "</tr>";
 print "</table>";
 print "<br>";

 print "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"3\" border=\"0\" bordercolorlight=\"#000000\"";
 print " bordercolordark=\"#A79E5F\">";
 print "<tr>";
 print "<td class=\"bg1\"><b>Description of resolution</td>";
 print "<td class=\"bg1\"><b>Date of resolution</td>";
 print "<td class=\"bg1\"><b>Date closed</td>";
 print "<td class=\"bg1\"><b>Cost of defect</td>";
 print "</tr>";
 print "<tr>";
 print "<td valign=\"top\" class=\"bg2\">$resodesc</td>";
 print "<td valign=\"top\" class=\"bg2\">$resocomplete</td>";
 print "<td valign=\"top\" class=\"bg2\">$resoclosed</td>";
 print "<td valign=\"top\" class=\"bg2\">$costofdefect</td>";
 print "</td>";   
 print "</tr>";
 print "</table>";



require "dbconnect.php";
$result2 = mysql_query(" SELECT * from raport where ID='$id'");
if($row = mysql_fetch_array($result2)) {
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
}                 


print "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"3\" border=\"0\" bordercolorlight=\"#000000\"";
print " bordercolordark=\"#A79E5F\">";
print "<tr>"; 
print "<td class=\"bg1\"><b>Title</td>";
print "<td class=\"bg1\"><b>Desc. of the problem</td>";  
print "<td class=\"bg1\"><b>Date occurred</td>";
print "<td class=\"bg1\"><b>Environment</td>";
print "<td class=\"bg1\"><b>Contact</td>"; 
print "<td class=\"bg1\"><b>Delete</td>"; 
print "<td class=\"bg1\"><b>Edit</td>"; 
print "</tr>";
                         
print "<tr>";    
print "<td class=\"bg2\" valign=\"top\">$title</td>";
print "<td class=\"bg2\" valign=\"top\">$description</td>";
print "<td class=\"bg2\" valign=\"top\">$occured</td>";
print "<td class=\"bg2\" valign=\"top\">$environment</td>";
print "<td class=\"bg2\" valign=\"top\">$contact</td>";
print "<td valign=\"top\" class=\"bg2\">";
print "<input type=\"button\" value=\"Delete\" onClick=\"javascript:remove('$id');\">";
print "</td>";
print "<td valign=\"top\" class=\"bg2\">";   
print "<input type=\"button\" value=\"Edit\" onClick=\"javascript:editanalyze('$id');\">";
}
?>
</td>
</tr>
</table>
<?
 $printblackline = true;
} //equals
 
                        }while($row = mysql_fetch_array($result));
                


?>
</tr></td>
</table>

</td></tr></table>
</td></tr></table>
</form>
</body>
</html>
