<?php
 if(!isset($_SESSION))
		{
				session_start();
    	}

             require_once("dbconnPostgres.php");
header("Content-Type: text/html; charset=utf-8");

                 $d=$_SESSION['dmy'];
                  $dr=$_SESSION['daterev'];
                  $c=$_SESSION['company'];
               $oper=$_REQUEST['oper'];



    if($oper=='masterroll')
    {
             $i=1;


           ?>
           <style>

             @media screen {
    div#footer_wrapper {
      display: none;
    }
  }

  @media print {
    tfoot { visibility: hidden; }

    div#footer_wrapper {
      margin: 0px 2px 0px 7px;
      position: fixed;
      bottom: 0;
    }

    div#footer_content {
      font-weight: bold;
    }

     table tr td{
    border-bottom: 1px solid #000;
     border-right: 1px solid #000;

  }
  }

  table tr td{
    border-bottom: 1px solid #000;
     border-right: 1px solid #000;

  }

        </style>

            <div  style="margin-left:30px;">  <?
      ?> <table  width="1100px" style="font-size:8pt;font-family:Calibri; margin: auto;" cellpadding="1px" cellspacing="0px";>  <?

        ?>

        <thead>
        <th>        <tr><td style="font-size:20px;width:900px;text-align: center; border: 1px solid #000;"  align="center" colspan="40"><b>POLYHYDRON SYSTEMS PRIVATE LIMITED </b><br>Muster roll for the Month :<?php echo $d?> </td></tr><?

            ?>


              <tr><td style="width:30px;border-left:1px solid #000;"><b>Sr No.</b></td>
              <td style="width:30px;"><b>Emp Id.</b></td>
              <td style="width:120px;"><b>Name.</b></td>
              <td style="width:26px;text-align: center;"><b>1</b></td>
              <td style="width:26px;text-align: center;"><b>2</b></td>
              <td style="width:26px;text-align: center;"><b>3</b></td>
              <td style="width:26px;text-align: center;"><b>4</b></td>
              <td style="width:26px;text-align: center;"><b>5</b></td>
              <td style="width:26px;text-align: center;"><b>6</b></td>
              <td style="width:26px;text-align: center;"><b>7</b></td>
              <td style="width:26px;text-align: center;"><b>8</b></td>
              <td style="width:26px;text-align: center;"><b>9</b></td>
              <td style="width:26px;text-align: center;"><b>10</b></td>
              <td style="width:26px;text-align: center;"><b>11</b></td>
              <td style="width:26px;text-align: center;"><b>12</b></td>
              <td style="width:26px;text-align: center;"><b>13</b></td>
              <td style="width:26px;text-align: center;"><b>14</b></td>
              <td style="width:26px;text-align: center;"><b>15</b></td>
              <td style="width:26px;text-align: center;"><b>16</b></td>
              <td style="width:26px;text-align: center;"><b>17</b></td>
              <td style="width:26px;text-align: center;"><b>18</b></td>
              <td style="width:26px;text-align: center;"><b>19</b></td>
              <td style="width:26px;text-align: center;"><b>20</b></td>
              <td style="width:26px;text-align: center;"><b>21</b></td>
              <td style="width:26px;text-align: center;"><b>22</b></td>
              <td style="width:26px;text-align: center;"><b>23</b></td>
              <td style="width:26px;text-align: center;"><b>24</b></td>
              <td style="width:26px;text-align: center;"><b>25</b></td>
              <td style="width:26px;text-align: center;"><b>26</b></td>
              <td style="width:26px;text-align: center;"><b>27</b></td>
              <td style="width:26px;text-align: center;"><b>28</b></td>
              <td style="width:26px;text-align: center;"><b>29</b></td>
              <td style="width:26px;text-align: center;"><b>30</b></td>
              <td style="width:26px;text-align: center;"><b>31</b></td>
               <td style="width:30px;text-align: center;"><b>Present</b></td>
              <td style="width:30px;text-align: center;"><b>Absent</b></td>
              <td style="width:30px;text-align: center;"><b>Leave</b></td>
              <td style="width:30px;text-align: center;"><b>Holiday</b></td>
              <td style="width:30px;text-align: center;"><b>Tour</b></td>
              <td style="width:30px;text-align: center;"><b>Total</b></td>

              </tr>
              </th>
              </thead>
              <tbody class="footer_wrapper" >
              <?

       $result=pg_query("SELECT * FROM  temp_musterroll where eid!='000' and eid!='' and ddate='$dr' order by eid ASC;");



        $i=1;
        while($row=pg_fetch_array($result)){
                  $eid=$row['eid'];
            $result1=pg_query("SELECT * FROM  db_monthlywage1 where eid='$eid' and  cmonth='$d';");
          while($row1=pg_fetch_array($result1)){
              ?><tr><td style="width:30px;border-left:1px solid #000;"><?php echo $i;?> </td>
              <td style="width:30px;"><?php echo $row['eid'];?> </td>
              <td style="width:120px;">&nbsp;<?php echo $row['ename'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d1'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d2'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d3'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d4'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d5'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d6'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d7'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d8'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d9'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d10'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d11'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d12'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d13'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d14'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d15'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d16'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d17'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d18'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d19'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d20'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d21'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d22'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d23'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d24'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d25'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d26'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d27'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d28'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d29'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d30'];?> </td>
              <td style="width:26px;text-align: center;"><?php echo $row['d31'];?> </td>
              <td style="width:30px;text-align: right; padding-right: 5px;"><?php echo number_format($row1['present'],2);?> </td>
              <td style="width:30px;text-align: right; padding-right: 5px;"><?php echo number_format($row1['absent'],2);?> </td>
              <td style="width:30px;text-align: right; padding-right: 5px;"><?php echo number_format($row1['leave'],2);?> </td>
              <td style="width:30px;text-align: right; padding-right: 5px;"><?php echo number_format($row1['holiday'],2);?> </td>
              <td style="width:30px;text-align: right; padding-right: 5px;"><?php echo number_format($row1['tour'],2);?> </td>
              <td style="width:30px;text-align: right; padding-right: 5px;"><?php echo number_format($row1['tour']+$row1['present']+$row1['absent']+$row1['leave']+$row1['holiday'],2);?> </td>
              </tr>
               </tbody>  <?


             $i++;
       }
       }




 ?> </table> <?
          ?> </div>  <?

 }


 ?>
