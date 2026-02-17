<?php
	    if(!isset($_SESSION))
		{
				session_start();
                //ob_start();
	    }
     include('dbconnection.php');
     include('paging.php');

     ?>
      <style>
      .break
      {
         page-break-before: always;

      }

      </style>
     <?
     ////////govind done for form14  leave register code
       //PMT click

        $company_name=$_SESSION['COMPANY_NAME'];
        $month=$_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];
        $user = $_SESSION["status"];
        $date2 = strtotime ($month);
        $month_in_num=$date2;
        $month_in_num=date("m", $month_in_num);
        $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_in_num, $year);
        $month1='01/'.$year;
        $month12='12/'.$year;

        $monthsql=$month_in_num."/".$year;

        $employeeid=$_REQUEST['employeeid'];
        $oper=$_REQUEST['oper'];

        if($oper=='previewdetails')
        {

    $str1 = "DELETE FROM form14";
    $sql1=mysql_query($str1);

    //echo "select id from db_monthlywage where companyname = '$company_name' and id='$employeeid' and month1>='$month1'  and month1<= '$month12' ";
    $str3 = mysql_query("select id from db_monthlywage where companyname = '$company_name' and id='$employeeid' and month1>='$month1'  and month1<= '$month12' ");
    $num1=mysql_num_rows($str3);
      if($num1>0)
      {
      while($row1=mysql_fetch_array($str3))
      {
        $id=$row1['id'];
        $L1 = "-"; $L2 = "-"; $L3 = "-"; $L4 = "-"; $L5 = "-"; $L6 = "-"; $L7 = "-"; $L8 = "-"; $L9 = "-"; $L10 = "-";
        $L11 = "-"; $L12 = "-"; $L13 = "-";

        $CL1 = 0; $CL2 = 0; $CL3 = 0; $CL4 = 0; $CL5 = 0; $CL6 = 0; $CL7 = 0; $CL8 = 0; $CL9 = 0; $CL10 = 0; $CL11 = 0; $CL12 = 0;
        $EL1 = 0; $EL2 = 0; $EL3 = 0; $EL4 = 0; $EL5 = 0; $EL6 = 0; $EL7 = 0; $EL8 = 0; $EL9 = 0; $EL10 = 0; $EL11 = 0; $EL12 = 0;

        $jan1 = 0; $feb1 = 0; $mar1 = 0;
        $jan2 = 0; $feb2 = 0; $mar2 = 0;
        $jan3 = 0; $feb3 = 0; $mar3 = 0;

        $apr = 0; $may = 0; $jun = 0; $jul = 0; $aug = 0; $sept = 0; $oct = 0; $nov = 0; $dec = 0;
        $apr1 = 0; $may1 = 0; $jun1 = 0; $jul1 = 0; $aug1 = 0; $sept1 = 0; $oct1 = 0; $nov1 = 0; $dec1 = 0;
        $apr2 = 0; $may2 = 0; $jun2 = 0; $jul2 = 0; $aug2 = 0; $sept2 = 0; $oct2 = 0; $nov2 = 0; $dec2 = 0;
        $apr3 = 0; $may3 = 0; $jun3 = 0; $jul3 = 0; $aug3 = 0; $sept3 = 0; $oct3 = 0; $nov3 = 0; $dec3 = 0;

       // echo"select Working,Holiday,absent,leave1,month,name  from monthlychildattend where id='$id' and month>='$month1' and month <= '$month12' order by month";
        $str4 = mysql_query("select Working,Holiday,absent,leave1,month,name from monthlychildattend where ID='$id' and month>='$month1' and month <= '$month12' order by month");
         $num2=mysql_num_rows($str4);
      if($num2 > 0)
      {
      while($row2=mysql_fetch_array($str4))
      {
           $name=$row2['name'];
           $montha = $row2['month'];
          // echo $row2['month']."-----";
                if($row2['month'] == "01/".$year)
                {
                    $jan = $row2['Working'];   //Present
                    $jan1 =$row2['Holiday'];   //Holiday
                    $jan2 = $row2['absent'];   //Absent
                    $jan3 = $row2['leave1'];   //Leave
                   //

                    $str10 = mysql_query("select * from monthlychildattend where ID='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1; $i<=31;$i++)
                        {
                         if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            $L1 = $L1.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                $L1 = $L1.",".($i);
                        }

                        }
                   }

                }


                if($row2['month'] == '02/'.$year)
                {
                    $feb = $row2['Working'];   ///Present
                    $feb1 =$row2['Holiday'];  //Holiday
                    $feb2 = $row2['absent'];  //Absent
                    $feb3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];
                     $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1; $i<=31;$i++)
                      {
                      if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            $L2 = $L2.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                $L2 = $L2.",".($i);
                        }

                        }
                    }

                }

                 if($row2['month'] == '03/'.$year)
                {
                    $mar = $row2['Working'];   ///Present
                    $mar1 =$row2['Holiday'];  //Holiday
                    $mar2 = $row2['absent'];  //Absent
                    $mar3 = $row2['leave1'];   //Leave
                  //  $month12 = $row2['month'];

                    $str10 = mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1; $i<=31;$i++)
                         {
                        if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            $L3 = $L3.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                $L3 = $L3.",".($i);
                        }


                        }
                   }

                }

                 if($row2['month'] == '04/'.$year)
                {
                    $apr = $row2['Working'];   ///Present
                    $apr1 =$row2['Holiday'];  //Holiday
                    $apr2 = $row2['absent'];  //Absent
                    $apr3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        For ($i = 1; $i<=31;$i++)
                         {
                       if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            $L4 = $L4.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                $L4 = $L4.",".($i);
                        }


                        }
                   }

                }

                if($row2['month'] == '05/'.$year)
                {
                    $may = $row2['Working'];   ///Present
                    $may1 =$row2['Holiday'];  //Holiday
                    $may2 = $row2['absent'];  //Absent
                    $may3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1; $i<=31;$i++)
                      {
                        if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            $L5 = $L5.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                $L5 = $L5.",".($i);
                        }


                        }
                   }

                }

                if($row2['month'] == '06/'.$year)
                {
                    $jun = $row2['Working'];   ///Present
                    $jun1 =$row2['Holiday'];  //Holiday
                    $jun2 = $row2['absent'];  //Absent
                    $jun3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 = mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for($i = 1;$i<=31;$i++)
                         {

                      if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            $L6 = $L6.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                $L6 = $L6.",".($i);
                        }

                        }
                   }

                }

               if($row2['month'] == '07/'.$year)
                {
                    $jul = $row2['Working'];   ///Present
                    $jul1 =$row2['Holiday'];  //Holiday
                    $jul2 = $row2['absent'];  //Absent
                    $jul3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                      {
                    if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            $L7 = $L7.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                $L7 = $L7.",".($i);
                        }

                        }
                    }

                }

                    if($row2['month'] == '08/'.$year)
                {
                    $aug = $row2['Working'];   ///Present
                    $aug1 =$row2['Holiday'];  //Holiday
                    $aug2 = $row2['absent'];  //Absent
                    $aug3 = $row2['leave1'];   //Leave
                    //$month12 = $row2['month'];

                    $str10 = mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                    $num3=mysql_num_rows($str10);
                    $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                        {
                              if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            $L8 = $L8.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                $L8 = $L8.",".($i);
                        }

                        }
                   }

                }

                      if($row2['month'] == '09/'.$year)
                {
                    $sept = $row2['Working'];   ///Present
                    $sept1 =$row2['Holiday'];  //Holiday
                    $sept2 = $row2['absent'];  //Absent
                    $sept3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 = mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                      {
                            if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            $L9 = $L9.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                $L9 = $L9.",".($i);
                        }


                        }
                   }

                }

                      if($row2['month'] == '10/'.$year)
                {
                    $oct = $row2['Working'];   ///Present
                    $oct1 =$row2['Holiday'];  //Holiday
                    $oct2 = $row2['absent'];  //Absent
                    $oct3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                         {
                     if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            $L10 = $L10.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                $L10 = $L10.",".($i);
                        }


                     }
                   }

                }

                 if($row2['month'] == '11/'.$year)
                {
                    $nov = $row2['Working'];   ///Present
                    $nov1 =$row2['Holiday'];  //Holiday
                    $nov2 = $row2['absent'];  //Absent
                    $nov3 = $row2['leave1'];   //Leave
                   // $month12 = $row2['month'];

                    $str10 = mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                         {
                        if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            $L11 = $L11.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                $L11 = $L11.",".($i);
                        }


                        }
                   }

                }

                 if($row2['month'] == '12/'.$year)
                {
                    $dec = $row2['Working'];   ///Present
                    $dec1 =$row2['Holiday'];  //Holiday
                    $dec2 = $row2['absent'];  //Absent
                    $dec3 = $row2['leave1'];   //Leave

                    $str10 =mysql_query("select * from monthlychildattend where ID ='$id' AND month='$montha'");
                     $num3=mysql_num_rows($str10);
                     $row3=mysql_fetch_array($str10);
                    if($num3 > 0)
                    {
                        for ($i = 1;$i<=31;$i++)
                       {
                         if (($row3['D'.$i] == "H-PL") || ($row3['D'.$i] == "H-CL") || ($row3['D'.$i] == "H-ML") || ($row3['D'.$i] == "PL/2") || ($row3['D'.$i] == "CL/2") || ($row3['D'.$i] == "ML/2") )
                        {
                            //$L12 = $L12.",".($i - 4)."/2";
				 $L12 = $L12.",".($i)."/2";
                        }
                        else if (($row3['D'.$i] == "PL") || ($row3['D'.$i] == "ML") || ($row3['D'.$i] == "CL"))
                        {
                                //$L12 = $L12.",".($i - 4);
				 $L12 = $L12.",".($i);

                        }

                        }
                   }

                }







              }
              }



        //-----------Calculating for Last Year---------------


        $Presents = 0; $Absents = 0; $Holiday = 0; $leaves = 0; $Weeklyoff = 0;

        //Call Previous_Year(MSal.Fields(0))
       //
 // This Module is to count From Prev Year Jan to Mar data




$PastYear = $year - 1;


/*  $link = mysql_connect('localhost','root','',false,196608);
  if($link)
 {
   $db = mysql_select_db("payroll".$PastYear);

 }
 else
 {
   echo "Connection Failed";
 }*/

 $db_name="payroll".$PastYear;
 //echo "$db_name";
 $month11="01/".$PastYear;
 $month112="12/".$PastYear;
 //echo "select sum(Working),sum(Holiday),sum(Leave1),sum(Absent)from $db_name.monthlychildattend where id='$id' AND month>='$month11' and month<= '$month112'" ;
$str20 = mysql_query("select sum(Working),sum(Holiday),sum(Leave1),sum(Absent)from $db_name.monthlychildattend where ID='$id' AND month>='$month11' and month<= '$month112'");
$num20= mysql_num_rows($str20);


if($num20 > 0)
{




    while($row20 =mysql_fetch_array($str20))
   {

    

    $Presents = $row20['sum(Working)'];  //(0)), 0, rsOLD.Fields(0))
    $Absents = $row20['sum(Absent)'];   //IIf(IsNull(rsOLD.Fields(3)), 0, rsOLD.Fields(3))
    $Holiday = $row20['sum(Holiday)'];   // IIf(IsNull(rsOLD.Fields(1)), 0, rsOLD.Fields(1))
    $leaves = $row20['sum(Leave1)'];    //IIf(IsNull(rsOLD.Fields(2)), 0, rsOLD.Fields(2))
   }

}



 //include('dbconnection.php');
        //----------------------------------------------------
       //------------Fetch OpenPL,CreditPL from EmployeeMaster------------

        $Credit_PL = 0; $Open_PL = 0;


        //echo "select OpeningPL,CreditPL,Status,JoinDate,LeftDate from db_employeemaster where id='$id' and status='PMT'<br/>";
        $str11=mysql_query("select OpeningPL,CreditPL,Status,JoinDate,LeftDate from db_employeemaster where id='$id' and Status='$user'");
       $num11=mysql_num_rows($str11);
      if($num11 > 0)
      {
      $row11=mysql_fetch_array($str11);
            $joinyear = date(Y,strtotime($row11['JoinDate']));
            //$joinyear=date($row11['JoinDate'])
            $Credit_PL =$row11['CreditPL'];
            $Open_PL =$row11['OpeningPL'];

        //-----------------------------------------------------------------
        //----------------Check For Eligibility----------------------------

        $TotalPresent = 0; $Credit = 0; $FactoryPresent = 0; $Days = 0;
        $FactoryPresentJAN = 0; $FactoryPresentFEB = 0; $FactoryPresentMAR = 0; $FactoryPresentAPR = 0; $FactoryPresentMAY = 0; $FactoryPresentJUN = 0; $FactoryPresentJUL = 0; $FactoryPresentAUG = 0; $FactoryPresentSEP = 0; $FactoryPresentOCT = 0; $FactoryPresentNOV = 0; $FactoryPresentDEC = 0;
        $TotalPresent = $jan + $feb + $mar + $apr + $may + $jun + $jul + $aug + $sept + $oct + $nov + $dec;
        //echo $year;

        $FactoryPresentJAN = $jan + $jan1 + $jan2 + $jan3;
        $FactoryPresentFEB = $feb + $feb1 + $feb2 + $feb3;
        $FactoryPresentMAR = $mar + $mar1 + $mar2 + $mar3;

        $FactoryPresentAPR = $apr + $apr1 + $apr2 + $apr3;
        $FactoryPresentMAY = $may + $may1 + $may2 + $may3;
        $FactoryPresentJUN = $jun + $jun1 + $jun2 + $jun3;

        $FactoryPresentJUL = $jul + $jul1 + $jul2 + $jul3;
        $FactoryPresentAUG = $aug + $aug1 + $aug2 + $aug3;
        $FactoryPresentSEP = $sept + $sept1 + $sept2 + $sept;

        $FactoryPresentOCT = $oct + $oct1 + $oct2 + $oct3;
        $FactoryPresentNOV = $nov + $nov1 + $nov2 + $nov3;
        $FactoryPresentDEC = $dec + $dec1 + $dec2 + $dec3;

        $FactoryPresent = $FactoryPresentJAN + $FactoryPresentFEB + $FactoryPresentMAR + $FactoryPresentAPR + $FactoryPresentMAY + $FactoryPresentJUN + $FactoryPresentJUL + $FactoryPresentAUG + $FactoryPresentSEP + $FactoryPresentOCT + $FactoryPresentNOV + $FactoryPresentDEC;

         if($user=="TMP")
       {
             if($row11['JoinDate'] != "")
           {
              if($joinyear < $year)
              {

                 $Credit = round((($TotalPresent) / 20),0) ;

              }
                else if ($joinyear == $year)
                {
                    if ($row11['LeftDate'] == "")
                    {

                            $Credit =round((($TotalPresent) / 20),0);


                      }
                 }
              }
                    else
                    {
                         $lefmonth = date(m,strtotime($row11['leftDate']));
                        if ($lefmonth <= 11)
                       {
                         //--------Put 2-3rd formula------------
                            $Days = round(($FactoryPresent) * (2 / 3));

                            if ($TotalPresent >= $Days)
                            {
                                $Credit = round(($TotalPresent) / 20);
                            }
                            else if ($TotalPresent < $Days)
                            {
                                $Credit = 0;
                            }

                        }
                        else
                        {
                            $Credit = round(($TotalPresent) / 20);
                        }

                   }
       }
       else
       {
           if($row11['JoinDate'] != "")
           {
              if($joinyear < $year)
              {

                        $Credit = round((($TotalPresent) / 20),0) ;

              }
              else if ($joinyear == $year)
              {
                 if ($row11['LeftDate'] == "")
                 {

                 $Credit = round($TotalPresent / 20);

                 }
              }
           }
           else
           {
            $lefmonth = date(m,strtotime($row11['leftDate']));
            if ($lefmonth <= 11)
            {
                         //--------Put 2-3rd formula------------
                $Days = round(($FactoryPresent) * (2 / 3));
                if ($TotalPresent >= $Days)
                {
                $Credit = round(($TotalPresent) / 20);
                }
                else if ($TotalPresent < $Days)
                {
                $Credit = 0;
                }

            }
            else
            {
                $Credit = round(($TotalPresent) / 20);
            }

           }


       }

            }


            //Check this PMT only


       //-----------------------------------------------------------------
        //PMT only
     //  echo     "Insert into form14 values('$id','$name','$jan','$feb','$mar','$apr','$may','$jun','$jul','$aug','$sept','$oct','$nov','$dec','$jan1','$feb1','$mar1','$apr1','$may1','$jun1','$jul1','$aug1','$sept1','$oct1','$nov1','$dec1','$jan2','$feb2','$mar2','$apr2','$may2','$jun2','$jul2','$aug2','$sept2','$oct2','$nov2','$dec2','$jan3','$feb3','$mar3','$apr3','$may3','$jun3','$jul3','$aug3','$sept3','$oct3','$nov3','$dec3','$L1','$L2','$L3','$L4','$L5','$L6 ','$L7','$L8','$L9','$L10 ','$L11 ','$L12 ', '$Presents' , '$Holiday' , '$Absents' , '$leaves' , '$Credit_PL' , '$Open_PL' , '$TotalPresent' , '$Credit'";
           /* $STR3 = mysql_query("Insert into form14 values('$id','$name','$jan','$feb','$mar','$apr','$may','$jun','$jul','$aug','$sept','$oct','$nov','$dec','$jan1','$feb1','$mar1','$apr1','$may1','$jun1','$jul1','$aug1','$sept1','$oct1','$nov1','$dec1','$jan2','$feb2','$mar2','$apr2','$may2','$jun2','$jul2','$aug2','$sept2','$oct2','$nov2','$dec2','$jan3','$feb3','$mar3','$apr3','$may3','$jun3','$jul3','$aug3','$sept3','$oct3','$nov3','$dec3','$L1','$L2','$L3','$L4','$L5','$L6 ','$L7','$L8','$L9','$L10 ','$L11 ','$L12 ','$CL1','$CL2','$CL3','$CL4','$CL5','$CL6 ','$CL7','$CL8','$CL9','$CL10 ','$CL11 ','$CL12 ', '$Presents' , '$Holiday' , '$Absents' , '$leaves' , '$Credit_PL' , '$Open_PL' ,'$Credit_CL','$Open_CL', '$TotalPresent' , '$Credit' ,'$CreditCl' )");*/

             $STR3 = mysql_query("Insert into form14 values('$id','$name','$jan','$feb','$mar','$apr','$may','$jun','$jul','$aug','$sept','$oct','$nov','$dec','$jan1','$feb1','$mar1','$apr1','$may1','$jun1','$jul1','$aug1','$sept1','$oct1','$nov1','$dec1','$jan2','$feb2','$mar2','$apr2','$may2','$jun2','$jul2','$aug2','$sept2','$oct2','$nov2','$dec2','$jan3','$feb3','$mar3','$apr3','$may3','$jun3','$jul3','$aug3','$sept3','$oct3','$nov3','$dec3','$L1','$L2','$L3','$L4','$L5','$L6 ','$L7','$L8','$L9','$L10 ','$L11 ','$L12 ', '$Presents' , '$Holiday' , '$Absents' , '$leaves' , '$Credit_PL' , '$Open_PL' , '$TotalPresent' , '$Credit' )");


          

            $L1 = ""; $L2 = ""; $L3 = ""; $L4 = ""; $L5 = ""; $L6 = ""; $L7 = ""; $L8 = ""; $L9 = ""; $L10 = ""; $L11 = ""; $L12 = "";


       }
       }

     //  echo $Presents."--".$Absents."--".$Holiday."--".$leaves;

     ////finish
     //echo "SELECT * FROM form14 a,db_employeemaster b WHERE a.id=b.id AND b.id='$employeeid'";
     //echo "select * from form14 where id='$employeeid'<br/>";
     //$strg1=mysql_query("select * from form14 where id='$employeeid';");    //Askarli 07-Mar-2015
     $strg1=mysql_query("SELECT * FROM form14 a,db_employeemaster b WHERE a.id=b.id AND b.id='$employeeid' and Status='$user'");
     $num1=mysql_num_rows($strg1);
      if($num1>0)
      {
      while($row1=mysql_fetch_array($strg1))
      {
                $id=$row1['id'];
                $name=$row1['name'];
                $Father_Husband_Name=$row1['Father_Husband_Name'];
                $Designation= $row1['Designation'];
                $JoinDate=$row1['JoinDate'];
                $el_earned = $row1['Credit_ToNExtYear'];
                $p1=$row1['p1'];
                $p2=$row1['p2'];
                $p3=$row1['p3'];
                $p4=$row1['p4'];
                $p5=$row1['p5'];
                $p6=$row1['p6'];
                $p7=$row1['p7'];
                $p8=$row1['p8'];
                $p9=$row1['p9'];
                $p10=$row1['p10'];
                $p11=$row1['p11'];
                $p12=$row1['p12'];
                $h1=$row1['h1'];
                $h2=$row1['h2'];
                $h3=$row1['h3'];
                $h4=$row1['h4'];
                $h5=$row1['h5'];
                $h6=$row1['h6'];
                $h7=$row1['h7'];
                $h8=$row1['h8'];
                $h9=$row1['h9'];
                $h10=$row1['h10'];
                $h11=$row1['h11'];
                $h12=$row1['h12'];
                $a1=$row1['a1'];
                $a2=$row1['a2'];
                $a3=$row1['a3'];
                $a4=$row1['a4'];
                $a5=$row1['a5'];
                $a6=$row1['a6'];
                $a7=$row1['a7'];
                $a8=$row1['a8'];
                $a9=$row1['a9'];
                $a10=$row1['a10'];
                $a11=$row1['a11'];
                $a12=$row1['a12'];
                $PL1=$row1['PL1'];
                $PL2=$row1['PL2'];
                $PL3=$row1['PL3'];
                $PL4=$row1['PL4'];
                $PL5=$row1['PL5'];
                $PL6=$row1['PL6'];
                $PL7=$row1['PL7'];
                $PL8=$row1['PL8'];
                $PL9=$row1['PL9'];
                $PL10=$row1['PL10'];
                $PL11=$row1['PL11'];
                $PL12=$row1['PL12'];
                $PLDATE1=$row1['PLDATE1'];
                $PLDATE2=$row1['PLDATE2'];
                $PLDATE3=$row1['PLDATE3'];
                $PLDATE4=$row1['PLDATE4'];
                $PLDATE5=$row1['PLDATE5'];
                $PLDATE6=$row1['PLDATE6'];
                $PLDATE7=$row1['PLDATE7'];
                $PLDATE8=$row1['PLDATE8'];
                $PLDATE9=$row1['PLDATE9'];
                $PLDATE10=$row1['PLDATE10'];
                $PLDATE11=$row1['PLDATE11'];
                $PLDATE12=$row1['PLDATE12'];
                 $Previous_Present=$row1['Previous_Present'];
                $Previous_Holiday=$row1['Previous_Holiday'];
                $Previous_Absent=$row1['Previous_Absent'];
                $Previous_Leave=$row1['Previous_Leave'];
                $Credit_PL=$row1['Credit_PL'];
                $Open_PL=$row1['Open_PL'];

                $Calculation_Present=$row1['Calculation_Present'];
                $Credit_ToNExtYear=$row1['Credit_ToNExtYear'];
     ?>


     <table  class='maintable' border=0 cellspacing=0  id="table2" style="border:solid 1px;margin:0 auto">
     <thead>
      <tr>
     <td class='bordertopright'>Serial No</td>
     <td class='bordertopright'><? echo $id;?></td>
     <td class='bordertopright' colspan="7" style="text-align: center;">Under Karnataka Factories 1969</td>
     <td class='bordertopright' colspan="3">Name:<? echo $name;?></td>
     </tr>
     <tr>
     <td class='bordertopright' colspan="12" style="text-align: center">Form No. 14   See Rule[114]</td>
     </tr>
     <tr>
     <td class='bordertopright' colspan="4">Serial No in the Register of Audit/Child</td>
     <td class='bordertopright' colspan="4" style="text-align: center;">Register of Leave with Wages for the Year <? echo $year ;?></td>
     <td class='bordertopright' colspan="4"></td>
     </tr>
     <tr>
     <td class='bordertopright' colspan="4">Workers</td>
     <td class='bordertopright' colspan="4"></td>
     <td class='bordertopright' colspan="4">Father/Husband Name:<? echo $Father_Husband_Name;?></td>
     </tr>
     <tr>
     <td class='bordertopright' colspan="8">Name of The Factory:<?echo $company_name; ?> </td>
     <td class='bordertopright' colspan="4">Particulars of workers:  <? echo $Designation;?></td>
     </tr>
     <tr>
     <td class='bordertopright' colspan="4">3360/1, GONDHALI GALLI, BELGAUM </td>
     <td class='bordertopright' colspan="4"></td>
     <td class='bordertopright' colspan="4">Adult/Child: <? echo $Designation;?></td>
     </tr>
       <tr>
     <td class='bordertopright' colspan="4">Designation: <? echo $Designation;?> </td>
     <td class='bordertopright' colspan="4"></td>
     <td class='bordertopright' colspan="4">Date and Amount of Payment: </td>
     </tr>
       <tr>
     <td class='bordertopright' colspan="4">Date of entry into service: <? echo $JoinDate;?>  </td>
     <td class='bordertopright' colspan="4"></td>
     <td class='bordertopright' colspan="4">Made in lieu of leave due</td>
     </tr>
     <tr>
     <td class='bordertopright' colspan="4">Licence No:</td>
     <td class='bordertopright' colspan="4"></td>
     <td class='bordertopright' colspan="4">Date of Discharge</td>
     </tr>

            <tr bgcolor="#888888">
            </tr>
       <tr>
                <th class='allborder'  style="empty-cells: show;"></th>
                <th  class='allborder' colspan="5"  style="">No of Days worked During The Previous Year</th>
                <th class='allborder'  colspan="6" style="empty-cells: show;"></th>


     </tr>
     <tr>
                <td class='allborder'  style="">Date Month and Year</td>
                <td class='allborder'  style="">No of Days Of work performed</td>
                <td class='allborder'  style="">No of Days holidays</td>
                <td class='allborder'  style="">No of Days Absent</td>
                <td class='allborder'  style="">No of Days Leave Enjoyed</td>
                <td class='allborder'  style="">Total Column 1 to 4</td>
                <td class='allborder'  style="">Leave to credit Balance of leave</td>
                <td class='allborder'  style="">Leave earned during the previous Year</td>
                <td class='allborder'  style="">Leave to credit total of Column 6 and 7</td>
                <td class='allborder'  style="">Leave Enjoyed</td>
                <td class='allborder'  style="">Balance Leave to credit</td>
                <td class='allborder'  style="">Remark</td>

     </tr>
     <tr>
                <td  class='allborder'  style=""></td>
                <td class='allborder'  style="">(1)</td>
                <td class='allborder'  style="">(2)</td>
                <td class='allborder'  style="">(3)</td>
                <td class='allborder'  style="">(4)</td>
                <td class='allborder'  style="">(5)</td>
                <td class='allborder'  style="">(6)</td>
                <td class='allborder'  style="">(7)</td>
                <td class='allborder'  style="">(8)</td>
                <td class='allborder'  style="">(9)</td>
                <td class='allborder'  style="">(10)</td>
                <td class='allborder'  style="empty-cells: show;"></td>

     </tr>
        </thead>
          <tr>
                       <td class='allborder' style="text-align: center;"><?php echo $year-1;?></td>
                       <td class='allborder' style="text-align: center;" ><? echo $Previous_Present;?></td>
                       <td class='allborder' style="text-align: center;" ><? echo $Previous_Holiday;?></td>
                       <td class='allborder' style="text-align: center;" ><? echo $Previous_Absent;?></td>
                       <td class='allborder' style="text-align: center;" ><? echo $Previous_Leave;?></td>
                       <?
                          $total_previous_yearc1_c4 = $Previous_Present+$Previous_Holiday+$Previous_Absent+$Previous_Leave;
                       ?>
                       <td class='allborder' style="text-align: center;"><? echo $total_previous_yearc1_c4;?></td>
                       <td class='allborder' style="text-align: center;"><? echo $Open_PL;?></td>
                       <td class='allborder' style="text-align: center;" ><? echo $Credit_PL;?></td>

                       <? $total_6_7 =$Credit_PL+$Open_PL; ?>
                       <td class='allborder' style="text-align: center;" ><? echo $total_6_7;?></td>
                       <td class='allborder' style="empty-cells: show;" ></td>
                       <td class='allborder' style="empty-cells: show;" ></td>
                       <td class='allborder' style="empty-cells: show;" ></td>


          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center; border-right: 1px solid;"><? echo "JAN".$year;?> </td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $p1;?></td>
                       <td class='bordertopright' style="text-align: center; border-right: 1px solid;"><? echo $h1;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $a1;?></td>
                       <td class='bordertopright' style="text-align: center; border-right: 1px solid;"><? echo $PL1;?></td>
                       <? $tot_p1h1a1pl1 = $p1+$h1+$a1+$PL1;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;" ><? echo $tot_p1h1a1pl1;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;" ></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;" ></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PLDATE1 ;?></td>

  <?
$PL_TOTAL = 0;

// Split by comma
$items = explode(",", $PLDATE1);

foreach ($items as $item) {
    $item = trim($item);

    // Ignore empty or invalid markers
    if ($item === "" || $item === "-") {
        continue;
    }

    // Half day if contains /
    if (strpos($item, "/") !== false) {
        $PL_TOTAL += 0.5;
    }
    // Full day only if it is a number
    elseif (ctype_digit($item)) {
        $PL_TOTAL += 1;
    }
    // Anything else → ignore (safety)
}

// Balance calculation
$BL1 = ($Credit_PL + $Open_PL) - $PL_TOTAL;
?>

                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $BL1; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo "FEB".$year;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $p2;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $h2;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $a2;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PL2;?></td>
                       <? $tot_p2h2a2pl2 = $p2+$h2+$a2+$PL2;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $tot_p2h2a2pl2;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PLDATE2 ;?></td>
                     
          <?
 
$PL_TOTAL = 0;

$items = explode(",", $PLDATE2);

foreach ($items as $item) 
{
    $item = trim($item);

      if ($item === "" || $item === "-") 
    {
        continue;
    }

    if (strpos($item, "/") !== false)
     {
        $PL_TOTAL += 0.5;
    } 
    else 
    {
        $PL_TOTAL += 1;
    }
}


if($PLDATE2=='-')
{
    $PL_TOTAL=0;
}
else
{
    $PL_TOTAL=$PL_TOTAL;
}
$BL2 = $BL1 - $PL_TOTAL;


?>
   
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $BL2; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo "MAR".$year;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $p3;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $h3;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $a3;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PL3;?></td>
                       <? $tot_p3h3a3pl3 = $p3+$h3+$a3+$PL3;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $tot_p3h3a3pl3;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PLDATE3 ;?></td>
                       
         <?
 
$PL_TOTAL = 0;

$items = explode(",", $PLDATE3);

foreach ($items as $item) 
{
    $item = trim($item);

      if ($item === "" || $item === "-") 
    {
        continue;
    }

    if (strpos($item, "/") !== false)
     {
        $PL_TOTAL += 0.5;
    } 
    else 
    {
        $PL_TOTAL += 1;
    }
}


if($PLDATE3=='-')
{
    $PL_TOTAL=0;
}
else
{
    $PL_TOTAL=$PL_TOTAL;
}
$BL3 = $BL2 - $PL_TOTAL;


?>
   
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $BL3; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo "APR".$year;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $p4;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $h4;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $a4;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PL4;?></td>
                       <? $tot_p4h4a4pl4 = $p4+$h4+$a4+$PL4;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $tot_p4h4a4pl4;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PLDATE4 ;?></td>
                      
           <?
 
$PL_TOTAL = 0;

$items = explode(",", $PLDATE4);

foreach ($items as $item) 
{
    $item = trim($item);

      if ($item === "" || $item === "-") 
    {
        continue;
    }

    if (strpos($item, "/") !== false)
     {
        $PL_TOTAL += 0.5;
    } 
    else 
    {
        $PL_TOTAL += 1;
    }
}


if($PLDATE4=='-')
{
    $PL_TOTAL=0;
}
else
{
    $PL_TOTAL=$PL_TOTAL;
}
$BL4 = $BL3 - $PL_TOTAL;


?>
   
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $BL4; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo "MAY".$year;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $p5;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $h5;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $a5;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PL5;?></td>
                       <? $tot_p5h5a5pl5 = $p5+$h5+$a5+$PL5;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $tot_p5h5a5pl5;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PLDATE5 ;?></td>
                          
         <?
 
$PL_TOTAL = 0;

$items = explode(",", $PLDATE5);

foreach ($items as $item) 
{
    $item = trim($item);

      if ($item === "" || $item === "-") 
    {
        continue;
    }

    if (strpos($item, "/") !== false)
     {
        $PL_TOTAL += 0.5;
    } 
    else 
    {
        $PL_TOTAL += 1;
    }
}


if($PLDATE5=='-')
{
    $PL_TOTAL=0;
}
else
{
    $PL_TOTAL=$PL_TOTAL;
}
$BL5 = $BL4 - $PL_TOTAL;


?>
   
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $BL5; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
          </tr>

          <tr>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo "JUN".$year;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $p6;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $h6;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $a6;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PL6;?></td>
                       <? $tot_p6h6a6pl6 = $p6+$h6+$a6+$PL6;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $tot_p6h6a6pl6;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PLDATE6 ;?></td>
                         
          <?
 
$PL_TOTAL = 0;

$items = explode(",", $PLDATE6);

foreach ($items as $item) 
{
    $item = trim($item);

      if ($item === "" || $item === "-") 
    {
        continue;
    }

    if (strpos($item, "/") !== false)
     {
        $PL_TOTAL += 0.5;
    } 
    else 
    {
        $PL_TOTAL += 1;
    }
}


if($PLDATE6=='-')
{
    $PL_TOTAL=0;
}
else
{
    $PL_TOTAL=$PL_TOTAL;
}
$BL6 = $BL5 - $PL_TOTAL;


?>
   
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $BL6; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo "JUL".$year;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $p7;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $h7;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $a7;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PL7;?></td>
                       <? $tot_p7h7a7pl7 = $p7+$h7+$a7+$PL7;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $tot_p7h7a7pl7;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PLDATE7 ;?></td>
                          
         <?
 
$PL_TOTAL = 0;

$items = explode(",", $PLDATE7);

foreach ($items as $item) 
{
    $item = trim($item);

      if ($item === "" || $item === "-") 
    {
        continue;
    }

    if (strpos($item, "/") !== false)
     {
        $PL_TOTAL += 0.5;
    } 
    else 
    {
        $PL_TOTAL += 1;
    }
}


if($PLDATE7=='-')
{
    $PL_TOTAL=0;
}
else
{
    $PL_TOTAL=$PL_TOTAL;
}
$BL7 = $BL6 - $PL_TOTAL;


?>
   
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $BL7; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo "AUG".$year;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $p8;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $h8;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $a8;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PL8;?></td>
                       <? $tot_p8h8a8pl8 = $p8+$h8+$a8+$PL8;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $tot_p8h8a8pl8;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PLDATE8 ;?></td>
                       
           <?
 
$PL_TOTAL = 0;

$items = explode(",", $PLDATE8);

foreach ($items as $item) 
{
    $item = trim($item);

      if ($item === "" || $item === "-") 
    {
        continue;
    }

    if (strpos($item, "/") !== false)
     {
        $PL_TOTAL += 0.5;
    } 
    else 
    {
        $PL_TOTAL += 1;
    }
}


if($PLDATE8=='-')
{
    $PL_TOTAL=0;
}
else
{
    $PL_TOTAL=$PL_TOTAL;
}
$BL8 = $BL7 - $PL_TOTAL;


?>
                        <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $BL8; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo "SEP".$year;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $p9;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $h9;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $a9;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PL9;?></td>
                       <? $tot_p9h9a9pl9 = $p9+$h9+$a9+$PL9;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $tot_p9h9a9pl9;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PLDATE9 ;?></td>
                        
           <?
 
$PL_TOTAL = 0;

$items = explode(",", $PLDATE9);

foreach ($items as $item) 
{
    $item = trim($item);

      if ($item === "" || $item === "-") 
    {
        continue;
    }

    if (strpos($item, "/") !== false)
     {
        $PL_TOTAL += 0.5;
    } 
    else 
    {
        $PL_TOTAL += 1;
    }
}


if($PLDATE9=='-')
{
    $PL_TOTAL=0;
}
else
{
    $PL_TOTAL=$PL_TOTAL;
}
$BL9 = $BL8 - $PL_TOTAL;


?>
   
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $BL9; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo "OCT".$year;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $p10;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $h10;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $a10;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PL10;?></td>
                       <? $tot_p10h10a10pl10 = $p10+$h10+$a10+$PL10;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $tot_p10h10a10pl10;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PLDATE10 ;?></td>
                        
           <?
 
$PL_TOTAL = 0;

$items = explode(",", $PLDATE10);

foreach ($items as $item) 
{
    $item = trim($item);

      if ($item === "" || $item === "-") 
    {
        continue;
    }

    if (strpos($item, "/") !== false)
     {
        $PL_TOTAL += 0.5;
    } 
    else 
    {
        $PL_TOTAL += 1;
    }
}


if($PLDATE10=='-')
{
    $PL_TOTAL=0;
}
else
{
    $PL_TOTAL=$PL_TOTAL;
}
$BL10 = $BL9 - $PL_TOTAL;


?>
   
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $BL10; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo "NOV".$year;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $p11;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $h11;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $a11;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PL11;?></td>
                       <? $tot_p11h11a11pl11 = $p11+$h11+$a11+$PL11;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $tot_p11h11a11pl11;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $PLDATE11 ;?></td>
                     
           <?
 
$PL_TOTAL = 0;

$items = explode(",", $PLDATE11);

foreach ($items as $item) 
{
    $item = trim($item);

      if ($item === "" || $item === "-") 
    {
        continue;
    }

    if (strpos($item, "/") !== false)
     {
        $PL_TOTAL += 0.5;
    } 
    else 
    {
        $PL_TOTAL += 1;
    }
}


if($PLDATE11=='-')
{
    $PL_TOTAL=0;
}
else
{
    $PL_TOTAL=$PL_TOTAL;
}
$BL11 = $BL10 - $PL_TOTAL;


?>
   
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;"><? echo $BL11; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;empty-cells: show;"></td>
          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid; border-bottom: 1px solid;"><? echo "DEC".$year;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;border-bottom: 1px solid;"><? echo $p12;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;border-bottom: 1px solid;"><? echo $h12;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;border-bottom: 1px solid;"><? echo $a12;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;border-bottom: 1px solid;"><? echo $PL12;?></td>
                       <? $tot_p12h12a12pl12 = $p12+$h12+$a12+$PL12;  ?>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;border-bottom: 1px solid;"><? echo $tot_p12h12a12pl12;?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;border-bottom: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;border-bottom: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;border-bottom: 1px solid;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;border-bottom: 1px solid;empty-cells: show;"><? echo $PLDATE12 ;?></td>
                        
           <?
 
$PL_TOTAL = 0;

$items = explode(",", $PLDATE12);

foreach ($items as $item) 
{
    $item = trim($item);

      if ($item === "" || $item === "-") 
    {
        continue;
    }

    if (strpos($item, "/") !== false)
     {
        $PL_TOTAL += 0.5;
    } 
    else 
    {
        $PL_TOTAL += 1;
    }
}


if($PLDATE12=='-')
{
    $PL_TOTAL=0;
}
else
{
    $PL_TOTAL=$PL_TOTAL;
}
$BL12 = $BL11 - $PL_TOTAL;


?>
   
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;border-bottom: 1px solid;"><? echo $BL12; ?></td>
                       <td class='bordertopright' style="text-align: center;border-right: 1px solid;border-bottom: 1px solid;empty-cells: show;"></td>
          </tr>


          <?
             $tot_column1=$p1+$p2+$p3+$p4+$p5+$p6+$p7+$p8+$p9+$p10+$p11+$p12;
             $tot_column4 = $PL1+$PL2+$PL3+$PL4+$PL5+$PL6+$PL7+$PL8+$PL9+$PL10+$PL11+$PL12;
             $total_noof_worked=$tot_column1;
             $total_noof_leaves=$tot_column4;

            $add_bal_credit=$BL12;
            $total_total=$el_earned + $add_bal_credit;

            $less_cf=30;
            $encashment_days = $total_total - $less_cf;
            if($encashment_days<0)
            {
              $encashment_days=0;
            }
          ?>
            <tr>
                <td class='bordertopright' colspan="12" style="text-align: center;empty-cells: show;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>

          </tr>

           <tr>
                       <td class='bordertopright' style="text-align: center;">Total</td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"><? echo $tot_column1;?></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;"><? echo $tot_column4;?></td>
                       <td class='bordertopright'  style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' colspan="3" style="text-align: center;">EL EARNED</td>
                       <td class='bordertopright' colspan="2" style="text-align: center;"><? echo $el_earned ;?></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>


          </tr>
         <tr>
                       <td class='bordertopright' style="text-align: center;">CREDIT</td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"><? echo $tot_column1;?></td>

                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' colspan="3" style="text-align: center;">ADD BAL CREDIT</td>
                       <td class='bordertopright' colspan="2" style="text-align: center;"><? echo $add_bal_credit ;?></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>

          </tr>
          <tr>
                 <td class='bordertopright' colspan="3" style="text-align: center;">------------</td>
                 <td class='bordertopright'  style="text-align: center;">=</td>
                 <td class='bordertopright'  style="text-align: center;"><? echo $el_earned ;?></td>
          </tr>
           <tr>
                <?php
           if($user=="TMP")
           {
             ?>
                 <td class='bordertopright' colspan="3" style="text-align: center;">20</td>
             <?php
           }
           else
           {
             ?>
             <td class='bordertopright' colspan="3" style="text-align: center;">20</td>
             <?php
           }
           ?>
          </tr>
            <tr>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' colspan="3" style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' colspan="2" style="text-align: center;">------------</td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>

          </tr>
         <tr>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' colspan="3" style="text-align: center;">TOTAL</td>
                       <td class='bordertopright' colspan="2" style="text-align: center;"><? echo $total_total ;?></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>

          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' colspan="3" style="text-align: center;">LESS C/F</td>
                       <td class='bordertopright' colspan="2" style="text-align: center;">30</td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>

          </tr>
          <tr>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>
                       <td class='bordertopright' colspan="3" style="text-align: center;">ENCASHMENT DAYS</td>
                       <td class='bordertopright' colspan="2" style="text-align: center;"><? echo $encashment_days ;?></td>
                       <td class='bordertopright' style="text-align: center;empty-cells: show;"></td>

          </tr>
          <tr>
                <td class='bordertopright' colspan="12" style="text-align: center;empty-cells: show;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>

          </tr>
           <tr>
                <td class='bordertopright' colspan="12" style="text-align: center;empty-cells: show;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>

          </tr>
     </table>
     <div class="break"></div>
     <?
   }
   }
  }

   else if($oper=='getsubcode')
    {
        $term = strip_tags(substr($_GET['searchit'],0, 100));
        $term = mysql_escape_string($term);
       /*$q = strtolower($_GET["q"]);
        if($q==" ")
        {
            $q="";
        }
        $q=trim($q);
        //echo "Select dwgno from db_mdrawingmaster where (upper(dwgno) Like '$q%' or lower(dwgno) like '$q%') order by dwgno";*/
        $result3=mysql_query("Select * from db_employeemaster where companyname='$company_name' and Name like '$term%' and Status='$user' order by Name");
        $n=mysql_num_rows($result3);
        $str="<select size='10' class='select-list' id='locateid' name='locateid' onchange='setfield(this.value);' style='width:300px;'>";
        if($n>0)
        {
            while($rs=mysql_fetch_array($result3))
            {
                    $id=$rs['id'];
                    $name=$rs['Name'];
                    //echo "$name\n";
                    $str.="<option value='$id'>$name--$id</option>";
            }
        }
        else
        {
            //echo "No Records Found.";
            $str.="<option value='-1'>No Records Found.</option>";
        }
        $str.="</select>";
        echo "$str";
    }


?>