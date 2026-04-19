<?

// MENUBAR.PHP: Valikko jonka ulkoasu riippuu k‰ytt‰j‰tasosta.
//--------------------------------------------------------------------

// Katsotaan istuntomuuttujasta k‰ytt‰j‰taso ja n‰ytet‰‰n sen mukainen menubar

session_start();
$sessid = session_id();

// Otetaan istuntomuuttujia talteen paikalliseen muuttujaan

$usrin = ucfirst($_SESSION['username']);
$usrlvl = $_SESSION['usrlvl'];

// Luodaan taulukko (html).

print "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"2\" border=\"1\" bordercolorlight=\"#6B6B6B\" 
bordercolordark=\"#949494\">";
print "<tr>";
print "<td class=\"bg1\">";
print "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"1\" 
border=\"0\">";
print "<tr>";

// Jos k‰ytt‰j‰taso ei ole '1' niin k‰ytt‰j‰n on mahdollista menn‰ vaihtamaan/p‰ivitt‰m‰‰n omia tietojaan.

if($usrlvl != "1") {
	print "<td class=\"bg1\"><b class=\"title\">Logged in: $usrin</b>  (<a href=\"form_userdetails.php\">Own settings</a>) (<a href=\"logout.php\">Logout</a>)</td>";
}

// Jos k‰ytt‰j‰taso on '1' niin k‰ytt‰j‰lle ei anneta mahdollisuutta menn‰ vaihtamaan/p‰ivitt‰m‰‰n omia tietojaan.

if($usrlvl == "1") {
	print "<td class=\"bg1\"><b class=\"title\">Logged in: $usrin</b>  (<a href=\"logout.php\">Logout</a>)</td>";
}
print "</tr>";

// Jos k‰ytt‰j‰taso on admin -> mahdollisuus menn‰ minne vain ohjelman sis‰ll‰.

if($usrlvl == '4') {
	print "<tr>";
	print "<td class=\"bg2\" colspan=\"3\"><a href=\"form_raport.php\">Defect report</a>";

	require "dbconnect.php";
        $sql = mysql_query("SELECT COUNT(*) as count from raport");
        if($row = mysql_fetch_array($sql))
                {
                        do{
                        $barcount = $row["count"];
                        }while($row = mysql_fetch_array($sql));
        }
	// Jos tietokannassa on raportteja, menussa on 'Analyze'

	if ( $barcount != 0 ) {
	print " // <a href=\"form_defrap.php\">Analyze</a>";
	}
	print " // <a href=\"form_productdetails.php\">Product Management</a> // <a href=\"form_newuser.php\">Add new user</a> 
	// <a href=\"form_raportlist.php\">List all reports</a> // 
	<a href=\"form_analyzed.php\">List all analyzes</a> // <a href=\"form_usermanagement.php\">User Management</a></td>";
	print "</tr>";   
}

// Jos k‰ytt‰j‰taso on analyzer -> mahdollisuus tehd‰ raportti/analyysi ja listata raportit/analyysit

if($usrlvl == '3') {                                                                                                                          
	print "<tr>";
	print "<td class=\"bg2\" colspan=\"3\"><a href=\"form_raport.php\">Defect report</a> //
	<a href=\"form_defrap.php\">Analyze</a> // <a href=\"form_raportlist.php\">List all reports</a> //
	<a href=\"form_analyzed.php\">List all analyzes</a></td>";
	print "</tr>";
}

// Jos k‰ytt‰j‰taso on customer -> pelkk‰ raporttiformi.

if($usrlvl == '2') {
	print "<tr>";
	print "<td class=\"bg2\" colspan=\"3\"><a href=\"form_raport.php\">Make a defect report</a></td>";
	print "</tr>";
}

// Jos k‰ytt‰j‰taso on public -> pelkk‰ yleinen raporttiformi.

if($usrlvl == '1') {
	print "<tr>";
	print "<td class=\"bg2\" colspan=\"3\"><a href=\"form_raportpub.php\">Make a defect report</a></td>";
	print "</tr>";
}

print "</table>";
print "</table>";
?>


