<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Target Report</title>
  <link rel="stylesheet" type="text/css" href="css/css_print.css" media="screen,print">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


  <style type="text/css">
    .style12 {
      font-family: "Times New Roman", Times, serif;
      font-size: 14px;
      font-weight: bold;
    }
  </style>

<body>
  <style type="text/css" media="print">
    .hideMeInPrint {
      display: none;
    }
  </style>
  <div style=" margin-bottom:10px;">


    <br>
    <table width="200" border="1" style="margin-top:-20px">

      <tr>
       
        <td bgcolor="black" style="color:white;">
          <div class="style12" style="font-size:25px; ">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
              $month_name='';
              if($_POST['month']=='01'){
                      $month_name= 'Jan';
                  }else if($_POST['month']=='02'){
                      $month_name= 'Feb';
                  }else if($_POST['month']=='03'){
                      $month_name= 'Mar';
                  }else if($_POST['month']=='04'){
                     $month_name= 'April';
                  }else if($_POST['month']=='05'){
                      $month_name= 'May';
                  }else if($_POST['month']=='06'){
                      $month_name= 'June';
                  }else if($_POST['month']=='07'){
                      $month_name= 'July';
                  }else if($_POST['month']=='08'){
                      $month_name= 'Aug';
                  }else if($_POST['month']=='09'){
                      $month_name= 'Sep';
                  }else if($_POST['month']=='10'){
                      $month_name= 'Oct';
                  }else if($_POST['month']=='11'){
                      $month_name= 'Nov';
                  }else if($_POST['month']=='12'){
                      $month_name= 'Dec';
                  }
                  echo $title['site_title'] .' (Target Report of '. $month_name.' '.date('Y').')';
                  ?></b>
            </center>
          </div>
        </td>
  
      </tr>
    </table>
     <div align="center" style="font-size:14px; margin-top:12px" class="style12">Print Date: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                    echo ' ('.date("h:i:sa").')' ;
      ?></div>
            

    <br />
    <hr style="border:1px solid white">
    <table width="200" border="1">

      <tr>
         <td bgcolor="black" style="color:white">
          <div class="style12" style="font-size:20px;">
            <center>
              <b><?php
              $month =$_POST['month'];
              $cat_id = $_POST['cat_id'];
              $sub_cat_id = $_POST['sub_cat_id'];
              $user_id = $_POST['user_id'];
              $year = date('Y');
              $name_cat = $db->query("SELECT * FROM product_categories WHERE id ='$cat_id'")->fetch_assoc();
                  echo strtoupper($name_cat['product_category']).' ('. strtoupper($sub_cat_id).') Code Target(s)'; 
                  ?></b>
            </center>
          </div>
        </td>
       
    <td bgcolor="white" style="color:white; border:none">
          <div class="style12" style="font-size:25px;">
           
          </div>
        </td>
      </tr>
    </table>



    <div style=" margin-bottom:10px;">
    

        <table class="table table-bordered table-striped">
          <tr>
              <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Sr #.</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Quantity</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Rate</b></strong></div>
            </th>
          </tr>
          <?php
           $month =$_POST['month'];
           $gather = '';
           $gather2 = '';
              $cat_id = $_POST['cat_id'];
              $sub_cat_id = $_POST['sub_cat_id'];
              $user_id = $_POST['user_id'];
              $year = date('Y');
          
                $target = $db->query("SELECT * FROM targets WHERE i_cat='$cat_id' AND pro_name_s_code='$sub_cat_id' AND month='$month' AND year='$year'");
                
                //$exe = $db->query($target);
                if($target->num_rows > 0)
                { 
                $count=1;
                    
                    while($row = $target->fetch_assoc())
                    {


          ?>
            <tr>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $count; ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $row['qty_from'].'-'.$row['qty_to'];
                     $gather = $gather.'"'.$row['qty_from'].'-'.$row['qty_to'].'",'; 
                      $gather2 = $gather2.'"'.$row['qty_to'].'",'; 
               ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $row['rate']; ?></b></strong></div>
              </td>
            </tr>
        <?php
         $count++;
                    }
          ?>
          <?php
        }
        $grip = '['.$gather.']';
        $grip2  = '['.$gather2.']';
        ?>
        </table>
        <br><br>
           <table width="200" border="1" style="margin-top:-20px">

      <tr>
       
        <td bgcolor="black" style="color:white;">
          <div class="style12" style="font-size:20px; ">
            <center>
              <b><?php $person_name = $db->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();
              $month_name='';
              if($_POST['month']=='01'){
                      $month_name= 'Jan';
                  }else if($_POST['month']=='02'){
                      $month_name= 'Feb';
                  }else if($_POST['month']=='03'){
                      $month_name= 'Mar';
                  }else if($_POST['month']=='04'){
                     $month_name= 'April';
                  }else if($_POST['month']=='05'){
                      $month_name= 'May';
                  }else if($_POST['month']=='06'){
                      $month_name= 'June';
                  }else if($_POST['month']=='07'){
                      $month_name= 'July';
                  }else if($_POST['month']=='08'){
                      $month_name= 'Aug';
                  }else if($_POST['month']=='09'){
                      $month_name= 'Sep';
                  }else if($_POST['month']=='10'){
                      $month_name= 'Oct';
                  }else if($_POST['month']=='11'){
                      $month_name= 'Nov';
                  }else if($_POST['month']=='12'){
                      $month_name= 'Dec';
                  }
                  echo  ucfirst($person_name['first_name']).' '.ucfirst($person_name['last_name']).' Achievement Report of '. $month_name.' '.date('Y');
                  ?></b>
            </center>
          </div>
        </td>
      <td bgcolor="white" style="color:white; border:none">
          <div class="style12" style="font-size:25px;">
           
          </div>
        </td>
      </tr>
    </table>
        <table class="table table-bordered table-striped">
          <tr>
              <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Sr #.</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Quantity</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b>Rate</b></strong></div>
            </th>
                        <th width="17%" align="center" style="font-size:18px" class="style12" valign="middle">
              <div align="center"><strong><b><?php echo  ucfirst($person_name['first_name']).' '.ucfirst($person_name['last_name']).' Achieved Qty';?></b></strong></div>
            </th>
          </tr>
          <?php
           $month =$_POST['month'];
             $cat_id = $_POST['cat_id'];
              $sub_cat_id = $_POST['sub_cat_id'];
              $user_id = $_POST['user_id'];
              $year = date('Y');
              $counter=0;
              $counter11 = 0;
          $e_date = $year.'-'.$month;
          $target1 = $db->query("SELECT * FROM return_invoices WHERE adder_id='$user_id' AND s_date LIKE '$e_date%'" );
                
                if($target1->num_rows > 0)
                { 
                    while($roww = $target1->fetch_assoc())
                    {
                        $query_target1 = $db->query("SELECT * FROM return_invoices_products WHERE sale_inv_id='".$roww['id']."'");
                        while($row11=$query_target1->fetch_assoc()){
                            $pro_check1 = $db->query("SELECT * FROM products WHERE id='".$row11['pro_id']."'")->fetch_assoc();
                            if($pro_check1['i_cat']!=$cat_id)
                            {
                            continue;
                            }
                            else{
                                 $str1 = $pro_check1['pro_code'];
                                 $code1 = strlen($pro_check1['pro_code']);
                                 if(strtoupper($str1[$code1-1])==strtoupper($sub_cat_id)){
                                    //echo $row1['id'].'<br>';
                                    $counter11=$counter11+$row11['pro_qty']*1;
                                    
                                }
                            }
                            
                        }
                        
                    }
                }
                $target = $db->query("SELECT * FROM sale_invoices WHERE adder_id='$user_id' AND s_date LIKE '$e_date%'" );
                
                if($target->num_rows > 0)
                { 
                    while($row = $target->fetch_assoc())
                    {
                        $query_target = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id='".$row['id']."'");
                        while($row1=$query_target->fetch_assoc()){
                            $pro_check = $db->query("SELECT * FROM products WHERE id='".$row1['pro_id']."'")->fetch_assoc();
                            if($pro_check['i_cat']!=$cat_id)
                            {
                            continue;
                            }
                            else{
                                 $str = $pro_check['pro_code'];
                                 $code = strlen($pro_check['pro_code']);
                                 if(strtoupper($str[$code-1])==strtoupper($sub_cat_id)){
                                    //echo $row1['id'].'<br>';
                                    $counter=$counter+$row1['pro_qty']*1;
                                    
                                }
                            }
                            
                        }
                        
                    }
               $target = $db->query("SELECT * FROM targets WHERE i_cat='$cat_id' AND pro_name_s_code='$sub_cat_id' AND month='$month' AND year='$year'");
                $gather3 = '';
                //$exe = $db->query($target);
                if($target->num_rows > 0)
                { 
                $count=1;
                $currency = 0;
                    
                    while($row = $target->fetch_assoc())
                    {


          ?>
            <tr>
                <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $count; ?></b></strong></div>
              </td>
              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $row['qty_from'].'-'.$row['qty_to']; ?></b></strong></div>
              </td>

              <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php echo $row['rate']; ?></b></strong></div>
              </td>
              
                            <td width="17%" align="center" style="font-size:16px" valign="middle">
                <div align="center"><strong><b><?php if($counter>=$row['qty_from'] && $counter<=$row['qty_to']){
                    echo $counter-$counter11;
                    $gather3 = $gather3.'"'.($counter-$counter11).'",';
                }
                else{
                    $gather3 = $gather3.'"0",';
                }
                if($counter>=$row['qty_to']){
                    $currency=$currency+$row['rate']*1;
                }
                ?></b></strong></div>
              </td>
            </tr>
        <?php
    $count++;
                    }
                }
                }
                $grip3='['. $gather3.']';
          ?>
         
        </table>
     <div style=" margin-top:10px; margin-bottom:10px; width: 300px; float : right">
        
   <br>
        <?php echo '<b class="style12" style="font-size:20px; float:right">Total Award: '.$currency.'</b>'; ?>
         </div>
    </div>
    <style>
        .center {
margin: auto;
width: 60%;
padding: 10px;
}
    </style>
    <br><br>
           <table width="200" border="1" style="margin-top:-20px">

      <tr>
       
        <td bgcolor="black" style="color:white;">
          <div class="style12" style="font-size:20px; ">
            <center>
            Graphical Representation
            </center>
          </div>
        </td>
      <td bgcolor="white" style="color:white; border:none">
          <div class="style12" style="font-size:25px;">
           
          </div>
        </td>
      </tr>
    </table>
     <div class="center" style="width:700px;">
 <canvas id="mixed-chart" style="height:600px"></canvas>
</div>
        
         <?php 
         
                echo '<script>
 var i = 0;
 new Chart(document.getElementById("mixed-chart"), {
  type: "bar",
  data: {
   labels: '.$grip.',
   datasets: [

    {
     label: "Achieved",
     type: "bar",
     backgroundColor: "rgba(0,0,0,0.6)",
     data: '.$grip3.',
    }, {
     label: "Target(s)",
     type: "bar",
     backgroundColor: "rgba(0,0,0,0.2)",
     backgroundColorHover: "#3e95cd",
     data: '.$grip2.'
    }
   ]
  },
  options: {
   title: {
    display: true,
    text: "Population growth (millions): Europe & Africa"
   },
   legend: {
    display: false
   }
  }
 });
</script>';
         ?>
    <div style=" margin-bottom:10px; width: 300px; float: right">
    </div>

    <div>
      <p>&nbsp;</p>
      <p>&nbsp; </p>
    </div>



    <div id="non-printable">

      <div class="add" onclick="myFunction()"> Print this page</div>

    </div>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
      function myFunction() {

        window.print();
      }

   
    </script>


    <div>
      <div align="center" class="style12"><strong></strong>

      </div>
    </div>
</body>
<?php mysqli_close($db); ?>

</html>