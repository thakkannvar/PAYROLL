<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        set_time_limit(0);
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $month1=date('m',strtotime($month));
        $monthsql=$month1."/".$year;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Update Month</title>
    <?include("menubar.php");?>
<script type="text/javascript" src="js/updatemonth.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Update Month</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">

	   <div id="processBar"></div>

         <input type="hidden" id="todaymonth" value="<?echo $monthsql; ?>">
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width: 190px;">
               <input type="button" id="updateall" name="updateall" class="btn btn-primary" onClick="updateall();" value="Update"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
