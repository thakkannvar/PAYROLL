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
    <title>Category Master</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/categorymaster.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<!--<div class="well well-small"><h5>Category Master</h5></div> -->
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="33%"><h5> Category Master</h5></td>
<td align="center" width="33%"><h5>Working Month : <?echo $_SESSION['MONTH'];?></h5></td>
<td align="right" width="33%"><h5>Working Year : <?echo $_SESSION['YEAR'];?></h5></td>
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

             <input type="hidden" id="modifybit" value='0'>

            <div class="row-fluid">
              <div class="span10 offset3">
               <div class='span2'>
               <div class="control-group">
                       <select size="10"  id="selectcategory" onchange="setfield(this.value);">
                        <?
                             $row=mysql_query("select * from db_categorymaster where CompanyName='$company_name'");
                             while($row1=mysql_fetch_array($row)){
                         ?>
                       <option value="<? echo $row1['CategoryName'] ?>"><? echo $row1['CategoryName'] ?></option>
                         <? } ?>
                       </select>
              </div>
              </div>

               <div class='span6'>
                   <div class="control-group">
                        <div class="span8"><label>Serial No.</label></div>
                        <div class="span2">
                            <div>
                            <input id="categoryid" name="categoryid"  type="text" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>
                      <div class="control-group">
                        <div class="span8"><label>Category Name</label></div>
                        <div class="span2">
                            <div>
                            <input id="categoryname" name="categoryname"  type="text" disabled="disabled">
                            </div>
                        </div>
                    </div>
                     <div class="aclear"></div>
              </div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center">

               <input type="button" id="new" name="new" class="btn btn-primary" onClick="adddetails();" value="Add New"/>
               <input type="button" id="save" name="save" class="btn" onClick="savedetails();" value="Save" disabled="disabled"/>
               <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit"/>
               <input type="button" id="cancel" name="cancel" class="btn" onClick="window.location.href='categorymaster.php';" value="Cancel" disabled="disabled"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
