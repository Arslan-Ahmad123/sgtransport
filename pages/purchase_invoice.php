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

  </style>


</head>
<?php
$v_id = '';
$p_ref_num = '';
$v_name = '';
$p_inv_num = '';
$address = '';
$p_date = date('Y-m-d');
$city = '';
$remarks = '';
if (isset($_POST['done'])) {
  $status = 0;
  $v_id = $_POST['v_id'];
  $p_ref_num = $_POST['p_ref_num'];
  $v_name = ((trim($_POST['v_name']) == '') ? '' : $_POST['v_name']);
  $p_inv_num = ((trim($_POST['p_inv_num']) == '') ? '' : $_POST['p_inv_num']);
  $address = ((trim($_POST['address']) == '') ? '' : $_POST['address']);
  if (!$p_date) {
    $p_date = date('Y-m-d');
  } else {
    $p_date = $_POST['p_date'];
  }
  $city = ((trim($_POST['city']) == '') ? '' : $_POST['city']);
  $p_status = ((trim($_POST['p_status']) == '') ? '' : $_POST['p_status']);
  if ($p_status == "Post") {
    $status = 1;
  }

  $remarks = ((trim($_POST['remarks']) == '') ? '' : $_POST['remarks']);
  $targetDir = "purchase_images/";
  $count = $db->query("SELECT * FROM purchase_invoices")->num_rows +1;
  $fileName = $_FILES["file"]["name"];
  $targetFilePath = $targetDir.$count.$fileName;
  $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
  $p_store_status = ((trim($_POST['p_store_status']) == '') ? '' : $_POST['p_store_status']);
  $p_net_amount = ((trim($_POST['p_net_amount']) == 0) ? 0  : $_POST['p_net_amount']);
  $p_total = ((trim($_POST['p_total']) == 0) ? 0 : $_POST['p_total']);
  $p_carriage = ((trim($_POST['p_carriage']) == 0) ? 0 : $_POST['p_carriage']);
  $p_discount = ((trim($_POST['p_discount']) == 0) ? 0 : $_POST['p_discount']);
  if ((trim($_POST['p_net_amount'])) < 0 || (trim($_POST['p_total'])) < 0  || (trim($_POST['p_carriage'])) < 0 || (trim($_POST['p_discount'])) < 0) {
    echo '<div id="failed_msg"><div class="alert alert-danger" style=" margin-left:-20px; margin-right:-20px;     padding-top:15px; height:50px">
                        <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                        <strong>Error...!</strong> Kindly Select Any Product.
                        </div></div>';
    echo '<br/>';
  } else {
  	if($targetFilePath)
  	{
  	    move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath);
    $query = "INSERT INTO purchase_invoices( cust_id, cust_name, cust_add, cust_city, cust_remarks, pur_ref_no, pur_date, pur_status, pur_store_status,net_amt,total,carrier,discount,status,image_path) VALUES('$v_id','$v_name','$address','$city','$remarks','$p_ref_num','$p_date','$p_status','$p_store_status','$p_net_amount','$p_total','$p_carriage','$p_discount','$status', '$targetFilePath')";
    if ($db->query($query)) {
      $query_exe = $db->query("SELECT * FROM purchase_invoices ORDER BY id DESC LIMIT 1")->fetch_assoc();
      $last_pur_invoice_id = $query_exe['id'];
      $query_exe_1 = $db->query("SELECT * FROM purchase_invoice_pro_list");
      if ($query_exe_1->num_rows > 0) {
        while ($row = $query_exe_1->fetch_assoc()) {
          $pro_id = $row['pro_id'];
          $pro_qty = $row['pro_qty'];
          $pro_pur_amount = $row['pro_pur_amount'];
          $query_insert = "INSERT INTO purchase_invoices_products( pro_id, pro_qty, pro_pur_amount, pur_list_id,pur_date) VALUES('$pro_id','$pro_qty','$pro_pur_amount','$last_pur_invoice_id','$p_date')";
          $db->query($query_insert);
        }
          echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Purchase Invoice Has Been Generated Successfully.</b>
                  </div></div>';
        $query_remove_pro_list = $db->query("DELETE FROM purchase_invoice_pro_list");
      }
    } else {
                echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div>';
    }
  }
}
}
?>

<body class="">
  <div class="wrapper ">
    <div class="content">
      <a href="manage_purchase_lists.php" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px;"><b>Purchase Invoices List</b></button>
      </a>
      <!-- <button class="btn btn-primary" onclick="empty_purchase_pro_list()" style="color:white; margin-top: -15px; margin-bottom: 10px;"><b> Empty List Below</b></button> -->
      <div id="print">
        <style>
          tr th {
            width: 20%;
            overflow: hidden;
          }

          tr td {
            width: 20%;
            overflow: hidden;
          }

          @media only screen and (max-width: 600px) {
            .setting {
              margin-left: -22px;
            }

            .print {
              float: left !important;
              margin-left: -17px;
              margin-top: 10px;
            }
          }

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

          .cart-item-center {
            margin: 20px 30px;
          }

          .cart-item-center1 {
            margin: 20px 30px;
          }
        </style>
        <?php
        $db->query("DELETE FROM purchase_invoice_pro_list"); 
        ?>
        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
            <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Purchase Invoice</b></h3>
          </div>
          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
            <form class="form-inline" method="POST" enctype="multipart/form-data">
              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">

                  <b class="col-lg-2 col-md-2 col-sm-12" style="font-size: 15px; font-weight: bold; color: black">Vendor Id :</b>
                  <input id="v_id" name="v_id" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Vendor Id" required="" readonly><i class="fa fa-search col-lg-1 col-md-1" style="color: black; font-size: 30px;" data-toggle="modal" data-target="#AddCatModal" title="Select Vendor" aria-hidden="true"></i>


                  <b class="col-lg-2 col-md-2 col-sm-12 setting1" style="font-size: 15px; font-weight: bold;color: black">Reference #:</b>
                  <input id="p_ref_num" name="p_ref_num" class="form-control col-lg-3 col-md-3" type="text" placeholder="Enter Reference Number" required="">
                </div>
              </div>
              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Vendor Name:</b>
                  <input id="v_name" name="v_name" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="Enter Vendor Name" required="" readonly="">
                  <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                  <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Purchase Inv. # :</b>
                  <input id="p_inv_num" name="p_inv_num" class="form-control col-lg-3 col-md-3" type="text" value="<?php
                                                                                                                    include("../includes/connection.php");
                                                                                                                    $query = "SELECT * FROM purchase_invoices";
                                                                                                                    $exe = $db->query($query);
                                                                                                                    if ($exe->num_rows > 0) {
                                                                                                                      $res = $exe->num_rows + 1;
                                                                                                                      echo $res;
                                                                                                                    } else {
                                                                                                                      echo 1;
                                                                                                                    }
                                                                                                                    ?>" placeholder="Enter Purchase Invoice Number" readonly required="">
                </div>
              </div>
              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Address:</b>
                  <input id="address" name="address" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="Enter Address" required="" readonly="">
                  <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                  <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Date :</b>
                  <input id="p_date" name="p_date" class="form-control col-lg-3 col-md-3" type="date" value="<?php echo date('Y-m-d'); ?>" placeholder="Purchase Invoice Number" required="">
                </div>
              </div>
              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Contact:</b>
                  <input id="city" name="city" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="Enter Contact" required="" readonly="">
                  <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                  <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Status :</b>
                  <select class="form-control col-lg-3 col-md-3" id="p_status" name="p_status" required="">
                    <!-- <option value="">Select Status</option> -->
                    <option value="Post">Post</option> 
                    <!--<option value="Unpost">Unpost</option>-->
                  </select>
                </div>
              </div>
              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Remarks:</b>
                  <input id="remarks" name="remarks" class="form-control col-lg-3 col-md-3" type="text" value="" placeholder="Enter Remarks" required="">
                  <b class="col-lg-1 col-md-1 col-sm-12" style="font-size: 15px; font-weight: bold;"></b>
                  <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold; color: black">Store Status :</b>
                  <select class="form-control col-lg-3 col-md-3" id="p_store_status" name="p_store_status" required="">
                    
                    <option value="store">Store</option>
                    
                  </select>
                </div>
              </div>
              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <div class="form-group">
                  <b class="col-lg-2 col-md-2" style="font-size: 15px; font-weight: bold; color: black">Builty Image:</b>
                  <input id="purchase_image" name="file" class="col-lg-3 col-md-3" style="margin-left: -10px" type="file" value="" placeholder="Enter Remarks">
         
                </div>
              </div>


              <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
                <hr style="background-color:black; margin-left: 14px; height: 2px">
                <div class="form-group">
                  <div class="input-group mb-3" style="margin-left:10px;">
                    <input type="text" class="form-control" style="margin-top: 5px; width: 150px" data-toggle="modal" data-target="#Add_Product" title="Add Product" placeholder="Add Product" aria-label="Add Product" aria-describedby="basic-addon2" readonly>
                    <div class="input-group-append">
                      <span class="input-group-text" style="background-color: white; margin-top:5px;" data-toggle="modal" data-target="#Add_Product" title="Add Product" style="margin-top: 5px;" id="basic-addon2"><i class="fa fa-search" style="color:black"></i></span>
                    </div>
                  </div>
                   <div class="input-group mb-3" style="margin-left:10px;">
                    <input type="text" class="form-control" style="margin-top: 5px; width: 150px" data-toggle="modal" data-target="#Add_Category" title="Add Category" placeholder="Add Category" aria-label="Add Category" aria-describedby="basic-addon2" readonly>
                    <div class="input-group-append">
                      <span class="input-group-text" style="background-color: white; margin-top:5px;" data-toggle="modal" data-target="#Add_Category" title="Add Product" style="margin-top: 5px;" id="basic-addon2"><i class="fa fa-search" style="color:black"></i></span>
                    </div>
                  </div>
                  <!--  <button class="btn btn-primary" style="width:150px; margin-left:10px;" data-toggle="modal" data-target="#Add_Product" title="Add Product" aria-hidden="true" >Add Product</button> -->

                </div>
                
                <hr style="background-color:black; margin-left: 14px; height: 2px">
              </div>
              <div id="del_p_s_msg" style="color:green; margin:5px; "></div>
              <div id="p_s_msg" style="color:green; margin:5px; "></div>
              <div id="p_f_msg" style="color:red; margin:5px;"></div>
              <div class="col-md-12 col-lg-12" style=" margin-left:-19px;margin-bottom: 10px">
                 
                <table class="table table-bordered table-responsive" style="color:black; border:1px solid black">
                  <thead>
                    <tr>
                      <th style="border:1px solid black; ">
                        <center>Code</center>
                      </th>
                      <th style="border:1px solid black;">
                        <center>Name</center>
                      </th>

                      <th style="border:1px solid black; ">
                        <center>Qty</center>
                      </th>
                      <th style="border:1px solid black; ">
                        <center>Price</center>
                      </th>
                      <th style="border:1px solid black;">
                        <center>Amount</center>
                      </th>
                      <th style="border:1px solid black;">
                        <center>Actions</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="purchase_order_table">
                  </tbody>
                </table>
              </div>
              <div class="col-md-6 col-lg-6" style="margin-left:-29px; margin-bottom: 10px">
              </div>
              <div class="col-md-6 col-lg-6" style="padding:10px; margin-left:8px; margin-bottom: 10px; border:2px solid black">
                <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black">Carriage :</b>
                <input id="p_carriage" name="p_carriage" onclick="Cal_Carriage();" class="form-control col-lg-3 col-md-3" type="number" placeholder="Carriage" required="">
                <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold;color: black">Total :</b>
                <input id="p_total" name="p_total" class="form-control col-lg-3 col-md-3" value="" type="number" placeholder="Total" required="" readonly="">
                <br><br>
                <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black">Discount :</b>
                <input id="p_discount" name="p_discount" onclick="Cal_Discount();" class="form-control col-lg-3 col-md-3" type="number" placeholder="Discount" required="">
                <b class="col-lg-2 col-md-2 col-sm-12 " style="font-size: 15px; font-weight: bold;color: black"></b>
                <b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: 15px; font-weight: bold;color: black">Net Amt :</b>
                <input id="p_amount" name="p_net_amount" class="form-control col-lg-3 col-md-3" type="number" placeholder="Net Amount" required="" readonly>
              </div>
              <div class="col-lg-12">
                <button type="submit" class="btn btn-primary btn-block" name="done" style="margin-left: -5px;  color:white"><i class="fa fa-thumbs-up"></i><b> Save</b></button>
              </div>
<!--               <div class="container-fluid w-100 col-lg-6" id="prt_btn">
                <a href="#" style="width: 150px" class="print btn btn-primary float-right" onclick="printContent('print')"><i class="mdi mdi-printer mr-1"></i>Print</a>
              </div> -->
            </form>

          </div>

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
                  	$q = "SELECT * FROM customer_account ORDER BY id DESC";
	$exe = $db->query($q);
	$q1 = "SELECT * FROM vendor_account ORDER BY id DESC";
	$exe1 = $db->query($q1);
	$q2 = "SELECT * FROM misc_account ORDER BY id DESC";
	$exe2 = $db->query($q2);
	$q3 = "SELECT * FROM employee_aacount ORDER BY id DESC";
	$exe3 = $db->query($q3);
	$num = 1;
	if ($exe->num_rows > 0 || $exe1->num_rows || $exe2->num_rows) {
		while ($result = $exe->fetch_assoc()) {
			$data .= '<tr>
				
					<td style="text-align:center; color:black">' . $result['acc_code'] . '</td>
						
					<td style="text-align:center; color:black">' . $result['acc_name'] . '</td>
					<td style="text-align:center; color:black">' . $result['acc_mobile'] . '</td>
					<td style="text-align:center; color:black">
						<button style="color: white; widht:50px;" onclick="AddCustDetails(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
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
						<button style="color: white; widht:50px;" onclick="AddVendorDetails(' . $result1['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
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
						<button style="color: white; widht:50px;" onclick="AddWholeDetails(' . $result3['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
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
						<button style="color: white; widht:50px;" onclick="AddMiscDetails(' . $result2['id'] . ')" class="btn btn-dark" data-dismiss="modal" style="width:120px"><b>Add</b></button>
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
    <div class="modal fade" id="Add_Product" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color:black">Select Product</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">

            <h4 class="text-primary"> <b></b></h4>
            <input class="form form-control sticky" id="myInput1" type="text" placeholder="Search Products ...." autofocus><br />
            <table id="table2" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                <th style="text-align:center; color:black">Code</th>
                <th style="text-align:center; color:black">Name</th>
                <th style="text-align:center; color:black">Actions</th>
              </tr>
              <tbody id="pro_records" style=" height:400px;overflow-y: scroll;">
                                  	<?php 
                	$q = "SELECT pro_code, pro_name, id FROM products ORDER BY id DESC";
	$exe = $db->query($q);
	if ($exe->num_rows > 0) {
		while ($result = $exe->fetch_assoc()) {
			echo '<tr>
					<td style="text-align:center; color:black">' . $result['pro_code'] . '</td>
					<td style="text-align:center; color:black">' . $result['pro_name'] . '</td>
					<td style="text-align:center">
						<button style="color: white; widht:50px;" onclick="add_product_in_list(' . $result['id'] . ')" class="btn btn-dark" data-dismiss="modal"><b>Add</b></button>
					</td>
					</tr>';
		}
		//echo $data1;
	} else {
		$data = 'No Data Found ...';

		echo $data1;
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
  <!--<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>-->
  <!--<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>-->


  <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->


  <script type="text/javascript">
    $(document).ready(function() {
   
      read_cat_records();
      read_purchase_pro_records();

      $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#records tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
          //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.


        });
      });
      $("#myInput1").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#pro_records tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) //when user enters the something in search bar then it will filter data from the table 
          //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.


        });
      });
    });
    setTimeout(function() {
      $("#failed_msg").fadeOut(3000);
    }, 2000);

    setTimeout(function() {
      $("#success_msg").fadeOut(3000);
    }, 2000);
    function Cal_Carriage() {
      var p_net_amount = document.getElementById('p_total').value;
      $("#p_carriage").on("input", function() {

        var val_price = $(this).val();

        var p_discount = document.getElementById('p_discount').value;
        document.getElementById('p_amount').value = p_net_amount * 1 + val_price * 1 - p_discount * 1;


      });
    }

    function Cal_Discount() {
      var p_net_amount = document.getElementById('p_amount').value;
      var p_total =document.getElementById('p_total').value;
      $("#p_discount").on("input", function() {
        var val_price = $(this).val();
        var p_carriage = document.getElementById('p_carriage').value;
        document.getElementById('p_amount').value = p_total* 1 + p_carriage *1 - val_price * 1;
      });
    }

        function read_cat_records() {
      var read_cat_records = "read_cat_records";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          read_cat_records: read_cat_records
        },
        success: function(data, status) {
          $('#cat_records').html(data);
        }

      });
    }

    function read_purchase_pro_records() {
      var read_purchase_pro_records = "read_purhcase_pro_records";
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          read_purchase_pro_records: read_purchase_pro_records
        },
        dataType: 'json',
        success: function(data, status) {

          $('#purchase_order_table').html(data[0]);
          document.getElementById('p_total').value = data[1];
          document.getElementById('p_amount').value = data[1];
        }

      });
    }

    function AddVendorDetails(user_id) {
      var vendor_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          vendor_id: vendor_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#v_id').val(data[0]);
          $('#v_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val(data[4]);


        }

      });
    }

    function AddCustDetails(user_id) {
      var cust_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          cust_id: cust_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#v_id').val(data[0]);
          $('#v_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val(data[4]);


        }

      });
    }

    function AddMiscDetails(user_id) {
      var misc_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          misc_id: misc_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#v_id').val(data[0]);
          $('#v_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val('');


        }

      });
    }
       function AddWholeDetails(user_id) {
      var whole_id = user_id;
      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          whole_id: whole_id
        },
        dataType: 'json',
        success: function(data, status) {
          $('#v_id').val(data[0]);
          $('#v_name').val(data[1]);
          $('#address').val(data[2]);
          $('#city').val(data[3]);
          $('#remarks').val('');


        }

      });
    }
    function add_cat_in_list(add_category_id) {

      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_category_id: add_category_id
        },
        dataType: 'json',
        success: function(data, status) {

          if (data[0] == "Y") {

            document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product(s) Successfully Added In List</center></b>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_f_msg').innerHTML = "";
            document.getElementById('p_total').value = data[2];
            document.getElementById('p_amount').value = data[2];

            $('#purchase_order_table').html(data[1]);
            setTimeout(function() {
              $("#p_s_msg").empty();
            }, 3000);
          }
          if (data[0] == "N") {
            $('#purchase_order_table').html(data[1]);
            document.getElementById('p_total').value = data[2];
            document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Product(s) Already Added In List</b></center>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_s_msg').innerHTML = "";

            setTimeout(function() {
              $("#p_f_msg").empty();
            }, 3000);


          }

        }

      });

    }
    function add_product_in_list(add_product_id) {

      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          add_product_id: add_product_id
        },
        dataType: 'json',
        success: function(data, status) {
          
          if (data[0] == "Y") {

            document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product Successfully Added In List</center></b>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_f_msg').innerHTML = "";
            
                                    var p_carriage = document.getElementById('p_carriage').value;
          var p_discount = document.getElementById('p_discount').value;
            document.getElementById('p_total').value = data[2];
            document.getElementById('p_amount').value = data[2]*1 + p_carriage*1 - p_discount*1;

            $('#purchase_order_table').html(data[1]);
            setTimeout(function() {
              $("#p_s_msg").empty();
            }, 3000);
          }

          if (data[0] == "N") {
            $('#purchase_order_table').html(data[1]);
            document.getElementById('p_total').value = data[2];
            document.getElementById('p_f_msg').innerHTML = "<center><b>Error...! Product Already Added In List</b></center>";
            document.getElementById('del_p_s_msg').innerHTML = "";
            document.getElementById('p_s_msg').innerHTML = "";

            setTimeout(function() {
              $("#p_f_msg").empty();
            }, 3000);


          }

        }

      });

    }

    function del_product_from_list(list_pro_id) {

      $.ajax({
        url: "backend.php",
        type: 'post',
        data: {
          list_pro_id: list_pro_id
        },
        success: function(data, status) {
          //$('#my_id'+list_pro_id).remove();
          document.getElementById('del_p_s_msg').innerHTML = "<center><b>Success...! Product Deleted From Purchase Invoice List</b></center>";
          document.getElementById('p_s_msg').innerHTML = "";
          document.getElementById('p_f_msg').innerHTML = "";
          setTimeout(function() {
            $("#del_p_s_msg").empty();
          }, 3000);

          read_purchase_pro_records();
        }

      });

    }

      function func1(id) {
     
      $("#p_qty" + id).on("input", function() {

        val_price = $(this).val();

        if (val_price.trim() < 0) {
          document.getElementById('p_qty' + id).value = 1;

        } else {
          $.ajax({
            url: "backend.php",
            type: 'post',
            data: {
              val_price: val_price,
              val_id: id
            },
            success: function(data, status) {

           document.getElementById('p_total').value = data;
              var car = document.getElementById('p_carriage').value;
              var dis = document.getElementById('p_discount').value;
              $('#p_amount').val(data*1 + car*1 - dis*1);

            }

          });
          var val_product = document.getElementById('p_price' + id).value;
          document.getElementById('p_amount' + id).innerHTML = val_product * val_price;
        }



      });

    }

        function func_price(id) {

      $("#p_price" + id).on("input", function() {
        
        val_price = $(this).val();

        $.ajax({
          url: "backend.php",
          type: 'post',
          data: {
            val_price_change_pur: val_price,
            val_id_price_change_pur: id
          },
          success: function(data, status) {
        

            document.getElementById('p_total').value = data;
            var car = document.getElementById('p_carriage').value;
            var dis = document.getElementById('p_discount').value;
            $('#p_amount').val(data*1 + car*1 - dis*1);

          }

        });
        var val_amount = document.getElementById('p_price' + id).value;
        var val_qty = document.getElementById('p_qty' + id).value;
          document.getElementById('p_amount' + id).innerHTML = val_amount * val_qty;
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

    <div class="modal fade" id="Add_Category" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true" style=" height:600px;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color:black">Select Category</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <div class="container">

            <h4 class="text-primary"> <b></b></h4>
           
            <table id="table2" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;">
              <tr>
                
                <th style="text-align:center; color:black">Category</th>
                <th style="text-align:center; color:black">Products</th>
                <th style="text-align:center; color:black">Actions</th>
              </tr>
              <tbody id="cat_records" style=" height:400px;overflow-y: scroll;">
              </tbody>

            </table>

          </div>

        </div>
      </div>
    </div>
  </div>



</body>

</html>