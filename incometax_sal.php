<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        $status = $_SESSION["status"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TDS Projection Summery</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/incometax_sal.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">

<div class="container">
<div class="well well-small"><h5>TDS Projection Summery</h5><h5 style="float:right;"><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
        .rd{
          font-family: Verdana;
          font-size: 9pt;
          text-align: left;
        }
        .rd input{
          margin-top: 9px;
        }


 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">
        <div class="aclear"></div>
            <div class="row-fluid">
                <div class="span1" >  &nbsp;
                </div>
                <div class="span2">
                    <label>Select Employee :</label>
                </div>
                <div class="span3"  style="padding: 2px 0 0 2px;">
                 <input type="text" id='emp' name='emp' style="width: 80%" onfocus="load('emp','incometax_sal_ajax.php?oper=getemp','emp');"/>
                 <input type="hidden" id="emp_id" name="emp_id"  />
                 <img src="img/search.png" style="width: 5%;margin-bottom: 6px;"/>
                 </div>
                 <div class="span2">
                    <label>Year :</label>
                </div>
                <div class="span3"  style="padding: 2px 0 0 2px;">
                 <select id="year" name="year" style="width: 80%">
                    <option value="">Select</option>
                  <?php
                       $cury=date('Y');
                       $nxty=date('y');

                       $cury=intval($cury);
                       $nxty=intval($nxty);

                       $cury=$cury-5;
                       $nxty=$nxty-4;

                  for($k=1;$k<=10;$k++)
                  {
                    ?>
                         <option><?php echo $cury."-".$nxty; ?></option>
                    <?php
                       $cury=$cury+1;
                       $nxty=$nxty+1;
                  }
                   ?>
                 </select>
                 </div>
            </div>
            <div class="row-fluid">
                <div class="span1" >  &nbsp;
                </div>
                <div class="span2">
                    &nbsp;
                </div>
                <div class="span3"  style="padding: 2px 0 0 2px;">
                    <div class="rd"><input type="radio"  name="grpname" id="individual" value="Under any other Individual" checked />&nbsp;A) Under any other Individual</div>
                 </div>
            </div>
            <div class="row-fluid">
                <div class="span1" >  &nbsp;
                </div>
                <div class="span2">
                    <label>&nbsp;</label>
                </div>
                <div class="span3"  style="padding: 2px 0 0 2px;">
                <div class="rd"><input type="radio"  name="grpname" id="women" value="Under Women assessee"/>&nbsp;B) Under Women assessee</div>
                 </div>
            </div>
            <div class="row-fluid">
                <div class="span1" >  &nbsp;
                </div>
                <div class="span2">
                    <label>&nbsp;</label>
                </div>
                <div class="span3"  style="padding: 2px 0 0 2px;">
                <div class="rd"><input type="radio"  name="grpname" id="senior" value="Under Senior Citizens"/>&nbsp;C)Under Senior Citizens</div>
                 </div>
            </div>

        <div class="aclear"></div>

          <br />
         <div class="btn-toolbar" style="text-align: center;width: 170px;">
           <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreprot();"  value="View"/>
           <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
         </div>
         <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>

         </div>
        </body>
        </html>
