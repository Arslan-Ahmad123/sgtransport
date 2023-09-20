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
  <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.css" />


  <style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    @media only screen and (max-width: 767px) {
      #right {
        text-align: left !important;
      }

      #right1 {
        margin-top: 10px !important;
      }

      #right2 {
        margin-top: 20px !important;
      }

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


<body class="">
  <div class="wrapper ">
    <div class="content">
      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Product Ledger</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:10px">
          <form action="" method="POST">
            <?php
            if (!isset($_POST['done'])) {
              $db->query("DELETE FROM product_ledger_arb");
            ?>

              <div class="row" style="margin-top:10px">
                <div class="col-lg-1 col-md-2">
                </div>
                <div class="col-lg-5">
                  <b>Code :</b>
                  <div class="input-group mb-3">
                    <input type="text" class="form-control" style="margin-top: 5px; font-size: 13px" placeholder="Code" name="code" id="code" aria-label="Recipient's username" aria-describedby="basic-addon2" readonly="" required="">
                    <div class="input-group-append">
                      <span class="input-group-text" data-toggle="modal" data-target="#AddCatModal" style="margin-top: 5px; background-color: white;" id="basic-addon2"><i class="fa fa-search"></i></span>
                    </div>
                  </div>

                </div>
                <div class="col-lg-5" style="margin-bottom: 10px;">
                  <b>Product Name :</b>
                  <input id="name" name="name" class="form-control" style="margin-top: 5px;" type="text" placeholder="Name" readonly="" required="">
                </div>
                <div class="col-lg-1 col-md-2">
                </div>
  <!--               <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
                  <b>Shop ID :</b>
                  <select class="form-control" id="dpt" name="dpt" required="">
                    <option value="">Select Department</option>
                    <option value="Stock">Stock</option>
                  </select>
                </div> -->
              </div>
              <div class="row" style="margin-top: 0px">
                <div class="col-lg-1 col-md-2">
                </div>
                <div class="col-lg-5 col-md-4" style="margin-bottom: 10px;">
                  <b>From Date :</b>
                  <input id="date_from" name="date_form" class="form-control" value="<?php echo date('Y-m-d'); ?>" style="margin-top: 5px;" type="date" placeholder="From Date" required="">
                </div>
                <div class="col-lg-5 col-md-4" style="margin-bottom: 10px;">
                  <b>To Date :</b>
                  <input id="date_to" name="date_to" class="form-control" value="<?php echo date('Y-m-d'); ?>" style="margin-top: 5px;" type="date" placeholder="To Date" required="">
                </div>

                <div class="col-lg-1 col-md-2">
                </div>

              </div>
              <div class="row" style="margin-top: 0px">
                <div class="col-lg-12 col-md-12">
                  <button id="right2" type="submit" class="btn btn-block" name="done" style=" margin-bottom: 10px; background-color: #4e73df;color:white"><i class=""></i> <b>Show Report</b></button>
                </div>


              </div>
            <?php
            }

            ?>
            <?php
            if (isset($_POST['done'])) {
            ?>

              <table width="100%">
                <tr>
                  <td style="border: none;">
                    <center>
                      <h4><b><u>Goods In/Out Ledger</u></b></h4>
                    </center>
                  </td>
                </tr>
              </table>
              <table width="100%">
                <tr>
                  <td style="border: none; float: left">
                    <center>
                    <b>From Date:</b> <u><?php echo $_POST['date_form']; ?></u>
                    </center>
                  </td>
                  <td style="border: none; float: right">
                    <center>
                      <b>To Date:</b> <u><?php echo $_POST['date_to']; ?></u> 
                    </center>
                  </td>
                </tr>
              </table>
              <table width="100%" >
                <tr>
                  <td style="border: none; float:left">
                    <center>
                      <b>Product Code:</b> <u><?php echo $_POST['code']; ?></u> 
                    </center>
                  </td>
                  <td style="border: none; float: right">
                    <center>
                      <b>Product Name:</b> <u><?php echo $_POST['name']; ?></u> 
                    </center>
                  </td>
              
                </tr>
              </table>
              <?php
              $pro_code = $_POST['code'];
              $qty_in = 0;
              $qty_in_misc = 0;
              $qty_out = 0;
              $pro_code = $db->query("SELECT * FROM products WHERE pro_code='$pro_code'")->fetch_assoc();
              $pro_code_id = $pro_code['id'];
             // $pro_unit = $pro_code['pro_unit'];
             // $pro_unit_name = $db->query("SELECT product_unit FROM product_unit WHERE id='$pro_unit'")->fetch_assoc();
             // $prod_unit_name = $pro_unit_name['product_unit'];
              $all_product =  $db->query("SELECT * FROM product_ledger_arb");
              if ($all_product->num_rows > 0) {
              } else {
                      $stk_pro_code = $db->query("SELECT * FROM stk_invoices_products WHERE pro_id = '$pro_code_id'");
                if ($stk_pro_code->num_rows > 0) {
                    

                 while( $stk_row =$stk_pro_code->fetch_assoc()){

                    $qty_in = $qty_in + $stk_row['pro_qty'];
                 }
                  
                }
                $pur_query = $db->query("SELECT * FROM purchase_invoices WHERE pur_date < '" . $_POST['date_form'] . "'");
                if($pur_query->num_rows>0)
                {
                  while($row_p = $pur_query->fetch_assoc())
                  {
                $pur_pro_code = $db->query("SELECT * FROM purchase_invoices_products WHERE pro_id = '$pro_code_id' AND pur_list_id = '" . $row_p['id'] . "'");
                if ($pur_pro_code->num_rows > 0) {

                  $pur_row = $pur_pro_code->fetch_assoc();

                    $qty_in = $qty_in + $pur_row['pro_qty'];
                  
                }
              }
            }
           
                       $sale_query_ret =  $db->query("SELECT * FROM return_invoices WHERE s_date < '" . $_POST['date_form'] . "'");
            if($sale_query_ret->num_rows>0)
            {
              while($row_ret = $sale_query_ret->fetch_assoc())
                  {
                $ret_pro_code = $db->query("SELECT * FROM return_invoices_products WHERE pro_id = '$pro_code_id' AND sale_inv_id = '" . $row_ret['id'] . "'");
                if ($ret_pro_code->num_rows > 0) {

                  $ret_row = $ret_pro_code->fetch_assoc();

                    $qty_in = $qty_in + $ret_row['pro_qty'];
                  
                }
              }
}
            $sale_query =  $db->query("SELECT * FROM sale_invoices WHERE s_date < '" . $_POST['date_form'] . "'");
            if($sale_query->num_rows>0)
            {
              while($row_s = $sale_query->fetch_assoc())
                  {
                $sale_pro_code = $db->query("SELECT * FROM sale_invoices_products WHERE pro_id = '$pro_code_id' AND sale_inv_id = '" . $row_s['id'] . "'");
                if ($sale_pro_code->num_rows > 0) {

                  $sale_row = $sale_pro_code->fetch_assoc();

                    $qty_out = $qty_out + $sale_row['pro_qty'];
                  
                }
              }
}
                $pur_query_1 = $db->query("SELECT * FROM purchase_invoices WHERE  pur_date >= '" . $_POST['date_form'] . "' AND pur_date <='" . $_POST['date_to'] . "'");
                if($pur_query_1->num_rows > 0)
                {
                  while($row_p_1 = $pur_query_1->fetch_assoc())
                  {
                     
                $pur_pro_code_1 = $db->query("SELECT * FROM purchase_invoices_products WHERE pro_id = '$pro_code_id' AND pur_list_id='".$row_p_1['id']."'");
                if ($pur_pro_code_1->num_rows > 0) {
                        
                  $pur_row_1 = $pur_pro_code_1->fetch_assoc();
                    $dates = $row_p_1['pur_date'];
                    $list_hint = $row_p_1['pur_ref_no'] . '-PI';
                    $name = $row_p_1['cust_name'];
                     $qty = $pur_row_1['pro_qty'];
                    $db->query("INSERT INTO product_ledger_arb(qty,dates,list_hint,nname) VALUES('$qty','$dates','$list_hint','$name')");
                  
                }
              }
              }
              $ret_query_1 = $db->query("SELECT * FROM return_invoices WHERE s_date >= '" . $_POST['date_form'] . "' AND s_date <='" . $_POST['date_to'] . "'");
              if($ret_query_1->num_rows>0){
                while($row_t_1 = $ret_query_1->fetch_assoc())
                {
                $ret_pro_code_1 = $db->query("SELECT * FROM return_invoices_products WHERE pro_id = '$pro_code_id' AND sale_inv_id='".$row_t_1['id']."'");
                if ($ret_pro_code_1->num_rows > 0) {

                $ret_row_1 = $ret_pro_code_1->fetch_assoc();
                    $dates = $row_t_1['s_date'];
                    $list_hint = $row_t_1['s_ref_num'] . '-RI';
                    $name = $row_t_1['cust_name'];
                    $qty = $ret_row_1['pro_qty'];
                    $db->query("INSERT INTO product_ledger_arb(qty,dates,list_hint,nname) VALUES('$qty','$dates','$list_hint','$name')");
                  
                }
              }
              }
              $sale_query_1 = $db->query("SELECT * FROM sale_invoices WHERE s_date >= '" . $_POST['date_form'] . "' AND s_date <='" . $_POST['date_to'] . "'");
              if($sale_query_1->num_rows>0){
                while($row_s_1 = $sale_query_1->fetch_assoc())
                {
                $sale_pro_code_1 = $db->query("SELECT * FROM sale_invoices_products WHERE pro_id = '$pro_code_id' AND sale_inv_id='".$row_s_1['id']."'");
                if ($sale_pro_code_1->num_rows > 0) {

                $sale_row_1 = $sale_pro_code_1->fetch_assoc();
                    $dates = $row_s_1['s_date'];
                    $list_hint = $row_s_1['s_ref_num'] . '-SI';
                    $name = $row_s_1['cust_name'];
                    $qty = $sale_row_1['pro_qty'];
                    $db->query("INSERT INTO product_ledger_arb(qty,dates,list_hint,nname) VALUES('$qty','$dates','$list_hint','$name')");
                  
                }
              }
              }
              }
              ?>
              <table id="example1" class="table table-striped table-bordered table-responsive" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;">
                <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
                <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
                <thead>
                  <tr style="border: 1px solid black;">
                    <th style="border: 1px solid black;">Date</th>
                    <th style="border: 1px solid black;">Vch. No.</th>
                    <th style="border: 1px solid black;">Description</th>
                  
                    <th style="border: 1px solid black;">Qty. In</th>
                    <th style="border: 1px solid black;">Qty. out</th>
                    <th style="border: 1px solid black;">Balance</th>
                  </tr>
                </thead>
                <tbody style="">
                  <tr>
                    <td style="border: 1px solid black;"></td>
                    <td style="border: 1px solid black;"><b>Balance B/f.</b></td>
                    <td style="border: 1px solid black;"></td>
                    <td style="border: 1px solid black;"></td>

                    <td style="border: 1px solid black;"></td>
                    
                    <td style="border: 1px solid black;"><?php echo '<b>' . ($qty_in_misc + $qty_in - $qty_out) . '</b>'; ?> </td>
                  </tr>
                  <?php
                  $all_products =  $db->query("SELECT * FROM product_ledger_arb ORDER BY dates ASC");
                  if ($all_products->num_rows > 0) {

                    while ($pro_led = $all_products->fetch_assoc()) {
                        if($pro_led['qty'] == 0)
                        {
                            continue;
                        }
                  ?>



                      <tr style="border: 1px solid black;">
                        <td style="border: 1px solid black;"><?php echo $pro_led['dates']; ?></td>
                        <td style="border: 1px solid black;"><?php echo $pro_led['list_hint']; ?></td>
                        <td style="border: 1px solid black;"><?php echo $pro_led['nname']; ?></td>
                        

                        <td style="border: 1px solid black;"><?php $arr = explode("-", $pro_led['list_hint']);
                                                                $len = sizeof($arr);
                                                              if ($arr[$len-1] == 'PI') {
                                                                echo $pro_led['qty'];
                                                                $qty_in = $qty_in + $pro_led['qty'];
                                                              }
                                                              if ($arr[$len-1] == 'RI') {
                                                                echo $pro_led['qty'];
                                                                $qty_in = $qty_in + $pro_led['qty'];
                                                              }

                                                              ?></td>
                        <td style="border: 1px solid black;"><?php $arr = explode("-", $pro_led['list_hint']);
                                                              if ($arr[$len-1] == 'SI') {
                                                                echo $pro_led['qty'];
                                                                $qty_out = $qty_out + $pro_led['qty'];
                                                              }

                                                              ?></td>
                        <td style="border: 1px solid black;"><?php echo ( $qty_in - $qty_out); ?></td>
                      </tr>



                  <?php

                    }
                  }
                  ?>
                </tbody>

              </table>
            <?php

            }


            ?>
          </form>

        </div>
      </div>
    </div>


  </div>
<div class="modal fade" id="AddCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabelLogout">Search Product</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        <div class="container">

          <h4 class="text-primary"> <b></b></h4>
          <input class="form form-control sticky" id="myInput1" type="text" placeholder="Search Product ...." autofocus><br />
          <table id="table1" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
            <tr>
             
              <th style="text-align:center; color: black">Code</th>
              <th style="text-align:center; color: black">Name</th>
              <th style="text-align:center; color: black">Actions</th>
            </tr>
            <tbody id="records" style=" height:400px;overflow-y: scroll;">
                	<?php 
                	$q = "select * from products";
	$exe = $db->query($q);

	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			$data .= '<tr>
					<td style="text-align:center; color:black">' . $result['pro_code'] . '</td>
					<td style="text-align:center; color:black">' . $result['pro_name'] . '</td>
					<td style="text-align:center">
						<button style="color: white; widht:50px;" onclick="add_product_in_list(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal"><b>Add</b></button>
					</td>
					</tr>';
		}



		//mysqli_close($db);
		echo $data;
	} else {
		$data = 'No Data Found ...';
	//	mysqli_close($db);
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




</body>

<!--  Google Maps Plugin    -->
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
<!-- Chart JS -->

<!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.js"></script>


<script type="text/javascript">
  $(document).ready(function() {
    //readRecords();
    $("#myInput1").on("keyup", function() {
      var value = $(this).val().toLowerCase();
      $("#records tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
        //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.


      });
    });
  });

//   function readRecords() {
//     var read_pro_records = "read_pro_records";
//     $.ajax({
//       url: "backend.php",
//       type: 'post',
//       data: {
//         read_pro_records: read_pro_records
//       },
//       success: function(data, status) {
//         $('#records').html(data);
//       }

//     });
//   }

  function add_product_in_list(id) {
    var pro_id = id;

    $.ajax({
      url: "backend.php",
      type: 'post',
      data: {
        pro_id: pro_id
      },
      dataType: 'json',
      success: function(data, status) {

        $('#code').val(data[0]);
        $('#name').val(data[1]);



      }

    });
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
              
                 //document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
</script>


</html>