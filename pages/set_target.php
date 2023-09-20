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

    .nohover {
      text-decoration: none !important;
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

<body class="">
  <div class="wrapper ">
    <div class="content">
      <?php
      $pro_code = '';
      $pro_name = '';
      $pro_qty = '';
      $pro_pur_rate = '';
      $pro_sale_rate = '';
      $pro_min_stk = '';
      $pro_desc = '';
      $sale_rate_tax = '';
      if (isset($_POST['done'])) {
        $main_cat = $_POST['i_cat'];
        $pro_name = trim($_POST['pro_name']);
        $pro_name_s_code = trim($_POST['pro_name_s_code']);
        $qty_from = trim($_POST['qty_from']);
        $qty_to = trim($_POST['qty_to']);
        $rate = trim($_POST['rate']);
        $month = $_POST['month'];
        $year = date('Y');
        
        
  
        
           // move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath);
            $query = "INSERT INTO targets(i_cat,pro_name,pro_name_s_code, qty_from, qty_to, rate,month,year) VALUES('$main_cat', '$pro_name', '$pro_name_s_code','$qty_from','$qty_to','$rate','$month','$year')";
            if ($db->query($query)) {
                ?>
                <script type="text/javascript">
                
               window.location = "set_target.php?msg=1";
                </script>
                <?php
              
            }
           else {
                ?>
                <script type="text/javascript">
                
               window.location = "set_target.php?msg=0";
                </script>
                <?php
           
          }
        
      }
if(isset($_GET['msg'])){
    if($_GET['msg']==1){
        echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Data Has Been Added Successfully.</b>
                  </div></div>';
    }
    else if($_GET['msg']==0){
         echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div>';
    }
}
      ?>

      <a href="manage_targets.php" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Target(s)</b></button>
      </a>

      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Set Target(s)</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Select Month :</b>

                <select class="form-control col-lg-5 col-md-5" id="month" name="month" required>
                  <option value="">Select Month</option>
                  <option value="01">Jan</option>
                  <option value="02">Feb</option>
                  <option value="03">Mar</option>
                  <option value="04">April</option>
                  <option value="05">May</option>
                  <option value="06">June</option>
                  <option value="07">July</option>
                  <option value="08">Aug</option>
                  <option value="09">Sep</option>
                  <option value="10">Oct</option>
                  <option value="11">Nov</option>
                  <option value="12">Dec</option>
                </select>
               
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Category :</b>

                <select class="form-control col-lg-5 col-md-5" id="i_cat" name="i_cat" onchange="load_sub_cat();" required>
                  <option value="0">Select Category</option>
                </select>
               
              </div>
            </div>
           
            

            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Product Name :</b>

                
                <select class="form-control col-lg-5 col-md-5" id="pro_name" name="pro_name" onchange="load_prefix_cat();" required>
                  <option value="">Select Product Name</option>
                </select>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
         <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Product Name Short Code :</b>

                <input id="pro_name_s_code" name="pro_name_s_code" class="form-control col-lg-5 col-md-5" type="text" placeholder="Enter Product Name Short Code" readonly>

              </div>
            </div>
            <span id="set_data" class="col-md-12 col-lg-12"></span>
           

          </form>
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

    setTimeout(function() {
      $("#failed_msg").fadeOut(3000);
    }, 2000);

    setTimeout(function() {
      $("#success_msg").fadeOut(3000);
    }, 2000);

    function Calculate_total() {

      var p_s_r = document.getElementById("pro_pur_rate").value;
      var p_s_r_t = document.getElementById("sale_rate_tax").value;
      var p_method = document.getElementById("p_method").value;

      if (p_method == 0) {
        document.getElementById("msg_p_method").innerHTML = "Please Select The Sale Rate Tax Method";
      } else {
        document.getElementById("msg_p_method").innerHTML = "";
        if (p_method == 'Rs/') {
          total = p_s_r * 1 + p_s_r_t * 1;
          document.getElementById("pro_sale_rate").value = total;
        } else if (p_method == '%') {

          total = (p_s_r * 1 * p_s_r_t * 1) / 100;
          tot = p_s_r * 1 + total * 1;
          document.getElementById("pro_sale_rate").value = tot;
        }

      }
    }
    Load_Cat();

    function Load_Cat() {
      var load_cat = 1;
      $.ajax({
        url: 'backend1.php',
        type: 'post',
        data: {
          load_cat: load_cat
        },
        success: function(data) {

          document.getElementById("i_cat").innerHTML = data;
          document.getElementById("i_cat_m_d").innerHTML = data;
          document.getElementById("m_edit_cat").innerHTML = data;

        }
      });
    }

    function load_sub_cat() {
      var cat_id_new = document.getElementById("i_cat").value;
      $.ajax({
        url: 'backend1.php',
        type: 'post',
        data: {
          cat_id_new: cat_id_new
        },
        success: function(data) {

          document.getElementById("pro_name").innerHTML = data;
          

        }
      });
    }
    
    function load_prefix_cat(){
      var cat_pro_name_id = document.getElementById("pro_name").value;
     
      $.ajax({
        url: 'backend1.php',
        type: 'post',
        data: {
          cat_pro_name_id: cat_pro_name_id
        },
        success: function(data) {
            
          document.getElementById("pro_name_s_code").value = data;
          document.getElementById("set_data").innerHTML ='<div class="col-md-12 col-lg-12" style="margin-left:-41px;  margin-bottom: 10px"><div class="form-group"><b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Qty From :</b><input id="qty_from" name="qty_from" class="form-control col-lg-5 col-md-5" type="number" style="margin-left:5px" placeholder="Enter Qty From" required></div></div> <div class="col-md-12 col-lg-12" style="margin-left:-41px;  margin-bottom: 10px"><div class="form-group"><b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Qty To :</b><input id="qty_to" name="qty_to" class="form-control col-lg-5 col-md-5" style="margin-left:5px" type="number" placeholder="Enter Qty To" required></div></div> <div class="col-md-12 col-lg-12" style="margin-left:-41px;  margin-bottom: 10px"><div class="form-group"><b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Rate :</b><input id="rate" name="rate" class="form-control col-lg-5 col-md-5" style="margin-left:5px" type="number" placeholder="Enter Rate" required></div></div>  <button type="submit" class="btn btn-block" name="done" style="margin-left: -5px; color:white; background-color: #4e73df"><i class="fa fa-thumbs-up"></i> <b>Save</b></button>';
          

        }
      });
    }

    function Add_Cat() {

      var cat_name = document.getElementById("i_cat_m").value.trim();
      if (cat_name === null || cat_name.trimStart() === '') {
        document.getElementById("i_cat_m_s").innerHTML = "";
        document.getElementById("i_cat_m_f").innerHTML = "Please Enter The Category First";
        setTimeout(function() {
          $("#i_cat_m_f").empty();

        }, 2000);
      } else {
        $.ajax({
          url: 'backend1.php',
          type: 'post',
          data: {
            cat_name: cat_name


          },
          success: function(data) {
            if (data == 1) {
              document.getElementById("i_cat_m_s").innerHTML = "Success .. Category Entered Successfully";
              document.getElementById("i_cat_m_f").innerHTML = "";
              setTimeout(function() {
                $("#i_cat_m_s").empty();

              }, 2000);
              Load_Cat();
            } else {
              document.getElementById("i_cat_m_f").innerHTML = "Error .. Category Already Exists";
              document.getElementById("i_cat_m_s").innerHTML = "";
              setTimeout(function() {
                $("#i_cat_m_f").empty();

              }, 2000);
              Load_Cat();
            }
          }
        });
      }
    }

    function Add_Sub_Cat() {

      var cat = document.getElementById("i_cat").value.trim();
      if (cat == 0) {
        document.getElementById("i_scat_m_s").innerHTML = "";
        document.getElementById("i_scat_m_f").innerHTML = "Please Select Category First";
        setTimeout(function() {
          $("#i_scat_m_f").empty();
        }, 2000);
      } else {
        var sub_cat = document.getElementById("m_sub_cat").value.trim();
        if (sub_cat === null || sub_cat.trim() === '') {
          document.getElementById("i_scat_m_s").innerHTML = "";
          document.getElementById("i_scat_m_f").innerHTML = "Please Enter The Sub Category First";
          setTimeout(function() {
            $("#i_scat_m_f").empty();
          }, 2000);
          load_sub_cat();
        } else {
          $.ajax({
            url: 'backend1.php',
            type: 'post',
            data: {
              cat: cat,
              sub_cat: sub_cat
            },
            success: function(data) {
              if (data == 1) {
                document.getElementById("i_scat_m_s").innerHTML = "Success ..Company Entered Successfully";
                document.getElementById("i_scat_m_f").innerHTML = "";
                setTimeout(function() {
                  $("#i_scat_m_s").empty();
                }, 2000);
                load_sub_cat();

              } else {
                document.getElementById("i_scat_m_f").innerHTML = "Error .. Company Already Exists";
                document.getElementById("i_scat_m_s").innerHTML = "";
                setTimeout(function() {
                  $("#i_scat_m_f").empty();

                }, 2000);
                load_sub_cat();
              }
            }
          });
        }
      }
    }

    function Del_Cat() {

      var del_cat_name = document.getElementById("i_cat_m_d").value;
      if (del_cat_name == 0) {
        document.getElementById("i_cat_m_f1").innerHTML = "Error .. Please Select Category First";
        document.getElementById("i_cat_m_s1").innerHTML = "";
        setTimeout(function() {
          $("#i_cat_m_f1").empty();
        }, 2000);
      } else {
        $.ajax({
          url: 'backend1.php',
          type: 'post',
          data: {
            del_cat_name: del_cat_name
          },
          success: function(data) {


            if (data == 1) {

              document.getElementById("i_cat_m_s1").innerHTML = "Success .. Category Deleted Successfully";
              document.getElementById("i_cat_m_f1").innerHTML = "";
              setTimeout(function() {
                $("#i_cat_m_s1").empty();

              }, 2000);
              Load_Cat();
              load_total_in_span();
            }
            if (data == 0) {

              document.getElementById("i_cat_m_s1").innerHTML = "";
              document.getElementById("i_cat_m_f1").innerHTML = "Error .. Please Delete Sub Categories First";
              setTimeout(function() {
                $("#i_cat_m_f1").empty();

              }, 2000);
              Load_Cat();
            }

          }
        });
      }
    }

    function Del_Sub_Cat() {
      var main_cat = document.getElementById("i_cat").value;
      if (main_cat == 0) {
        document.getElementById("i_scat_m_f1").innerHTML = "Error .. Please Select Category First";
        document.getElementById("i_scat_m_s1").innerHTML = "";
        setTimeout(function() {
          $("#i_scat_m_f1").empty();
        }, 2000);
      } else {
        var del_sub_cat_name = document.getElementById("m_del_sub_cat").value;

        $.ajax({
          url: 'backend1.php',
          type: 'post',
          data: {
            main_cat: main_cat,
            del_sub_cat_name: del_sub_cat_name
          },
          success: function(data) {
            if (data == 1) {

              document.getElementById("i_scat_m_s1").innerHTML = "Success ..Sub Category Deleted Successfully";
              document.getElementById("i_scat_m_f1").innerHTML = "";
              setTimeout(function() {
                $("#i_scat_m_s1").empty();

              }, 2000);
              load_sub_cat();
              load_total_in_span();
            }

          }
        });
      }

    }

    function Edit_Cat_Name() {
      var cat_name = document.getElementById("m_edit_cat").value;
      var e_name_cat = document.getElementById("e_name_cat").value;

      if (cat_name == 0 || e_name_cat.trimStart() === '') {
        document.getElementById("i_ecat_m_f1").innerHTML = "Error...! Please Fill All Fields";
        document.getElementById("i_ecat_m_s1").innerHTML = "";
        setTimeout(function() {
          $("#i_ecat_m_f1").empty();
        }, 2000);
      } else {

        $.ajax({
          url: 'backend1.php',
          type: 'post',
          data: {
            cat_name11: cat_name,
            e_name_cat: e_name_cat
          },
          success: function(data) {
            alert(data)
            if (data == 1) {

              document.getElementById("i_ecat_m_s1").innerHTML = "Success...!Category Name Edit Successfully";
              document.getElementById("i_ecat_m_f1").innerHTML = "";
              setTimeout(function() {
                $("#i_ecat_m_s1").empty();

              }, 2000);
              Load_Cat();
            }
            if (data == 0) {

              document.getElementById("i_ecat_m_s1").innerHTML = ''
              document.getElementById("i_ecat_m_f1").innerHTML = "Error...! file Already Existed With Same Name";
              setTimeout(function() {
                $("#i_ecat_m_s1").empty();

              }, 2000);
              Load_Cat();
            }

          }
        });
      }
    }

    function Edit_Sub_Cat_Name() {
      var cat_name1 = document.getElementById("i_cat").value;
      if (cat_name1 == 0) {
        document.getElementById("i_sub_ecat_m_f1").innerHTML = "Error...! Please Select The Category First";
        document.getElementById("i_sub_ecat_m_s1").innerHTML = "";
        setTimeout(function() {
          $("#i_sub_ecat_m_f1").empty();
        }, 2000);
      } else {
        var m_edit_sub_cat = document.getElementById("m_edit_sub_cat").value;
        var e_name_sub_cat = document.getElementById("e_name_sub_cat").value;
        if (m_edit_sub_cat == 0 || e_name_sub_cat.trimStart() === '') {
          document.getElementById("i_sub_ecat_m_f1").innerHTML = "Error...! Please Fill All Fields";
          document.getElementById("i_sub_ecat_m_s1").innerHTML = "";
          setTimeout(function() {
            $("#i_sub_ecat_m_f1").empty();
          }, 2000);
        } else {

          $.ajax({
            url: 'backend1.php',
            type: 'post',
            data: {
              cat_name1: cat_name1,
              m_edit_sub_cat: m_edit_sub_cat,
              e_name_sub_cat: e_name_sub_cat
            },
            success: function(data) {

              if (data == 1) {

                document.getElementById("i_sub_ecat_m_s1").innerHTML = "Success...! Sub Category Name Edit Successfully";
                document.getElementById("i_sub_ecat_m_f1").innerHTML = "";
                setTimeout(function() {
                  $("#i_sub_ecat_m_s1").empty();

                }, 2000);
                load_sub_cat();
              }
              if (data == 0) {

                document.getElementById("i_sub_ecat_m_s1").innerHTML = ''
                document.getElementById("i_sub_ecat_m_f1").innerHTML = "Error...! file Already Existed With Same Name";
                setTimeout(function() {
                  $("#i_sub_ecat_m_s1").empty();

                }, 2000);
                load_sub_cat();
              }

            }
          });
        }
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
              
                //  document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
  </script>

  <div class="modal fade" id="AddCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color: black;">Add Category</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div style="text-align:center; color:green; font-weight: bold" id="i_cat_m_s"></div>
          <div style="text-align:center; color:red; font-weight: bold" id="i_cat_m_f"></div>
          <form class="form-inline">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold; color: black">Category :</b>

                <input class="form-control col-lg-8 col-md-8" id="i_cat_m" name="i_cate" type="text" id="category" name="category" placeholder="Enter Item Category" required>

              </div>
            </div>
          </form>
          <button type="button" onclick="Add_Cat();" class="btn btn-block" style="color:white; background-color: #4e73df;"><b>Done</b></button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="DelCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color: black;">Delete Category</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div style="text-align:center; color:green; font-weight: bold" id="i_cat_m_s1"></div>
          <div style="text-align:center; color:red; font-weight: bold" id="i_cat_m_f1"></div>
          <form class="form-inline">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold; color:black"> Category :</b>

                <select class="form-control col-lg-8 col-md-8" id="i_cat_m_d">
                  <option value="0">Select Category</option>
                </select>

              </div>
            </div>
          </form>
          <button type="button" onclick="Del_Cat();" class="btn btn-block" style="color:white; background-color: #4e73df;"><b>Done</b></button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="AddSubCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color: black;">Add Company</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div style="text-align:center; color:green; font-weight: bold" id="i_scat_m_s"></div>
          <div style="text-align:center; color:red; font-weight: bold" id="i_scat_m_f"></div>
          <form class="form-inline">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold; color:black">Company :</b>

                <input class="form-control col-lg-8 col-md-8" type="text" id="m_sub_cat" name="sub_category" placeholder="Enter Company" required>

              </div>
            </div>
          </form>
          <button type="button" onclick="Add_Sub_Cat();" class="btn btn-block" style="color:white; background-color: #4e73df;"><b>Done</b></button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="DelSubCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color: black;">Delete Sub Category</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div style="text-align:center; color:green; font-weight: bold" id="i_scat_m_s1"></div>
          <div style="text-align:center; color:red; font-weight: bold" id="i_scat_m_f1"></div>
          <form class="form-inline">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold; color:black"> Sub Category :</b>

                <select class="form-control col-lg-8 col-md-8" id="m_del_sub_cat">
                  <option value="0">Select Sub Category</option>
                </select>

              </div>
            </div>
          </form>
          <button type="button" onclick="Del_Sub_Cat();" class="btn btn-block" style="color:white; background-color: #4e73df;"><b>Done</b></button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="EditCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color: black;">Edit Category Name</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div style="text-align:center; color:green; font-weight: bold" id="i_ecat_m_s1"></div>
          <div style="text-align:center; color:red; font-weight: bold" id="i_ecat_m_f1"></div>
          <form class="form-inline">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold; color:black">Category :</b>

                <select class="form-control col-lg-8 col-md-8" id="m_edit_cat">
                  <option value="0">Select Category</option>
                </select>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold; color:black">New Name :</b>

                <input class="form-control col-lg-8 col-md-8" type="text" name="e_name_cat" id="e_name_cat" placeholder="Enter New Category Name" />

              </div>
            </div>
          </form>
          <button type="button" onclick="Edit_Cat_Name();" class="btn btn-block" style="color:white; background-color: #4e73df;"><b>Done</b></button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="EditSubCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout" style="color: black;">Edit Sub Category Name</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div style="text-align:center; color:green; font-weight: bold" id="i_sub_ecat_m_s1"></div>
          <div style="text-align:center; color:red; font-weight: bold" id="i_sub_ecat_m_f1"></div>
          <form class="form-inline">
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold; color:black">Sub Category :</b>

                <select class="form-control col-lg-8 col-md-8" id="m_edit_sub_cat">
                  <option value="0">Select Category</option>
                </select>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold; color:black">New Name :</b>

                <input class="form-control col-lg-8 col-md-8" type="text" name="e_name_sub_cat" id="e_name_sub_cat" placeholder="Enter New Category Name" />

              </div>
            </div>
          </form>
          <button type="button" onclick="Edit_Sub_Cat_Name();" class="btn btn-block " style="color:white; background-color: #4e73df;"><b>Done</b></button>
        </div>
      </div>
    </div>
  </div>
  </div>

</body>

</html>