<?php
      if(!isset($_SESSION))
    {
        session_start();
      }
        $company_name=$_SESSION['COMPANY_NAME'];

          include('dbconnection.php');
    header("Content-Type: text/html; charset=UTF-8");
     $oper=$_REQUEST['oper'];
     $sql201=mysql_query("select * from db_companymaster where city='$branch' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $branch=$row201['BranchName'];    

if($oper=='branchdropdown')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_branchmaster WHERE lower(Name) LIKE '$q%' and CompanyName='$company_name' order by Name");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['Sno'];
            $head=$r['Name'];
            echo"$head\n";
          }

}
     ?>
     <? $sql2=mysql_query("select * from db_companymaster where companyname='$company_name'");
        $row2=mysql_fetch_array($sql2);  
   
    if($oper=='viewreport')
    {
      $todate=$_REQUEST["todate"];
      $todate=date('d-M-Y',strtotime($todate));
      $todate1=date('d',strtotime($todate));
      $todate2=date('m/Y',strtotime($todate));

     $fromdate=$_REQUEST["fromdate"];
     $fromdate=date('d-M-Y',strtotime($fromdate));
     $fromdate1=date('d',strtotime($fromdate));
     $fromdate2=date('m/Y',strtotime($fromdate));
     $branch=$_REQUEST['branch'];
       $empid=$_REQUEST['empid'];
      
         
?>
 <script type="text/javascript">
        var tableToExcel = (function() {
        var uri = 'data:application/vnd.ms-excel;base64,'
        , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
        , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
        , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
        return function(table, name) {
        if (!table.nodeType) table = document.getElementById(table)
        var ctx = {worksheet: name || 'Worksheet', table: table.outerHTML}
        window.location.href = uri + base64(format(template, ctx))
        }
        })()
      </script>
      <div id="forhide">
        <input type="button" class='reportbutton' onclick="tableToExcel('heading', 'W3C Example Table')" value="Export to Excel">

      </div>
 <body>
    <center>
        <table  id="heading" style="width: 80%;font-family: Verdana;border-collapse: collapse;margin: none;" cellpadding="2px" border="1">
        <thead >
            <tr style="border: none;">
                <th colspan="10" style="border: none;margin: none;"><h1>OVER TIME REPORT </h1></th>
            </tr>
            <tr  style="border: none;">
                <th colspan="15" style="border: none;margin:none;" ><h2><?php echo $company_name; ?></h2></th>
            </tr>
            <?php
                if($branch!="")
                {
                  ?>
                    <tr  style="border: none;">
                     <th colspan="10" style="border: none;" ><h2>Branch Name : <?php echo $branch; ?></h2></th>
                    </tr>
                  <?php
                }
            ?>
                
                  
          <tr><td colspan="24" align="center">From Date: <? echo $fromdate;?> / To Date: <? echo $todate;?></td></tr>
                  
                
           <tr  border="1">
                <th>Employee Name</th>
                <th > Date</th>
		<th >Department</th>
                <th>Over time from</th>
                <th > Over time to</th>
                <th >Over time hours </th>
                <th >OT-wise amount</th>
                
            </tr>
        </thead>

        <?
       $totalwt=0;
	
	//echo "SELECT *,(SELECT TimeSheet FROM db_employeemaster where Name=db_dailyattendance.Name LIMIT 1) as desc1 FROM db_dailyattendance WHERE Today_Date>='$fromdate1' AND Today_Date<='$todate1' AND MONTH>='$fromdate2' AND MONTH<='$todate2' AND OT!='0.00' AND CompanyName='$company_name' AND BranchName='$branch' order by Today_Date,desc1";
           
       $sql1=mysql_query(" SELECT *,(SELECT TimeSheet FROM db_employeemaster where id=db_dailyattendance.id LIMIT 1) as desc1 FROM db_dailyattendance WHERE Today_Date>='$fromdate1' AND Today_Date<='$todate1' AND MONTH>='$fromdate2' AND MONTH<='$todate2' AND OT!='0.00' AND CompanyName='$company_name' AND BranchName='$branch' order by Today_Date,desc1");
       
      
        
      $num1=mysql_num_rows($sql1);
	//echo mysql_error();
    	//echo $num1;
      if($num1 > 0)
      {
      while($row1=mysql_fetch_array($sql1))
      {
         
        $i=0;
        $ID=$row1['ID'];
      $Name=$row1['Name'];
       $BranchName=$row1['BranchName'];
	$decs = $row1['desc1'];
       $daydate=$row1['Today_Date'];
       $daydate1=$row1['Month'];
       $date2=$daydate."/". $daydate1;
      $OT=$row1['OT'];
      $TotalWorking=$row1['TotalWorking'];
      $Other_Status=$row1['Other_Status'];
      $total=$total+$OT;
        
          $in1=$row1['In1'];
         $out1=$row1['Out1'];
          $in2=$row1['In2'];
         $out2=$row1['Out2'];
          $in3=$row1['In3'];
         $out3=$row1['Out3'];
          $in4=$row1['In4'];
         $out4=$row1['Out4'];

           $sql4=mysql_query("SELECT * FROM db_empsalary_log WHERE emp_id='$ID'  AND CompanyName='$company_name' AND BranchName='$branch' ORDER BY id DESC LIMIT 1  ");
             
                $num4=mysql_num_rows($sql4);
                $row4=mysql_fetch_array($sql4);
              
                  $basic=$row4['Basic'];
                  $da=$row4['DA'];
                  $tempOther_Allowance7=$row4['Attendance_Allowance'];
                  $tempOther_Allowance1=$row4['Production_Allowance'];
                  $tempOther_Allowance2=$row4['Conv_Allowance'];
                  $tempOther_Allowance3=$row4['Special_Allowance'];
                  $tempOther_Allowance4=$row4['Tea_Allowance'];
                  $tempOther_Allowance5=$row4['Medical_Allowance'];
                  $tempOther_Allowance6=$row4['Other_Allowance'];

                  $tempOther_Allowance=$tempOther_Allowance7+$tempOther_Allowance6+$tempOther_Allowance5+$tempOther_Allowance4+$tempOther_Allowance3+$tempOther_Allowance2+$tempOther_Allowance1;



           if($BranchName=='BELGAUM')
           {
          if($tempOther_Allowance=='')
          {
            $tempOther_Allowance=0;
          }
               $PerDaySalary = ($basic + $da + $tempOther_Allowance) / 26;
        }
        else{
               $PerDaySalary = ($basic + $da) / 26;
        }

       $PerHourSalary = $PerDaySalary / 8;

      // echo $PerHourSalary."--".$basic."---".$da."---".$tempOther_Allowance."--ss<br>";
       
          
         /*$in1 =  date('H:i:s',strtotime($in1));
         $out1 = date('H:i:s',strtotime($out1));
         $sqltimediff1 = mysql_query("SELECT TIMEDIFF('$out1','$in1') as diff1");
         $res1 = mysql_fetch_array($sqltimediff1);
         $difference1 = $res1['diff1'];
 
         $in2 =  date('H:i:s',strtotime($in2));
         $out2 = date('H:i:s',strtotime($out2));
         $sqltimediff2 = mysql_query("SELECT TIMEDIFF('$out2','$in2') as diff2");
         $res2 = mysql_fetch_array($sqltimediff2);
         $difference2 = $res2['diff2'];
             
         $in3 =  date('H:i:s',strtotime($in3));
         $out3 = date('H:i:s',strtotime($out3));
         $sqltimediff3 = mysql_query("SELECT TIMEDIFF('$out3','$in3') as diff3");
         $res3= mysql_fetch_array($sqltimediff3);
         $difference3 = $res3['diff3'];

                 //in-out time diff
         $in4 =  date('H:i:s',strtotime($in4));
         $out4 = date('H:i:s',strtotime($out4));
         $sqltimediff4 = mysql_query("SELECT TIMEDIFF('$out4','$in4') as diff4 ");
         $res4 = mysql_fetch_array($sqltimediff4);
         $difference4 = $res4['diff4'];  
          
     $secs = strtotime($difference2)-strtotime("00:00:00");
     $result1 = date("H:i:s",strtotime($difference1)+$secs);
    

     $secs = strtotime($difference3)-strtotime("00:00:00");
     $result2 = date("H:i:s",strtotime($difference4)+$secs);

      $secs = strtotime($result2)-strtotime("00:00:00");*/

     $result3 = date("H:i:s",strtotime($TotalWorking));
    //  echo $result3."<br>";

     $dhrs="8.00";
    
     if($Other_Status=='W.O.')
     {
     	 $dhrs="0.00";
     }
     $dailyhrs =  date('H:i:s',strtotime($dhrs));
         $sqltimediff5 = mysql_query("SELECT TIMEDIFF('$result3','$dailyhrs') as diff5 ");
         $res5 = mysql_fetch_array($sqltimediff5);
         $difference5 = $res5['diff5'];

         // echo $difference5."<br>";
      //   echo $difference5."2<br>";

       
if($out4!="00:00:00")
{
  $ltime=$out4;
}
else if($out4=="00:00:00" && $out3!="00:00:00")
{
  $ltime=$out3;
}
else if($out4=="00:00:00" && $out3=="00:00:00" && $out2!="00:00:00")
{
   $ltime=$out2;
}
 else if($out4=="00:00:00" && $out3=="00:00:00" && $out2=="00:00:00" && $out1!="00:00:00")
 {
   $ltime=$out1;
 }      
 //echo $ltime."3<br>"; 

 
         $sqltimediff6 = mysql_query("SELECT TIMEDIFF('$ltime','$difference5') as diff6 ");
         $res6 = mysql_fetch_array($sqltimediff6);
         $difference6 = $res6['diff6'];
      //echo  $difference6."4<br>"; 
  
    if($difference6<"00:00:00")
 { 

///echo "hii";
     $dhours="24.00";
         $dailyhours =  date('H:i:s',strtotime($dhours));
       // echo $dailyhours."24<br>";
         //echo  $difference6."4<br>";
         $sqltimediff7 = mysql_query("SELECT TIMEDIFF('$dailyhours','$difference6') as diff7 ");
         $res7 = mysql_fetch_array($sqltimediff7);
         $difference6 = $res7['diff7'];
        // echo $date2;
         //echo $difference6."8<br>";

/*$ff="24.00";
$ffhrs=date("H:i:s",strtotime($ff));
echo $date2;
         $sql8=mysql_query("SELECT ADDTIME('$difference5','$dailyhours')as diff8 ");
           $res8 = mysql_fetch_array($sql8);
         $difference7 = $res8['diff8'];
         echo $difference7."<br>6";
         $difference8=$difference7;*/



$hours="10.00";
//echo  $difference6."4<br>";
         $minutes = $hours * 60;
         $seconds = $hours * 3600;
          
         //echo date("H:i:s",strtotime("-".$OT,$ltime));
          $difference9=date("H:i:s",strtotime($dailyhours)-strtotime($difference6));
         // echo $difference9."<br>";
           $difference6=$difference9;
          // echo $difference6."f<br>";
         /*  $difference6=date("H:i:s",strtotime($difference6,"+10hours"));
           echo $difference6."5<br>";*/
 }
    /*$sqltimediff6 = mysql_query("SELECT TIMEDIFF('$difference5','$ltime') as diff6 ");
         $res6 = mysql_fetch_array($sqltimediff6);
         $difference6 = $res6['diff6'];
       echo $difference6."5<br>";*/ 
  

 
        $OT_Amount = $OT * $PerHourSalary;
        $OT_Amount = Round($OT_Amount * 1.5);
         $total2=$total2+$OT_Amount;
        

?>
               <tr>
                <td style="text-align:left"><? echo $Name; ?></td>
		<td style="text-align:center"><? echo $date2; ?></td>
                <td style="text-align:left"><? echo $decs; ?></td>
                <td style="text-align:center"><? echo $difference6; ?></td>
                <td style="text-align:center"><? echo $ltime; ?></td>
                <td style="text-align:center"><? echo $OT; ?></td>
                <td style="text-align:center"><? echo $OT_Amount;?></td>
                
              </tr>
                <?php
                $i++;

}
      
        
      }
   ?>
                 <tr>
                <td style="text-align:left">TOTAL:</td>
                <td style="text-align:center"></td>
                <td style="text-align:center"></td>
                <td style="text-align:center"></td>
                <td style="text-align:center"></td>
                <td style="text-align:center"><? echo $total; ?></td>
                <td style="text-align:center"><? echo $total2; ?></td>
                
              </tr>
 </table>
      <?
    }
  
if($oper=='viewreportmonthwise')
    {
      $todate=$_REQUEST["todate"];
      $todate=date('d-M-Y',strtotime($todate));
      $todate1=date('d',strtotime($todate));
      $todate2=date('m/Y',strtotime($todate));

     $fromdate=$_REQUEST["fromdate"];
     $fromdate=date('d-M-Y',strtotime($fromdate));
     $fromdate1=date('d',strtotime($fromdate));
     $fromdate2=date('m/Y',strtotime($fromdate));
     $month=date('F',strtotime($fromdate));
     $branch=$_REQUEST['branch'];
       $empid=$_REQUEST['empid'];
      
         
?>
 <script type="text/javascript">
        var tableToExcel = (function() {
        var uri = 'data:application/vnd.ms-excel;base64,'
        , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
        , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
        , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
        return function(table, name) {
        if (!table.nodeType) table = document.getElementById(table)
        var ctx = {worksheet: name || 'Worksheet', table: table.outerHTML}
        window.location.href = uri + base64(format(template, ctx))
        }
        })()
      </script>
      <div id="forhide">
        <input type="button" class='reportbutton' onclick="tableToExcel('heading', 'W3C Example Table')" value="Export to Excel">

      </div>
 <body>
    <center>
        <table  id="heading" style="width: 60%;font-family: Verdana;border-collapse: collapse;margin: none;" cellpadding="2px" border="1">
        <thead >
            <tr style="border: none;">
                <th colspan="9" style="border: none;"><h1>OVER TIME REPORT </h1></th>
            </tr>
            <tr  style="border: none;">
                <th colspan="13" style="border: none;"><h2><?php echo $company_name; ?></h2></th>
            </tr>
            <?php
                if($branch!="")
                {
                  ?>
                    <tr  style="border: none;">
                     <th colspan="9" style="border: none;" ><h2>Branch Name : <?php echo $branch; ?></h2></th>
                    </tr>
                  <?php
                }
            ?>
                
                  
          <tr><td colspan="18" align="center">For Month:<?php echo $month;?> </td></tr>
                  
                
           <tr border="1">
                <th>Employee Name</th>
                <th>Month</th>
                <th>Department</th>
                <th>Over time hours </th>
                <th>OT-wise amount</th>
                
            </tr>
        </thead>

        <?
       $totalwt=0;
  

           
       
       $sql1=mysql_query("SELECT SUM(OT_Data) as OT,Name,ID,(SELECT TimeSheet FROM db_employeemaster WHERE id=db_dailyattendance.id limit 1) AS desc1 FROM db_dailyattendance WHERE  MONTH='$fromdate2' AND OT_Data>0 AND CompanyName='$company_name' AND BranchName='$branch'  GROUP BY db_dailyattendance.Name order by desc1");


       
      
        
      $num1=mysql_num_rows($sql1);
  //echo mysql_error();
      //echo $num1;
      if($num1 > 0)
      {
      while($row1=mysql_fetch_array($sql1))
      {
         
        $i=0;
        $ID=$row1['ID'];
      $Name=$row1['Name'];
      $decs = $row1['desc1'];
      if($id=='20679')
      {
        $decs ="CTP";
      }
     //echo $Name."<br>";
       $BranchName=$row1['BranchName'];
       
       $daydate=$row1['Today_Date'];
       $daydate1=$row1['Month'];
       $date2=$daydate."/". $daydate1;
      $OT=$row1['OT'];
      $total=$total+$OT;
      //echo $OT."+";
    
        
      $sql4=mysql_query("SELECT * FROM db_monthlywage WHERE id='$ID' AND month1='$fromdate2' AND CompanyName='$company_name'");
              // echo ("SELECT * FROM db_monthlywage WHERE id='$empid' AND month1='$monthsql' AND CompanyName='$company_name' ");
                $num4=mysql_num_rows($sql4);
                $row4=mysql_fetch_array($sql4);
                      $OTAmount1=$row4['OTAmount'];
                      $LTDoubleAmt=$row4['LTDoubleAmt'];
                      $OTAmount=$OTAmount1- $LTDoubleAmt;

                   $total2=$total2+$OTAmount;

?>
               <tr colspan="18">
                <td style="text-align:left"><? echo $Name; ?></td>
                <td style="text-align:center"><? echo $fromdate2; ?></td>
                <td style="text-align:left"><? echo $decs; ?></td>
                <td style="text-align:center"><? echo $OT; ?></td>
                <td style="text-align:center"><? echo $OTAmount;?></td>
                
              </tr>
                <?php
                $i++;

}
      
        
      }
   ?>
                 <tr>
                <td style="text-align:left">TOTAL:</td>
                <td style="text-align:center"></td>
                <td style="text-align:center"></td>
                <td style="text-align:center"><? echo $total; ?></td>
                <td style="text-align:center"><? echo number_format($total2,2); ?></td>
                
              </tr>

      <?
    }
      ?>

      </table>
      <br>
      <br>



