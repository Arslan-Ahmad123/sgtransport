<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Return Builty</title>
  <link rel="stylesheet" type="text/css" href="css/css_print.css" media="screen,print">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <link rel="icon" href="<?php
                          $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
                          echo '../'.$exe['site_logo'];

                          ?>">
  <style type="text/css">
    <!--
    .style12 {
      font-family: "Times New Roman", Times, serif;
      font-size: 14px;
      font-weight: bold;
    }
    -->
  </style>

<body>
  <style type="text/css" media="print">
    .hideMeInPrint {
      display: none;
    }
  </style>
  <div style=" margin-bottom:10px;">
<?php
    if(isset($_POST['done'])){
   
?>

    <br>
    <table width="200" border="1" style="margin-top:-25px">
      <tr>
        <td bgcolor="black" style="color:white; border:none">
          <div class="style12" style="font-size:30px;">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                  echo $title['site_title'];
                  ?></b>
            </center>
          </div>
        </td>
      </tr>
    </table>
   
     <div align="center" style="font-size:14px; margin-top:10px; margin-bottom:10px" class="style12">Print Date & Time: <?php echo date("d-m-Y");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>

          <table width="200">
      
      <tr>
        
        <td bgcolor="white" style="color:black; border:none; padding-left:63px; padding-top:20px; padding-bottom:10px; border:2px solid black; border-radius:10px">
            <p class="style12" style="font-size:20px">Hassan Toor</p>
            <p class="style12" style="font-size:20px; margin-left:-05px">0302-4180005</p>
          
        </td>
        <td bgcolor="white" style="color:black; border:none;  padding-left:78px; padding-top:20px; padding-bottom:10px; border:2px solid black; border-radius:10px">
          <p class="style12" style="font-size:20px">Help Line</p>
          <p class="style12" style="font-size:20px; margin-left:-18px; color:white">0302-2338273</p>
        </td>
        <td bgcolor="white" colspan="2" style="color:black; border:none; padding-top:10px; padding-bottom:10px; border:2px solid black; border-radius:10px">
          <center><p class="style12" style="font-size:20px">Head Office Sialkot</p></center>
          <center><p class="style12" style="font-size:15px; ">Allama Iqbal Road, Cantt Sialkot Opp. Coca Cola Factory.</p></center>
          <center><p class="style12" style="font-size:15px; ">Office: Near Coca Cola Factory Estate By Pass Road, Gujranwala</p></center>
          <center><p class="style12" style="font-size:15px; ">Email: samigoods86@gmail.com</p></center>
        </td>
      </tr>
    </table>   
    <br />
    <?php 
        $query = $db->query("SELECT * FROM return_outload WHERE id='".$_POST['builty_id']."'")->fetch_assoc();
    ?>
          <table>
      
      <tr>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Sending Date:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php echo $query['created_at']; ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Builty No.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php echo 'RO-'.$query['id']; ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Vehicle No.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php $v_no = $db->query("SELECT coa_detail FROM vehicle_registration WHERE coa_num='".$query['vehicle_no']."'")->fetch_assoc();
                        echo $v_no['coa_detail'];
                   ?></p>
                </div>
            </div>
        </td>

      </tr>
      <tr>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Driver Name:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                    $d_name=$db->query("SELECT * FROM transactional_account WHERE transactional_acc_code='".trim($query['driver_id'])."'")->fetch_assoc();
                    echo $d_name['transactional_acc_name'].' ('.$query['driver_cell'].')';
                    // echo $query['driver_id'];
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Plant:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php
                //   $v_no = $db->query("SELECT sending_location FROM source_destination WHERE shipping_code='".$query['source_code']."'")->fetch_assoc();
                //       $query_loc = $db->query("SELECT sending_location FROM sending_location WHERE id='".$v_no['sending_location']."'")->fetch_assoc();
                //       echo $query_loc['sending_location'];
                echo "Coca Cola Gujranwala";
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Source Code:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        echo $query['source_code'];
                   ?></p>
                </div>
            </div>
        </td>

      </tr>
      </table>
      <table>
      <tr>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Source Name:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        $v_no1 = $db->query("SELECT * FROM source_destination WHERE receiving_code='".$query['source_code']."'");
                        // print_r($v_no1);
                        if($v_no1->num_rows>0){
                            $r_l = $v_no1->fetch_assoc();
                      $query_loc = $db->query("SELECT receiving_location FROM receiving_location WHERE id='".$r_l['receiving_location']."'")->fetch_assoc();
                      echo $query_loc['receiving_location'];
                        }
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Destination Code:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        echo $query['destination_code'];
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Destination Name:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        $v_no = $db->query("SELECT * FROM source_destination WHERE shipping_code='".$query['destination_code']."'");
                        if($v_no->num_rows>0){
                            $r_l = $v_no->fetch_assoc();
                      $query_loc = $db->query("SELECT sending_location FROM sending_location WHERE id='".$r_l['sending_location']."'")->fetch_assoc();
                      echo $query_loc['sending_location'];
                        }
                   ?></p>
                </div>
            </div>
        </td>
        <!--<td style="border:none;" colspan="2">-->
        <!--    <div style="display:flex;">-->
        <!--        <div style="flex:1;">-->
        <!--            <p class="style12" style="font-size:15px;">Destination City:</p>-->
        <!--        </div>-->
        <!--        <div style="flex:2.5;display:flex;border-bottom:2px solid black;">-->
        <!--           <p style="font-size:15px; margin-left:15px">-->
                  <?php 
                //         $v_no = $db->query("SELECT city FROM source_destination WHERE shipping_code='".$query['destination_code']."'");
                //         if($v_no->num_rows>0){
                //             $r_l = $v_no->fetch_assoc();
                //       $query_loc = $db->query("SELECT city FROM city_om WHERE id='".$r_l['city']."'")->fetch_assoc();
                //       echo $query_loc['city'];
                //         }
                   ?>
        <!--           </p>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</td>-->

      </tr>
    </table>   
    <table>
      <tr>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Waybill No.:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        echo $query['way_bill'];
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;" colspan="2">
            <div style="display:flex;">
                <div style="flex:1;">
                    <p class="style12" style="font-size:15px;">Inload:</p>
                </div>
                <div style="flex:2.5;display:flex;border-bottom:2px solid black;">
                   <p style="font-size:15px; margin-left:15px"><?php 
                        echo $query['inload'];
                   ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;" colspan="2">
            
        </td>

      </tr>
    </table>
    <br />



    <div style=" margin-bottom:10px;">

      <table  style="border-collapse: collapse;">
        <thead>

          <tr>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Sr. #</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white;border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>SKU</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Description</b></strong></div>
            </th>
            <th width="17%" align="center" style="font-size:18px; background: black;color:white; border-left: 2px solid black; border-top: 2px solid black; border-bottom: 2px solid black; border-right: 2px solid black;" class="style12" valign="middle">
              <div align="center"><strong><b>Qty.</b></strong></div>
            </th>

          </tr>
        </thead>
        <tbody>
<?php 
        $builty_sku=$db->query("SELECT * FROM ro_lists WHERE ro_id='".$_POST['builty_id']."'");
        if($builty_sku->num_rows>0){
            $count = 1;
            $total = 0;
            while($row = $builty_sku->fetch_assoc()){
?>
         
           
           <tr>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php echo $count; ?></b></strong></div>
                </td>



                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php 
                        if($row['goods_table']=="finished_good"){
                            $f_g = $db->query("SELECT * FROM finished_good WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $f_g['article_number'];
                        }else if($row['goods_table']=="empty"){
                            $e_g = $db->query("SELECT * FROM empty WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['material_code'];
                        }else if($row['goods_table']=="rm"){
                            $e_g = $db->query("SELECT * FROM rm WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['material_code'];
                        }
                  ?></b></strong></div>
                </td>
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                        if($row['goods_table']=="finished_good"){
                            $f_g = $db->query("SELECT * FROM finished_good WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $f_g['description'];
                        }else if($row['goods_table']=="empty"){
                            $e_g = $db->query("SELECT * FROM empty WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['description'];
                        } else if($row['goods_table']=="rm"){
                            $e_g = $db->query("SELECT * FROM rm WHERE id='".$row['goods_id']."'")->fetch_assoc();
                            echo $e_g['description'];
                        }
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black;" valign="middle">
                  <div align="center"><strong><b><?php 
                        echo $row['qty'];
                        $total = $total + $row['qty'];
                  ?></b></strong></div>
                </td>

              </tr>
<?php
$count++;
}
}
?>
           <tr>
       
               
                <td width="17%" align="center" style="font-size:16px; border:2px solid black" valign="middle">
                  <div align="center"><strong><b><?php  
                        
                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black;" valign="middle">
                  <div align="center"><strong><b><?php 
                
                  ?></b></strong></div>
                </td>
        
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold " valign="middle">
                  <div align="center"><strong><b><?php 
                                echo "Total"
                                                  ?></b></strong></div>
                </td>
                <td width="17%" align="center" style="font-size:16px; border:2px solid black; font-weight:bold" valign="middle">
                  <div align="center"><strong><b><?php 
                                        echo $total;
                                                  ?></b></strong></div>
                </td>


              </tr>
        </tbody>








      </table>
      <br><br>
        <table>
      
      <tr>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Clerk Signature:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Shipping Supervisor:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>


      </tr>
      </table>
      <br>
      
    <table>
      
      <tr>

        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Gate Staff:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
        <td style="border:none;">
            <div style="">
                <div style="">
                    <p class="style12" style="font-size:15px;">Distribution Receiving:</p>
                </div>
                
                <div style="border-bottom:2px solid black; margin-top:30px">
                   <p style="font-size:15px; margin-left:15px"><?php  ?></p>
                </div>
            </div>
        </td>
      </tr>
      </table>
    </div>
        
<?php
}
?>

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

      load_level();

      function load_level() {

        var acc_level = "acc_level";

        $.ajax({
          url: 'backend.php',
          type: 'post',
          data: {
            acc_level: acc_level
          },
          success: function(data) {

            if (data == 2) {
              disable();

              function disable() {
                document.onkeydown = function(e) {
                  return false;
                }
              }
            }
          }
        });
      }
    </script>


    <div>
      <div align="center" class="style12"><strong></strong>

      </div>
    </div>
</body>
<?php mysqli_close($db); ?>

</html>