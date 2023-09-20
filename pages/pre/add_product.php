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
        $sub_cat = $_POST['i_sub_cat'];
        $i_num = $_POST['pro_code'];
        $query = "SELECT product_category FROM product_categories WHERE id = '$main_cat'";
        $exe = $db->query($query);
        $result = $exe->fetch_object();
        $item_cat = $result->product_category;
        $item_sub_cat = '';
        if ($sub_cat != 0) {
          $query = "SELECT product_sub_cat FROM product_sub_cat WHERE id = '$sub_cat' AND product_cat_id = '$main_cat'";
          $exe = $db->query($query);
          $result = $exe->fetch_object();
          $item_sub_cat = '';
        }
        if ($sub_cat != 0) {
          $query = "SELECT * FROM products WHERE i_sub_cat = '$sub_cat' AND i_cat = '$main_cat'";
          $exe = $db->query($query);
          $count = mysqli_num_rows($exe) + 1;
          $count = $count;
        } else {
          $query = "SELECT * FROM products WHERE i_sub_cat = '0' AND i_cat = '$main_cat'";
          $exe = $db->query($query);
          $count = mysqli_num_rows($exe) + 1;
          $count = $count;
        }
        $item_sub_cat;
        if ($item_sub_cat == '') {
         $targetDir = "img/" . $item_cat . '/';
        } else {
         $targetDir = "img/" . $item_cat . '/';
        }
        $fileName = $_FILES["file"]["name"];

        $targetFilePath = $targetDir . $count . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);



        if (trim($_POST['pro_code']) == '') {
          $pro_code = '';
        } else {

          $pro_code = trim($_POST['pro_code']);
        }

        if (trim($_POST['pro_name']) == '') {
          $pro_name = '';
        } else {

          $pro_name = trim($_POST['pro_name']);
        }
        if (trim($_POST['pro_pur_rate']) == '') {
          $pro_pur_rate = '';
        } else {

          $pro_pur_rate = $_POST['pro_pur_rate'];
        }
        if (trim($_POST['sale_rate_tax']) == '') {
          $sale_rate_tax = '';
        } else {

          $sale_rate_tax = $_POST['sale_rate_tax'];
        }
        if (trim($_POST['p_method']) == '') {
          $p_method = '0';
        } else {
          $p_method = trim($_POST['p_method']);
        }
        if (trim($_POST['pro_sale_rate']) == '') {
          $pro_sale_rate = '';
        } else {

          $pro_sale_rate = $_POST['pro_sale_rate'];
        }
        if (trim($_POST['pro_min_stk']) == '') {
          $pro_min_stk = '';
        } else {

          $pro_min_stk = $_POST['pro_min_stk'];
        }

        if (trim($_POST['pro_desc']) == '') {
          $pro_desc = '';
        } else {

          $pro_desc = $_POST['pro_desc'];
        }
        $pro_comp_name_query = $db->query("SELECT * FROM product_sub_cat WHERE id = '".$_POST['i_sub_cat']."' AND product_cat_id = '".$_POST['i_cat']."'")->fetch_assoc();
        $pro_comp_name = $pro_comp_name_query['product_sub_cat'];
        $pro_add_date = date('Y-m-d');
        $logged_in_id = $_SESSION['MEMBER_ID'];
        //check duplication
        
        if ($fileName) {
          $hint = 0;
          $query = "SELECT * FROM products";
          $exe = $db->query($query);
          if ($exe->num_rows > 0) {
            while ($result = $exe->fetch_assoc()) {
              if (strcasecmp($result['pro_code'], $pro_code) == 0) {
                $hint = 1;
              }
            }
          }
          if ($hint == 0) {
            if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath))

              $query = "INSERT INTO products(i_cat, i_sub_cat, item_pic, pro_name, pro_pur_rate, sale_rate_tax, p_method, pro_sale_rate, pro_min_stk, pro_desc, pro_code, added_by, pro_comp_name, pro_add_date) VALUES('$main_cat', '$sub_cat', '$targetFilePath','$pro_name','$pro_pur_rate','$sale_rate_tax','$p_method','$pro_sale_rate','$pro_min_stk','$pro_desc','$pro_code','$logged_in_id','$pro_comp_name', '$pro_add_date')";
            if ($db->query($query)) {
              echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Product Has Been Added Successfully.</b>
                  </div></div>';
              
            }
          } else {
            echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Code Not Allowed.</b>
                  </div></div>';
          
          }
        } else {
          $hint = 0;
          $query = "SELECT * FROM products";
          $exe = $db->query($query);
          if ($exe->num_rows > 0) {
            while ($result = $exe->fetch_assoc()) {
              if (strcasecmp($result['pro_code'], $pro_code) == 0) {
                $hint = 1;
              }
            }
          }
          if ($hint == 0) {
           // move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath);
            $query = "INSERT INTO products(i_cat, i_sub_cat, item_pic, pro_name, pro_pur_rate, sale_rate_tax, p_method, pro_sale_rate, pro_min_stk, pro_desc, pro_code, added_by, pro_comp_name, pro_add_date) VALUES('$main_cat', '$sub_cat', '-','$pro_name','$pro_pur_rate','$sale_rate_tax','$p_method','$pro_sale_rate','$pro_min_stk','$pro_desc','$pro_code', '$logged_in_id','$pro_comp_name', '$pro_add_date')";
            if ($db->query($query)) {
              echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Product Has Been Added Successfully.</b>
                  </div></div>';
            }
          } else {
            echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Code Not Allowed.</b>
                  </div></div>';
          }
        }
      }

      ?>

      <a href="manage_product.php" style="text-decoration:none;">
        <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Product(s)</b></button>
      </a>

      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Add Product</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <form class="form-inline" method="POST" enctype="multipart/form-data">

            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Category :</b>

                <select class="form-control col-lg-5 col-md-5" id="i_cat" name="i_cat" onchange="load_sub_cat();" required>
                  <option value="0">Select Category</option>
                </select>
                <i class="fa fa-plus-circle" style="font-size:30px; color: black;margin-left: 10px" data-toggle="modal" data-target="#AddCatModal"></i>
                <!--<i class="fa fa-minus-circle" style="font-size:30px; margin-left: 10px; color: black" data-toggle="modal" data-target="#DelCatModal"></i>-->
                <i class="fa fa-edit" style="font-size:30px; margin-left: 10px; color: black" data-toggle="modal" data-target="#EditCatModal"></i>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Select Company :</b>

                <select class="form-control col-lg-5 col-md-5" id="i_sub_cat" name="i_sub_cat" required>
                  <option value="">Select Company</option>
                </select>
                <i class="fa fa-plus-circle" style="font-size:30px; margin-left: 10px; color: black" data-toggle="modal" data-target="#AddSubCatModal"></i>
                <!--<i class="fa fa-minus-circle" style="font-size:30px; margin-left: 10px; color: black" data-toggle="modal" data-target="#DelSubCatModal"></i>-->
                <i class="fa fa-edit" style="font-size:30px; margin-left: 10px; color: black" data-toggle="modal" data-target="#EditSubCatModal"></i>
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Code :</b>

                <input id="pro_code" name="pro_code" class="form-control col-lg-5 col-md-5" type="text" placeholder="Enter Number" required>


              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 0px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Image :</b>
                <div class="col-lg-9 col-md-9">
                  <img id='img-upload' src="http://www.placehold.it/200x200/E3EAEF/AAAAAA&amp;text=No+Image" style="height: 150px; margin-left:-10px;  width:200px; border:1px solid black; " />
                </div>
                <div class="col-lg-3 col-md-3"></div>
                <div class="input-group">



                  <span class="">
                    <span class="btn btn-file" style="">

                      <input type="file" style="margin-left: -10px" name="file" id="imgInp">
                    </span>

                  </span>
                  <input type="hidden" id="i_img" name="i_img" style="color:white" readonly>
                  <br>
                  <b style="color:red;" id="msg"></b>
                </div>
              </div>

            </div>

            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Name :</b>

                <input id="pro_name" name="pro_name" class="form-control col-lg-5 col-md-5" type="text" placeholder="Enter Name">

              </div>
            </div>
            <!--<div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">-->
            <!--  <div class="form-group">-->
            <!--    <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Company Name :</b>-->

            <!--    <input id="pro_comp_name" name="pro_comp_name" class="form-control col-lg-5 col-md-5" type="text" placeholder="Enter Company Name">-->

            <!--  </div>-->
            <!--</div>-->
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Purchase Price :</b>

                <input id="pro_pur_rate" name="pro_pur_rate" class="form-control col-lg-5 col-md-5" type="number" placeholder="Enter Purchase Price" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Sale Price Tax (In % or Rs) :</b>

                <input id="sale_rate_tax" name="sale_rate_tax" class="form-control col-lg-3 col-md-3" value="<?php echo $sale_rate_tax; ?>" type="number" placeholder="Enter Sale Rate Tax" required>
                <select class="form-control col-lg-2 col-md-2" id="p_method" name="p_method" onchange="Calculate_total();">
                  <option value="0" style="color:black">Select Method</option>
                  <option value="Rs/" style="color:black">Rs/</option>
                  <option value="%" style="color:black">%</option>

                </select>
                <div id="msg_p_method" style="margin-left: 5px; color:red; font-weight: bold; text-align: center"></div>
              </div>

            </div>


            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Sale Price :</b>

                <input id="pro_sale_rate" name="pro_sale_rate" class="form-control col-lg-5 col-md-5" value="<?php echo $pro_sale_rate; ?>" type="number" placeholder="Enter Sale Rate" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Min. Stock Level :</b>

                <input id="pro_min_stk" name="pro_min_stk" class="form-control col-lg-5 col-md-5" value="<?php echo $pro_min_stk; ?>" type="number" placeholder="Enter Minimum Stock Level" required>

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Description :</b>
                <textarea id="pro_desc" name="pro_desc" rows="4" class="col-lg-5 col-md-5" style="border:1px solid lightgrey" placeholder="Enter Product Description..."><?php echo $pro_desc; ?></textarea>



              </div>
            </div>

            <button type="submit" class="btn btn-block" name="done" style="margin-left: -5px; color:white; background-color: #4e73df"><i class="fa fa-thumbs-up"></i> <b>Save</b></button>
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
    $(document).ready(function() {


      $(document).on('change', '.btn-file :file', function() {

        var input = $(this),
          label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
        input.trigger('fileselect', [label]);
      });

      $('.btn-file :file').on('fileselect', function(event, label) {

        var input = $(this).parents('.input-group').find(':text'),
          log = label;

        if (input.length) {
          input.val(log);
        } else {
          if (log) log;

        }


      });

      function readURL(input) {

        if (input.files && input.files[0]) {
          var reader = new FileReader();

          reader.onload = function(e) {

            $('#img-upload').attr('src', e.target.result);
          }

          reader.readAsDataURL(input.files[0]);
        }
      }


      $("#imgInp").change(function() {



        extension = this.value.split('.').pop();

        if (extension.toLowerCase() == "png" || extension.toLowerCase() == "jpg" || extension.toLowerCase() == "jpeg") {
          readURL(this);
          document.getElementById("msg").innerHTML = '';

        } else {
          document.getElementById("msg").innerHTML = 'Error! Please Select Picture(png, jpg, jpeg)';
        }
      });

    });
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
      var cat_id = document.getElementById("i_cat").value;
      $.ajax({
        url: 'backend1.php',
        type: 'post',
        data: {
          cat_id: cat_id
        },
        success: function(data) {

          document.getElementById("i_sub_cat").innerHTML = data;
          document.getElementById("m_del_sub_cat").innerHTML = data;
          document.getElementById("m_edit_sub_cat").innerHTML = data;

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