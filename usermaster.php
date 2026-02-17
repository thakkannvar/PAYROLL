<?php
	    if(!isset($_SESSION))
		{
			 session_start();
                //ob_start();
	    }
        //echo $_SESSION["username"];
        $company_name=$_SESSION['COMPANY_NAME'];
        include("dbConnection1.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>User Master</title>
    <?include("menubar.php");?>
<script type="text/javascript" src="js/usermaster.js"></script>
</head>
<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>User Master</h5></td>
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

             <input type="hidden" id="modifybit" value='0'>

            <div class="row-fluid" id="login1">
              <div class="span8 offset2">
               <div class='span4'>
               <div class="control-group">
                       <select size="10"  id="selectuser" onchange="setfield(this.value);" disabled>
                          <?
                             $row=mysql_query("select * from secr order by username");
                             echo "select * from secr order by username";
                             while($row1=mysql_fetch_array($row))
                             {
                                 ?>
                               <option value="<? echo $row1['user'] ?>"><? echo $row1['user'] ?></option>
                                 <?
                             }
                         ?>
                       </select>
              </div>
              </div>
                <div class='span6'>
                   <div class="control-group">
                        <div class="span8"><label>User ID</label></div>
                        <div class="span2">
                            <div>
                            <input id="userid" name="userid"  type="text" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <div class="aclear"></div>
                      <div class="control-group">
                                <div class="span8"><label>User Type</label></div>
                                <div class="span2">
                                    <div>
                                    <select id="usertype" name="usertype"  type="text" disabled="disabled" style="width:140px;" onclick="seluser();">
                                    <option value="">Select</option>
                                     <option value='P'>p</option>";
                                     <option value='T'>T</option>";




                                    </select>
                                    </div>
                                </div>
                      </div>
                      <!--<div class="aclear"></div>
                      <div class="control-group">
                                <div class="span8"><label>Location</label></div>
                                <div class="span2">
                                    <div id='userdiv'>
                                        <input id="txtloc" name="txtloc"  type="text"  onfocus="load('txtloc','usermastera.php?oper=getlocation')" disabled="disabled" />
                                    </div>
                                </div>
                      </div>-->
                    <div class="aclear"></div>
                      <div class="control-group">
                                <div class="span8"><label>User Name</label></div>
                                <div class="span2">
                                    <div id='userdiv'>
                                    <input id="username" name="username"  type="text"  onfocus="load('username','usermastera.php?oper=getusername')" disabled="disabled" />
                                    </div>
                                </div>
                      </div>
                    <div class="aclear"></div>
                      <div class="control-group">
                                <div class="span8"><label>User Password</label></div>
                                <div class="span2">
                                    <div>
                                    <input id="userpwd" name="userpwd"  type="password" disabled="disabled" />
                                    </div>
                                </div>
                      </div>
              </div>
            </div>
        </div>
          <div class="aclear"></div>
        </div>
                <div class="btn-toolbar">
                     <input type="button" id="new" name="new" class="btn btn-primary" onClick="adddetails();" value="Add New" />
                     <input type="button" id="save" name="save" class="btn" onClick="savedetails();" value="Save" disabled="disabled" />
                     <input type="button" id="edit" name="edit" class="btn btn-primary" onClick="editdetails();" value="Edit" />
                     <input type="button" id="cancel" name="cancel" class="btn" onClick="window.location.href='usermaster.php';" value="Cancel" disabled="disabled" />
                     <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close" />
                </div>
                <div class="aclear"></div>
        </div>
        </div>
          <?php include("footer.php");?>
         </div>
        </body>
        </html>