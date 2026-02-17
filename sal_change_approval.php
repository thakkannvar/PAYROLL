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
    <title>Salary Change Approval</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/sal_change_approval.js"></script>

</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small"><h5>Salary Change Approval</h5></div>
 <style>
        .aclear
        {
           clear:both;
        }
        .table-hover tbody tr:hover td, .table-hover tbody tr:hover th {
  background-color: #99CCCC;
}   .locateclass
        {
               /* border-width: 1px;  */
              width: 320px;
              border-top-left-radius: 5px;
              border-top-right-radius: 5px;
              border-bottom-left-radius: 5px;
              border-bottom-right-radius: 5px;
                    /*  border:1px ;    */

                     /* border-style: groove; */

              padding: 10px;
                     /* margin-bottom: 6px;    */
             /* opacity: 0.9; */
              color: #000;
              background-color: #cccccc;
              position: absolute;
                    /* background-color:  #E5E5E5;   */
                  /*  border-color:#808080;    */
              border: 2px solid #006666;

              margin-left:350px;
              margin-top:-20px;
              height: auto;
        }
        .locateclass2
        {
               /* border-width: 1px;  */
              width: 320px;
              border-top-left-radius: 20px;
              border-top-right-radius: 20px;
              border-bottom-left-radius: 20px;
              border-bottom-right-radius: 20px;
              padding: 10px;
              color: #000;
              background-color: #cccccc;
              position: absolute;
              border: 2px solid #006666;

              margin-left:350px;
              margin-top:-20px;
              height: auto;
        }
 </style>
        <form id="form1" method="post">
        <div class="marketing">
        <div class="hero-unit">
        <div class="well">

      <div class="row" id="popup57" style="border: 1px solid;margin: 10px 0px 10px 0px;border-radius: 10px;overflow: auto;display:none; width:1100px;height:150px;">
             <div class="col-md-12">

              <table class="table" style="border: none;width: 100%;">
                    <tr class="info"  >
                        <td  style="border: none;width: 4%;text-align: center;">Id</td>
                        <td  style="border: none;width: 7%;text-align: center;" >Name</td>
                        <td  style="border: none;width: 8%;text-align: center;">Branch Name</td>
                        <td  style="border: none;width: 5%;text-align: center;">Designation</td>
                        <td  style="border: none;width: 5%;text-align: center;">Join<br /> Date</td>
                        <td  style="border: none;width: 4%;text-align: center;">Time Sheet</td>

                        <td  style="border: none;width: 5%;text-align: center;">Basic</td>
                        <td  style="border: none;width: 3%;text-align: center;">DA</td>
                        <td  style="border: none;width: 4%;text-align: center;">Att. Allow.</td>
                        <td  style="border: none;width: 4%;text-align: center;">Prod. Allow.</td>
                        <td  style="border: none;width: 4%;text-align: center;">Conv Allow.</td>
                        <td  style="border: none;width: 4%;text-align: center;">Spl Allow.</td>
                        <td  style="border: none;width: 4%;text-align: center;">Med Allow.</td>
                        <td  style="border: none;width: 4%;text-align: center;">Oth. Allow.</td>
                        <td  style="border: none;width: 7%;text-align: center;">Modify Date</td>
                        <td  style="border: none;text-align: center;font-weight: bold;width: 5%;" id="pass">Pass</td>

<!-- <div class="oldclass" id='old' style='display:none' onkeypress="adjustleave_close();"> -->
                         <td  style="border: none;text-align: center;font-weight: bold;width: 5%;" id="old">Old</td>
   <!--</div>-->
                    </tr>
              </table>
            </div>
             <div class="col-md-12" style="height: 350px;width: 100%;overflow:auto;"  id="salchangetable2">

            </div>

            <div class="aclear"></div>
        </div>


        <div class="row" style="border: 1px solid;margin: 10px 0px 10px 0px;border-radius: 10px;overflow: auto;">
             <div class="col-md-12">
              <table class="table" style="border: none;width: 100%;">
                    <tr class="info"  >
                        <td  style="border: none;width: 4%;text-align: center;">Id</td>
                        <td  style="border: none;width: 10%;text-align: center;" >Name</td>
                        <td  style="border: none;width: 10%;text-align: center;">Branch Name</td>
                        <td  style="border: none;width: 12%;text-align: center;">Designation</td>
                        <td  style="border: none;width: 8%;text-align: center;">Join<br /> Date</td>
                        <td  style="border: none;width: 6%;text-align: center;">Time<br /> Sheet</td>

                        <td  style="border: none;width: 7%;text-align: center;">Basic</td>
                        <td  style="border: none;width: 4%;text-align: center;">DA</td>
                        <td  style="border: none;width: 4%;text-align: center;">Att.<br /> Allow.</td>
                        <td  style="border: none;width: 4%;text-align: center;">Prod. Allow.</td>
                        <td  style="border: none;width: 4%;text-align: center;">Conv Allow.</td>
                        <td  style="border: none;width: 4%;text-align: center;">Spl Allow.</td>
                        <td  style="border: none;width: 4%;text-align: center;">Med Allow.</td>
                        <td  style="border: none;width: 4%;text-align: center;">Oth. Allow.</td>
                        <td  style="border: none;width: 10%;text-align: center;">Modify<br /> Date</td>
                        <td  style="border: none;text-align: center;font-weight: bold;width: 5%;" id="pass">Pass</td>

<!--                     <div class="oldclass" id='old' style='display:none' onkeypress="adjustleave_close();">
-->                            <td  style="border: none;text-align: center;font-weight: bold;width: 5%;" id="old">Old</td>
                     <!--</div>-->
                    </tr>
              </table>
            </div>
             <div class="col-md-12" style="height: 350px;width: 100%;overflow:auto;"  id="salchangetable">

            </div>

            <div class="aclear"></div>
        </div>

        </div>

<!--        <div class="btn-toolbar" style="text-align: center;width:150px;">
          <input type="button" id="view" name="view" class="btn btn-primary" onClick="viewreport();" value="View"/>
          <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
        </div>-->
        <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
        </form>
          <?


          include("footer.php");?>
          <script>
            loadchangedsal();
          </script>
         </div>
        </body>
        </html>
