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
    <title>Employee Details 1</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/form7esisummary.js"></script>
<script>
function funall()
{
document.getElementById('branchdiv').style.display='none';
}
function funselected()
{
document.getElementById('branchdiv').style.display='block';
}
</script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Employee Details 1</h5></div>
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
              <div class="span12">
                                    <div class="span3">
                                    <label>
                                         <input  class="span1" type="radio" id="all" name="allselect" onclick="funall();">
                                         All
                                    </label>
                                   </div>
                                   <div class="span2">
                                    <label>
                                         <input  class="span1" type="radio" id="selected" name="allselect" onclick="funselected();">
                                         Selected
                                    </label>
                                   </div>
               <div id="branchdiv" style="display: none;">
                <div class="span2"><label>Select Branch Name</label></div>
                <div class="span5">
                       <select size="6"  id="selectcompanyname" onchange="setfield(this.value);">
                        <?
                             $row=mysql_query("select * from db_branchmaster where CompanyName='$company_name'");
                             while($row1=mysql_fetch_array($row)){
                         ?>
                       <option value="<? echo $row1['Sno'] ?>"><? echo $row1['Name'] ?></option>
                         <? } ?>
                       </select>
                </div>
                </div>

            </div>    <div class="aclear"></div>
        </div>

        </div>

                <div class="btn-toolbar" style="text-align: center;width:215px;">
               <input type="button" id="preview" name="preview" class="btn btn-primary" onClick="editdetails();" value="Preview"/>
               <input type="button" id="print" name="print" class="btn btn-primary" onClick="editdetails();" value="Print"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
