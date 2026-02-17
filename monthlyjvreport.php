<?php
      if(!isset($_SESSION))
    {
       session_start();
                //ob_start();
      }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Monthly JV</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/monthlyjvreport.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Monthly JV Report</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
 </style>

       <div class="marketing">
        <div class="hero-unit">
        <div class="well">
            <div class="row-fluid">
              <!-- <div class="span8" id="selectdiv">
               <div class="span6"><label>Select Option</label></div>
            </div> -->

            <div id="branchdiv">
            <div class="span5"><label>Select Branch</label></div>
                <div class="span5">
                       <select size="6"  id="branch">
                        <?
                             $row=mysql_query("select * from db_branchmaster where CompanyName='$company_name'");
                             while($row1=mysql_fetch_array($row)){
                         ?>
                       <option value="<? echo $row1['Name'] ?>"><? echo $row1['Name'] ?></option>
                         <? } ?>
                       </select>

                </div>
                </div>
                <div class="aclear"></div>

        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width: 250px;" id="btndiv">
                 <input type="button" id="permanent" name="permanent" class="btn btn-primary" onClick="branchreport();" value="View"/>
               <input type="button" id="Cancel" name="Cancel" class="btn btn-primary" onClick="window.location.href='monthlyjvreport.php';" value="Cancel"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
             <div class="aclear"></div>
        </div>  
             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
