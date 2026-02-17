<?php
  if(!isset($_SESSION))
    {
        session_start();
                //ob_start();
      }
      
       // $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $fnyear=$year+1;
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $month_in_short=date("M", $date2);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

        $monthsql=$month_in_num."/".$year;
        $displaymonth=$month_in_short."-".$year;
        include('dbconnection.php');
?>
<style>
.tablereport
{
  border: 1px solid;
  border-collapse: collapse;
}
.tablereport td,th
{
  border:1px solid;
  width: 6%;

}
.export
{
    border: none;

}
.tablereport tr:hover
{
    background-color:#dbeaf9;;

}
@media print{
   .noprint{
       display:none;
   }
</style>

<style type="text/css">


           tr:hover
           {
                    background-color:#C4E1FF;
           }

      </style>
      
<script type="text/javascript">
   var tmp;
function strip(html) {
  tmp = document.createElement("DIV");
  tmp.innerHTML = html;
  console.log(tmp.innerText);
  console.log(tmp.textContent);

  return tmp.textContent || tmp.innerText || "";
}

var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,',
    template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>',
    base64 = function(s) {
      return window.btoa(unescape(encodeURIComponent(s)))
    },
    format = function(s, c) {
      return s.replace(/{(\w+)}/g, function(m, p) {
        return c[p];
      })
    }
  return function(table, name, filename) {
    if (!table.nodeType)
      table = $('#'+table).clone();

      var hyperLinks = table.find('a');
    for (i = 0; i < hyperLinks.length; i++) {

          var sp1 = document.createElement("span");
          var sp1_content = document.createTextNode($(hyperLinks[i]).text());
          sp1.appendChild(sp1_content);
          var sp2 = hyperLinks[i];
          var parentDiv = sp2.parentNode;
          parentDiv.replaceChild(sp1, sp2);
      }

      var ctx = {
        worksheet: name || 'Worksheet',
        table: table[0].innerHTML
      }


    document.getElementById("dlink").href = uri + base64(format(template, ctx));
    document.getElementById("dlink").download = filename;
    document.getElementById("dlink").click();

  }
})()
</script>
<script type="text/javascript" src="js/jquery.min.js"></script>
<a id="dlink" style="display:none;"></a>
   <input type="button" onclick="tableToExcel('alltable','name', 'misreport.xls')" value="Export to Excel" >
<table cellpadding="0" class="tablereport" style="font-family: verdana;font-size: 12; width: 90%" cellspacing="0" align='center' id="alltable" name="alltable">
<thead>
          
        <!--   <tr class="">
           <input type="button" onclick="tableToExcel('alltable','name', 'misreport.xls')" value="Export to Excel" >
           <!-- <input type="button" onclick="tableToExcel('maketable', 'W3C Example Table')" value="Export to Excel" class="button" > </tr> --><br><br>
        <!--   <tr class="">
              <td colspan="7" ><h2>Bank Details</h2></td>
          </tr> -->
</thead>
<tbody>

<tr>
<!--<th>SI No. </th> -->
<th style="text-align: center;width:10.69%;">Sr No.</th>
<th style="text-align: center;width:6.69%;">ID</th>
<th style="text-align: center;width:7.69%;">Name</th>
<th style="text-align: center;width:6.69%;">Branch</th>
<th style="text-align: center;width:7.69%;">Account No</th>
<th style="text-align: center;width:6.69%;">Bank Name</th>
<th style="text-align: center;width:7.69%;">Left Date</th>

</tr>
<?php

$sql=mysql_query("select * from db_employeemaster where (LeftDate is not null or LeftDate!='0000-00-00')");
$num=mysql_num_rows($sql);
if($num>0)
{
    $i=1;
    while($row=mysql_fetch_array($sql))
    {
        $id=$row["id"];
        $name=$row["Name"];
        $branch=$row["BranchName"];
        $acc_no=$row["Bank_AccountNo"];
        $bank=$row["BankName"];
        $leftdate=$row["LeftDate"];
          $leftdate=date('d-m-Y',strtotime($leftdate));




?>
        <tr>
            <?
        if($leftdate!='01-01-1970')
        {
        ?>
          <!--<td  style="text-align: center;height: 23px;"><?php echo $k ?></td>-->
          <td title='Sr No.' style="text-align: center;height: 23px;width:10.69%;padding:3px;"><?php echo $i; ?></td>
          <td title='ID' style="text-align: center;height: 25px;width:6.69%;padding:3px;"><?php echo $id; ?></td>
          <td title='Name' style="text-align: left;height: 25px;width:7.69%;padding:3px;"><?php echo $name; ?></td>
          <td title='Branch' style="text-align: center;height: 25px;width:6.69%;padding:3px;"><?php echo $branch; ?></td>
          <td title='Account No' style="text-align: left;height: 25px;width:7.69%;padding:3px;"><?php echo $acc_no; ?></td>
          <td title='Bank Name' style="text-align: center;height: 25px;width:6.69%;padding:3px;"><?php echo $bank; ?></td>
          <td title='Left Date' style="text-align: left;height: 25px;width:7.69%;padding:3px;"><?php echo $leftdate; ?></td>
       <?
      }
             $i++;
     }
             ?>
              </tr>

      </tbody>
      </table>
       <?
   }
   ?>
    
  
