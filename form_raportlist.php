#!/usr/local/bin/php 
<?

// FORM_RAPORTLIST.PHP: Listaa kaikki tehdyt raportit, käyttäjän on mahdollisuus valita hakuehto (sort by/show only).
// Sisältää linkit analyysiin ja poistonapin.
// Käyttäjätaso tulee olla 3 tai 4 että pääsee tälle sivulle.

session_start();
if(!isset($_SESSION['userid'])) {
	header("Location: index.php?error=1");
}
$sessid = session_id();
$usrin = $_SESSION['username'];
$usrlvl = $_SESSION['usrlvl'];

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
		location.href="db.php?function=deleteraport&raport_id="+$raport_id+""; 
	}
}

function analyze(id) { 
       location.href="form_defrap.php?defid="+id+""; 
}

//-->
</SCRIPT> 
<body> <link rel="StyleSheet" href="opr.css" type="text/css">
<? include("menubar.php"); 

// Lajittelun html-tagien poistoa.

if ( isset($sort) ) {
  $sort = strip_tags($sort);
}
if ( isset($view) ) {
  $view = strip_tags($view);
}
if ( isset($view2) ) {
  $view2 = strip_tags($view2);
}

if ( !isset($view2) && isset($view) && $view != '') {
  $view2 = "productname";
} 

if ( isset($form_product) ) {
  $form_product = strip_tags($form_product);
  $view = $form_product;
}

if ( isset($customer) ) {
  $customer = strip_tags($customer);
} 
if ( isset($customer2) ) {
  $customer2 = strip_tags($customer2);
}
       
if ( !isset($customer2) && isset($customer) && $customer != '') {
  $customer2 = "customername";
}

if ( isset($form_customer) ) {
  $form_customer = strip_tags($form_customer);
  $customer = $form_customer;  
}

?>
<!-- <form action="db.php" name="deleteraport" method="post"> //-->
<!-- <input type="hidden" name="function" value="deleteraport"> //-->
<br>
<table width="100%" cellspacing="0" cellpadding="2" border="1" bordercolorlight="#6B6B6B" bordercolordark="#949494">
<tr>
<td class="bg1">
<table width="100%" cellspacing="0" cellpadding="3" border="0">

<tr>
<td class="bg1" colspan="15"><b class="title">All defect reports</b></td>
</tr>

<tr>
<td class="bg1" align="left">sort by severity (<a href="<? echo $PHP_SELF ?>?sort=critical&view=<? echo $view ?>&customer=<? echo 
$customer ?>">critical</a> 
<a 
href="<? echo $PHP_SELF ?>?sort=major&view=<? echo $view ?>&customer=<? echo $customer ?>">major</a> <a
href="<? echo $PHP_SELF ?>?sort=minor&view=<? echo $view ?>&customer=<? echo $customer ?>">minor</a>)</td>
</tr>

<tr>
<td class="bg1" align="left">sort by priority (<a href="<? echo $PHP_SELF ?>?sort=m_urgent&view=<? echo $view ?>&customer=<? echo 
$customer ?>">most 
urgent</a> <a 
href="<? echo $PHP_SELF ?>?sort=average&view=<? echo $view ?>&customer=<? echo $customer ?>">average</a> 
<a href="<? echo $PHP_SELF ?>?sort=l_urgent&view=<? echo $view ?>&customer=<? echo $customer ?>">less urgent</a>)</td>
</tr>

<tr>
<td class="bg1" align="left">sort by (<a href="<? echo $PHP_SELF ?>?sort=date&view=<? echo $view ?>&customer=<? echo $customer 
?>">date</a>
<?
 if ( $customer == "" ) {
  print "<a href=\"$PHP_SELF?sort=contact&view=$view\">contact</a>";
 }
 if ( $view == "" ) {
  if ( $customer == "" ) { print " "; }
  print "<a href=\"$PHP_SELF?sort=product&customer=$customer\">product</a>";
 }
?>
)
</td>
</tr>

<form name="sortbyproduct" action="<? echo $PHP_SELF; ?>" method="post">     
<tr>
<td class="bg1" align="left">
<input type="hidden" name="view2" value="productname"> 
<input type="hidden" name="sort" value="<? echo $sort ?>">

show only product <select class="list" name="form_product" 
style="WIDTH: 220px;">
<?  

// 'Show only product' tuotteet listataan alasvetovalikkoon 

require "dbconnect.php";
$query = mysql_query( "SELECT distinct product from raport order by product ASC" );
if($row = mysql_fetch_array($query)) {
      print "<option value=\"\"></option>";
      do{
        $proname = $row["product"];
        $selected = "";
        if ( isset($view) ) {
          if ( $proname == $view ) {
            $selected="selected";
          }
        }
        //Lisätään listaan vain ne tuotteet joista on tehty raportteja:
        $sql = mysql_query("SELECT COUNT(*) as count from raport where Product = '$proname'");
        if($row = mysql_fetch_array($sql))
                {
                        do{
                        $numberofreports = $row["count"];
                        }while($row = mysql_fetch_array($sql));
                }
        if ( $numberofreports > 0 ) {
          print "<option value=\"$proname\" $selected>$proname (Reports: 
$numberofreports)</option>";
        }
        } while($row = mysql_fetch_array($query));
}
?>   
</select>
 <button type="submit" value="Go" class="list">Go</button>
</td>
</tr>
</form>

<form name="sortbycustomer" action="<? echo $PHP_SELF; ?>" method="post">
<tr>
<td class="bg1" align="left">
<input type="hidden" name="customer2" value="customername">
<input type="hidden" name="sort" value="<? echo $sort ?>">
show only customer <select class="list" name="form_customer" style="WIDTH: 220px;">
<?

// 'Show only customer' - lisätään asiakkaat alasvetovalikkoon.

require "dbconnect.php";
$query = mysql_query( "SELECT * from users where userlevel > 0 order by 
         userlevel ASC" );
if($row = mysql_fetch_array($query)) {
      print "<option value=\"\"></option>";
      do{
        $cusid = $row["id"];
        $cusname = $row["login"];
        $cusemail = $row["email"];       
        $selected = "";
        if ( isset($customer) ) {
          if ( $cusid == $customer ) {
            $selected="selected";
          }
        }

        //Lisätään listaan vain ne asiakkaat, jotka ovat tehneet raportteja:
        $sql = mysql_query("SELECT COUNT(*) as count from raport where CustomerID = '$cusid'");
        if($row = mysql_fetch_array($sql))
                {
                        do{
                        $numberofreports = $row["count"];
                        }while($row = mysql_fetch_array($sql));
                }
        if ( $numberofreports > 0 ) {
          print "<option value=\"$cusid\" $selected>$cusname ($cusemail)</option>"; 
        }

      } while($row = mysql_fetch_array($query));
}

$query = mysql_query( "SELECT * from raport order by CustomerID ASC" );
if($row = mysql_fetch_array($query)) {
        do {
        $cusid = $row["CustomerID"];  
        $cusname = $row["Who"];
        $cusemail = $row["Contactemail"];
        $selected = "";
        if ( isset($customer) ) {
          if ( $cusid == $customer ) {

            $selected="selected";
          }
        }
         
        //Lisätään listaan ne asiakkaat, jotka ovat tehneet raportteja ja jotka on myöhemmin poistettu tietokannasta:
        $sql = mysql_query("SELECT COUNT(*) as count from users where id = '$cusid'");
        if($row = mysql_fetch_array($sql))
                {
                        do{
                        $numberofreports = $row["count"];
                        }while($row = mysql_fetch_array($sql));
                }
        if ( $numberofreports == 0 ) {
                  print "<option value=\"$cusid\" $selected>$cusname [DELETED USER]</option>";
        }
        } while($row = mysql_fetch_array($query));
}

?>
</select>
 <button type="submit" value="Go" class="list">Go</button>
</td>  
</tr>
</form>

<tr>
<td class="bg1" align="left">show (<a href="<? echo $PHP_SELF ?>?sort=all&view=&customer=">all</a>)</td>
</tr>


<tr>
<td class="bg1" align="left">Number of Defects <font class="font2"><?echo $count ?></font>: (<a 
href="form_list.php">Full details</a>).</td>
</tr>
 </table>

<table width="100%" cellspacing="0" cellpadding="3" border="0" bordercolorlight="#000000" bordercolordark="#A79E5F">


<tr>
<!-- <td class="bg1"><b>ID</td> //-->
<?

// Jos lajittelu on 'product' vaihdetaan Product tekstin väriä.

if ($sort == 'product') {
  print "<td class=\"bg1\"><font
  color=\"#FFC601\"><b><u>Product</td>";
} else {
  print "<td class=\"bg1\"><b>Product</td>";
}   
?>
<?

// Jos lajittelu on 'contact' vaihdetaan Contact tekstin väriä.

if ($sort == 'contact') {
	print "<td class=\"bg1\"><font
	color=\"#FFC601\"><b><u>Contact</td>";
} else {
	print "<td class=\"bg1\"><b>Contact</td>";
}
?>
<td class="bg1"><b>Title</td>
<td class="bg1"><b>Description</td>
<td class="bg1"><b>Occurred</td>
<td class="bg1"><b>Environment</td>


<?  

// Jos lajittelu on 'severity' vaihdetaan Severity tekstin väriä.

if ($sort == 'critical' || $sort == 'major' || $sort == 'minor') {
	print "<td class=\"bg1\"><font class=\"font1\">Severity</font></td>";
} else {
	print "<td class=\"bg1\"><b>Severity</td>";
}
?> 
<?

// Jos lajittelu on 'priority' vaihdetaan Priority tekstin väriä.

if ($sort == 'm_urgent' || $sort == 'l_urgent' || $sort == 'average' ) {
	print "<td class=\"bg1\"><font class=\"font1\">Priority</font></td>";
} else {
	print "<td class=\"bg1\"><b>Priority</td>";
}
?>
<?
if ($sort == 'date') {

// Jos lajittelu on 'date' vaihdetaan Submitted tekstin väriä.

print "<td class=\"bg1\"><font class=\"font1\">Submitted</font></td>";
} else {
print "<td class=\"bg1\"><b>Submitted</td>";
}
?>
<!-- <td class="bg1"><b>Add. info</td> //-->
<td class="bg1"><b>Delete</td>
<td class="bg1"><b>Analyze</td>
</tr>

<?
require "dbconnect.php";

// Varsinaiset SQL-haut

if($view2 == 'productname') {
  $where = "AND Product = '$view'";
  $where2 = "WHERE Product = '$view'";
} elseif($customer2 == 'customername') {
  $where = "AND CustomerID = '$customer'";
  $where2 = "WHERE CustomerID = '$customer'";
} else {
  $where = "";
  $where2 = "";
}

if ($sort == 'critical') {
	$result = mysql_query(" SELECT * from raport WHERE severity = '$sort' $where order by submitted DESC");
}
if ($sort == 'major') {
	$result = mysql_query(" SELECT * from raport WHERE severity = '$sort' $where order by submitted DESC");
}       
if ($sort == 'minor') {
	$result = mysql_query(" SELECT * from raport WHERE severity = '$sort' $where order by submitted DESC");
}
if ($sort == 'all') {
	$result = mysql_query(" SELECT * from raport $where2 order by priority DESC");    
}
if ($sort == 'date') {
	$result = mysql_query(" SELECT * from raport $where2 order by submitted DESC");
}
if ($sort == 'contact') {
	$result = mysql_query(" SELECT * from raport $where2 order by who DESC");
}
if ($sort == 'm_urgent' || $sort == 'l_urgent' || $sort == 'average') {
	$result = mysql_query(" SELECT * from raport WHERE priority = '$sort' $where order by submitted DESC");
}
if ($sort == 'product') {
	$result = mysql_query(" SELECT * from raport $where2 order by Product ASC");
}  
if (!isset($sort) || $sort == '') {
	$result = mysql_query(" SELECT * from raport $where2 order by submitted DESC");
}

// Data talteen muuttujiin.

        if($row = mysql_fetch_array($result))
                {
                        do{
                $id	        =    $row["ID"];
                $product 	=    $row["Product"];
		$who		=    $row["Who"];
		$contact	=    $row["Contactemail"];
		$whenreported	=    $row["Whenreported"];
                $title		=    $row["Title"];
                $description	=    $row["Description"];
		$discoveredby   =    $row["Discoveredby"];
		$persontype	=    $row["Persontype"];
		$location	=    $row["Location"];
                $occured	=    $row["Occured"];
                $environment	=    $row["Environment"];
                $severity	=    $row["Severity"];
                $priority	=    $row["Priority"];
                $submitted	=    $row["Submitted"];
                $add_info	=    $row["Addinfo"];



if ($add_info == "") { $add_info = "&nbsp;"; }
if ($priority == "l_urgent") { $priority = "less urgent"; }
if ($priority == "m_urgent") { $priority = "most urgent"; }

?>

<tr>
<!-- <td class="bg2" valign="top"><? echo $id; ?></td> //-->
<td class="bg2" valign="top"><? echo $product; ?></td>
<td class="bg2" valign="top"><? echo $contact; ?></td>
<td class="bg2" valign="top"><? echo $title; ?></td>
<td class="bg2" valign="top"><? echo $description; ?></td>      
<td class="bg2" valign="top"><? echo $occured; ?></td>   
<td class="bg2" valign="top"><? echo $environment; ?></td>    
<td class="bg2" valign="top"><? echo $severity; ?></td>   
<td class="bg2" valign="top"><? echo $priority; ?></td>         
<td class="bg2" valign="top"><? echo $submitted; ?> - 
<? 

// Lasketaan päivämäärien ero päivissä.

$timestmp = strtotime($submitted); $timestmp2 = strtotime(date("Y-m-d")); 
$dayscount = floor(($timestmp2 - $timestmp)/86400);
if($dayscount == "0") { 
  print "today"; 
} elseif ($dayscount == "1") {
  print "$dayscount day";
} else { 
  print "$dayscount days"; 
} 
?>
</td>          
<!-- <td class="bg2" valign="top"><? echo $add_info; ?></td> //-->
<td class="bg2" valign="top">
<input type="button" value="Delete" 
onClick="javascript:remove('<? echo $id ?>');">
</td>
<td class="bg2" valign="top">
<input type="button" value="Analyze"
onClick="javascript:analyze('<? echo $id ?>');">
</td>   
</tr>
<?
                        }while($row = mysql_fetch_array($result));
                }

?>

</table>
<table width="100%" cellspacing="0" cellpadding="3" border="0" bordercolorlight="#000000" bordercolordark="#A79E5F">
</table>
</form>
</html>


