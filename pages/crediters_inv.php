<?php

include '../includes/connection.php';
include '../includes/sidebar.php';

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

  <link href="assets/css/bootstrap.min.css" rel="stylesheet" />

  <link href="assets/css/paper-dashboard.css?v=2.0.1" rel="stylesheet" />

  <link href="assets/demo/demo.css" rel="stylesheet" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


  <style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    /* Firefox */
    input[type=number] {
      -moz-appearance: textfield;
    }

    .row {
      margin-top: 40px;
      padding: 0 10px;
    }

    .clickable {
      cursor: pointer;
    }

    .panel-heading span {
      margin-top: -20px;
      font-size: 15px;
    }
  </style>
</head>
<?php




?>

<body class="">
  <div class="wrapper ">
    <div class="content">




      <!--<a href="manage_opening_balance.php" style="text-decoration:none;">-->
      <!--  <button class="btn btn-primary" style=" margin-bottom: 10px"><b> Manage Opening Balance Account(s)</b></button>-->
      <!--</a>-->
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Crediter(s) Invoices</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Code :</b>
                <div class="input-group">
                  <input type="text" class="form-control" style="margin-top: 5px; font-size: 13px" id="code_r" name="code_r"  value="<?php if(isset($_POST['code_r'])){
                    echo $_POST['code_r'];
                }
                 if(isset($_GET['code'])){
                    echo $_GET['code'];
                }
                ?>"placeholder="Code" aria-label="Recipient's username" aria-describedby="basic-addon2" readonly="">
                  <div class="input-group-append">
                    <span class="input-group-text" data-toggle="modal" data-target="#AddCatModal" style="margin-top: 5px; background-color: white;" id="basic-addon2"><i class="fa fa-search" on></i></span>
                  </div>
                </div>

              </div>
            </div>


            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Crediter's Info:</b>

                <input id="name_r" name="name_r" class="form-control col-lg-5 col-md-5" value="<?php if(isset($_POST['name_r'])){
                    echo $_POST['name_r'];
                }
                if(isset($_GET['name'])){
                    echo $_GET['name'];
                }
                ?>" type="text" placeholder="Crediter's Information Section" required readonly>
                <button type="submit" class="btn btn-primary btn-sm" name="done" style="margin-left: 5px;  color:white; border-radius:5px"><i class="fa fa-search"></i> <b>Search</b></button>


              </div>
            </div>
            <input type="hidden" name="contact" id="cont" value="<?php if(isset($_POST['contact'])){
                    echo $_POST['contact'];
                }
                 if(isset($_GET['contact'])){
                    echo $_GET['contact'];
                }
                ?>"/>
            

          </form>
                      <?php
                      
if (isset($_POST['done']) || isset($_GET['code'])) {
    ?>
    <button type="submit" class="btn zoom" name="done" data-toggle="modal" data-target="#cash_book" style="margin-bottom: 10px; margin-right:4px; background-color: #4e73df; color:white; float:right"> <b>Account Statement</b></button>
    
    <?php 
            if(isset($_GET['code'])){
                $cont = $_GET['contact'];
            }else{
            $cont = $_POST['contact'];
            }
          $query = "SELECT * FROM sale_invoices  WHERE status = 1 AND inv_status=1 AND cust_city='$cont' ORDER BY id DESC";
          $exe = $db->query($query);
          if($exe->num_rows > 0)
          { 
            $count= 1;
                        ?>



             
         <table id="example1" class="table table-responsive table-striped table-bordered" style="max-width: 100%; text-align:center; color:black; border: 1px solid black; margin-left:-5px; background-color: white;" >
           <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
                  <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
        <thead>
            <tr style="border: 1px solid black;">
          
                <th style="border: 1px solid black; font-size:12px;">Name</th>
                      <th style="border: 1px solid black;font-size:12px;">Contact</th>
                <th style="border: 1px solid black;font-size:12px;">Reffernce #.</th>
                <th style="border: 1px solid black; font-size:12px;">Date</th>
                <th style="border: 1px solid black; font-size:12px;">Rent.</th>
                <th style="border: 1px solid black; font-size:12px;">Discount</th>
                <th style="border: 1px solid black; font-size:12px;">Advance</th>
                <th style="border: 1px solid black; font-size:12px;">Total</th>
                <th style="border: 1px solid black; font-size:12px;">Net Amt.</th>
                <th style="border: 1px solid black; font-size:12px;">Inv. Status</th>
                <th style="border: 1px solid black; font-size:12px;">Added By</th>
                <?php 
                if($_SESSION['acc_level'] == '1')
                      {
                        ?>
                <th style="border: 1px solid black; font-size: 12px;">Action</th>
                <?php 
              }
                ?>
                <?php
                
                  if($_SESSION['acc_level'] == '2')
                      {
                        ?>
                <th style="border: 1px solid black; font-size: 12px;">Action</th>
                <?php 
              }
                ?>
            </tr>
        </thead>
        <tbody  style="">
            <?php 
            $num = 1;
            while($row = $exe->fetch_assoc())
            {
?>
            <tr style="border: 1px solid black;">
              
                <td style="border: 1px solid black;font-size: 12px;"><?php 
                echo $row['cust_name'].' ('.$row['cust_id'].')'; ?></td>
                  <td style="border: 1px solid black;font-size: 12px;"><?php echo $row['cust_city'];?></td>
                <td style="border: 1px solid black;font-size: 12px;"><?php echo $row['s_ref_num']; ?></td>
                <td style="border: 1px solid black;font-size: 12px;"><?php $str = $row['s_date'];
                    $date_list = explode("-",$str);
                    echo $date_list[2].'-'.$date_list[1].'-'.$date_list[0];?></td>

                <td style="border: 1px solid black; font-size: 12px;"><?php echo $row['carrier'].' Rs/'; ?></td>
                <td style="border: 1px solid black; font-size: 12px;"><?php echo $row['discount'].' Rs/'; ?></td>
                 <td style="border: 1px solid black; font-size: 12px;"><?php echo $row['advance_tot'].' Rs/'; ?></td>
                                 <td style="border: 1px solid black; font-size: 12px;"><?php echo $row['total'].' Rs/'; ?></td>
                <td style="border: 1px solid black; font-size: 12px;"><?php echo $row['total']+$row['carrier']- $row['discount']-$row['advance_tot'].' Rs/'; ?></td>
                  <td style="border: 1px solid black; font-size: 12px;"><?php if($row['inv_status']==0){
                    echo "Cash Sale";
                  }else{
                    echo "Credit Sale";
                  } 
                ?></td>
                    <td style="border: 1px solid black; font-size: 12px;"><?php $adder_id = $db->query("SELECT * FROM users WHERE id='".$row['adder_id']."'")->fetch_assoc();
                 echo $adder_id['first_name'].' '.$adder_id['last_name'];
                 ?></td>
                <td style="border: 1px solid black; padding-top: 15px; font-size: 12px; color:black">
          
                <i  title="Clear Inv." class="fa fa-check" onclick="show_model(<?php echo $row['id']; ?>)"  style="font-size:15px; color:black"></i>
              
                   
          
                  
                </td>
              
              
            </tr>
     <?php     
      $count++;
      } 
}
else
{
  echo "<center><h5 style='color:black; margin-top:20px'>No Sale Invoice Found...</h5></center>";
}
      ?>
        </tbody>
        
   
    </table>
          <div class="modal fade" id="cash_book" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color:black">Account Statement</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container-fluid">
            <form action="accounts_ledger.php" method="POST" target="_blank">
              <h4 class="text-primary"> <b></b></h4>
              <div id="f_msg_db_del" style="color:red; margin:10px;"></div>
              <div id="s_msg_db_del" style="color:green; margin:10px;"></div>
              <span style="color:black; font-weight:bold">Date From:</span> <input class="form form-control" id="date_form" name="date_form" type="date" value="<?php echo date("Y-m-d"); ?>" autofocus><br />
              <span style="color:black; font-weight:bold">Date To:</span> <input class="form form-control" id="date_to" name="date_to" type="date" value="<?php echo date("Y-m-d"); ?>" autofocus><br />
              <input type="hidden" name="v_name" id="v_name" value="<?php  if(isset($_POST['name_r'])){ echo $_POST['name_r']; } ?>" />
              <input type="hidden" name="v_id" id="v_id" value="<?php  if(isset($_POST['code_r'])){ echo $_POST['code_r']; } ?>" />
            
              <button class="btn btn-block" type="submit" name="done" style="background-color: #4e73df; color:white; font-weight:bold;"><b>Show Statement</b></button>
            </form>
          </div>

        </div>
      </div>
    </div>
  </div>
<?php
}
?>
        </div>
      </div>
    </div>
  </div>
     <div class="modal fade" id="del_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header" style="border-bottom:1px solid lightgrey; padding-bottom:-10px">
            <h5 class="modal-title" id="exampleModalLabel">
            <p style="color: black">Are You Sure To Want To Do This Action?</p>
            
            </h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" style="color: black">×</span>
            </button>
            
          </div>
          <div class="modal-body">
            
           <p class="alert_msg"></p>
                        <input type="hidden" id="sale_inv_id" />
                      <b style="color:black;"> Inv. Remaining Amount:</b>
                        <input class="form-control" style="margin-top: 10px; margin-bottom:10px" placeholder="Inv. Remaining Amount" name="inv_bill" id="inv_bill" type="text" readonly>
                         <b style="color:black; "> Enter Rec. Amount:</b>
                        <input class="form-control" style="margin-top: 10px" placeholder="Enter Rec. Amount" name="rec_amount" id="rec_amount" type="number" autofocus required>
                        <br>
          
              <button class="btn btn-block  btn-primary" onclick="submit_amount()" style=" color: white; font-weight:bold">Done</button>
         
            
                
          </div>
          
        </div>
      </div>
    </div>
      <div class="modal fade" id="AddCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color: black">Search Vendor</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">

            <h4 class="text-primary"> <b></b></h4>
            <input class="form form-control sticky" id="myInput" type="text" placeholder="Search Vendors ...." autofocus><br />
            <table id="table1" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                  <th style="text-align:center; color:black">Code</th>
                <th style="text-align:center; color:black">Name</th>
                <th style="text-align:center; color:black">Contact</th>
                <th style="text-align:center; color:black">Actions</th>
              </tr>
              <tbody id="records" style=" height:400px;overflow-y: scroll;">
                  <?php 
                  $data = '';
                  	$q = "SELECT acc_code,id,acc_name,acc_mobile FROM customer_account ORDER BY id DESC";
	                   $exe = $db->query($q);
	$q1 = "SELECT acc_code,id,acc_name,acc_mobile FROM vendor_account ORDER BY id DESC";
	$exe1 = $db->query($q1);
	$q2 = "SELECT acc_code,id,acc_name,acc_contact FROM misc_account ORDER BY id DESC";
	$exe2 = $db->query($q2);
	$q3 = "SELECT cust_name,cust_id,cust_contact,id  FROM employee_aacount ORDER BY id DESC";
	$exe3 = $db->query($q3);
	$num = 1;
	if ($exe->num_rows > 0 || $exe1->num_rows || $exe2->num_rows) {
		while ($result = $exe->fetch_assoc()) {
			$data .= '<tr>
				
					<td style="text-align:center; color:black">' . $result['acc_code'] . '</td>
						
					<td style="text-align:center; color:black">' . $result['acc_name'] . '</td>
					<td style="text-align:center; color:black">' . $result['acc_mobile'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddCustDetails1(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
			$num++;
		}
		while ($result1 = $exe1->fetch_assoc()) {
			$data .= '<tr>
				
					<td style="text-align:center; color:black">' . $result1['acc_code'] . '</td>
					
					<td style="text-align:center; color:black">' . $result1['acc_name'] . '</td>
					<td style="text-align:center; color:black">' . $result1['acc_mobile'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddVendorDetails1(' . $result1['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
			$num++;
		}
		while ($result3 = $exe3->fetch_assoc()) {
			$data .= '<tr>
				
					<td style="text-align:center; color:black">' . $result3['cust_id'] . '</td>
					
					<td style="text-align:center; color:black">' . $result3['cust_name'] . '</td>
					<td style="text-align:center; color:black">' . $result3['cust_contact'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddWholeDetails1(' . $result3['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
			$num++;
		}
		if ($_SESSION['acc_level'] == '1') {
			while ($result2 = $exe2->fetch_assoc()) {
				$data .= '<tr>
					
					<td style="text-align:center; color:black">' . $result2['acc_code'] . '</td>
					<td style="text-align:center; color:black">' . $result2['acc_name'] . '</td>
					<td style="text-align:center; color:black">' . $result2['acc_contact'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddMiscDetails1(' . $result2['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
					</td>
					</tr>';
				$num++;
			}
		}


	
		echo $data;
	} else {
		$data = 'No Data Found ...';
		
		echo $data;
	}
	?>
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>

  <?php
  include '../includes/footer.php';
  ?>
  <!--   Core JS Files   -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script type="text/javascript">
    $(document).ready(function() {

     // readRecords1();
      //readRecords_loader();
      $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#records tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)


        });
      });
      $("#myInput1").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#records2 tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)


        });
      });

    });

    function AddVendorDetails1(user_id) {
      var vendor_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          vendor_id: vendor_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_r').val(data[0]);
          $('#name_r').val(data[1]);
          $("#cont").val(data[3]);



        }

      });
    }

    function AddCustDetails1(user_id) {
      var cust_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          cust_id: cust_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_r').val(data[0]);
          $('#name_r').val(data[1]);
          $("#cont").val(data[3]);


        }

      });
    }


    function AddMiscDetails1(user_id) {
      var misc_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          misc_id: misc_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_r').val(data[0]);
          $('#name_r').val(data[1]);
          $("#cont").val(data[3]);
        }

      });
    }
      function AddWholeDetails1(user_id) {
      var whole_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          whole_id: whole_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#code_r').val(data[0]);
          $('#name_r').val(data[1]);
          $("#cont").val(data[3]);
        }

      });
    }
    setTimeout(function() {
      $("#failed_msg").fadeOut(3000);
    }, 2000);

    setTimeout(function() {
      $("#success_msg").fadeOut(3000);
    }, 2000);
    
    function show_model(id) {

    var crediter_inv_id = id;
      $.ajax({
        url: "backend1.php",
        type: 'post',
        data: {
          crediter_inv_id: crediter_inv_id
        },
        dataType: 'json',
        success: function(data, status) {
             
                $("#inv_bill").val(data);
                $("#sale_inv_id").val(id);
                $("#rec_amount").val('');
        var myModal = new bootstrap.Modal(document.getElementById("del_modal"), {});
        myModal.show();
        }

      });


    }
    function calling(){
         setTimeout(function() {
        $(".alert_msg").html('');
        }, 2000);
    }
        function submit_amount() {

    var sale_inv_id = $("#sale_inv_id").val()*1;
    var inv_bill = $("#inv_bill").val().trim() * 1;
    var rec_amount = $("#rec_amount").val().trim() * 1;
    var t_date = '<?php echo date("Y-m-d"); ?>';
    if(rec_amount>inv_bill || rec_amount==''){
        $(".alert_msg").html("<center><b style='color:red'>Kindly Enter The Correct Amount...!</b></center>");
        
          calling();
        
    }
    else{
    
      $.ajax({
        url: "backend1.php",
        type: 'post',
        data: {
          sale_inv_id : sale_inv_id,
          inv_bill : inv_bill,
          rec_amount : rec_amount,
          t_date : t_date
          
        },
        success: function(data, status) {
            
            var code_r = $("#code_r").val();
            var name_r = $("#name_r").val();
            var cont = $("#cont").val();
            location.replace("crediters_inv.php?code="+code_r+"&name="+name_r+"&contact="+cont);
            
        }

      });

}
    }
          
  </script>



</body>

</html>