<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Mustor Roll</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/leaveadjust.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Update Records - Leave Adjustment</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>

        <div class="marketing">

        <div class="hero-unit">
                <div class="aclear">&nbsp;</div>  <div class=none id="processBar" style=""></div>  
                <div class="btn-toolbar" style="align: center" id="btndiv">
               <table><tr><td>&nbsp;&nbsp;&nbsp;</td>     <td>&nbsp;&nbsp;&nbsp;</td>
               <td>&nbsp;&nbsp;&nbsp;</td>     <td>&nbsp;&nbsp;&nbsp;</td>
               <td>&nbsp;&nbsp;&nbsp;</td>     <td>&nbsp;&nbsp;&nbsp;</td>
               <td>&nbsp;&nbsp;&nbsp;</td>
              <td align='center'>
              <input type="button" id="updateleaves" name="updateleaves" class="btn btn-primary" onClick="updateleaves();" value="Update"/> </td><td>&nbsp;</td>
              <td> <input type="button" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Return"/>
               </td>
               </tr></table>
                </div>     <div class="aclear"></div>

                   <div class="aclear"></div>

        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
