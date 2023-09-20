<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<?php include '../../includes/connection.php';
//session_start();
?>


<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Chart of Accounts</title>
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


    
    <table width="200" border="1" style="margin-top:-25px">
      <tr>
        
        <td bgcolor="black" style="color:white; border:none">
          <div class="style12" style="font-size:25px;">
            <center>
              <b><?php $title = $db->query("SELECT * FROM configuration")->fetch_assoc();
                  echo $title['site_title'];
                  ?></b>
            </center>
          </div>
        </td>
       
      </tr>
    </table>
     <div align="center" style="font-size:17px; margin-top:10px; margin-bottom:10px;" class="style12"><?php echo 'Chart of Accounts';
      ?></div>
     <div align="center" style="font-size:14px;" class="style12">Print Date & Time: <?php echo date("Y-m-d");   date_default_timezone_set("Asia/Karachi");
                                                   echo ' ('.date("h:i:sa").')' ;
      ?>
         
         </div>
    <table width="200">
      
      <tr>
        
        <td bgcolor="white" style="color:black; border:none">
          <hr style="border:2px solid black; margin-bottom: 5px">
        </td>
       
      </tr>
    </table>
         
<br>

    <table width="200"  style="border-collapse: collapse;">
   
      <tr style="">

        
            
            <th width="07%" align="center" style="font-size:18px; background: black; color:white;  border: 2px solid black;" valign="middle">
              <div align="center" ><strong><b style="font-weight: bold">Acc. Code</b></strong></div>
            </th>
         
            <th width="17%" align="center" style="font-size:18px; background: black; color:white; border: 2px solid black;"  valign="middle">
              <div align="center"><strong><b style="font-weight: bold">Acc. Title</b></strong></div>
            </th>
       </tr>
        <tbody >

          <?php
          $num = 1;
          
            while ($num<=5) {
              
          
            ?>
              <tr>
                
                <td width="07%" align="center" style="font-size:17px; border:none" valign="middle">
                  <div align="center"><strong><b>
                    <?php
                      
                          echo "<b style='font-weight:bold'>".$num."-0-0-0</b>";
                        
                    ?>

                  </b></strong></div>
                </td>



                <td width="17%" align="left" style="font-size:17px; float:left; border:none" valign="middle">
                  <div><strong><b>
                     <?php 
                            if($num==1){
                              echo "<b style='font-weight:bold'>CAPITAL</b>";
                            }else if($num==2){
                              echo "<b style='font-weight:bold'>LIABILITIES</b>";
                            }else if($num==3){
                              echo "<b style='font-weight:bold'>ASSETS</b>";
                            }else if($num==4){
                              echo "<b style='font-weight:bold'>REVENUE</b>";
                            }else{
                              echo "<b style='font-weight:bold'>EXPENSE</b>";
                            }
                     ?>

                  </b></strong></div>
                </td>
     
              
                


              </tr>

            <?php
              $hint = $db->query("SELECT * FROM main_account WHERE parent_acc_id='$num' ORDER BY id ASC");
            if($hint->num_rows>0){
                while($row_main =$hint->fetch_assoc()){
              
          ?>
              <tr style="border:none">
                <td width="10%" align="center" style="font-size:17px; border:none" valign="middle">
                  <div align="center"><strong><b>
                    <?php
                      
                          echo $num.'-'.$row_main['counting_number']."-0-0";
                        
                    ?>

                  </b></strong></div>
                </td>



                <td width="50%" align="center" style="font-size:17px; float: left;  border:none" valign="middle">
                  <div  style="margin-left:50px;"><strong><b>
                     
                      <?php echo ucfirst($row_main['main_acc_name']); ?>
                  </b></strong></div>
                </td>
     
              
                


              </tr>
              <?php 
                    $hint_2 = $db->query("SELECT * FROM group_account WHERE parent_acc_id='$num' AND main_account_id='".$row_main['counting_number']."'");
                    if($hint_2->num_rows>0){
                      while($row_group = $hint_2->fetch_assoc()){
                       ?>
                                     <tr style="border:none">
                <td width="10%" align="center" style="font-size:17px; border:none" valign="middle">
                  <div align="center"><strong><b>
                    <?php
                      
                          echo $num.'-'.$row_main['counting_number'].'-'.$row_group['counting_number']."-0";
                        
                    ?>

                  </b></strong></div>
                </td>



                <td width="50%" align="center" style="font-size:17px; float: left;  border:none" valign="middle">
                  <div  style="margin-left:100px;"><strong><b>
                     
                      <?php echo ucfirst($row_group['group_acc_name']); ?>
                  </b></strong></div>
                </td>
     
              
                


              </tr>
               <?php 
                    $hint_3 = $db->query("SELECT * FROM transactional_account WHERE parent_acc_id='$num' AND main_acc_number='".$row_main['counting_number']."' AND group_acc_number='".$row_group['counting_number']."'");
                    if($hint_3->num_rows>0){
                      while($row_transactional = $hint_3->fetch_assoc()){
                        ?>
                         <tr style="border:none">
                <td width="10%" align="center" style="font-size:17px; border:none" valign="middle">
                  <div align="center"><strong><b>
                    <?php
                      
                          echo $num.'-'.$row_main['counting_number'].'-'.$row_group['counting_number'].'-'.$row_transactional['counting_number'];
                        
                    ?>

                  </b></strong></div>
                </td>



                <td width="50%" align="center" style="font-size:17px; float: left;  border:none" valign="middle">
                  <div  style="margin-left:150px;"><strong><b>
                     
                      <?php echo ucfirst($row_transactional['transactional_acc_name']); ?>
                  </b></strong></div>
                </td>
     
              
                


              </tr>
              <?php 
}
}


                      }
                    }
              ?>

          <?php
        }
          }
              $num++;
            }
          

          ?>
           

            


        </tbody>

    </table>
    <br>




    <div style=" margin-bottom:10px;">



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