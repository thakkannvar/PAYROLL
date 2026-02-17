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
        $user = $_SESSION["status"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Bonus Register</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/bonusreg.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Bonus Register</h5></div>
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
              <div class="span8" id="selectdiv">
               <div class="span6"><label>Select Option</label></div>
            </div>

            <div style="display: none" id="branchdiv">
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

                <div class="btn-toolbar" style="text-align: center" id="btndiv">
                <?php
                if($year>2016)
                {

                ?>
               <input type="button" id="permanent" name="permanent" class="btn btn-primary" onClick="permanent();" value="View"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editview();" value="Edit"/>
               <?php
                }
                else
                {
                 ?>
               <input type="button" id="permanent" name="permanent" class="btn btn-primary" onClick="permanent1();" value="View"/>
                <?php
                }
                ?>

              <!-- <input type="button" id="permanent" name="permanent" class="btn btn-primary" onClick="permanent();" value="Permanent"/>
               <input type="button" id="temporary" name="temporary" class="btn btn-primary" onClick="temporary();" value="Temporary"/>-->
               <input type="button" id="branchbtn" name="branchbtn" class="btn btn-primary" onClick="showbranch();" value="Branch"/>
               <input type="button" id="return" name="return" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Return"/>
                </div>     <div class="aclear"></div>

                <div class="btn-toolbar" style="text-align: center;display: none;" id="btnbranchdiv">

                <?php
                if($year>2016)
                {

                ?>
               <input type="button" id="permanent" name="permanent" class="btn btn-primary" onClick="permanent();" value="View"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editview();" value="Edit"/>
               <?php
                 }

                else
                {
                 ?>
               <input type="button" id="permanent" name="permanent" class="btn btn-primary" onClick="permanent1();" value="View"/>
                <?php
                }
                ?>


               <!--<input type="button" id="perbranch" name="perbranch" class="btn btn-primary" onClick="perbranch();" value="Permanent"/>
               <input type="button" id="tempbranch" name="tempbranch" class="btn btn-primary" onClick="tempbranch();" value="Temporary"/>
               <input type="button" id="allbranch" name="allbranch" class="btn btn-primary" onClick="allbranch();" value="All"/>-->
               <input type="button" id="return" name="return" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Return"/>
                </div>     <div class="aclear"></div>

        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
