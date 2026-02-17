<?php
	    if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }


        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
      // $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);

        $monthsql=$month_in_num."/".$year;
        $datesql=$year."-".$month_in_num."-"."01";

     include('dbconnection.php');
     include('paging.php');
     $PMTMP=$_REQUEST['status'];
     $branch=$_REQUEST['branch'];
     $flag=$_REQUEST['flag'];

     if($month=="January" || $month=="February" || $month=="March")
      {
         $jjfornextyeardata=1;

      }
     ?>
         <style>
         tr:hover { background: #66FFFF; }
      .bordertopright
      {
       border-top: 1px solid;
       border-right: 1px solid;
       font-size: 14px;
       text-align: left;

       height: 25px;
      }
      .*{
        font-family: Verdana;
      }

      .bordertopright1
      {
       border-top: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: right;
      }
      .bordertopright2
      {
       border-top: 1px solid;
       border-right: 1px solid;
       font-size: 12px;
       text-align: right;
       width: 70px;
      }
      .firstcell
      {
        border-top:1px solid;
        border-left:1px solid;
        border-right:1px solid;
      }
      .maintable
      {
         width:auto;
         margin:auto 0;
         font-family:Calibri;
         font-size=12px;
         empty-cells:show;
      }
      .maintable td
      {
        font-size:12px;
        padding:0px;
      }
       .allborder1
    {
     border: none;
     padding: 0px;
    }
     .allborder
    {
     border: 1px dotted;
     font-size: 8px;
     padding: 0px;
     font-size: 9pt;
    height: 18px;
    }

         </style>

<div>
     <!-- <h3 align="center" style="font-family: Times New Roman">SALES REGISTER FROM </h3>  -->
     <table class='maintable' border=0 cellspacing=0  id="table2" style="border:solid 1px;margin:0 auto">
     <thead>
     <tr>
     <th class='allborder1' colspan="16" style="text-align: center;"><h1><? echo $company_name;?></h1></th>
     </tr>
     <tr>

       <?
              if($month=="April" || $month=="May" || $month=="June" || $month=="July" || $month=="August" || $month=="September" || $month=="October" || $month=="November" || $month=="December")
            {


     ?>
            <th class='allborder1' colspan="16" style="text-align: center;">STATEMENT OF PROFESSIONAL TAX FOR THE YEAR:<? $py=$year;$py1=$year+1; echo "April/".$py."-". "March/".$py1; ?></th>
      <?
            }
            else
            {

     ?>
            <th class='allborder1' colspan="16" style="text-align: center;">STATEMENT OF PROFESSIONAL TAX FOR THE YEAR:<? $py=$year-1;$py1=$year; echo "April/".$py."-". "March".$py1; ?></th>
      <?
            }
     ?>

     </tr>
     <tr>
     <th class='allborder'>SL NO</th>
     <th class='allborder'>Id</th>
     <th class='allborder'>Name of the Employee</th>
     <th class='allborder'  style="">APR</th>
     <th class='allborder'  style="">MAY</th>
     <th class='allborder'  style="">JUN</th>
     <th class='allborder'  style="">JUL</th>
     <th class='allborder'  style="">AUG</th>
     <th class='allborder'  style="">SEP</th>
     <th class='allborder'  style="">OCT</th>
     <th class='allborder'  style="">NOV</th>
     <th class='allborder'  style="">DEC</th>
     <th class='allborder'  style="">JAN</th>
     <th class='allborder'  style="">FEB</th>
     <th class='allborder'  style="">MAR</th>
     <th class='allborder'  style="">GRAND TOTAL</th>
     </tr>
        <?if($jjfornextyeardata!=1)
        {
        ?>
     <tr>

                <th  class='allborder' style=""> </th>
                <th class='allborder'  style=""></th>
                <th class='allborder'  style=""></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""><? echo $year+1;?></th>
                <th class='allborder'  style=""><? echo $year+1;?></th>
                <th class='allborder'  style=""><? echo $year+1;?></th>
                <th class='allborder'  style=""></th>

     </tr>
     <?php
     }
     else
     {
        $py=$year-1;
       ?>
     <tr>

                <th  class='allborder' style=""> </th>
                <th class='allborder'  style=""></th>
                <th class='allborder'  style=""></th>
                <th class='allborder'  style=""><? echo $py;?></th>
                <th class='allborder'  style=""><? echo $py;?></th>
                <th class='allborder'  style=""><? echo $py;?></th>
                <th class='allborder'  style=""><? echo $py;?></th>
                <th class='allborder'  style=""><? echo $py;?></th>
                <th class='allborder'  style=""><? echo $py;?></th>
                <th class='allborder'  style=""><? echo $py;?></th>
                <th class='allborder'  style=""><? echo $py;?></th>
                <th class='allborder'  style=""><? echo $py;?></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""><? echo $year;?></th>
                <th class='allborder'  style=""></th>

     </tr>
     <?php
     }
     ?>
        </thead>

  <?



                    if($user=='PMT')
                    {
                      $db_name1="payroll".$year;
                      $db_name="payroll".$year;
                    }
                    else
                    {
                       $db_name1="payroll".$year."_tmp";
                      $db_name="payroll".$year."_tmp";
                    }

                     $link1 = mysql_select_db($db_name1);

                	if(!$link1)
                	{
                		$year=$year-1;
                	}

                      if($user=='PMT')
                    {
                      $db_name2="payroll".$year;

                    }
                    else
                    {
                       $db_name2="payroll".$year."_tmp";

                    }
//echo "SELECT * FROM payroll$year.annualbonus a, payroll$year.db_employeemaster c   WHERE a.id=c.id GROUP BY a.id<br/>";
 $sql81=mysql_query("SELECT * FROM $db_name2.annualbonus a, $db_name2.db_employeemaster c   WHERE a.id=c.id and c.Status='$user' GROUP BY a.id");//Take result from current year if u logined from apr to mar
 $num81=mysql_num_rows($sql81);
 if($num81>0)
 {
     $i=0;
     $grand_newtax1=0;
     $grand_newtax2=0;
     $grand_newtax3=0;
     $grand_newtax4=0;
     $grand_newtax5=0;
     $grand_newtax6=0;
     $grand_newtax7=0;
     $grand_newtax8=0;
     $grand_newtax9=0;
     $grand_newtax10=0;
     $grand_newtax11=0;
     $grand_newtax12=0;

     $bonus1=0;
     $bonus2=0;
     $bonus3=0;
     $bonus4=0;
     $bonus5=0;
     $bonus6=0;
     $bonus7=0;
     $bonus8=0;
     $bonus9=0;
     $bonus10=0;
     $bonus11=0;
     $bonus12=0;

     $grand_taxpaid1=0;
     $grand_taxpaid2=0;
     $grand_taxpaid3=0;
     $grand_taxpaid4=0;
     $grand_taxpaid5=0;
     $grand_taxpaid6=0;
     $grand_taxpaid7=0;
     $grand_taxpaid8=0;
     $grand_taxpaid9=0;
     $grand_taxpaid10=0;
     $grand_taxpaid11=0;
     $grand_taxpaid12=0;

     $grand_taxtopay1=0;
     $grand_taxtopay2=0;
     $grand_taxtopay3=0;
     $grand_taxtopay4=0;
     $grand_taxtopay5=0;
     $grand_taxtopay6=0;
     $grand_taxtopay7=0;
     $grand_taxtopay8=0;
     $grand_taxtopay9=0;
     $grand_taxtopay10=0;
     $grand_taxtopay11=0;
     $grand_taxtopay12=0;

     $grand_newtax_rowtotal=0;
     $grand_taxpaid_rowtotal=0;
     $grand_taxtopay_rowtotal=0;

     mysql_query("delete from $db_name2.taxtopay");  //Deleting the old "tax to pay" amount

    while($row81=mysql_fetch_array($sql81))
    {
               if($jjfornextyeardata==1)
               {
                 $id1=$row81['id'];
                 $pastyear=$year-1;
                // echo "select * from payroll$year.annualbonus where id='$id1'<br/>";
                 $q1=mysql_query("select * from $db_name2.annualbonus where id='$id1'");
                 $rs1=mysql_fetch_array($q1);

                $M1=number_format((float)$rs1['M1'], 2, '.', '');
                $M2=number_format((float)$rs1['M2'], 2, '.', '');
                $M3=number_format((float)$rs1['M3'], 2, '.', '');
                $M4=number_format((float)$rs1['M4'], 2, '.', '');
                $M5=number_format((float)$rs1['M5'], 2, '.', '');
                $M6=number_format((float)$rs1['M6'], 2, '.', '');
                $M7=number_format((float)$rs1['M7'], 2, '.', '');
                $M8=number_format((float)$rs1['M8'], 2, '.', '');
                $M9=number_format((float)$rs1['M9'], 2, '.', '');
                //TAX
                $P1=$rs1['P1'];
                $P2=$rs1['P2'];
                $P3=$rs1['P3'];
                $P4=$rs1['P4'];
                $P5=$rs1['P5'];
                $P6=$rs1['P6'];
                $P7=$rs1['P7'];
                $P8=$rs1['P8'];
                $P9=$rs1['P9'];
               }
                else
                {
                  $M1=number_format((float)$row81['M1'], 2, '.', '');
                //$M1=$row81['M1'];
                $M2=number_format((float)$row81['M2'], 2, '.', '');
                $M3=number_format((float)$row81['M3'], 2, '.', '');
                $M4=number_format((float)$row81['M4'], 2, '.', '');
                $M5=number_format((float)$row81['M5'], 2, '.', '');
                $M6=number_format((float)$row81['M6'], 2, '.', '');
                $M7=number_format((float)$row81['M7'], 2, '.', '');
                $M8=number_format((float)$row81['M8'], 2, '.', '');
                $M9=number_format((float)$row81['M9'], 2, '.', '');
                //TAX
                $P1=$row81['P1'];
                $P2=$row81['P2'];
                $P3=$row81['P3'];
                $P4=$row81['P4'];
                $P5=$row81['P5'];
                $P6=$row81['P6'];
                $P7=$row81['P7'];
                $P8=$row81['P8'];
                $P9=$row81['P9'];
                }
                //echo "---id= $id1 <br/>";

                $i++;
                $count_month=0;
                $id=$row81['id'];
                $name=$row81['Name'];



                $M10=number_format((float)$row81['M10'], 2, '.', '');
                //echo "M10=$M10<br/>";
                $M11=number_format((float)$row81['M11'], 2, '.', '');
                $M12=number_format((float)$row81['M12'], 2, '.', '');

                if($M1>0)
                {
                  $count_month++;
                }
                if($M2>0)
                {
                  $count_month++;
                }
                if($M3>0)
                {
                  $count_month++;
                }
                if($M4>0)
                {
                  $count_month++;
                }
                if($M5>0)
                {
                  $count_month++;
                }
                if($M6>0)
                {
                  $count_month++;
                }
                if($M7>0)
                {
                  $count_month++;
                }
                if($M8>0)
                {
                  $count_month++;
                }
                if($M9>0)
                {
                  $count_month++;
                }
                if($M10>0)
                {
                  $count_month++;
                }
                if($M11>0)
                {
                  $count_month++;
                }
                if($M12>0)
                {
                  $count_month++;
                }


                $TempBonus=$row81['TempBonus'];

                $total_M1_M12=$M1+$M2+$M3+$M4+$M5+$M6+$M7+$M8+$M9+$M10+$M11+$M12;

                //values of NEW TAX row
                $Pd1=$row81['Pd1'];
                //echo  $Pd1."--Pd1";
                $Pd2=$row81['Pd2'];
                $Pd3=$row81['Pd3'];
                $Pd4=$row81['Pd4'];
                $Pd5=$row81['Pd5'];
                $Pd6=$row81['Pd6'];
                $Pd7=$row81['Pd7'];
                $Pd8=$row81['Pd8'];
                $Pd9=$row81['Pd9'];
                $Pd10=$row81['Pd10'];
                $Pd11=$row81['Pd11'];
                $Pd12=$row81['Pd12'];


             //values of TAX PAID row

                $P10=$row81['P10'];
                $P11=$row81['P11'];
                $P12=$row81['P12'];
                $P1_12_total=$P1+$P2+$P3+$P4+$P5+$P6+$P7+$P8+$P9+$P10+$P11+$P12;


                if($M1>0)
                {
                  $M_TempBonus1=$TempBonus;
                }
                else
                {
                   $M_TempBonus1=0;
                }
                  if($M2>0)
                {
                  $M_TempBonus2=$TempBonus;
                }
                else
                {
                   $M_TempBonus2=0;
                }
                  if($M3>0)
                {
                  $M_TempBonus3=$TempBonus;
                }
                else
                {
                   $M_TempBonus3=0;
                }
                  if($M4>0)
                {
                  $M_TempBonus4=$TempBonus;
                }
                else
                {
                   $M_TempBonus4=0;
                }
                  if($M5>0)
                {
                  $M_TempBonus5=$TempBonus;
                }
                else
                {
                   $M_TempBonus5=0;
                }
                  if($M6>0)
                {
                  $M_TempBonus6=$TempBonus;
                }
                else
                {
                   $M_TempBonus6=0;
                }
                  if($M7>0)
                {
                  $M_TempBonus7=$TempBonus;
                }
                else
                {
                   $M_TempBonus7=0;
                }
                  if($M8>0)
                {
                  $M_TempBonus8=$TempBonus;
                }
                else
                {
                   $M_TempBonus8=0;
                }
                  if($M9>0)
                {
                  $M_TempBonus9=$TempBonus;
                }
                else
                {
                   $M_TempBonus9=0;
                }
                  if($M10>0)
                {
                  $M_TempBonus10=$TempBonus;
                }
                else
                {
                   $M_TempBonus10=0;
                }
                  if($M11>0)
                {
                  $M_TempBonus11=$TempBonus;
                }
                else
                {
                   $M_TempBonus11=0;
                }
                    if($M12>0)
                {
                  $M_TempBonus12=$TempBonus;
                }
                else
                {
                   $M_TempBonus12=0;
                }

                $total_M_TempBonus=$M_TempBonus1+$M_TempBonus2+$M_TempBonus3+$M_TempBonus4+$M_TempBonus5+$M_TempBonus6+$M_TempBonus7+$M_TempBonus8+$M_TempBonus9+$M_TempBonus10+$M_TempBonus11+$M_TempBonus12;
                //values of before NEW TAX row
                $row1_21=$M_TempBonus1+$M1;
                $row1_22=$M_TempBonus2+$M2;
                $row1_23=$M_TempBonus3+$M3;
                $row1_24=$M_TempBonus4+$M4;
                $row1_25=$M_TempBonus5+$M5;
                $row1_26=$M_TempBonus6+$M6;
                $row1_27=$M_TempBonus7+$M7;
                $row1_28=$M_TempBonus8+$M8;
                $row1_29=$M_TempBonus9+$M9;
                $row1_210=$M_TempBonus10+$M10;
                $row1_211=$M_TempBonus11+$M11;
                $row1_212=$M_TempBonus12+$M12;



             //values of TAX PAY
                if($Pd1-$P1<0){$Tax_to_pay1=0;}else{$Tax_to_pay1=abs($Pd1-$P1);}//abs($Pd1-$P1);
                if($Pd2-$P2<0){$Tax_to_pay2=0;}else{$Tax_to_pay2=abs($Pd2-$P2);}
                if($Pd3-$P3<0){$Tax_to_pay3=0;}else{$Tax_to_pay3=abs($Pd3-$P3);}//abs($Pd3-$P3);
                if($Pd4-$P4<0){$Tax_to_pay4=0;}else{$Tax_to_pay4=abs($Pd4-$P4);}
                if($Pd5-$P5<0){$Tax_to_pay5=0;}else{$Tax_to_pay5=abs($Pd5-$P5);}
                if($Pd6-$P6<0){$Tax_to_pay6=0;}else{$Tax_to_pay6=abs($Pd6-$P6);}
                if($Pd7-$P7<0){$Tax_to_pay7=0;}else{$Tax_to_pay7=abs($Pd7-$P7);}
                if($Pd8-$P8<0){$Tax_to_pay8=0;}else{$Tax_to_pay8=abs($Pd8-$P8);}
                if($Pd9-$P9<0){$Tax_to_pay9=0;}else{$Tax_to_pay9=abs($Pd9-$P9);}
                if($Pd10-$P10<0){$Tax_to_pay10=0;}else{$Tax_to_pay10=abs($Pd10-$P10);}
                if($Pd11-$P11<0){$Tax_to_pay11=0;}else{$Tax_to_pay11=abs($Pd11-$P11);}
                if($Pd12-$P12<0){$Tax_to_pay12=0;}else{$Tax_to_pay12=abs($Pd12-$P12);}

                $Tax_pay1_pay12=$Tax_to_pay1+$Tax_to_pay2+$Tax_to_pay3+$Tax_to_pay4+$Tax_to_pay5+$Tax_to_pay6+$Tax_to_pay7+$Tax_to_pay8+$Tax_to_pay9+$Tax_to_pay10+$Tax_to_pay11+$Tax_to_pay12;


             $grand_newtax1=$grand_newtax1+$Pd1;
             $grand_newtax2=$grand_newtax2+$Pd2;
             $grand_newtax3=$grand_newtax3+$Pd3;
             $grand_newtax4=$grand_newtax4+$Pd4;
             $grand_newtax5=$grand_newtax5+$Pd5;
             $grand_newtax6=$grand_newtax6+$Pd6;
             $grand_newtax7=$grand_newtax7+$Pd7;
             $grand_newtax8=$grand_newtax8+$Pd8;
             $grand_newtax9=$grand_newtax9+$Pd9;
             $grand_newtax10=$grand_newtax10+$Pd10;
             $grand_newtax11=$grand_newtax11+$Pd11;
             $grand_newtax12=$grand_newtax12+$Pd12;

             $grand_taxpaid1=$grand_taxpaid1+$P1;
             $grand_taxpaid2=$grand_taxpaid2+$P2;
             $grand_taxpaid3=$grand_taxpaid3+$P3;
             $grand_taxpaid4=$grand_taxpaid4+$P4;
             $grand_taxpaid5=$grand_taxpaid5+$P5;
             $grand_taxpaid6=$grand_taxpaid6+$P6;
             $grand_taxpaid7=$grand_taxpaid7+$P7;
             $grand_taxpaid8=$grand_taxpaid8+$P8;
             $grand_taxpaid9=$grand_taxpaid9+$P9;
             $grand_taxpaid10=$grand_taxpaid10+$P10;
             $grand_taxpaid11=$grand_taxpaid11+$P11;
             $grand_taxpaid12=$grand_taxpaid12+$P12;

             $grand_taxtopay1=$grand_taxtopay1+$Tax_to_pay1;
             $grand_taxtopay2=$grand_taxtopay2+$Tax_to_pay2;
             $grand_taxtopay3=$grand_taxtopay3+$Tax_to_pay3;
             $grand_taxtopay4=$grand_taxtopay4+$Tax_to_pay4;
             $grand_taxtopay5=$grand_taxtopay5+$Tax_to_pay5;
             $grand_taxtopay6=$grand_taxtopay6+$Tax_to_pay6;
             $grand_taxtopay7=$grand_taxtopay7+$Tax_to_pay7;
             $grand_taxtopay8=$grand_taxtopay8+$Tax_to_pay8;
             $grand_taxtopay9=$grand_taxtopay9+$Tax_to_pay9;
             $grand_taxtopay10=$grand_taxtopay10+$Tax_to_pay10;
             $grand_taxtopay11=$grand_taxtopay11+$Tax_to_pay11;
             $grand_taxtopay12=$grand_taxtopay12+$Tax_to_pay12;

             $grand_newtax_rowtotal=$grand_newtax_rowtotal+$Pd_total;
             $grand_taxpaid_rowtotal=$grand_taxpaid_rowtotal+$P1_12_total;
             $grand_taxtopay_rowtotal=$grand_taxtopay_rowtotal+$Tax_pay1_pay12;

             $bonus1=$bonus1+$M_TempBonus1;
             $bonus2=$bonus2+$M_TempBonus2;
             $bonus3=$bonus3+$M_TempBonus3;
             $bonus4=$bonus4+$M_TempBonus4;
             $bonus5=$bonus5+$M_TempBonus5;
             $bonus6=$bonus6+$M_TempBonus6;
             $bonus7=$bonus7+$M_TempBonus7;
             $bonus8=$bonus8+$M_TempBonus8;
             $bonus9=$bonus9+$M_TempBonus9;
             $bonus10=$bonus10+$M_TempBonus10;
             $bonus11=$bonus11+$M_TempBonus11;
             $bonus12=$bonus12+$M_TempBonus12;

             $total_M1_M12=number_format((float)$total_M1_M12, 2, '.', '');
        ?>
      <tr>
                       <td class='bordertopright' style="padding-left: 2px; "><? echo $i ;?></td>
                       <td class='bordertopright' style="padding-left: 2px; "><? echo $id;?></td>
                       <td class='bordertopright' style="padding-left: 2px;width: 200px;"><? echo $name;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $M1;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $M2;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $M3;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $M4;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $M5;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $M6;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $M7;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $M8 ;?></td>
                       <td class='bordertopright1' style="text-align:center"><? echo $M9;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $M10;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $M11;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $M12;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $total_M1_M12;?></td>
      </tr>
       <?php
               //echo "select BonusAmount from annualbonusregister where id='$id'<br/>";
               $sqllast=mysql_query("select BonusAmount from annualbonusregister where id='$id'");
               $lastrow=mysql_fetch_array($sqllast);
               $bonuslast=$lastrow['BonusAmount'];
               if($count_month!=0)
               {
               $M_TempBonus111=$bonuslast/$count_month;
               }
              // $M_TempBonus111=round($M_TempBonus111);
               $M_TempBonus111=number_format((float)$M_TempBonus111, 2, '.', '');
               $M_TempBonus1=$M_TempBonus111;
               $M_TempBonus2=$M_TempBonus111;
               $M_TempBonus3=$M_TempBonus111;
               $M_TempBonus4=$M_TempBonus111;
               $M_TempBonus5=$M_TempBonus111;
               $M_TempBonus6=$M_TempBonus111;
               $M_TempBonus7=$M_TempBonus111;
               $M_TempBonus8=$M_TempBonus111;
               $M_TempBonus9=$M_TempBonus111;
               $M_TempBonus10=$M_TempBonus111;
               $M_TempBonus11=$M_TempBonus111;
               $M_TempBonus12=$M_TempBonus111;
               //echo "M1=$M1 <br/>";
                if($M1==0)
                {
                   $M_TempBonus1=0;
                }
                if($M2==0)
                {
                   $M_TempBonus2=0;
                }
                 if($M3==0)
                {
                   $M_TempBonus3=0;
                }
                 if($M4==0)
                {
                   $M_TempBonus4=0;
                }
                 if($M5==0)
                {
                   $M_TempBonus5=0;
                }
                if($M6==0)
                {
                   $M_TempBonus6=0;
                }
                 if($M7==0)
                {
                   $M_TempBonus7=0;
                }
               if($M8==0)
                {
                   $M_TempBonus8=0;
                }
                 if($M9==0)
                {
                   $M_TempBonus9=0;
                }
                 if($M10==0)
                {
                   $M_TempBonus10=0;
                }
                 if($M11==0)
                {
                   $M_TempBonus11=0;
                }
                 if($M12==0)
                {
                   $M_TempBonus12=0;
                }

                $row1_21=$M1+$M_TempBonus1;  //echo "$M1+$M_TempBonus1<br/>";
                $row1_22=$M2+$M_TempBonus2;
                $row1_23=$M3+$M_TempBonus3;
                $row1_24=$M4+$M_TempBonus4;
                $row1_25=$M5+$M_TempBonus5;
                $row1_26=$M6+$M_TempBonus6;
                $row1_27=$M7+$M_TempBonus7;
                $row1_28=$M8+$M_TempBonus8;
                $row1_29=$M9+$M_TempBonus9;
                $row1_210=$M10+$M_TempBonus10;
                $row1_211=$M11+$M_TempBonus11;
                $row1_212=$M12+$M_TempBonus12;

                $row1_21=number_format((float)$row1_21, 2, '.', '');
                $row1_22=number_format((float)$row1_22, 2, '.', '');
                $row1_23=number_format((float)$row1_23, 2, '.', '');
                $row1_24=number_format((float)$row1_24, 2, '.', '');
                $row1_25=number_format((float)$row1_25, 2, '.', '');
                $row1_26=number_format((float)$row1_26, 2, '.', '');
                $row1_27=number_format((float)$row1_27, 2, '.', '');
                $row1_28=number_format((float)$row1_28, 2, '.', '');
                $row1_29=number_format((float)$row1_29, 2, '.', '');
                $row1_210=number_format((float)$row1_210, 2, '.', '');
                $row1_211=number_format((float)$row1_211, 2, '.', '');
                $row1_212=number_format((float)$row1_212, 2, '.', '');


                $totalbonus=$total_M1_M12+$bonuslast;
                $totalbonus=number_format((float)$totalbonus, 2, '.', '');

       ?>
      <tr>                      <!-- indivisuals bonus  -->
                       <td class='bordertopright' style="padding-left: 2px; "></td>
                       <td class='bordertopright' style="padding-left: 2px; "></td>
                       <td class='bordertopright' style="padding-left: 2px;width: 200px;"></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $M_TempBonus1;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $M_TempBonus2;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $M_TempBonus3;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $M_TempBonus4;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $M_TempBonus5;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $M_TempBonus6;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $M_TempBonus7;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $M_TempBonus8 ;?></td>
                       <td class='bordertopright1' style="text-align:center"><? echo $M_TempBonus9;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $M_TempBonus10;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $M_TempBonus11;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $M_TempBonus12;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $bonuslast;?></td>
      </tr>
      <tr>                  <!-- Total of monthlywage + bonus -->
                       <td class='bordertopright' style="padding-left: 2px; "></td>
                       <td class='bordertopright' style="padding-left: 2px; "></td>
                       <td class='bordertopright' style="padding-left: 2px;width: 200px;"></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $row1_21;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $row1_22;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $row1_23;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $row1_24;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $row1_25;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $row1_26;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $row1_27;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $row1_28 ;?></td>
                       <td class='bordertopright1' style="text-align:center"><? echo $row1_29;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $row1_210;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $row1_211;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $row1_212;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><?php echo $totalbonus;?></td>
      </tr>
           <?php


                           $totalP1=$totalP1+$M_TempBonus1;
                           $totalP2=$totalP2+$M_TempBonus2;
                           $totalP3=$totalP3+$M_TempBonus3;
                           $totalP4=$totalP4+$M_TempBonus4;
                           $totalP5=$totalP5+$M_TempBonus5;
                           $totalP6=$totalP6+$M_TempBonus6;
                           $totalP7=$totalP7+$M_TempBonus7;
                           $totalP8=$totalP8+$M_TempBonus8;
                           $totalP9=$totalP9+$M_TempBonus9;
                           $totalP10=$totalP10+$M_TempBonus10;
                           $totalP11=$totalP11+$M_TempBonus11;
                           $totalP12=$totalP12+$M_TempBonus12;
                           $totalP1=number_format((float)$totalP1, 2, '.', '');
                           $totalP2=number_format((float)$totalP2, 2, '.', '');
                           $totalP3=number_format((float)$totalP3, 2, '.', '');
                           $totalP4=number_format((float)$totalP4, 2, '.', '');
                           $totalP5=number_format((float)$totalP5, 2, '.', '');
                           $totalP6=number_format((float)$totalP6, 2, '.', '');
                           $totalP7=number_format((float)$totalP7, 2, '.', '');
                           $totalP8=number_format((float)$totalP8, 2, '.', '');
                           $totalP9=number_format((float)$totalP9, 2, '.', '');
                           $totalP10=number_format((float)$totalP10, 2, '.', '');
                           $totalP11=number_format((float)$totalP11, 2, '.', '');
                           $totalP12=number_format((float)$totalP12, 2, '.', '');

                      //echo "if($P1  && $row1_21 ) ";        //200   27000   --based on this values new tax and tax to pay will be calculated.

                      if($P1==""){ $P1=0; }
                      if($P2==""){ $P2=0; }
                      if($P3==""){ $P3=0; }
                      if($P4==""){ $P4=0; }
                      if($P5==""){ $P5=0; }
                      if($P6==""){ $P6=0; }
                      if($P7==""){ $P7=0; }
                      if($P8==""){ $P8=0; }
                      if($P9==""){ $P9=0; }
                      if($P10==""){ $P10=0; }
                      if($P11==""){ $P11=0; }
                      if($P12==""){ $P12=0; }

                       if($P1==0 && $row1_21<10000)
                      {
                         $Pd1=0;
                         $TP1=0;      ///showing tax to pay
                      }
                     else if($P1==0 && $row1_21>10000 && $row1_21<=14999)
                      {

                        if($datesql<'2015-04-01')
                        {
                        $Pd1=150;
                        }
                        else
                        {
                         $Pd1=0;
                        }
                         $TP1=0;
                      }
                     else  if($P1>0 && $row1_21>=15000)
                      {
                         $Pd1=0;
                         $TP1=0;
                      }

                      if($P1==150 && $row1_21>15000)
                      {
                          $Pd1=200;
                      }
                      if($P1==150 && $row1_21<15000)  //CHECK ?
                      {
                          $Pd1=0;
                          $TP1=0;
                      }
                      if($Pd1>0)
                      {
                        $TP1=$Pd1-$P1;
                      }

                      //
                       if($P2==0 && $row1_22<10000)
                      {
                         $Pd2=0;
                         $TP2=0;
                      }
                     else if($P2==0 && $row1_22>10000 && $row1_22<=14999)
                      {

                          if($datesql<'2015-04-01')
                        {
                        $Pd2=150;
                        }
                        else
                        {
                         $Pd2=0;
                        }
                         $TP2=0;
                      }
                     else  if($P2>0 && $row1_22>=15000)
                      {
                         $Pd2=0;

                         $TP2=0;
                      }

                      if($P2==150 && $row1_22>15000)
                      {
                          $Pd2=200;
                      }
                      if($P2==150 && $row1_22<15000)  //CHECK ?
                      {
                          $Pd2=0;
                          $TP2=0;
                      }
                      if($Pd2>0)
                      {
                        $TP2=$Pd2-$P2;
                      }
                      //

                      //
                        if($P3==0 && $row1_23<10000)
                      {
                         $Pd3=0;
                         $TP3=0;
                      }
                     else if($P3==0 && $row1_23>10000 && $row1_23<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd3=150;
                        }
                        else
                        {
                         $Pd3=0;
                        }
                         $TP3=0;
                      }
                     else  if($P3>0 && $row1_23>=15000)
                      {
                         $Pd3=0;
                         $TP3=0;
                      }

                      if($P3==150 && $row1_23>15000)
                      {
                          $Pd3=200;
                      }
                      if($P3==150 && $row1_23<15000)  //CHECK ?
                      {
                          $Pd3=0;
                          $TP3=0;
                      }
                      if($Pd3>0)
                      {
                        $TP3=$Pd3-$P3;
                      }
                      //

                       if($P4==0 && $row1_24<10000)
                      {
                         $Pd4=0;
                         $TP4=0;
                      }
                     else if($P4==0 && $row1_24>10000 && $row1_24<=14999)
                      {

                        if($datesql<'2015-04-01')
                        {
                        $Pd4=150;
                        }
                        else
                        {
                         $Pd4=0;
                        }
                         $TP4=0;
                      }
                     else  if($P4>0 && $row1_24>=15000)
                      {
                         $Pd4=0;
                         $TP4=0;
                      }

                      if($P4==150 && $row1_24>15000)
                      {
                          $Pd4=200;
                      }
                       if($P4==150 && $row1_24<15000)  //CHECK ?
                      {
                          $Pd4=0;
                          $TP4=0;
                      }
                      if($Pd4>0)
                      {
                        $TP4=$Pd4-$P4;
                      }
                      //

                       if($P5==0 && $row1_25<10000)
                      {
                         $Pd5=0;
                         $TP5=0;
                      }
                     else if($P5==0 && $row1_25>10000 && $row1_25<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {


                            $Pd5=150;
                        }
                        else
                        {

                         $Pd5=0;
                        }
                         $TP5=0;
                      }
                     else  if($P5>0 && $row1_25>=15000)
                      {
                         $Pd5=0;
                         $TP5=0;
                      }

                      if($P5==150 && $row1_25>15000)
                      {
                          $Pd5=200;
                      }
                      if($P5==150 && $row1_25<15000)  //CHECK ?
                      {
                          $Pd5=0;
                          $TP5=0;
                      }
                      if($Pd5>0)
                      {
                        $TP5=$Pd5-$P5;
                      }

                      //
                       if($P6==0 && $row1_26<10000)
                      {
                         $Pd6=0;
                         $TP6=0;
                      }
                     else if($P6==0 && $row1_26>10000 && $row1_26<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd6=150;
                        }
                        else
                        {
                         $Pd6=0;
                        }
                         $TP6=0;
                      }
                     else  if($P6>0 && $row1_26>=15000)
                      {
                         $Pd6=0;
                         $TP6=0;
                      }

                      if($P6==150 && $row1_26>15000)
                      {
                          $Pd6=200;
                      }
                      if($P6==150 && $row1_26<15000)  //CHECK ?
                      {
                          $Pd6=0;
                          $TP6=0;
                      }
                      if($Pd6>0)
                      {
                        $TP6=$Pd6-$P6;
                      }


                       if($P7==0 && $row1_27<10000)
                      {
                         $Pd7=0;
                         $TP7=0;
                      }
                     else if($P7==0 && $row1_27>10000 && $row1_27<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd7=150;
                        }
                        else
                        {
                         $Pd7=0;
                        }
                         $TP7=0;
                      }
                     else  if($P7>0 && $row1_27>=15000)
                      {
                         $Pd7=0;
                         $TP7=0;
                      }

                      if($P7==150 && $row1_27>15000)
                      {
                          $Pd7=200;
                      }
                      if($P7==150 && $row1_27<15000)  //CHECK ?
                      {
                          $Pd7=0;
                          $TP7=0;
                      }
                      if($Pd7>0)
                      {
                        $TP7=$Pd7-$P7;
                      }

                       if($P8==0 && $row1_28<10000)
                      {
                         $Pd8=0;
                         $TP8=0;
                      }
                     else if($P8==0 && $row1_28>10000 && $row1_28<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd8=150;
                        }
                        else
                        {
                         $Pd8=0;
                        }
                         $TP8=0;
                      }
                     else  if($P8>0 && $row1_28>=15000)
                      {
                         $Pd8=0;
                         $TP8=0;
                      }

                      if($P8==150 && $row1_28>15000)
                      {
                          $Pd8=200;
                      }
                      if($P8==150 && $row1_28<15000)  //CHECK ?
                      {
                          $Pd8=0;
                          $TP8=0;
                      }
                      if($Pd8>0)
                      {
                        $TP8=$Pd8-$P8;
                      }


                       if($P9==0 && $row1_29<10000)
                      {
                         $Pd9=0;
                         $TP9=0;
                      }
                     else if($P9==0 && $row1_29>10000 && $row1_29<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd9=150;
                        }
                        else
                        {
                         $Pd9=0;
                        }
                         $TP9=0;
                      }
                     else  if($P9>0 && $row1_29>=15000)
                      {
                         $Pd9=0;
                         $TP9=0;
                      }

                      if($P9==150 && $row1_29>15000)
                      {
                          $Pd9=200;
                      }
                       if($P9==150 && $row1_29<15000)  //CHECK ?
                      {
                          $Pd9=0;
                          $TP9=0;
                      }
                      if($Pd9>0)
                      {
                        $TP9=$Pd9-$P9;
                      }

                       if($P10==0 && $row1_210<10000)
                      {
                         $Pd10=0;
                         $TP10=0;
                      }
                     else if($P10==0 && $row1_210>10000 && $row1_210<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd10=150;
                        }
                        else
                        {
                         $Pd10=0;
                        }
                         $TP10=0;
                      }
                     else  if($P10>0 && $row1_210>=15000)
                      {
                         $Pd10=0;
                         $TP10=0;
                      }
                      if($P10==150 && $row1_210<15000)  //CHECK ?
                      {
                          $Pd10=0;
                          $TP10=0;
                      }
                      if($P10==150 && $row1_210>15000)
                      {
                          $Pd10=200;
                      }

                      if($Pd10>0)
                      {
                        $TP10=$Pd10-$P10;
                      }


                       if($P11==0 && $row1_211<10000)
                      {
                         $Pd11=0;
                         $TP11=0;
                      }
                     else if($P11==0 && $row1_211>10000 && $row1_211<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd11=150;
                        }
                        else
                        {
                         $Pd11=0;
                        }
                         $TP11=0;
                      }
                     else  if($P11>0 && $row1_211>=15000)
                      {
                         $Pd11=0;
                         $TP11=0;
                      }
                      if($P11==150 && $row1_211<15000)  //CHECK ?
                      {
                          $Pd11=0;
                          $TP11=0;
                      }
                      if($P11==150 && $row1_211>15000)
                      {
                          $Pd11=200;
                      }

                      if($Pd11>0)
                      {
                        $TP11=$Pd11-$P11;
                      }
                      if($P11==150 && $Pd11==150)     //ADDED BUT HAS CHECK ?
                      {
                          $Pd11=0;
                      }

                       if($P12==0 && $row1_212<10000)
                      {
                         $Pd12=0;
                         $TP12=0;
                      }
                     else if($P12==0 && $row1_212>10000 && $row1_212<=14999)
                      {

                         if($datesql<'2015-04-01')
                        {
                        $Pd12=150;
                        }
                        else
                        {
                         $Pd12=0;
                        }
                         $TP12=0;
                      }
                     else  if($P12>0 && $row1_212>=15000)
                      {
                         $Pd12=0;
                         $TP12=0;
                      }

                      if($P12==150 && $row1_212>15000)
                      {
                          $Pd12=200;
                      }
                       if($P12==150 && $row1_22<15000)  //CHECK ?
                      {
                          $Pd12=0;
                          $TP12=0;
                      }
                      if($Pd12>0)
                      {
                        $TP12=$Pd12-$P12;
                      }


                       //echo"govind:$user";
                       if($user!='TMP')
                       {
                       $Pd1=number_format((float)$Pd1, 2, '.', '');
                       $Pd2=number_format((float)$Pd2, 2, '.', '');
                       $Pd3=number_format((float)$Pd3, 2, '.', '');
                       $Pd4=number_format((float)$Pd4, 2, '.', '');
                       $Pd5=number_format((float)$Pd5, 2, '.', '');
                       $Pd6=number_format((float)$Pd6, 2, '.', '');
                       $Pd7=number_format((float)$Pd7, 2, '.', '');
                       $Pd8=number_format((float)$Pd8, 2, '.', '');
                       $Pd9=number_format((float)$Pd9, 2, '.', '');
                       $Pd10=number_format((float)$Pd10, 2, '.', '');
                       $Pd11=number_format((float)$Pd11, 2, '.', '');
                       $Pd12=number_format((float)$Pd12, 2, '.', '');

                       $P1=number_format((float)$P1, 2, '.', '');
                       $P2=number_format((float)$P2, 2, '.', '');
                       $P3=number_format((float)$P3, 2, '.', '');
                       $P4=number_format((float)$P4, 2, '.', '');
                       $P5=number_format((float)$P5, 2, '.', '');
                       $P6=number_format((float)$P6, 2, '.', '');
                       $P7=number_format((float)$P7, 2, '.', '');
                       $P8=number_format((float)$P8, 2, '.', '');
                       $P9=number_format((float)$P9, 2, '.', '');
                       $P10=number_format((float)$P10, 2, '.', '');
                       $P11=number_format((float)$P11, 2, '.', '');
                       $P12=number_format((float)$P12, 2, '.', '');

                       $TP1=number_format((float)$TP1, 2, '.', '');
                       $TP2=number_format((float)$TP2, 2, '.', '');
                       $TP3=number_format((float)$TP3, 2, '.', '');
                       $TP4=number_format((float)$TP4, 2, '.', '');
                       $TP5=number_format((float)$TP5, 2, '.', '');
                       $TP6=number_format((float)$TP6, 2, '.', '');
                       $TP7=number_format((float)$TP7, 2, '.', '');
                       $TP8=number_format((float)$TP8, 2, '.', '');
                       $TP9=number_format((float)$TP9, 2, '.', '');
                       $TP10=number_format((float)$TP10, 2, '.', '');
                       $TP11=number_format((float)$TP11, 2, '.', '');
                       $TP12=number_format((float)$TP12, 2, '.', '');
                       }
                       else
                       {
                          $Pd1=number_format((float)0, 2, '.', '');
                       $Pd2=number_format((float)0, 2, '.', '');
                       $Pd3=number_format((float)0, 2, '.', '');
                       $Pd4=number_format((float)0, 2, '.', '');
                       $Pd5=number_format((float)0, 2, '.', '');
                       $Pd6=number_format((float)0, 2, '.', '');
                       $Pd7=number_format((float)0, 2, '.', '');
                       $Pd8=number_format((float)0, 2, '.', '');
                       $Pd9=number_format((float)0, 2, '.', '');
                       $Pd10=number_format((float)0, 2, '.', '');
                       $Pd11=number_format((float)0, 2, '.', '');
                       $Pd12=number_format((float)0, 2, '.', '');

                       $P1=number_format((float)0, 2, '.', '');
                       $P2=number_format((float)0, 2, '.', '');
                       $P3=number_format((float)0, 2, '.', '');
                       $P4=number_format((float)0, 2, '.', '');
                       $P5=number_format((float)0, 2, '.', '');
                       $P6=number_format((float)0, 2, '.', '');
                       $P7=number_format((float)0, 2, '.', '');
                       $P8=number_format((float)0, 2, '.', '');
                       $P9=number_format((float)0, 2, '.', '');
                       $P10=number_format((float)0, 2, '.', '');
                       $P11=number_format((float)0, 2, '.', '');
                       $P12=number_format((float)0, 2, '.', '');

                       $TP1=number_format((float)0, 2, '.', '');
                       $TP2=number_format((float)0, 2, '.', '');
                       $TP3=number_format((float)0, 2, '.', '');
                       $TP4=number_format((float)0, 2, '.', '');
                       $TP5=number_format((float)0, 2, '.', '');
                       $TP6=number_format((float)0, 2, '.', '');
                       $TP7=number_format((float)0, 2, '.', '');
                       $TP8=number_format((float)0, 2, '.', '');
                       $TP9=number_format((float)0, 2, '.', '');
                       $TP10=number_format((float)0, 2, '.', '');
                       $TP11=number_format((float)0, 2, '.', '');
                       $TP12=number_format((float)0, 2, '.', '');
                       }
                       if($branch=='KOLHAPUR')
                       {
                         $Pd1=number_format((float)0, 2, '.', '');
                       $Pd2=number_format((float)0, 2, '.', '');
                       $Pd3=number_format((float)0, 2, '.', '');
                       $Pd4=number_format((float)0, 2, '.', '');
                       $Pd5=number_format((float)0, 2, '.', '');
                       $Pd6=number_format((float)0, 2, '.', '');
                       $Pd7=number_format((float)0, 2, '.', '');
                       $Pd8=number_format((float)0, 2, '.', '');
                       $Pd9=number_format((float)0, 2, '.', '');
                       $Pd10=number_format((float)0, 2, '.', '');
                       $Pd11=number_format((float)0, 2, '.', '');
                       $Pd12=number_format((float)0, 2, '.', '');

                       $TP1=number_format((float)0, 2, '.', '');
                       $TP2=number_format((float)0, 2, '.', '');
                       $TP3=number_format((float)0, 2, '.', '');
                       $TP4=number_format((float)0, 2, '.', '');
                       $TP5=number_format((float)0, 2, '.', '');
                       $TP6=number_format((float)0, 2, '.', '');
                       $TP7=number_format((float)0, 2, '.', '');
                       $TP8=number_format((float)0, 2, '.', '');
                       $TP9=number_format((float)0, 2, '.', '');
                       $TP10=number_format((float)0, 2, '.', '');
                       $TP11=number_format((float)0, 2, '.', '');
                       $TP12=number_format((float)0, 2, '.', '');
                       }

                       $Pd_total=$Pd1+$Pd2+$Pd3+$Pd4+$Pd5+$Pd6+$Pd7+$Pd8+$Pd9+$Pd10+$Pd11+$Pd12;

                       $P1_12_total=number_format((float)$P1_12_total, 2, '.', '');
                       $Pd_total=number_format((float)$Pd_total, 2, '.', '');


           ?>

      <tr>              <!-- tax calculation -->
                       <td class='bordertopright'  style="padding-left: 2px; "></td>
                       <td class='bordertopright'  style="padding-left: 2px; "></td>
                       <td class='bordertopright'  style="padding-left: 2px;width: 200px;">TAX PAID</td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $P1;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $P2;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $P3;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $P4;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $P5;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $P6;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $P7;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $P8 ;?></td>
                       <td class='bordertopright1'  style="text-align:center"><? echo $P9;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $P10;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $P11;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $P12;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $P1_12_total;?></td>
                       <?php

                           $totalTP1=$totalTP1+$P1;
                           $totalTP2=$totalTP2+$P2;
                           $totalTP3=$totalTP3+$P3;
                           $totalTP4=$totalTP4+$P4;
                           $totalTP5=$totalTP5+$P5;
                           $totalTP6=$totalTP6+$P6;
                           $totalTP7=$totalTP7+$P7;
                           $totalTP8=$totalTP8+$P8;
                           $totalTP9=$totalTP9+$P9;
                           $totalTP10=$totalTP10+$P10;
                           $totalTP11=$totalTP11+$P11;
                           $totalTP12=$totalTP12+$P12;
                           $totalTP1=number_format((float)$totalTP1, 2, '.', '');
                           $totalTP2=number_format((float)$totalTP2, 2, '.', '');
                           $totalTP3=number_format((float)$totalTP3, 2, '.', '');
                           $totalTP4=number_format((float)$totalTP4, 2, '.', '');
                           $totalTP5=number_format((float)$totalTP5, 2, '.', '');
                           $totalTP6=number_format((float)$totalTP6, 2, '.', '');
                           $totalTP7=number_format((float)$totalTP7, 2, '.', '');
                           $totalTP8=number_format((float)$totalTP8, 2, '.', '');
                           $totalTP9=number_format((float)$totalTP9, 2, '.', '');
                           $totalTP10=number_format((float)$totalTP10, 2, '.', '');
                           $totalTP11=number_format((float)$totalTP11, 2, '.', '');
                           $totalTP12=number_format((float)$totalTP12, 2, '.', '');

                           $P1=0;$P2=0;$P3=0;$P4=0;$P5=0;$P6=0;$P7=0;$P8=0;$P9=0;$P10=0;$P11=0;$P12=0;
                       ?>


      </tr>
      <tr>
                       <td class='bordertopright'  style="padding-left: 2px; "></td>
                       <td class='bordertopright'  style="padding-left: 2px; "></td>
                       <td class='bordertopright'  style="padding-left: 2px;width: 200px;">NEW TAX </td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $Pd1;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $Pd2;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $Pd3;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $Pd4;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $Pd5;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $Pd6;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $Pd7;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $Pd8 ;?></td>
                       <td class='bordertopright1'  style="text-align:center"><? echo $Pd9;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $Pd10;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $Pd11;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $Pd12;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $Pd_total;?></td>
                       <?php
                          $SUMPd1=$SUMPd1+$Pd1;
                          $SUMPd2=$SUMPd2+$Pd2;
                          $SUMPd3=$SUMPd3+$Pd3;
                          $SUMPd4=$SUMPd4+$Pd4;
                          $SUMPd5=$SUMPd5+$Pd5;
                          $SUMPd6=$SUMPd6+$Pd6;
                          $SUMPd7=$SUMPd7+$Pd7;
                          $SUMPd8=$SUMPd8+$Pd8;
                          $SUMPd9=$SUMPd9+$Pd9;
                          $SUMPd10=$SUMPd10+$Pd10;
                          $SUMPd11=$SUMPd11+$Pd11;
                          $SUMPd12=$SUMPd12+$Pd12;
                        ?>
      </tr>
      <tr>              <?php
                              $TPTOTAL=$TP1+$TP2+$TP3+$TP4+$TP5+$TP6+$TP7+$TP8+$TP9+$TP10+$TP11+$TP12;
                              $TPTOTAL=number_format((float)$TPTOTAL, 2, '.', '');
                        ?>
                       <td class='bordertopright'  style="padding-left: 2px; "></td>
                       <td class='bordertopright'  style="padding-left: 2px; "></td>
                       <td class='bordertopright'  style="padding-left: 2px;width: 200px;">TAX TO PAY</td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $TP1;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $TP2;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $TP3;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $TP4;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $TP5;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $TP6;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $TP7;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $TP8 ;?></td>
                       <td class='bordertopright1'  style="text-align:center"><? echo $TP9;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $TP10;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $TP11;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $TP12;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><?php echo $TPTOTAL;?></td>
                       <?php
                        //echo "insert into payroll$year.taxtopay(id,TaxToPay) values('$id','$TPTOTAL')<br/>";
                       $sql111=mysql_query("insert into $db_name2.taxtopay(id,TaxToPay) values('$id','$TPTOTAL')");

                           $SUMP1=$SUMP1+$TP1;
                           $SUMP2=$SUMP2+$TP2;
                           $SUMP3=$SUMP3+$TP3;
                           $SUMP4=$SUMP4+$TP4;
                           $SUMP5=$SUMP5+$TP5;
                           $SUMP6=$SUMP6+$TP6;
                           $SUMP7=$SUMP7+$TP7;
                           $SUMP8=$SUMP8+$TP8;
                           $SUMP9=$SUMP9+$TP9;
                           $SUMP10=$SUMP10+$TP10;
                           $SUMP11=$SUMP11+$TP11;
                           $SUMP12=$SUMP12+$TP12;

                       ?>
      </tr>

    <?

    }  //end of while
    ?>



    <?
 }      //GRAND TOTAL*************************************************************

    $sql82=mysql_query("SELECT SUM(P1),SUM(P2),SUM(P3),SUM(P4),SUM(P5),SUM(P6),SUM(P7),SUM(P8),SUM(P9),SUM(P10),SUM(P11),SUM(P12),
        SUM(Pd1),SUM(Pd2),SUM(Pd3),SUM(Pd4),SUM(Pd5),SUM(Pd6),SUM(Pd7),SUM(Pd8),SUM(Pd9),SUM(Pd10),SUM(Pd11),SUM(Pd12),
        SUM(M1),SUM(M2),SUM(M3),SUM(M4),SUM(M5),SUM(M6),SUM(M7),SUM(M8),SUM(M9),SUM(M10),SUM(M11),SUM(M12) FROM $db_name2.annualbonus");

   $row82=mysql_fetch_array($sql82);

   if($jjfornextyeardataa==1) //IF APRIL TO MAY USER LOGED IN   HAVE TO TAKE DATA FROM PREVIOUSE YEAR
   {
      $py=$year-1;
      $sql92=mysql_query("SELECT SUM(P1),SUM(P2),SUM(P3),SUM(P4),SUM(P5),SUM(P6),SUM(P7),SUM(P8),SUM(P9),SUM(P10),SUM(P11),SUM(P12),
        SUM(Pd1),SUM(Pd2),SUM(Pd3),SUM(Pd4),SUM(Pd5),SUM(Pd6),SUM(Pd7),SUM(Pd8),SUM(Pd9),SUM(Pd10),SUM(Pd11),SUM(Pd12),
        SUM(M1),SUM(M2),SUM(M3),SUM(M4),SUM(M5),SUM(M6),SUM(M7),SUM(M8),SUM(M9),SUM(M10),SUM(M11),SUM(M12) FROM $db_name.annualbonus");
        $row92=mysql_fetch_array($sql92);
        /* $SUMP1=$row92['SUM(P1)'];
         $SUMP2=$row92['SUM(P2)'];
         $SUMP3=$row92['SUM(P3)'];
         $SUMP4=$row92['SUM(P4)'];
         $SUMP5=$row92['SUM(P5)'];
         $SUMP6=$row92['SUM(P6)'];
         $SUMP7=$row92['SUM(P7)'];
         $SUMP8=$row92['SUM(P8)'];
         $SUMP9=$row92['SUM(P9)'];
         $SUMP10=$row92['SUM(P10)'];*/

         /*$SUMPd1=$row92['SUM(Pd1)'];
         $SUMPd2=$row92['SUM(Pd2)'];
         $SUMPd3=$row92['SUM(Pd3)'];
         $SUMPd4=$row92['SUM(Pd4)'];
         $SUMPd5=$row92['SUM(Pd5)'];
         $SUMPd6=$row92['SUM(Pd6)'];
         $SUMPd7=$row92['SUM(Pd7)'];
         $SUMPd8=$row92['SUM(Pd8)'];
         $SUMPd9=$row92['SUM(Pd9)'];
*/
         $SUMM1=$row92['SUM(M1)'];
         $SUMM2=$row92['SUM(M2)'];
         $SUMM3=$row92['SUM(M3)'];
         $SUMM4=$row92['SUM(M4)'];
         $SUMM5=$row92['SUM(M5)'];
         $SUMM6=$row92['SUM(M6)'];
         $SUMM7=$row92['SUM(M7)'];
         $SUMM8=$row92['SUM(M8)'];
         $SUMM9=$row92['SUM(M9)'];

   }
   else
   {
         /*$SUMP1=$row82['SUM(P1)'];
         $SUMP2=$row82['SUM(P2)'];
         $SUMP3=$row82['SUM(P3)'];
         $SUMP4=$row82['SUM(P4)'];
         $SUMP5=$row82['SUM(P5)'];
         $SUMP6=$row82['SUM(P6)'];
         $SUMP7=$row82['SUM(P7)'];
         $SUMP8=$row82['SUM(P8)'];
         $SUMP9=$row82['SUM(P9)'];
         $SUMP10=$row82['SUM(P10)'];*/

         /*$SUMPd1=$row82['SUM(Pd1)'];
         $SUMPd2=$row82['SUM(Pd2)'];
         $SUMPd3=$row82['SUM(Pd3)'];
         $SUMPd4=$row82['SUM(Pd4)'];
         $SUMPd5=$row82['SUM(Pd5)'];
         $SUMPd6=$row82['SUM(Pd6)'];
         $SUMPd7=$row82['SUM(Pd7)'];
         $SUMPd8=$row82['SUM(Pd8)'];
         $SUMPd9=$row82['SUM(Pd9)'];*/

         $SUMM1=$row82['SUM(M1)'];
         $SUMM2=$row82['SUM(M2)'];
         $SUMM3=$row82['SUM(M3)'];
         $SUMM4=$row82['SUM(M4)'];
         $SUMM5=$row82['SUM(M5)'];
         $SUMM6=$row82['SUM(M6)'];
         $SUMM7=$row82['SUM(M7)'];
         $SUMM8=$row82['SUM(M8)'];
         $SUMM9=$row82['SUM(M9)'];
   }

         /*$SUMP11=$row82['SUM(P11)'];
         $SUMP12=$row82['SUM(P12)'];*/


         /*$SUMPd10=$row82['SUM(Pd10)'];
         $SUMPd11=$row82['SUM(Pd11)'];
         $SUMPd12=$row82['SUM(Pd12)'];*/


         $SUMM10=$row82['SUM(M10)'];
         $SUMM11=$row82['SUM(M11)'];
         $SUMM12=$row82['SUM(M12)'];

         $SUMM1=number_format((float)$SUMM1, 2, '.', '');
         $SUMM2=number_format((float)$SUMM2, 2, '.', '');
         $SUMM3=number_format((float)$SUMM3, 2, '.', '');
         $SUMM4=number_format((float)$SUMM4, 2, '.', '');
         $SUMM5=number_format((float)$SUMM5, 2, '.', '');
         $SUMM6=number_format((float)$SUMM6, 2, '.', '');
         $SUMM7=number_format((float)$SUMM7, 2, '.', '');
         $SUMM8=number_format((float)$SUMM8, 2, '.', '');
         $SUMM9=number_format((float)$SUMM9, 2, '.', '');
         $SUMM10=number_format((float)$SUMM10, 2, '.', '');
         $SUMM11=number_format((float)$SUMM11, 2, '.', '');
         $SUMM12=number_format((float)$SUMM12, 2, '.', '');

         $bonus1=number_format((float)$bonus1, 2, '.', '');
         $bonus2=number_format((float)$bonus2, 2, '.', '');
         $bonus3=number_format((float)$bonus3, 2, '.', '');
         $bonus4=number_format((float)$bonus4, 2, '.', '');
         $bonus5=number_format((float)$bonus5, 2, '.', '');
         $bonus6=number_format((float)$bonus6, 2, '.', '');
         $bonus7=number_format((float)$bonus7, 2, '.', '');
         $bonus8=number_format((float)$bonus8, 2, '.', '');
         $bonus9=number_format((float)$bonus9, 2, '.', '');
         $bonus10=number_format((float)$bonus10, 2, '.', '');
         $bonus11=number_format((float)$bonus11, 2, '.', '');
         $bonus12=number_format((float)$bonus12, 2, '.', '');

         $SUMPd1=number_format((float)$SUMPd1, 2, '.', '');
         $SUMPd2=number_format((float)$SUMPd2, 2, '.', '');
         $SUMPd3=number_format((float)$SUMPd3, 2, '.', '');
         $SUMPd4=number_format((float)$SUMPd4, 2, '.', '');
         $SUMPd5=number_format((float)$SUMPd5, 2, '.', '');
         $SUMPd6=number_format((float)$SUMPd6, 2, '.', '');
         $SUMPd7=number_format((float)$SUMPd7, 2, '.', '');
         $SUMPd8=number_format((float)$SUMPd8, 2, '.', '');
         $SUMPd9=number_format((float)$SUMPd9, 2, '.', '');
         $SUMPd10=number_format((float)$SUMPd10, 2, '.', '');
         $SUMPd11=number_format((float)$SUMPd11, 2, '.', '');
         $SUMPd12=number_format((float)$SUMPd12, 2, '.', '');
         if($branch!='KOLHAPUR'&& $branch!='MAPUSAGOA'&& $branch!='MAPUSAGOA')
         {
         $SUMP1=number_format((float)$SUMP1, 2, '.', '');
         $SUMP2=number_format((float)$SUMP2, 2, '.', '');
         $SUMP3=number_format((float)$SUMP3, 2, '.', '');
         $SUMP4=number_format((float)$SUMP4, 2, '.', '');
         $SUMP5=number_format((float)$SUMP5, 2, '.', '');
         $SUMP6=number_format((float)$SUMP6, 2, '.', '');
         $SUMP7=number_format((float)$SUMP7, 2, '.', '');
         $SUMP8=number_format((float)$SUMP8, 2, '.', '');
         $SUMP9=number_format((float)$SUMP9, 2, '.', '');
         $SUMP10=number_format((float)$SUMP10, 2, '.', '');
         $SUMP11=number_format((float)$SUMP11, 2, '.', '');
         $SUMP12=number_format((float)$SUMP12, 2, '.', '');
         }
         else
         {
           $SUMP1=number_format((float)0, 2, '.', '');
         $SUMP2=number_format((float)0, 2, '.', '');
         $SUMP3=number_format((float)0, 2, '.', '');
         $SUMP4=number_format((float)0, 2, '.', '');
         $SUMP5=number_format((float)0, 2, '.', '');
         $SUMP6=number_format((float)0, 2, '.', '');
         $SUMP7=number_format((float)0, 2, '.', '');
         $SUMP8=number_format((float)0, 2, '.', '');
         $SUMP9=number_format((float)0, 2, '.', '');
         $SUMP10=number_format((float)0, 2, '.', '');
         $SUMP11=number_format((float)0, 2, '.', '');
         $SUMP12=number_format((float)0, 2, '.', '');
         }
  ?>
        <tr>
                       <td class='bordertopright' colspan="16"  style="padding-left: 2px; "></td>
        </tr>
        <tr>
                       <td class='bordertopright' colspan="16"  style="padding-left: 2px;text-align:left;">GRAND  TOTAL</td>
        </tr>

      <tr>             <?php
                             $SUMMTOTAL=$SUMM1+$SUMM2+$SUMM3+$SUMM4+$SUMM5+$SUMM6+$SUMM7+$SUMM8+$SUMM9+$SUMM10+$SUMM11+$SUMM12;

                             $SUMMTOTAL=number_format((float)$SUMMTOTAL, 2, '.', '');
                        ?>
                       <td class='bordertopright'  style="padding-left: 2px; "></td>
                       <td class='bordertopright'  style="padding-left: 2px; "></td>
                       <td class='bordertopright'  style="padding-left: 2px;width: 200px;">ANNUAL WAGE AMOUNT</td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $SUMM1;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $SUMM2;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $SUMM3;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $SUMM4;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $SUMM5;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $SUMM6;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $SUMM7;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $SUMM8 ;?></td>
                       <td class='bordertopright1'  style="text-align:center"><? echo $SUMM9;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $SUMM10;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $SUMM11;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $SUMM12;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $SUMMTOTAL;?></td>

       </tr>

       <tr>             <?php

                                /*$Tax_pay1_pay12=$bonus1+$bonus2+$bonus3+$bonus4+$bonus5+$bonus6+$bonus7+$bonus8+$bonus9+$bonus10+$bonus11+$bonus12;*/
                                $Tax_pay1_pay12=$totalP1+$totalP2+$totalP3+$totalP4+$totalP5+$totalP6+$totalP7+$totalP8+$totalP9+$totalP10+$totalP11+$totalP12;
                            ?>
                        <?php $Tax_pay1_pay12=number_format((float)$Tax_pay1_pay12, 2, '.', '');   ?>
                       <td class='bordertopright'  style="padding-left: 2px; "></td>
                       <td class='bordertopright'  style="padding-left: 2px; "></td>
                       <td class='bordertopright'  style="padding-left: 2px;width: 200px;">BONUS</td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $totalP1;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $totalP2;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $totalP3;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $totalP4;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $totalP5;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $totalP6;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $totalP7;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $totalP8 ;?></td>
                       <td class='bordertopright1'  style="text-align:center"><? echo $totalP9;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $totalP10;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $totalP11;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $totalP12;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $Tax_pay1_pay12;?></td>
      </tr>

         <tr>            <?php
                             if($user!='TMP')
                             {
                              $GRANDTOTALTP=$totalTP1+$totalTP2+$totalTP3+$totalTP4+$totalTP5+$totalTP6+$totalTP7+$totalTP8+$totalTP9+$totalTP10+$totalTP11+$totalTP12;
                              $GRANDTOTALTP=number_format((float)$GRANDTOTALTP, 2, '.', '');
                             }
                             else
                             {
                               $totalTP1=number_format((float)0, 2, '.', '');
                           $totalTP2=number_format((float)0, 2, '.', '');
                           $totalTP3=number_format((float)0, 2, '.', '');
                           $totalTP4=number_format((float)0, 2, '.', '');
                           $totalTP5=number_format((float)0, 2, '.', '');
                           $totalTP6=number_format((float)0, 2, '.', '');
                           $totalTP7=number_format((float)0, 2, '.', '');
                           $totalTP8=number_format((float)0, 2, '.', '');
                           $totalTP9=number_format((float)0, 2, '.', '');
                           $totalTP10=number_format((float)0, 2, '.', '');
                           $totalTP11=number_format((float)0, 2, '.', '');
                           $totalTP12=number_format((float)0, 2, '.', '');
                               $GRANDTOTALTP=$totalTP1+$totalTP2+$totalTP3+$totalTP4+$totalTP5+$totalTP6+$totalTP7+$totalTP8+$totalTP9+$totalTP10+$totalTP11+$totalTP12;
                               $GRANDTOTALTP=number_format((float)$GRANDTOTALTP, 2, '.', '');
                             }
                         ?>
                       <td class='bordertopright'   style="padding-left: 2px; "></td>
                       <td class='bordertopright'   style="padding-left: 2px; "></td>
                       <td class='bordertopright'   style="padding-left: 2px;width: 200px;">TAX PAID</td>
                       <td class='bordertopright1'  style="padding-left: 2px;"><? echo $totalTP1;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $totalTP2;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $totalTP3;?></td>
                       <td class='bordertopright1'  style="padding-right: 2px;"><? echo $totalTP4;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $totalTP5;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px;"><? echo $totalTP6;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px;"><? echo $totalTP7;?></td>
                       <td class='bordertopright1'  style="padding-right: 2px;"><? echo $totalTP8 ;?></td>
                       <td class='bordertopright1'  style="text-align:center"><? echo $totalTP9;?></td>
                       <td class='bordertopright1'  style="padding-right: 2px;"><? echo $totalTP10;?></td>
                       <td class='bordertopright1'  style="padding-right: 2px;"><? echo $totalTP11;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $totalTP12;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $GRANDTOTALTP; ?></td>
       </tr>

        <tr>            <?php
                               if($user!='TMP' && $branch!='KOLHAPUR' && $branch!='MAPUSAGOA')
                             {
                                $SUMPdTOTAL=$SUMPd1+$SUMPd2+$SUMPd3+$SUMPd4+$SUMPd5+$SUMPd6+$SUMPd7+$SUMPd8+$SUMPd9+$SUMPd10+$SUMPd11+$SUMPd12;
                                $SUMPdTOTAL=number_format((float)$SUMPdTOTAL, 2, '.', '');
                                }
                                else
                                {
                                   $SUMPd1=number_format((float)0, 2, '.', '');
                                   $SUMPd2=number_format((float)0, 2, '.', '');
                                   $SUMPd3=number_format((float)0, 2, '.', '');
                                   $SUMPd4=number_format((float)0, 2, '.', '');
                                   $SUMPd5=number_format((float)0, 2, '.', '');
                                   $SUMPd6=number_format((float)0, 2, '.', '');
                                   $SUMPd7=number_format((float)0, 2, '.', '');
                                   $SUMPd8=number_format((float)0, 2, '.', '');
                                   $SUMPd9=number_format((float)0, 2, '.', '');
                                   $SUMPd10=number_format((float)0, 2, '.', '');
                                   $SUMPd11=number_format((float)0, 2, '.', '');
                                   $SUMPd12=number_format((float)0, 2, '.', '');
                                   $SUMPdTOTAL=$SUMPd1+$SUMPd2+$SUMPd3+$SUMPd4+$SUMPd5+$SUMPd6+$SUMPd7+$SUMPd8+$SUMPd9+$SUMPd10+$SUMPd11+$SUMPd12;
                                   $SUMPdTOTAL=number_format((float)$SUMPdTOTAL, 2, '.', '');
                                }
                            ?>
                       <td class='bordertopright'   style="padding-left: 2px; "></td>
                       <td class='bordertopright'   style="padding-left: 2px; "></td>
                       <td class='bordertopright'   style="padding-left: 2px;width: 200px;">NEW TAX</td>
                       <td class='bordertopright1'  style="padding-left: 2px;"><? echo $SUMPd1;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $SUMPd2;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $SUMPd3;?></td>
                       <td class='bordertopright1'  style="padding-right: 2px;"><? echo $SUMPd4;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $SUMPd5;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px;"><? echo $SUMPd6;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px;"><? echo $SUMPd7;?></td>
                       <td class='bordertopright1'  style="padding-right: 2px;"><? echo $SUMPd8 ;?></td>
                       <td class='bordertopright1'  style="text-align:center"><? echo $SUMPd9;?></td>
                       <td class='bordertopright1'  style="padding-right: 2px;"><? echo $SUMPd10;?></td>
                       <td class='bordertopright1'  style="padding-right: 2px;"><? echo $SUMPd11;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $SUMPd12;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $SUMPdTOTAL; ?></td>
       </tr>


       <tr>            <?php $SUMPTOTAL=$SUMP1+$SUMP2+$SUMP3+$SUMP4+$SUMP5+$SUMP6+$SUMP7+$SUMP8+$SUMP9+$SUMP10+$SUMP11+$SUMP12; ?>
                       <?php $SUMPTOTAL=number_format((float)$SUMPTOTAL, 2, '.', '');   ?>
                       <td class='bordertopright'  style="padding-left: 2px;"></td>
                       <td class='bordertopright'  style="padding-left: 2px;"></td>
                       <td class='bordertopright'  style="padding-left: 2px;width: 200px;">TAX TO PAY</td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $SUMP1;?></td>
                       <td class='bordertopright1'  style="padding-left: 2px; "><? echo $SUMP2;?></td>
                       <td class='bordertopright1' style="padding-left: 2px; "><? echo $SUMP3;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $SUMP4;?></td>
                       <td class='bordertopright1' style="empty-cells: show;"><? echo $SUMP5;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $SUMP6;?></td>
                       <td class='bordertopright1' style="padding-left: 2px;"><? echo $SUMP7;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $SUMP8 ;?></td>
                       <td class='bordertopright1'  style="text-align:center"><? echo $SUMP9;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $SUMP10;?></td>
                       <td class='bordertopright1' style="padding-right: 2px;"><? echo $SUMP11;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $SUMP12;?></td>
                       <td class='bordertopright1'  style="empty-cells: show;"><? echo $SUMPTOTAL; ?></td>

       </tr>
        </table>
       </div>

       <?php
                    //$STR4 = mysql_query("delete from AnnualBonusRegister");
                    //$STR5 = mysql_query("delete from payroll$py.annualbonus");
                    //$STR5 = mysql_query("delete from payroll$$year.annualbonus");
       ?>
