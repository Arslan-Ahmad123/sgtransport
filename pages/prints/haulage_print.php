<?php 
  include '../../includes/connection.php';
  if($_GET['id']) {
      $id=$_GET['id'];
  }
  $indirect=$db->query("SELECT * FROM haulage WHERE id='$id'")->fetch_assoc();
  $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$indirect['vehicle_no']."'")->fetch_assoc();
  $s_d=$db->query("SELECT * FROM haulage_source_destination WHERE shipping_code='".$indirect['source_code']."' AND receiving_code='".$indirect['destination_code']."'")->fetch_assoc();
  $s_l=$db->query("SELECT * FROM sending_location WHERE id='".$s_d['sending_location']."'")->fetch_assoc();
  $r_l=$db->query("SELECT * FROM receiving_location WHERE id='".$s_d['receiving_location']."'")->fetch_assoc();
?>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        
        <title><?php  
        $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
        echo $exe['site_title'];  
                          ?></title>
        <style>
        * {
    font-size: 12px;
    font-family: 'Times New Roman';
}

td,
th,
tr,
table {
    border: 1px solid black;
    border-collapse: collapse;
    max-width: 100%;
    font-size: 14px;
    padding-top: 5px;
    padding-bottom: 5px;
}

td.description,
th.description {
    width: 100px;
    max-width: 100px;
      
     padding:5px;
}

td.quantity,
th.quantity {
    width: 100px;
    max-width: 100px;
    padding:5px;
    word-break: break-all;
}

td.price,
th.price {
    width: 100px;
    max-width: 100px;
    padding:5px;
    word-break: break-all;
}

.centered {
    text-align: center;
    align-content: center;
}

.ticket {
    width: 300px;
    
    max-width: 300px;

}

img {
    max-width: inherit;
    width: inherit;
}
.center {
  margin: auto;
  width: 100%;
  
}

@media print {
    .hidden-print,
    .hidden-print * {
        display: none !important;
    }
}
</style>
    </head>
    <body style="background-color: white;">
        <div class="ticket center" align="center" style="background-color:white; float : center">
            
            <p class="centered" style=""><?php  $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
                          echo '<b style="font-weight:1200; font-size:25px">'.$exe['site_title'].'</b>';  
                   $db_query_1 = $db->query("SELECT * FROM sale_invoices WHERE id ='".$_GET['post_id']."'")->fetch_assoc();
                          ?>
                      </p>
                      <p style="margin-top:10px">Bilal Garden Near Kings Mall, Gujranwala, Pakistan</u></p>
                      <!--<p style="margin-top: -10px;"><u>Ph: 0320-5682900</u></p>-->
                      <!--<p style="margin-top: 0px;"><u style="font-size:15px;">Cash Sale</u></p>-->
                      <!--<p style="margin-top: -10px;"><b style=" font-size:15px;">(<?php echo $db_query_1['s_date']; ?>)</b></p>-->
                      
                     <div style="text-align:left;">
                        <p style=" font-size:15px;margin-top:20px"><b  style=" "><span style="font-size:15px">Date: </b></span>
                        <span style="margin-left:-7px; font-size: 15px;padding-left:10px; "> <?php echo $indirect['created_at']; ?></span></p>
                        <p style=" font-size:15px; margin-top: -10px;"><b  style=""><span style=" font-size:15px">Voucher: </b></span>
                        <span style=" font-size: 15px; "> <?php echo $indirect['id'].'-HO'; ?></span></p>
                        <p style=" font-size:15px; margin-top: -10px;"><b  style=""><span style=" font-size:15px">Vehicle: </b></span>
                        <span style=" font-size: 15px;"> <?php echo $v_r['coa_detail']; ?></span></p>
                        <p style=" font-size:15px; margin-top: -10px;"><b  style=""><span style=" font-size:15px">Vehicle Size: </b></span>
                        <span style=" font-size: 15px;"><?php echo $v_r['v_size']=='1'?'20 ft':'40 ft';?></span></p>
                        </div>
                      <br>

                
            <table>
                <thead>
                    <tr>
                        <th class="quantity">Source</th>
                        <th class="description">Destination</th>
                        <th class="price">Expense</th>

                    </tr>
                </thead>
                <tbody>
                    <?php 
                      

                    ?>
                    <tr>
                        <td class="quantity" style="text-align: center; margin-top: 10px"><?php
                        echo $s_l['sending_location'];
                        echo "<br>";
                        echo " (".$indirect['source_code'].")";
                        ?></td>
                        <td class="description" style="text-align: center"><?php
                        echo $r_l['receiving_location'];
                        echo "<br>";
                        echo " (".$indirect['destination_code'].")";
                        ?></td>
                        <td class="price" style="text-align: center"><?php echo $v_r['v_size']=='1'?$indirect['expense_20ft']:$indirect['expense_40ft']; ?></td>
                    </tr>
                </tbody>
            </table>
            <p style=" font-size:15px;margin-top:20px;text-align:right;"><b  style=" "><span style="font-size:15px">Created By: </b></span>
                        <span style="margin-left:-7px; font-size: 15px;padding-left:10px; "> <?php 
                        $user=$db->query("SELECT * FROM users WHERE id='".$indirect['created_by']."'")->fetch_assoc();
                        echo $user['first_name'].' '.$user['last_name'];
                        ?></span></p>
        </div>
        <center><br><button id="btnPrint" class="hidden-print" style="width:10%; height: 40px;"><b style="font-size: 20px;">Print</b></button></center>
        <script src="../../js/jquery.min.js"></script>
        <script type="text/javascript">
        const $btnPrint = document.querySelector("#btnPrint");
$btnPrint.addEventListener("click", () => {
    window.print();
});
document.addEventListener("keydown", function(event) {
    if(event.keyCode === 27){
       window.close();
   }
});
</script>
    </body>
</html>
