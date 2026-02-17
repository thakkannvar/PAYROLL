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

if($oper=='employee')
{
      $q = strtolower($_GET["q"]);
     // echo"$q";
     if($q==' ')
     {
        $q='';
     }
     $q=trim($q);
     $query = mysql_query("select * from db_employeemaster WHERE lower(Name) LIKE '$q%'   order by id");
          while($r=mysql_fetch_array($query))
          {
            $id=$r['id'];
            $Name=$r['Name'];
            echo"$id-$Name\n";
          }

}
     ?>
     <?



















    if($oper=='viewreport2')
{
       $fromdate=$_REQUEST['fromdate'];
       $fromdate=date('Y-m-d',strtotime($fromdate));
       $todate=$_REQUEST['todate'];
       $todate=date('Y-m-d',strtotime($todate));
         $employee=$_REQUEST['employee'];
        $employee1 =explode('-',  $employee);
        $emp1=$employee1[0];
        $emp2=$employee1[1];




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
                <th colspan="10" style="border: none;margin: none;"><h1>OUT PASS REPORT </h1></th>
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
                
 <tr><td colspan="24" align="center">From Date: <? echo date('d-m-Y',strtotime($fromdate));?> / To Date: <? echo date('d-m-Y',strtotime($todate));?></td></tr>
                  
                
           <tr  border="1">
                <th>Employee Name</th>
                <th > Date</th>
		        <th >In-Time</th>
                <th>Out-Time</th>
                <th >work</th>
                <th >Total Hours </th>
                
            </tr>
        </thead>

        <?
	
	
           
    $sql1=mysql_query("select * from db_outpass where date>='$fromdate' and date<='$todate' and emp_id='$emp1' ");      
      $num1=mysql_num_rows($sql1);
	
      if($num1 > 0)
      {
      while($r=mysql_fetch_array($sql1))
      {
         
                $emp_id=$r['emp_id'];
                 $work=$r['work'];
                 $intime=$r['intime'];
                 $outtime=$r['outtime'];
                 $totalhours=$r['totalhours'];
                 $date=$r['date'];
                 $date=date('d-m-Y',strtotime($date));




   $sql2=mysql_query("select * from db_employeemaster where id='$emp_id'");      
      $num1=mysql_num_rows($sql2);
      while($r2=mysql_fetch_array($sql2))
      {
         
                $Name=$r2['Name'];
            

  
 
        

?>
               <tr>
                <td style="text-align:left"><? echo $Name; ?></td>
	      	<td style="text-align:center"><? echo $date; ?></td>
                <td style="text-align:center"><? echo $intime; ?></td>
                <td style="text-align:center"><? echo $outtime; ?></td>
                <td style="text-align:center"><? echo $work; ?></td>
                <td style="text-align:center"><? echo $totalhours; ?></td>
                
              </tr>
                <?php
                $i++;

}
      
        
      }
  }
   ?>
              
 </table>
      <?
    }
  


    else if($oper=='viewreport1')
{
       $fromdate=$_REQUEST['fromdate'];
       $fromdate=date('Y-m-d',strtotime($fromdate));
       $todate=$_REQUEST['todate'];
       $todate=date('Y-m-d',strtotime($todate));
       $employee=$_REQUEST['employee'];
        $employee1 =explode('-',  $employee);
        $emp1=$employee1[0];
        $emp2=$employee1[1];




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
                <th colspan="10" style="border: none;margin: none;"><h1>OUT PASS REPORT </h1></th>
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
                
                  
          <tr><td colspan="24" align="center">From Date: <? echo date('d-m-Y',strtotime($fromdate));?> / To Date: <? echo date('d-m-Y',strtotime($todate));?></td></tr>
                  
                
           <tr  border="1">
                <th>Employee Name</th>
                <th > Date</th>
                <th >In-Time</th>
                <th>Out-Time</th>
                <th >work</th>
                <th >Total Hours </th>
                
            </tr>
        </thead>

        <?
    
    
           
    $sql1=mysql_query("select * from db_outpass where date>='$fromdate' and date<='$todate' ");

      $num1=mysql_num_rows($sql1);
    
      if($num1 > 0)
      {
      while($r=mysql_fetch_array($sql1))
      {
         
                $emp_id=$r['emp_id'];
                 $work=$r['work'];
                 $intime=$r['intime'];
                 $outtime=$r['outtime'];
                 $totalhours=$r['totalhours'];
                 $date=$r['date'];
                 $date=date('d-m-Y',strtotime($date));




   $sql2=mysql_query("select * from db_employeemaster where id='$emp_id'");      
      $num1=mysql_num_rows($sql2);
      while($r2=mysql_fetch_array($sql2))
      {
         
                $Name=$r2['Name'];
          

  
 
        

?>
               <tr>
                <td style="text-align:left"><? echo $Name; ?></td>
            <td style="text-align:center"><? echo $date; ?></td>
                <td style="text-align:center"><? echo $intime; ?></td>
                <td style="text-align:center"><? echo $outtime; ?></td>
                <td style="text-align:center"><? echo $work; ?></td>
                <td style="text-align:center"><? echo $totalhours; ?></td>
                
              </tr>
                <?php
                $i++;

}
      
        
      }
        }
   ?>
              
 </table>
      <?
    }


   
  

           

        
 

