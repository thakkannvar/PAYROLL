<?php
	    if(!isset($_SESSION))
		{
			 session_start();

                //ob_start();
	    }
         unset($_SESSION['COMPANY_NAME']);
          unset($_SESSION['MONTH']);
          unset($_SESSION['YEAR']);
          $year=$_SESSION['YEAR'];
$user = $_SESSION["username"];

        //echo $_SESSION["username"];
         /*$user = $_SESSION["username"];
         echo $user;*/
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Select Company</title>

    <?include("menubar.php");?>
<script type="text/javascript">
function FocusOnInput()
{
     document.getElementById("selectt").focus();
}
</script>
<script type="text/javascript" src="js/selectcompany.js"></script>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar" onload="FocusOnInput()">


<div class="container">

<div class="well well-small">
<table style="width: 485px">
<tr>
<td style="text-align: right">Select Company</td>
<td style="text-align: right">Password</td>
</tr>
</table>
</div>
 <style>
        .aclear
        {
           clear:both;
        }
        /*.popup
        {
          	position:absolute;
            border: 1px solid #ccc;
            border-radius:6px 6px 6px 6px;
            background-color:#FFFFFF;
          	padding:2px;
          	color:#0568A1;
          	text-decoration:none;
          	width: 200px;
          	overflow: auto;
          	text-align:center;
            display:none;
        }*/
 </style>


<div class="marketing">
<div class="hero-unit">
<div class="well">

     <input type="hidden" id="hidecompanyname" value='0'>


<div class="row-fluid">
    <div class="span10 offset1">
        <div class="span6">
            <?
           $userCompanyMap = array(
    "Gsssalary@2025" => array("GOVINDRAM SEKSARIA SCIENCE COLLEGE, BELAGAVI", "SOUTH KONKAN EDUCATION SOCIETY"),
    "Rpdsal@25" => array("RPD COLLEGE BELAGAVI"),
    "Hmmarathis" => array("Vaikunt Mukund Shanbhag Marathi School"),
    "Hmkanhs" => array("Mohanlal Rampal Bhandari Kannada School"),
    "svmhs@m" => array("Swadhyay Vidya Mandir"),
    "Hmthalakwadihs" => array("Thalakwadi High School")
);

// Fetch allowed companies based on username
$allowedCompanies = array();
if ($user == "admin") {
    $query = "SELECT DISTINCT companyname FROM db_month ORDER BY companyname";
} elseif (isset($userCompanyMap[$user])) {
    $companies = $userCompanyMap[$user];
    $inClause = "'" . implode("','", array_map('mysql_real_escape_string', $companies)) . "'";
    $query = "SELECT DISTINCT companyname FROM db_month WHERE companyname IN ($inClause) ORDER BY companyname";
} else {
    // User not mapped or unknown, show nothing
    $query = "SELECT companyname FROM db_month WHERE 1=0";
}

$result = mysql_query($query);
?>

<!-- HTML dropdown -->
<div class="control-group">
    <div class="span5">
        <select id="selectt" onkeyup="focustopassword(event);" class="select-list" size="10">
            <?php
            while ($row1 = mysql_fetch_array($result)) {
                ?>
                <option value="<?php echo htmlspecialchars($row1['companyname']); ?>">
                    <?php echo htmlspecialchars($row1['companyname']); ?>
                </option>
                <?php
            }
            ?>
        </select>
    </div>
    <div class="aclear"></div>
</div></div>

        <div class="span6">
              <div class="control-group">
                <div class="span2"><!--<label>Password</label>--></div>
                <div class="span5">
                    <input  type="password" id="password" name='password' placeholder="Password" onkeypress="focustoconfirm(event);">
                </div>
                <div class="aclear"></div>
            </div>
            <div class="control-group">
                <div class="span2"><!--<label>Confirm Password</label>--></div>
                <div class="span5">
                    <input  type="password"  id="confirm" name='confirm'  placeholder="Password" onkeypress="loginfocus(event);">

                </div>
                <div class="aclear"></div>
            </div>
        </div>
   </div>
</div>
</div>
  <div class="btn-toolbar" style="width: 160px;">
        <input type="button" id="loginid" class="btn btn-primary" onclick="login();" value="Login"/>
        <input type="button" id="close" class="btn btn-primary" value="Close" onclick="window.location.href='homepage.php';"/>
  </div>   <div class="aclear"></div>
</div>
</div>

<?include("footer.php");?>
</div>

</body>
</html>


