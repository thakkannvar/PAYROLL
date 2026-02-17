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
    <title>Pay Slip</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/payslipmail.js"></script>
               <script>
               function selectfun()
               {
                document.getElementById('emp').disabled=false;
               }
               function allfun()
               {
                 document.getElementById('emp').disabled=true;
               }


               </script>
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Pay Slip</h5></div>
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
               <div class='span12'>
                   <div class="control-group">
                                    <div class="span4">
                                    <label>
                                    <input type="hidden"  name="eid" id="eid">
                                         <input  class="span1" type="radio" checked="checked" id="selectd" name="allselect" onclick="selectr();">
                                         Select
                                    </label>
                                   </div>

                                   <div class="span2">
                                    <label>
                                        <input  class="span1" type="radio" checked="checked" id="all" name="allselect" onclick="allfun();">
                                         All
                                    </label>
                                   </div>

                                   <div class="span2">
                                    <label>
                                         <input  class="span1" type="radio" id="selectd1" name="allselect" onclick="selectfun();">
                                        Individual
                                    </label>
                                   </div>


                                   
               <div class="span2">
               <input  type="text" id="emp" disabled="disabled" onclick="load('emp','payslip_ajax_dropdown.php?oper=empdropdown','emphideid');">
               <input type="hidden" id="emphideid" value=0/>
                            <div>
                            <i class="icon-search"></i>
                            </div>
                </div>

                <div class="popups1" id="etab" style="display:none;">
                                 <center   style="font-size:10px;"></center>
                                 <table  id="emps" width="100%" border="1px;" cellpadding="0" cellspacing="0">
                            
                                 <tr>
                                 <td colspan="4">
                                <!--  <table id="emps" border="1px;" cellpadding="0" cellspacing="0">
                                 </table> -->
                                 </td>
                                 </tr>
                                 </table>


                            </div>


                    </div>
                     <div id="processBar"></div>       
                    <div class="aclear"></div>
              </div>
            </div>
        </div>
        <div class="aclear"></div>
        </div>

                <div class="btn-toolbar" style="text-align: center;width: 350px;">
                <input type="button" id="sendmail"  class="btn btn-primary"  value="Send Mail" onClick="chkpreview('0');"/>
              <!-- <input type="button" id="preview" class="btn btn-primary"  value="Preview" /> -->

               <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreport(0);" value="View"/>
               <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
                </div>     <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
