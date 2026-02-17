<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Cpayslip extends CI_Controller 
{

   
  
    // public function sendmail($id,$mail)

     public function __construct()
     {
          parent::__construct();
          $d='';

     }

     public function index()
    {

    }

    // {
        public function sendmail($id,$mail)
       {
              if(!isset($_SESSION))
            {
                  session_start();
            }




        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
         $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $monthsql=$month_in_num."/".$year;
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
         $lastdayofmonth=$num_of_days."/".$month_in_num."/".$year;

        $monthsql=$month_in_num."/".$year;

             


      
                     $mail=str_replace("aaaatttt","@",$mail);
                      $mail=str_replace('ddoott',".",$mail);

                      $mail=str_replace("ampersand","&",$mail);
                      $mail=str_replace('comma_akash',",",$mail);
                     // $mail=str_replace('"',"doublequote",$size);
                    // echo $mail;
                      set_time_limit(2000);
                      $daysextra='';


      

/*
                $d=$_SESSION['dmy'];
                //$d='11/2016';
                $ddmy=explode("/",$d);
                $ddm=$ddmy[0];
                $ddy=$ddmy[1];
                $c=$_SESSION['company'];
                //$oper=$_REQUEST['oper'];
                $oper='maile';
                $xind=0;

                $cummlativemonth="";
                $preyear=$ddy-1;
                   if($ddm>3)
                   {
                    for($i=4;$i<=$ddm-1;$i++)
                    {
                      $cum=str_pad($i,2,"0",STR_PAD_LEFT);
                      $cummonth="'".$cum."/".$ddy."'";
                      if($xind==0)
                      {
                       $cummlativemonth.=$cummonth;
                      }
                      else
                      {
                      $cummlativemonth.=",".$cummonth;
                      }
                     $xind++;
                    }

                   }
                   else
                   {
                      for($i=$ddm-1;$i>=1;$i--)
                      {
                          $cum=str_pad($i,2,"0",STR_PAD_LEFT);
                          $cummonth="'".$cum."/".$ddy."'";
                          if($xind==0)
                          {
                                $cummlativemonth.=$cummonth;
                          }
                          else
                          {
                                $cummlativemonth.=",".$cummonth;
                          }
                          $xind++;
                      }
                      for($i=12;$i>=4;$i--)
                      {
                         $cum=str_pad($i,2,"0",STR_PAD_LEFT);
                         $cummonth="'".$cum."/".$preyear."'";
                          if($xind==0)
                          {
                                $cummlativemonth.=$cummonth;
                          }
                          else
                          {
                                $cummlativemonth.=",".$cummonth;
                          }
                          $xind++;
                      }

                   }*/





 /*if($flag == 0)
     {*/

      //echo "<br/>select e.Basic,e.DA,m.Present,m.Leave1,m.Holiday,m.weeklyoff,e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS from db_employeemaster e,db_monthlywage m where e.id=m.id and e.CompanyName=m.CompanyName and e.CompanyName='$company_name' and m.month1='$monthsql' and e.EmpLeft='0' and e.Status='PMT' and e.id='$empid' order by e.id";
     $sql3=mysql_query("select m.Basic,m.DA,m.Present,m.Leave1,m.Holiday,m.weeklyoff,e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS,e.branchname,e.uan from db_employeemaster e,db_monthlywage m where e.id=m.id and e.CompanyName=m.CompanyName and e.CompanyName='$company_name' and m.month1='$monthsql' and e.EmpLeft='0' and e.Status='$user' and e.id='$id' order by e.id");

// echo ("select m.Basic,m.DA,m.Present,m.Leave1,m.Holiday,m.weeklyoff,e.JoinDate,e.Employee_PFno,e.Employee_ESIno,e.OpeningPL,e.CreditPL,e.EnjoyedPL,e.Name,m.id,m.Absent,m.pf,m.Add_Arrears,m.esi,m.LTSingleHrs,m.LTDoubleHrs,m.OTWorkedHrs,m.OTAmount,m.LTDoubleAmt,m.LTSingleAmt,m.AdvOpeningBalance,m.Ded_Advance,m.Add_AttenAllowance,m.Add_ProdAllowance,m.Add_ConvAllowance,m.Add_SpAllowance,m.Add_TeaAllowance,m.Add_MedAllowance,m.Add_OtherAllowance,m.ProfTax,m.paymentadjust,m.Ded_Other,m.MonthlyWage,m.Ded_LIC,m.Ded_TDS,e.branchname,e.uan from db_employeemaster e,db_monthlywage m where e.id=m.id and e.CompanyName=m.CompanyName and e.CompanyName='$company_name' and m.month1='$monthsql' and e.EmpLeft='0' and e.Status='$user' and e.id='$id' order by e.id");



    




$num3=mysql_num_rows($sql3);
     

if($num3 > 0)
{     
  $i=1;

     while($row3=mysql_fetch_array($sql3))
     {
     $branchname=$row3['branchname'];

     $sql2_1=mysql_query("select esi from db_companystandards where branch='$branchname' and companyname='$company_name'");
    // echo ("select esi from db_companystandards where branch='$branchname' STAFF' and companyname='$company_name'");
     
     $row2_1=mysql_fetch_array($sql2_1);
     $esiname = $row2_1['esi'];

     $JoinDate=$row3['JoinDate'];
     $JoinDate=date('d-m-Y',strtotime($JoinDate));
     $Employee_PFno=$row3['Employee_PFno'];
     $Employee_ESIno=$row3['Employee_ESIno'];
     $OpeningPL=$row3['OpeningPL'];
     $CreditPL=$row3['CreditPL'];
     //$EnjoyedPL=$row3['EnjoyedPL'];
     $Basic=$row3['Basic'];
     $DA=$row3['DA'];

     $uan=$row3['uan'];


     $Name=$row3['Name'];
     $id=$row3['id'];

     $sql21=mysql_query("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name'");
     // echo ("SELECT SUM(leave1) as EnjoyedPL FROM  monthlychildattend WHERE id ='$id' and companyname='$company_name''");
       $row21=mysql_fetch_array($sql21);
       $EnjoyedPL=$row21['EnjoyedPL'];

     $Absent=$row3['Absent'];
          $Present=$row3['Present']+$row3['Leave1']+$row3['Holiday']+$row3['weeklyoff'];

     $MonthlyWage=$row3['MonthlyWage'];
     $pf=$row3['pf'];
     $Add_Arrears=$row3['Add_Arrears'];
     $esi=$row3['esi'];
     $LTSingleHrs=$row3['LTSingleHrs'];
     $LTDoubleHrs=$row3['LTDoubleHrs'];
     $OTWorkedHrs=$row3['OTWorkedHrs'];
     $OTAmount=$row3['OTAmount'];
     $LTDoubleAmt=$row3['LTDoubleAmt'];
     $LTSingleAmt=$row3['LTSingleAmt'];
     $AdvOpeningBalance=$row3['AdvOpeningBalance'];


     if($AdvOpeningBalance==0)
     {
       $q1=mysql_query("select OpeningBalance,Deduction from db_advanceregister WHERE id='$id' and companyname='$company_name'");
      // echo ("select OpeningBalance,Deduction from db_advanceregister WHERE id='17' and companyname='Angriya'");
       $r1=mysql_fetch_array($q1);
       $AdvOpeningBalance=$r1['OpeningBalance'];

     }

     $Ded_Advance=$row3['Ded_Advance'];
     $Add_AttenAllowance=$row3['Add_AttenAllowance'];
     $Add_ProdAllowance=$row3['Add_ProdAllowance'];
     $Add_ConvAllowance=$row3['Add_ConvAllowance'];
     $Add_SpAllowance=$row3['Add_SpAllowance'];
     $Add_TeaAllowance=$row3['Add_TeaAllowance'];
     $Add_MedAllowance=$row3['Add_MedAllowance'];
     $Add_OtherAllowance=$row3['Add_OtherAllowance'];
     $ProfTax=$row3['ProfTax'];
     $Ded_LIC=$row3['Ded_LIC'];
     $Ded_TDS=$row3['Ded_TDS'];
     $paymentadjust=$row3['paymentadjust'];
     $Ded_Other=$row3['Ded_Other'];

     $total= $OpeningPL + $CreditPL - $EnjoyedPL;

     $TotalAllowances=$Add_AttenAllowance+$Add_ProdAllowance+$Add_ConvAllowance+$Add_SpAllowance+$Add_TeaAllowance+$Add_MedAllowance+$Add_OtherAllowance;
     $mbody='<html><head></head><body>';
     $mbody.='<div class="single_record">';
     $mbody.='<table width="960px;" style="margin: 0 auto;" cellpadding="0" cellspacing="0">';
     $mbody.='<thead>';
     $mbody.='<tr><th colspan="7" align="center"></th></tr>';
     $mbody.='<tr><th colspan="7" align="center"></th></tr>';
     $mbody.='<tr><th colspan="7" align="center">PAY-SLIP FOR THE MONTH/YEAR :'.$monthsql.'</th></tr>';
     $mbody.='<tr><td align="left">Joining Date:'.$JoinDate.'</td>
     <td align="left"></td>
     <td align="center">PF No:'.$Employee_PFno.'</td>
      <td>ESI No:'.$Employee_ESIno.'</td>
      <td align="center">Leave Bal as on:'.$lastdayofmonth.'</td>
      <td align="center">'.$total.'</td></tr>';
    
 $mbody.='<tr><td colspan="6">--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>';
     $mbody.='</thead>';
      $mbody.='<tbody>';
    $mbody.='<tr style="margin-top: 1px solid;">';
      $mbody.='<td style="" colspan="2">Name:<b>'.$Name.'</b></td><td align="left" colspan="2"><i>Salary for No. of Days</i></td><td></td><td>Code No. :'.$id.'</td>';
     $mbody.='</tr>';
     $mbody.='<tr>';
      $mbody.='<td>Additions = Basic + D.A</td><td>'.$Basic.'+'.$DA.'</td><td align="center">'.$Present.'</td><td>'.$MonthlyWage.'</td><td>Deductions</td><td>PF 12.00%</td><td>'.$pf.'</td>';
      $mbody.='</tr>';
      $mbody.='<tr>';
       $mbody.='<td>Arrears</td><td>&nbsp;</td><td>&nbsp;</td><td>'.$Add_Arrears.'</td><td>&nbsp;</td><td>ESI '.$esiname.'%</td><td >'.number_format($esi).'</td>';
      $mbody.='</tr>';
      $mbody.='<tr>';
     
      //$LateHrs=$LTDoubleHrs + ($LTSingleHrs/2);

      $LateHrs=$LTDoubleHrs + ($LTSingleHrs);
       //echo "$LateHrs=$LTDoubleHrs + ($LTSingleHrs)<br/>";
      if($OTWorkedHrs > $LateHrs)
      {
       $otHrs=$OTWorkedHrs - $LateHrs;

      }
      else
      {
        $otHrs=0;
      }
      if($OTWorkedHrs > $LateHrs)
       {
           $OTHRS = $OTWorkedHrs - $LateHrs;


       }
       else
       {
          $OTHRS=0;
       }
       if($OTHRS > 0)
       {
         $otAmt = $OTAmount - $LTDoubleAmt - $LTSingleAmt;
       }
       else
       {
         $otAmt = 0;
       }
    
      $mbody.='<td>OT HRS</td><td>'.number_format($otHrs,1).'</td>';
       $mbody.='<td></td>';
       $mbody.='<td>'.number_format($otAmt,1).'</td><td>Advance Op:</td><td>'.$AdvOpeningBalance.'</td><td>'.$Ded_Advance.'</td>';
      $mbody.='</tr>';


     

      $latehrs=0;
      if($LateHrs > $OTWorkedHrs)
      {
         $latehrs=$LateHrs - $OTWorkedHrs;
        

      }
      if($LateHrs > $OTWorkedHrs)
      {
         $LTHRS = $LateHrs - $OTWorkedHrs;

      }
       if($LateHrs=='0')
      {
          $LTHRS=0;

      }
      if($LTHRS > 0)
      {
        $LateAmt = $LTDoubleAmt + $LTSingleAmt - $OTAmount;

      }
      else
      {
        $LateAmt =0;
        //echo "latehrs=$latehrs";
      }
       //echo "$Employee_PFno = latehrs $latehrs=$LateHrs - $OTWorkedHrs";

      $mbody.='<tr>';
      $mbody.='<td>Other Allowances</td><td>'.number_format($TotalAllowances,2).'</td><td>&nbsp;</td><td style="text-align: left;">'.number_format($TotalAllowances,2).'</td>';
      $mbody.='<td>Late Hrs</td>';
      $mbody.='<td>'.$latehrs.'</td><td>'.number_format($LateAmt,2).'</td>';
      $mbody.='</tr>';

     

      $mbody.='<tr>';
      $mbody.='<td style="border-bottom: 1px solid;border-top: 1px solid;"><b>UAN No.</b></td><td style="border-bottom: 1px solid;border-top: 1px solid;"><b>'.$uan.'</b></td><td>&nbsp;</td><td style="text-align: left;"></td>';
      $mbody.=' <td>Prof. Tax</td><td></td><td>'.$ProfTax.'</td>';
      $mbody.='</tr>';

       $mbody.='<td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>LIC Ded.</td><td></td><td style="text-align: right;">'.$Ded_LIC.'</td>';
     $mbody.=' </tr>';

      $mbody.='<tr>';
       $mbody.='<td></td><td></td><td>&nbsp;</td><td>&nbsp;</td><td>TDS Deduction</td><td></td><td>'.number_format($Ded_TDS).'</td>';
      $mbody.='</tr>';
     // <?
       if($paymentadjust=="")
       {
        $paymentadjust=0;
       }
       else
       {
        $paymentadjust=$paymentadjust;
       }

     $mbody.=' <tr>';
      $mbody.=' <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;&nbsp;&nbsp;&nbsp;</td><td ><td >Payment Adjust</td><td></td><td>'.number_format( $paymentadjust).'</td>';
      $mbody.=' </tr>';
      $mbody.='<tr>';
       $mbody.='<td>&nbsp;</td><td>&nbsp;</td>';
        $mbody.='<td>&nbsp;</td><td></td>';
        $mbody.='<td>Other Deduction</td><td ></td>';
        $mbody.='<td >'.number_format( $Ded_Other).
        '</td>';
      $mbody.='</tr>';
     

   
      $mbody.='<tr>';
   $Addition = $MonthlyWage + $Add_Arrears + $otAmt + $TotalAllowances;
   $Deduction = $Ded_TDS + $LateAmt + $pf + $esi + $Ded_LIC + $ProfTax + $Ded_Advance +  $Ded_Other + $paymentadjust;
   $NETPAY=$Addition - $Deduction;
   $ClosingBalance=$AdvOpeningBalance - $Ded_Advance;
   if($ClosingBalance < 0)
   {
    $ClosingBalance=$ClosingBalance*(-1);
   }
   $new_total=$Basic+$DA+$TotalAllowances;

     $mbody.='<tr>';
      $mbody.='<td>**TOTALS**</td><td style="border-bottom: 1px dashed;border-top: 1px dashed; text-align: left;">'.number_format($new_total,2).'</td><td style="text-align:end;"><div></div></td><td  style="border-bottom: 1px dashed;border-top: 1px dashed;">'.number_format($Addition,2).'</td><td></td><td></td><td><div style="border-bottom: 1px dashed;border-top: 1px dashed;text-align: right;">'.number_format($Deduction,2).'</div></td>';
      $mbody.='</tr>';

      $mbody.='<tr>';
      $mbody.='<td></td>';
      $mbody.='</tr>';
     // <?
     $Totaldeduction=$Ded_TDS + $LateAmt + $pf + $esi + $Ded_LIC + $ProfTax +  $Ded_Advance + $Ded_Other + $paymentadjust;
    
      $mbody.='<tr>';
      $mbody.='<td>Total Deductions</td><td>&nbsp;</td><td></td><td style="text-align: left;">'.number_format($Totaldeduction,2).'</td>';
      $mbody.='</tr>';

      $mbody.='<tr>';
      $mbody.='<td>**NET PAYABLE**</td><td></td><td></td>
      <td style="text-align: left;">'.number_format($NETPAY,2).'</td>
      <td></td><td >(Note:Advance closing as on'.$lastdayofmonth.'</td>
      <td>Rs'.number_format($ClosingBalance,2).')</td>';
     
      $mbody.='</tr>';
                 
               $mbody.='<tr>';
              $mbody.=' <td>Employee\'s Signature</td><td colspan="3" align="center">Authorised Signature</td>';
               $mbody.='</tr>';
               $mbody.='<tr>';
               $mbody.='<td>&nbsp;</td>';
               $mbody.='</tr>';
               $mbody.='</tbody';    
               $mbody.='</table>';
                $mbody.='</body></html>';


                  $config=array(
           'protocol'=>'smtp',
           'smtp_host'=>'ssl://smtp.googlemail.com',
           'smtp_port'=>465,
           'smtp_user'=>'accounts@company.com',
           'smtp_pass'=>'pspl2565100',
           'mailtype'=>'html',
           'charset'  => 'utf-8',
           'priority' => '1',
           'wordwrap'=>TRUE
          );


          /*$this->load->library('email',$config);
            $this->email->set_newline("\r\n");
            $this->email->from('accounts@cpany.com','PSPL');
            //$mail
            $this->email->to($mail);
            $this->email->subject('payslip');
            $this->email->message($mbody);
            $this->email->set_mailtype("html");
            //$this->email->attach('D:\Users\xyz\Desktop\images\abc.png');
            $test=$this->email->send();*/
            //$this->email->set_newline("\r\n");
            echo $mbody;

          if($test) 
          {
              echo "Email Send To $mail";
          }
          else 
          {

             echo "Email not Send To $mail";
            //show_error($this->email->print_debugger());
          }
                

                $j=$i%4;
                $i++;

            if($j==0)
            {
              
              $mbody.='</div>';
              $mbody.='<div class="single_record"> </div>';
            
            }

     
       // else
       // {
       //  echo "No records found..........";
       // }

         }
       }
     

   }
 }