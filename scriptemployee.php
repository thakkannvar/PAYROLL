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

               include('dbconnection.php');


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Update Employee CSV</title>
    <?include("menubar.php");?>
<script type="text/javascript" src="js/"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>
<body >
<form id='form1' method="post" enctype="multipart/form-data">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Update Employee CSV</h5></td>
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
        <div  class='threelayoutdiv' style="width:400px;" >
          <div class='controldiv'>
          <div class='labelspan_3layout'>Select File</div>
            <input type="File" class='textspan_3layout' id='file1' name="file1" accept="CSV" />
            <div class='clear'></div>
          </div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width: 190px;">
               <input type="button" id="updateall" name="updateall" class="btn btn-primary" onClick="processdata();" value="Update"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
    </form>
        </html>

        <script>
  var processBar = "<div align = 'center'><img src = 'images/ajax-loader.gif' width = '400px' height = '10px' border = '0'></div>";


function processdata()
{
    var form = document.getElementById('form1');
   form.action = "scriptemployee1.php";
    
    form.target = "_self";
    form.submit();

    
}
</script>
