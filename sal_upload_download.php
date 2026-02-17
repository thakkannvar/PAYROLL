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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Salary Upload and Download</title>

    <?include("menubar.php");?>
<script type="text/javascript" src="js/sal_upload_download.js"></script>

   <!--	  <link rel="stylesheet" type="text/css" href="css/style2.css" />       -->
</head>

<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Salary Upload and Download</h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
 <style>
        .aclear
        {
           clear:both;
        }
        .grid12
        {
          width: 45%;
          border: 1px solid #66CCCC;
          border-radius: 3px;
          background-color: #FFFFFF;
          padding: 5px;
        }

 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">

        <div class="container" style="width: 100%;" >
            <div class="row">
                <div class="grid12" style="float: left;margin-left: 50px;" >
                    <div class='span3'><label>Month/Year : <?echo $month;?>/<? echo $year;?></label></div> <br />
                    <br />
                    <div class="btn-toolbar" style="text-align: center;width: 160px;" id="btn1">
                        <input type="button" id="upload" name="upload" class="btn btn-primary" onClick="uploadatt();" value="Upload"/>
                    </div>
                    <div style="display:none;" id="imgupload"><img src="img/ajax-loader.gif" style="width: 280px;height: 100px;"  /> </div>
                </div>
                <div class="grid12" style="float: right;margin-right: 30px;" >
                    <div class="span2"><label> Month/Year :</label></div>
                    <div class="span2">
                       <input  type="date" id="datemonth" value="<?echo date('Y-m-d')?>" >
                        <span>&nbsp;</span>
                    </div>
                    <div class="span2"><label> Branch :</label></div>
                    <div class="span2">
                        <input  type="text" id="branch" value="<?echo $BranchName; ?>"  style="width:147px;" 
                                onfocus="load('branch','sal_upload_download_ajax.php?oper=branchdropdown','branch');">
                       <div>
                        <i class="icon-search"></i>
                       </div>
                    </div> <br />

                      <div class="btn-toolbar" style="text-align: center;width: 160px;" id="btn1">
                         <input type="button" id="download" name="download" class="btn btn-primary" onClick="downloadatt();" value="Download"/>
                      </div>
                      <div id="imgdownload" style="display:none; ""><img src="img/ajax-loader.gif"   style="width: 280px;height: 100px;"/> </div>
                </div>
            </div>
        </div>
        </div>

        <div class="btn-toolbar" style="text-align: center;width: 160px;" id="btn1">
            <input type="button" id="close" name="close" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
        </div>
        <div class="aclear"></div>
        </div>

             <div class="aclear"></div>
        </div>
          <?include("footer.php");?>
         </div>
        </body>
        </html>
