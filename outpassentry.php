<?php
    if(!isset($_SESSION))
    {
        session_start();
    }
    $company_name=$_SESSION['COMPANY_NAME'];
    include('dbconnection.php');
  
    $user = $_SESSION["status"];

      $month1 =  $_SESSION['MONTH'];
        $year=$_SESSION['YEAR'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Outpass Entry </title>

    <?include("menubar.php");?>
    <script type="text/javascript" src="js/outpassentry.js"></script>

</head>
<?
    $date = date('d-m-Y');
    $todayfirst=date('d-m-Y',strtotime($date));

    $todaymonth=date('m',strtotime($date));
    $todayyear=date('Y',strtotime($date));
    $month=$todaymonth."/".$todayyear;


?>
<body data-spy="scroll" data-target=".bs-docs-sidebar">
<div class="container">
<div class="well well-small">
<table width="100%">
<tr>
<td align="left" width="80%"><h5>Outpass Entry  </h5></td>
<td><h5><?echo $_SESSION['MONTH'];?> / <?echo $_SESSION['YEAR'];?></h5></td>
</tr>
</table>
</div>
 <style>
        .aclear
        {
           clear:both;
        }
        .myclass
        {
         background-color: #FFFFFF;
         margin: 5px;

        }
        .textcombosmall {
    margin-right: 3px;
    width: 20px;
}
 .textcombosmallnew {
    width: 200px;
}

        .locateclass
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
 </style>

        <div class="marketing">
        <div class="hero-unit">
        <div class="well">

             <input type="hidden" id="todaydatehidden" value='<? echo $todayfirst;?>'>
               <input type="hidden" id="modifybit" value='0'>
               <input type="hidden" id="todaystatusbitfortimein1" value='0'>
               <input type="hidden" id="hiddentimesheet" value='0'>

            <div class="row-fluid">
              <div class="span12">
               <div class='span4'>
                   <div class="control-group">
                       

                    </div>
                    <div class="aclear"></div>
                
                    <div class="aclear"></div>
                  
                    <div class="aclear"></div>



                   <div class="control-group">
                               <div class="span4"><label>Employee</label></div>
                                  <div class="span2">
                                        <select class="selectcombo" id="employee" disabled>
                                             <option value="-1">Select</option>
                                        
                                      <?
                   $query = mysql_query("select * from payroll$year.db_employeemaster WHERE CompanyName='$company_name'  order by id");

                                                while($row2=mysql_fetch_array($query))

                                                    {   ?>



                                        <option value="<? echo $row2['id'] ?>"><? echo $row2['Name'] ?></option>
                                        <? } ?>

                                        </select>
                                  </div>






                                 <div class="control-group">
                               <div class="span4"><label>Work</label></div>
                                  <div class="span2">
                                        <select class="selectcombo" id="work" disabled>
                                          
                                     
                <option value="-1">Select</option>

        <option value="Official">Official</option>
        <option value="Personal">Personal</option>
                                    

                                        </select>
                                  </div>






                                  <div class="aclear"></div>

         
            </div> 

         
            </div> 


    
       
    
              </div>


        


               <div class='span5'>
                   <div class="control-group">
                        <div class="span3"><label>Today's Date</label></div>
                       <div class="span2">
                        <input  type="text" id=todaydate  value="<?echo $todayfirst; ?>" readonly>
                        <a href="javascript:NewCal('todaydate','ddmmyyyy',false,24)"><i class="icon-calendar"></i></a>
                       </div>
                         <div class="control-group">

            
           </div>
                    </div>

                 
                   
                   
                 
                
                    
              </div>

              



                






              

         
            </div>
        </div>
         <div class="aclear"></div> <hr />
            <div class="row-fluid">
              <div class="span12">
                   <div class="control-group">
                                     <table align="center" id='attdntab'>

                                              <th>
                                             
                                              <td style="margin-left: -2px;">Time-IN 1</td>
                                              <td>Time-OUT 1</td>
                                              <td>&nbsp;</td>
                                              <td>Total hours</td>
                                           
                                              </th>
                                        <tr>
                                        <td></td>





         <td><input  type="text"  id="timein1"  class="textcombo-medium" onkeyup="intime1(event)" disabled='disabled'><input  type="text"  id="ampmin1"  class="textcombosmall" readonly></td>


        <td><input  type="text"  id="timeout1"  class="textcombo-medium" onkeyup="outtime1(event)"  disabled='disabled'><input  type="text"  id="ampmout1"  class="textcombosmall" readonly></td>

<td></td>


         <td><input  type="text"  id="totalhours"  class="textcombo-medium" readonly ></td>


 
                                        </tr>




                                       </table>
   <div class="aclear"></div>
   <div class="aclear"></div>
                    </div>
                    
              </div>
                                

                                  <div class="aclear"></div>
                                   <table align="center" id='attdntab'>
                                    <th>&nbsp;</th>
                                   </table>
</hr>


         <div id="btn1" class="btn-toolbar" style="width: 300px;">



                

    <input type="button" id="new" name="new" class="btn btn-primary"  value="New" onclick='newdata()'/>
  

   <input type="button" id="save" name="save" class="btn btn-primary" onClick="savedetails();" value="Save" disabled='disabled'/>

   <input type="button" id="cancel" name="cancel" class="btn btn-primary" onClick="window.location.href='outpassentry.php';" value="Cancel"/>
   
   
   <input type="button" id="return" name="return" class="btn btn-primary" onClick="window.location.href='companyhome.php';" value="Close"/>
              </div>
                  

    
    

      </div>


            
        </div>

         </div>
         
        

         <div id="btn1" class="btn-toolbar" style="width: 874px;">
  
   
  

   </div>
           <?include("footer.php");?>
        </body>
        </html>
