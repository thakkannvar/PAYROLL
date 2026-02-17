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
    <title>Salary Increment Reports</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/salaryincrementreport.js"></script>
<script type="text/javascript">

</script>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Salary Increment Reports</h5></div>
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
            <div id="branchdiv">
                <div class="span2"><label>Select Company</label></div>
                <div class="span2">
                         <select size="6"  id="selectcompany">
                          <?
                               $rowcmp=mysql_query("select distinct companyname from db_month order by companyname");
                               while($rowcmpr=mysql_fetch_array($rowcmp)){
                           ?>
                         <option value="<? echo $rowcmpr['companyname'] ?>" onclick='checkbranch(this.value);'><? echo $rowcmpr['companyname'] ?></option>
                           <? } ?>
                         </select>
                </div>
                <div class="span4"><label>Select Branch</label></div>
                <div class="span4">
                         <select size="6"  id="branch" name="branch">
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
           <div class="span3">
            <label>
                 <input class="span1" type="radio" id="desgnwise" name="allselect" >
                 Desgination wise
            </label>
           </div>
           <div class="span2">
            <label>
                 <input class="span1" type="radio" id="categwise" name="allselect" >
                 Category wise
            </label>
           </div>
           <div class="span2">
            <label>
                 <input class="span1" type="radio" id="grpwise" name="allselect" >
                 Group wise
            </label>
           </div>
           <div class="span2">
            <label>
                 <input class="span1" type="radio" checked="checked" id="yrwise" name="allselect" >
                 Year wise
            </label>
           </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width: 250px;" id="btndiv">
                 <input type="button" id="permanent" name="permanent" class="btn btn-primary" onClick="branchreport();" value="View"/>
               <input type="button" id="Cancel" name="Cancel" class="btn btn-primary" onClick="window.location.href='salaryincrementreport.php';" value="Cancel"/>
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
