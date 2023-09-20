<?php

include'../includes/connection.php';
include'../includes/sidebar.php';
if ($_SESSION['acc_level'] == '1' || $_SESSION['acc_level']=='3') {
$table='return_outload';
$table_list='ro_lists';
function get_column_names($con, $table)
{
    $result = $con->query("DESCRIBE " . $table);
    while ($row = $result->fetch_assoc()) {
        if ($row['Field'] == 'id') {
            
        } else if($row['Field'] == 'ro_id') {
            
        } else {
            $row1[] = $row['Field'];
        }
    }
    return $row1;
}
$col_names = get_column_names($db, $table);
$list_col_names = get_column_names($db, $table_list);
$result2 = $db->query("SELECT * FROM $table");
$data2 = [];
while ($row = $result2->fetch_assoc()) {
    $result3 = $db->query("SELECT goods_id,goods_table,qty FROM $table_list WHERE ro_id='".$row['id']."'");
    while($row1=$result3->fetch_assoc()) {
        // print_r($row1);
        $data3 = array_merge(array_values($row),array_values($row1));
        $data2[] = $data3;
    }
}

$data5 = [];
for ($i = 0; $i < count($data2); $i++) {
    $data4 = [];
    for ($j = 1; $j < count($data2[$i]); $j++) {
        $data4[] = $data2[$i][$j];
    }
    $data5[] = $data4;
}





// $data[] = $col_names;
$data[] = array_merge($col_names,$list_col_names);
$new_data = $data;
for ($i = 0; $i < count($data5); $i++) {
    $new_data[] = $data5[$i];
}

$filename = 'csv_files/return_outload.csv';

// open csv file for writing
$f = fopen($_SERVER['DOCUMENT_ROOT'] ."/pages/$filename", 'w');

if ($f === false) {
    die('Error opening the file ' . $filename);
}

// write each row at a time to a file
foreach ($new_data as $row) {
    fputcsv($f, $row);
}

// close the file
fclose($f);


?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
 
  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
  
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.css"/>


<style >
  input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
  .row{
    margin-top:40px;
    padding: 0 10px;
}

.clickable{
    cursor: pointer;   
}

.panel-heading span {
  margin-top: -20px;
  font-size: 15px;
}
    tr th {
      width: 20%;
      overflow: hidden;
    }

    tr td {
      width: 20%;
      overflow: hidden;
    }
</style>
</head>
<?php 
// $from_date= date("Y-m-d");
// $to_date = date("Y-m-d");
// $inload_option = 1;
// if(isset($_POST['done']))
// {
//     $from_date = $_POST['from'];
//     $to_date = $_POST['to'];
//     $inload_option = $_POST['inload_option'];
// }

?>
<body class="">
  <div class="wrapper ">
     <div class="content">
     <!--<a href="return_outload" style="text-decoration:none;">-->
     <!--     <button class="btn btn-primary" style=" margin-bottom: 20px; margin-top: -15px; background-color: #4e73df"><b>Add Return</b></button>-->
     <!--   </a>-->
     <a href="./csv_files/return_outload.csv" download="return_outload.csv" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Download Return Data</b></button>
        </a>
        
<!--<form class="form-inline" action="" method="POST">-->
   
<!--  <label for="email" class="mr-sm-2"><b>From Date:</b></label>-->
<!--  <input type="date" class="form-control mb-2 mr-sm-2 col-lg-3" value="<?php echo $from_date; ?>" placeholder="Enter From Date" name="from">-->
<!--  <label for="pwd" class="mr-sm-2"><b>To Date:</b></label>-->
<!--  <input type="date" class="form-control mb-2 mr-sm-2 col-lg-3" value="<?php echo $to_date; ?>" placeholder="Enter To Date" name="to">-->
<!--  <label for="pwd" class="mr-sm-2"><b>Inload:</b></label>-->
<!--    <select class="form-control mb-2 mr-sm-2 col-lg-2" name="inload_option" id="inload_option">-->
<!--        <option selected value='1'>Without Inload</option>-->
<!--        <option value='2'>Inload</option>-->
<!--    </select>-->
<!--  <button type="submit" name="done" class="btn btn-primary mb-2" style=" margin-bottom: 10px; background-color: #4e73df;  "><i style="color:white" class="fa fa-search"></i></button>-->
<!--</form>-->




        <div class="panel" style=" margin-top: 20px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Manage Return</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
      <?php 
          $query = "SELECT * FROM return_outload ORDER BY id DESC";
          $exe = $db->query($query);
          if($exe->num_rows > 0)
          { 
            $count= 1;
                        ?>




         <table id="example1" class="table table-responsive table-striped table-bordered" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;" >
           <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
                  <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
        <thead>
            <tr style="border: 1px solid black">
          
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white" class="w-25">Sr. #</th>
                <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white" class="w-25">Voucher Id</th>
                <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white" class="w-25">Vehicle No.</th>
                <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white" class="w-25">Way Bill</th>
                <th style="border: 1px solid black;font-size:12px; background-color: #4e73df; color:white" class="w-25">Inload</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white" class="w-25">Created By</th>
                <th style="border: 1px solid black; font-size:12px; background-color: #4e73df; color:white" class="w-25">Created Date</th>
            
                <th style="border: 1px solid black; font-size: 12px; background-color: #4e73df; color:white" class="w-25">Action</th>
              
            </tr>
        </thead>
        <tbody  style="">
            <?php 
            $num = 1;
            while($row = $exe->fetch_assoc())
            {
?>
            <tr style="border: 1px solid black;">
              
                <td style="border: 1px solid black;"><?= $num ?></td>
                <td style="border: 1px solid black;"><?= $row['id']."-RO" ?></td>
                <?php
                $v_r=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row['vehicle_no']."'")->fetch_assoc();
                
                ?>
                <td style="border: 1px solid black;"><?= $v_r['coa_detail']; ?></td>
                <td style="border: 1px solid black;"><?= $row['way_bill'] ?></td>
                <td style="border: 1px solid black;"><?= $row['inload']??'-' ?></td>
                <td style="border: 1px solid black;">
                    <?php
                        $user=$db->query("SELECT * FROM users WHERE id='".$row['created_by']."'")->fetch_assoc();
                        echo $user['first_name']." ".$user['last_name'];
                    ?>
                </td>
                <td style="border: 1px solid black;"><?= $row['created_at'] ?></td>
                <td style="border: 1px solid black; padding-top: 15px; font-size: 12px; color:black">
   <?php 


                      
                        
                  ?>
                <form action="edit_return_outload" method="POST">
                       <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>" />
                       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><span class="badge <?php
                       if($row['inload']!=''){
                           echo 'bg-success';
                       }else {
                            echo 'bg-danger';
                       }
                       ?>
                       p-2 text-white">
                           <?php
                       if($row['inload']!=''){
                           echo 'Supervise';
                       }else {
                            echo 'Unsupervise';
                       }
                       ?>
                           </span></button>
                       
                  
                </form>     
                <form action="prints/return_outload_builty" method="POST">
                       <input type="hidden" name="builty_id" value="<?php echo $row['id']; ?>" />
                       <button type="submit" name="done" style="border:none; background:none;cursor:pointer;"><i  title="Edit Employee" class="fa fa-money-bill"  style="font-size:15px; color:black"></i></button>
                       
                  
                </form>
                <!--  
                  <a ><i title="Delete Cash Payment Voucher" onclick="del_cash_voucher(<?php// echo $row['id']; ?>)" class="fa fa-trash" style="font-size:15px; color: black" ></i></a> -->
                  
                   
            
                <?php 
                      
                      ?>
              
            </tr>
     <?php     
     $num++;
      $count++;
      } 
}
else
{
  echo "<center><h5>No Return Found...</h5></center>";
}
      ?>
        </tbody>
   
    </table>
      </div>
  </div>
 
    
      </div>
  

  </div>

<?php
  }else{
    ?>
  <script type="text/javascript">
    window.location = "index";
  </script>
    <?php
}
include'../includes/footer.php';
?>

  <!--   Core JS Files   -->

   
  <!--  Google Maps Plugin    -->
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <!-- Chart JS -->

  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.3.1/js/dataTables.fixedHeader.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.0/js/dataTables.responsive.min.js"></script>

 
  <script type="text/javascript">
      $(document).ready(function() {

      $('#example1').DataTable({
        "ordering": false,
        fixedHeader: {
            header:true},
        responsive:false
      });

  });
        function delete_sale_invoice(del_sale_id)
  {
        $.ajax({
            url: 'backend.php',
            type: 'post',
            data:{
                    del_sale_id  : del_sale_id     
                  },
            success: function(data)
                {
              
                 if(data == 1) 
                 {
                  
                   document.getElementById("s_msg").innerHTML = "Success...! Sale Invoice Deleted Successfully";
                      document.getElementById("f_msg").innerHTML = "";
                      setTimeout(function(){
                      $("#s_msg").empty();
                    
                      }, 3000);
                        setTimeout(function(){
                      window.location.replace("manage_sale_lists");
                    
                      }, 3000);
                 }
                }
           
          });
  }
    function del_cash_voucher(del_voucher_inv_id)
  {
    var con = confirm("Are You Sure To Want To Delete Cash Payment Voucher.?");
       if(con)
        {
        
          $.ajax({
       url:"backend1.php",
       type:"POST",
       data: { del_voucher_inv_id: del_voucher_inv_id
       },
       success:function(data){
          
          if(data==1)
          {
            window.location.replace("cash_payment_vouchers");
           
       }
          }
    });
        }
  }
             cal_noti();
    function cal_noti()
        {
    var cal_noti = "cal_noti";
        $.ajax({
          url: 'backend2.php',
          type: 'post',
          data: {
            cal_noti : cal_noti
          },
          success: function(data) {
              
                // document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }

  </script>


</body>

</html>
