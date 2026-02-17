<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Csendmail extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in 
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
    public function __construct()
     {
          parent::__construct();
          $d='';

     }

	  public function index()
	  {

	  }


    public function sendmail($company_name1,$month1,$year1,$user1,$branch1)
    {
      $flag=3;      
      include("paging.php");
      $company_name=str_replace("%20", " ", $company_name1);
      $month=str_replace("%20", " ", $month1);
      $year=str_replace("%20", " ", $year1);
      $user =str_replace("%20", " ", $user1);
      $branch=str_replace("%20", " ", $branch1);
      
      
      $date2 = strtotime ('01-'.$month.'-'.$year);
      $month_in_num=$date2;
      $month_in_num=date("m", $month_in_num);
      //$num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
      $num_of_days =date('t',strtotime('01-'.$month.''.$year));

      $monthsql=$month_in_num."/".$year;


      $str='';


     // echo "select * from db_companymaster where city='$branch'";
      $pfno=$esino=$address="";
     $sql201=mysql_query("select * from db_companymaster where city='$branch' and companyname LIKE '$company_name%'");
     if(mysql_num_rows($sql201)>0)
     {
        $row201=mysql_fetch_array($sql201);
        $address=$row201['address'];
        $pfno=$row201['pfno'];
        $esino=$row201['esino'];
     }
     

     if($branch=='MAPUSAGOA')
     {
       $esino='32530082610010803';
        $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
     }
     if($branch=='MAPUSAGOA Unit-1')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
       $esino='32530082610010803';
     }
     if($branch=='MAPUSAGOA Unit-2')
     {
       $sql201=mysql_query("select * from db_companymaster where city='MAPUSA' and companyname LIKE '$company_name%'");
     $row201=mysql_fetch_array($sql201);
     $address=$row201['address'];
     $pfno=$row201['pfno'];
     $esino=$row201['esino'];
       $esino='32530082610010803';
     }
     
     $str.='<table width="980px;" style="margin: 0 auto;empty-cells: show;" cellpadding="0" cellspacing="0">
     <thead>
     <tr>
     <th colspan="36" align="center">'.$company_name.'</th>
     </tr>
     <tr><th colspan="36" align="center">'.$address.'</th></tr>
     <tr><th colspan="36" align="center"><h1>MUSTER ROLL</h1></th></tr>
     <tr><td colspan="36" align="center">For the month : '.$month.' / '.$year.'</td></tr>
     <tr><td colspan="35" align="left">Branch : '.$branch.' &nbsp;&nbsp;&nbsp; PF NO: KN/HBL/'.$pfno.' &nbsp;&nbsp;&nbsp; ESI NO: '.$esino.'</td><td colspan="36" align="right">Page No.</td></tr>
     <tr>
     <td style="border: 1px solid;width: 50px;"><b>ID</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Name</b></td>';
     for($i=1;$i<=$num_of_days;$i++)
     {
        $str.='<td align="center" style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>D'.$i.'</b></td>';
      
     }
     //$i=$i-1;
     
     $str.='<td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;">&nbsp;<b>Working</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Leave</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Holiday</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Weekly Off</b></td>
     <td style="border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid;"><b>Total</b></td>
     </tr>
     </thead>
     <tbody>';

      if($flag==0)
      {

      }
      else
      {   //for all status
      //echo "select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and e.Status='$PMTMP' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' order by e.id";
      //ECHO "select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and e.Status='$PMTMP' and m.BranchName='$branch' and m.CompanyName='$company_name' order by e.id";
      $sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and m.BranchName='$branch' and m.CompanyName='$company_name' and e.Status='$user' order by e.id");
      $num1=mysql_num_rows($sql1);
      if($num1 > 0)
      {
        $col1=0;
        $col2=0;
        $col3=0;
        $col4=0;
        $col5=0;
        $col34=0;
        $col35=0;
        $col36=0;
        $col37=0;
        $col47=0;
        $col48=0;

        $count=0;
        $lvcnt=0;
      while($row1=mysql_fetch_array($sql1))
      {
        $id=$row1['id'];
        $Name=$row1['Name'];

     $str.='<tr style="height: 34px;">
     <td style="border-right: 1px solid; border-bottom: 1px solid; border-left: 1px solid;">'.$id.'</td>
     <td  style="border-right: 1px solid; border-bottom: 1px solid;">'.$Name.'</td>';
     
     for($j=1;$j<=$num_of_days;$j++)
     {
      
        $str.='<td align="center"  style="border-right: 1px solid; border-bottom: 1px solid;">';
        
          if($row1['D'.$j]=='PL')
          {
            $nvalue=$row1['id'];
           // $sql1=mysql_query("select * from db_employeemaster e,monthlychildattend m where e.id=m.ID and m.Month='$monthsql' and e.Status='$PMTMP' and m.BranchName='$branch' and m.CompanyName='$company_name' order by e.id");
           $sql21=mysql_query("select * from db_dailyattendance where ID='$nvalue' and Month='$monthsql' and Today_Date='$j' and CompanyName='$company_name'");
            while($row21=mysql_fetch_array($sql21))
           {
            if($row21['Other_Status']=='W.O.')
            {
               $dayattend='W.O.';
            }
            else
            {
               $dayattend=$row1['D'.$j];
            }
           }

           ///FOR MONTHLY ATTENDANCE
            $sql21=mysql_query("select * from db_monthlyattendance where ID='$nvalue' and Month='$monthsql' and date1='$j' and Company='$company_name'");
            while($row21=mysql_fetch_array($sql21))
           {
            if($row21['Other_Status']=='W.O.')
            {
               $dayattend='W.O.';
            }
            else
            {
               $dayattend=$row1['D'.$j];
            }
           }

         }
         else
         {
           $dayattend=$row1['D'.$j];
         }


      $str.=$dayattend.'</td>';
      
        $lvcnt=$row1['Leave1'];

        if($row1['D'.$j]=='P' || $row1['D'.$j]=='p' || $row1['D'.$j]=='T' )
        {
          $count=$count+1.00;
        }
        if($row1['D'.$j]=='PL/2' || $row1['D'.$j]=='P/2'|| $row1['D'.$j]=='UPL/2')
        {
          $count=$count+0.50;
         // $lvcnt=$lvcnt+0.50;
        }

        /////for weekly off and leave
                            $id=$row1['id'];
                            $weeklyoff=$row1['WeeklyOff'];
                             $sql21=mysql_query("select * from db_monthlyattendance where ID='$id' and Month='$monthsql' and date1='$i' and status='PL' and Other_Status='W.O.' and Company='$company_name'");
                              while($row21=mysql_fetch_array($sql21))
                             {
                               $weeklyoff=$weeklyoff-1;
                             }

                             //echo "select * from db_dailyattendance where ID='$id' and Today_Status='PL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'";
                           $sql21_1=mysql_query("select * from db_dailyattendance where ID='$id' and Today_Status='PL' and Other_Status='W.O.' and Month='$monthsql' and Today_Date='$i' and CompanyName='$company_name'");
                           $numrows=mysql_num_rows($sql21_1) ;
                           if($numrows>0)
                           {
                                while($row21_1=mysql_fetch_array($sql21_1))
                             {
                               $weeklyoff=$weeklyoff-1;
                             }
                           }


     }

    
      $str.='<td  style="border-right: 1px solid; border-bottom: 1px solid;">'.number_format($count,2).'</td>     
       <td  style="border-right: 1px solid; border-bottom: 1px solid;">'.number_format($lvcnt,2)/*echo $row1['Leave1'];*/.'</td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;">'.$row1['Holiday'].'</td>
       <td  style="border-right: 1px solid; border-bottom: 1px solid;">'.$weeklyoff.'</td>';
       
            $WeeklyOff=$row1['WeeklyOff'];
            $Absent=$row1['Absent'];
            //$dbtotal=$count+ $row1['Leave1']+$row1['Holiday'];
            $dbtotal=$count+$lvcnt+$row1['Holiday']+$weeklyoff;
            $count=0;
            //$dbtotal=$row1['Working']+ $row1['Leave1']+$row1['Holiday'];
            //$dbtotal=$dbtotal -($Absent);

            //$total=$dbtotal - ($WeeklyOff + $Absent);
            $working=$row1['Working'];
            $leave=$row1['Leave1'];
            $holiday=$row1['Holiday'];

            $col1=$col1+$col34+$working;
            $col2=$col2+$col35+$leave;

            $col3=$col3+$col36+$holiday;

            $col4=$col4+$col47+$weeklyoff;

            $col5=$col5+$col48+$working+$leave+$holiday+$weeklyoff;

            $dbtotal=number_format((float)$dbtotal, 2, '.', '');


       
       $str.='<td  style="border-right: 1px solid; border-bottom: 1px solid;">'.$dbtotal.'</td>
     </tr>';
      
      }     //$col2=$col2+0.5;

          $col1=number_format((float)$col1, 2, '.', '');
          $col2=number_format((float)$col2, 2, '.', '');
          $col3=number_format((float)$col3, 2, '.', '');
          $col4=number_format((float)$col4, 2, '.', '');
          $col5=number_format((float)$col5, 2, '.', '');
         
          $colsp=$i+1;
             $str.='<tr><td colspan="'.$colsp.'" style="border-left: 1px solid;;border-right: 1px solid; border-bottom: 1px solid;">**GRAND TOTAL**</td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;">'.$col1.'</td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;">'.$col2.'</td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;">'.$col3.'</td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;">'.$col4.'</td>
             <td  style="border-right: 1px solid; border-bottom: 1px solid;">'.$col5.'</td></tr>';
        
        }
        else
        {
         echo "Records not found";
        }
     }
      
     $str.='</tbody>
     </table>';
     
      
    //echo $str;


      $config=array(
           'protocol'=>'smtp',
           'smtp_host'=>'ssl://smtp.googlemail.com',
           'smtp_port'=>465,
           'smtp_user'=>'edp@seaeaglecruises.com',
           'smtp_pass'=>'edp19_Ang',
           'mailtype'=>'html',
           'charset'  => 'iso-8859-1',
           'priority' => '1',
           'wordwrap'=>TRUE
          );


          $this->load->library('email',$config);
            $this->email->set_newline("\r\n");
            $this->email->from('edp@seaeaglecruises.com');
            $emailid="edp@seaeaglecruises.com";
            $this->email->to($emailid);
            $this->email->subject('Muster Roll for the Month '.$month);
            $this->email->message($str);
            $this->email->set_mailtype("html");
            //$this->email->attach('D:\Users\xyz\Desktop\images\abc.png');
            $test=$this->email->send();
            //$this->email->set_newline("\r\n");

             if($test) {

              /*$file = fopen("mustroll-July.txt","w");
              fwrite($file,$str);  
              fclose($file);*/
               ?>
                <script>
                 alert("Email Send ");
                 window.close();
                </script>

               <?
             }
          else {

            ?>
                <script>
                 alert("Email Not send Plz check your internet connection");
                 window.close();
                </script>

               <?
          }
      }


    public function sendmail123($bid)
    {
     $str='';
     $str1='';
     $best='';
     $prevgroup='';
     $fg=0;

     $row93 = mysql_query("select * from db_emaildata where bid ='$bid'");
     while($row22=mysql_fetch_array($row93))
     {
          $emailid=$row22['emailid'];
          $subject1=$row22['subjest'];
          $message=nl2br($row22['message']);

     }
     $config=array(
           'protocol'=>'smtp',
           'smtp_host'=>'ssl://smtp.googlemail.com',
           'smtp_port'=>465,
           'smtp_user'=>'hr@seaeaglecruises.com',
           'smtp_pass'=>'angriya_hr2018',
           'mailtype'=>'html',
           'charset'  => 'iso-8859-1',
           'priority' => '1',
           'wordwrap'=>TRUE
          );

          $this->load->library('email',$config);
          $this->email->set_newline("\r\n");
          $this->email->from('hr@seaeaglecruises.com');
          $this->email->to($emailid);            
          $this->email->subject($subject1);
          $this->email->message($message);
          $this->email->set_mailtype("html");
          $test=$this->email->send();

          if($test) {
               ?>
                <script>
                 alert("E-mail Send Successfully");
                 //window.location.href='forgot_password.php?invid=2';
                 window.close();
                </script>

               <?php
               
               }
          else {

            ?>
                <script>
                 alert("Email Not send Plz check your internet connection");

                 //window.close();
                </script>

               <?php
             

          }


    }
    
    public function sendBirthDatemail($idstr)
    {
      $src=base_url()."assets/images/happyBirthday.png";          
      $exempid=explode(',', $idstr);
      for($b=0;$b<sizeof($exempid);$b++)
      {
          $message='';
          $empid=$exempid[$b];
          $row93=mysql_query("select * from db_employeemaster a  where a.EmpLeft='0' and a.id='$empid' and (dobmailbit='0' or dobmailbit is null)");
          if(mysql_num_rows($row93)>0)
          {  
              while($row22=mysql_fetch_array($row93))
              {
                  $Name=$row22['Name'];
                  $BranchName=$row22['BranchName'];
                  $Designation=$row22['Designation'];
                  $department=$row22['TimeSheet'];
                  $PhoneNo=$row22['PhoneNo'];
                  $emailid=$row22['emailid'];
                  $Sex=$row22['Sex'];
                  $BirthDate=$row22['BirthDate'];
                  $BirthDate=date('d-m-Y',strtotime($BirthDate));
                  
                  $subject1="Happy Birthday ".$Name;
                  $message.='<img src="https://asset.holidaycardsapp.com/assets/card/j_bdhim_005-d622eeb0e8c809bde37f7bb1197aaa4f.png">';
              }

              $config=array(
               'protocol'=>'smtp',
               'smtp_host'=>'ssl://smtp.googlemail.com',
               'smtp_port'=>465,
               'smtp_user'=>'hr@seaeaglecruises.com',
               'smtp_pass'=>'angriya_hr2018',
               'mailtype'=>'html',
               'charset'  => 'iso-8859-1',
               'priority' => '1',
               'wordwrap'=>TRUE
              );

              $this->load->library('email',$config);
              $this->email->set_newline("\r\n");
              $this->email->from('hr@seaeaglecruises.com');
              $this->email->to($emailid);
              $this->email->subject($subject1);                      
              $this->email->message($message);              
              $this->email->set_mailtype("html");
              
              $test=$this->email->send();
              if($test) {
                  $updateqry=mysql_query("update db_employeemaster set dobmailbit='1' where EmpLeft='0' and id='$empid'");
              }
          }
      }
      if($test) {
           ?>
            <script>
             alert("E-mail Send Successfully");
             //window.location.href='forgot_password.php?invid=2';
             window.close();
            </script>

           <?php
           
           }
      else {

        ?>
            <script>
             alert("Email Not send Plz check your internet connection");

             //window.close();
            </script>

           <?php         
      }
    }

    function upload_file(){
      $config['upload_file'] = 'upload/';
      $config['allowed_types'] = 'jpg/png/jpeg';

    }
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */