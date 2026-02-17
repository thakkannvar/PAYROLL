<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $user = $_SESSION["status"];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=ISO-8859-1">
    <title>Adjustment Work Report</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/adjustmentwork.js">
    
</script>


</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Adjustment Work Report</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
        fieldset {
    background-color: #ffffff;
    border: 1px solid #cccccc;
    color: #003399;
    font-family: Verdana;
    font-size: 12px;
    font-weight: bold;
}
 </style>

        <div class="marketing">
        <div class="hero-unit">
        <form method="post" id="form1">
        <div class="well">
            <div class="row-fluid">
              <div class="span12">

                   <div class="control-group" style="padding-left:460px;text-align: left;font-family: FallingSkyExBdObl;background-color: #FFFFFF">
                     <div><input type="radio" id="pending_adj" name="adjustment" value="pending_adj" style="margin-top: 7px;" checked/>&nbsp; Pending For Adjustment<br /></div>
                     <input type="radio" id="adj_work" name="adjustment" value="adj_work" style="margin-top: 7px;" />&nbsp; Adjustment Work <br />
                     <input type="radio" id="all" name="adjustment" value="all" style="margin-top: 7px;" />&nbsp; All <br />
                    </div>

            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width:225px;">
               <input type="button" id="view" name="view" class="btn btn-primary" onclick="viewreport();" value="View"/>
               <input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="window.location.href='adjustment_work_report.php';" value="Cancel"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </form>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
