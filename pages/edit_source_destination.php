<?php
include '../includes/connection.php';
include '../includes/sidebar.php';
if ($_SESSION['acc_level'] == '1' || $_SESSION['acc_level']=='2' || $_SESSION['acc_level']=='8' ) {
?>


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
  <link rel="stylesheet" href="../css/jquery-ui.css">
  <script src="../js/bootstrap.min.js"></script>
  <style>

  </style>
</head>
<div class="panel" style="margin-top: 0px">
  <?php
  
  $s_d_id=$_POST['source_destination_id'];
  $s_d=$db->query("SELECT * FROM source_destination WHERE id='$s_d_id'")->fetch_assoc();
  
  
  if (isset($_POST['donee'])) {
      $s_d_id = trim($_POST['source_destination_id']);
      $remarks = trim($_POST['remarks']);
      $shipping_code = trim($_POST['shipping_code']);
      $receiving_code = trim($_POST['receiving_code']);
      $sending_location = trim($_POST['sending_location']);
      $receiving_location = trim($_POST['receiving_location']);
      $city = trim($_POST['city_om']);
      $km = trim($_POST['km']);
      $expense_20ft = trim($_POST['expense_20ft']);
      $expense_40ft = trim($_POST['expense_40ft']);
      $freight_inward = trim($_POST['freight_inward']);
      $freight_outward = trim($_POST['freight_outward']);
      if($_SESSION['acc_level'] != 3 && $_SESSION['acc_level'] != 7 && $_SESSION['acc_level'] != 8){
      if($db->query("UPDATE source_destination SET remarks='$remarks',shipping_code='$shipping_code',receiving_code='$receiving_code',sending_location='$sending_location',receiving_location='$receiving_location',city='$city',km='$km',expense_20ft='$expense_20ft',expense_40ft='$expense_40ft',freight_inward='$freight_inward',freight_outward='$freight_outward' WHERE id='$s_d_id'")) {
          echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Source & Destination Has Been Updated Successfully.</b>
                  </div></div>';
        echo '<br/>';
          
      } else {
          echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b> Something went wrong.</b>
                  </div></div>';
      echo '<br/>';
      }
      }else{
      if($db->query("UPDATE source_destination SET remarks='$remarks',shipping_code='$shipping_code',receiving_code='$receiving_code',sending_location='$sending_location',receiving_location='$receiving_location',city='$city',km='$km',expense_20ft='$expense_20ft',expense_40ft='$expense_40ft' WHERE id='$s_d_id'")) {
          echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Source & Destination Has Been Updated Successfully.</b>
                  </div></div>';
        echo '<br/>';
          
      } else {
          echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b> Something went wrong.</b>
                  </div></div>';
      echo '<br/>';    
      }
      }
      $s_d=$db->query("SELECT * FROM source_destination WHERE id='$s_d_id'")->fetch_assoc();
  }
  ?>
  <a href="manage_source_destination" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage  Source & Destination(s)</b></button>
  </a>
  <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
    <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Source & Destination</b></h3>

  </div>

  <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">


    <form role="form" name="main-form" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?php echo $_SESSION['MEMBER_ID']; ?>" />

      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Remarks <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input id="remarks" name="remarks" type="text" value="<?php echo $s_d['remarks']; ?>" class="form-control" placeholder="Remarks" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Shipping Code <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input type="number" class="form-control" placeholder="Shipping Code" id="shipping_code" name="shipping_code" value="<?php echo $s_d['shipping_code']; ?>" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Receiving Code <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input type="number" class="form-control" placeholder="Receiving Code" id="receiving_code" name="receiving_code" value="<?php echo $s_d['receiving_code']; ?>" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Sending Location <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='sending_location' id="sending_location" required>
            <option value="">Select Sending Location</option>
            <?php
            $sending_location=$db->query("SELECT * FROM sending_location");
            if($sending_location->num_rows>0) {
                while($sending_location_row=$sending_location->fetch_assoc()){

            ?>
                <option value="<?php echo $sending_location_row['id']; ?>" style="color: black" <?php if($sending_location_row['id']==$s_d['sending_location']) { echo "selected"; } ?>><?php echo $sending_location_row['sending_location']; ?></option>
            <?php
              }
            }
            ?>

          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Receiving Location <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='receiving_location' id="receiving_location" required>
            <option value="">Select Receiving Location</option>
            <?php
            $receiving_location=$db->query("SELECT * FROM receiving_location");
            if($receiving_location->num_rows>0) {
                while($receiving_location_row=$receiving_location->fetch_assoc()){

            ?>
                <option value="<?php echo $receiving_location_row['id']; ?>" style="color: black" <?php if($receiving_location_row['id']==$s_d['receiving_location']) { echo "selected"; } ?>><?php echo $receiving_location_row['receiving_location']; ?></option>
            <?php
              }
            }
            ?>

          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">City <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='city_om' id="city_om" required>
            <option value="">Select City</option>
            <?php
            $city=$db->query("SELECT * FROM city_om");
            if($city->num_rows>0) {
                while($city_row=$city->fetch_assoc()){

            ?>
                <option value="<?php echo $city_row['id']; ?>" style="color: black" <?php if($city_row['id']==$s_d['city']) { echo "selected"; } ?>><?php echo $city_row['city']; ?></option>
            <?php
              }
            }
            ?>

          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> KM <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input type="number" class="form-control" placeholder="KM" id="km" name="km" value="<?php echo trim($s_d['km']); ?>" required>
          <input type="hidden" class="form-control" id="source_destination_id" name="source_destination_id" value="<?php echo $s_d['id']; ?>" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Vehicle 20ft Expense <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input type="text" class="form-control" placeholder="20ft Expense" id="expense_20ft" name="expense_20ft" value="<?php echo $s_d['expense_20ft']; ?>" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Vehicle 40ft Expense <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input type="text" class="form-control" placeholder="40ft Expense" id="expense_40ft" name="expense_40ft" value="<?php echo $s_d['expense_40ft']; ?>" required>
        </div>
      </div>
      <?php if($_SESSION['acc_level'] != 3 && $_SESSION['acc_level'] != 7 && $_SESSION['acc_level'] != 8){ ?>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Freight Inward <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input type="text" class="form-control" placeholder="Freight Inward" id="freight_inward" name="freight_inward" value="<?php echo $s_d['freight_inward']; ?>" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Freight Outward <span style="color:red;">*</span>:</b>
        </div>
        <div class="col-sm-5">
          <input type="text" class="form-control" placeholder="Freight Outward" id="freight_outward" name="freight_outward" value="<?php echo $s_d['freight_outward']; ?>" required>
        </div>
      </div>
      <?php } ?>
      
     
      
      
      
      
      <!--<div class="form-group row text-left text-primary">-->
      <!--  <div class="col-sm-3" style="padding-top: 5px;">-->
      <!--    <b style="color:black;"> Qualification:</b>-->
      <!--  </div>-->
      <!--  <div class="col-sm-5">-->
      <!--    <input class="form-control" type="text" placeholder="Qualification" id="qualification" name="qualification" >-->
      <!--  </div>-->
      <!--</div>-->
      
      
      
      
      
      
      
      
      
      
      
     
      
      
      
     
      
      
    
      
      
      
    <div id="demo"></div>
      
      
      
      <hr>

      <button type="submit" name="donee" style="background-color: #4e73df; color: white" class="btn btn-block"><i class="fa fa-thumbs-up fa-fw"></i><b>Update</b></button>
    </form>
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
include '../includes/footer.php';
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>



<script type="text/javascript">
  var arr_ids = [];
    var route_permit_ids=<?php echo json_encode($new_ids); ?>;
  $(document).ready(function() {
    // $(":input, a").attr("tabindex", "-1");

    //readRecords();
    //read_pro_records();
    // read_sale_pro_records();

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
    $("#search-box").keyup(function() {
      $.ajax({
        type: "POST",
        url: "readCountry.php",
        data: 'keyword=' + $(this).val(),
        beforeSend: function() {
          $("#search-box").css("background", "#FFFFFF");
        },
        success: function(data) {
          $("#suggesstion-box").show();
          $("#suggesstion-box").html(data);
          $("#search-box").css("background-color", "#FFFFFF");
        }
      });
    });
  });
  
  
  $(function() {
      $("#route_permit").change(function(event) {
          
          var new_id=event.target.value;
          if(route_permit_ids.indexOf(new_id)=='-1' && new_id!='') {
            route_permit_ids.push(new_id);
             $.ajax({
                 url:"backend.php",
                 type:'POST',
                 data:{
                     route_permit_id:new_id
                 },
                 dataType:'json',
                 success:function(data) {
                     
                 $("#route_permit_div").append(data[0]);
             }   
          });
        }
        console.log(route_permit_ids);
        
      });
  });
  
  function removeRoute(event,id) {
    event.target.closest("#route-id").remove();
    route_permit_ids = route_permit_ids.filter(item => item != id)
    console.log(route_permit_ids);
  }
  
  
  
  
  $(function() {
      var designation=$('#designation').change(function() {
        //   $("#driver").empty();
        //   $("#accountant").empty();
          var desVal=parseInt($('#designation').val());
        //   var driver=$("#driver").html();
        //   var content1="<div class='row' style='margin-top:5px;padding:0' id='driver1'></div>";
        //   $('main-form').append(content1);
        //   $('#main-form #driver1').append(driver);
          if(desVal==1) {
              $("#driver").empty();
              $("#accountant").append(accountant);
              $()
          } else if(desVal==2) {
              $("#accountant").empty();
              $("#driver").append(driver);
            } else {
              $("#accountant").empty();
              $("#driver").empty();
            }
      });
  });
  $(function(){
      $("#nic").blur(function() {
          var nic=this.value;
          var cnic_pattern = /^([0-9]{5}[-])[0-9]{7}([-][0-9])$/;
        //   
          console.log(cnic_pattern.test(nic));
          if(cnic_pattern.test(nic)) {
              console.log("working");
          } else {
              $('#cnic-error').show();
              $(this).val('');
              setTimeout(function() {
              $('#cnic-error').hide();
              },3000);
          }
        //   console.log(this.value.search('-'));
      });
  });
  $(function() {
      $("#status").change(function() {
          if(this.value==2) {
              $("#status-date").show();
          } else {
              $("#status-date").val('');
              $("#status-date").hide();
          }
      });
  });
  $(function() {
      $("main-form").submit(function() {
          var desVal=parseInt($('#designation').val());
          if(desVal==1) {
              $("#driver").remove();
          } else if(desVal==2) {
              $("#accountant").remove();
            } else {
              $("#accountant").remove();
              $("#driver").remove();
            }
            console.log("Working");
            return false;
      });
  });
  $(function() {
    $("#bank_account_num").autocomplete({
      source: "search.php",
      select: function(event, ui) {
        event.preventDefault();
        var bank_account_num = ui.item.id;

        $.ajax({
          url: "backend.php",
          type: 'post',
          data: {
            bank_account_num: bank_account_num
          },
          dataType: 'json',
          success: function(data, status) {

            if (data[0] == "Y") {
              $("#bank_account_num").val(data[1]);
              $("#bank_account_detail").val(data[2]);
            }
            if (data[0] == "N") {
              $("#bank_account_num").val("");
              $("#bank_account_detail").val("");
            }


          }

        });


      }
    });
  });

  $(function() {
    $("#skill_input").autocomplete({
      source: "pro_search.php",
      select: function(event, ui) {
        event.preventDefault();
        var add_product_id_sale = ui.item.id;

        $.ajax({
          url: "backend.php",
          type: 'post',
          data: {
            add_product_id_po: add_product_id_sale,
            adder_id: <?php echo $_SESSION['MEMBER_ID']; ?>

          },
          dataType: 'json',
          success: function(data, status) {

            if (data[0] == "Y") {

              $("#skill_input").val('');
              document.getElementById('p_s_msg').innerHTML = "<center><b>Success...! Product Successfully Added In List</center></b>";
              document.getElementById('del_p_s_msg').innerHTML = "";
              document.getElementById('p_f_msg').innerHTML = "";
              $("#purchase_order_table").append(data[1]);
              var num = data[3] * 1;
              arr_ids.push(num);
              count_tot();
              setTimeout(function() {
                $("#p_s_msg").empty();
              }, 1000);
            }
            if (data[0] == "N") {
              $("#skill_input").val('');
              //$('#purchase_order_table').html(data[1]);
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
    });
  });

    function checkFileType(event) {
        var type=getExtension(event.target.value);
        if(type!='pdf' && type!='docx' ) {
            console.log("please change your file type to pdf or docx");
            var para1=event.target.nextElementSibling;
            para1.style.display='block'
            // event.target.NextSibling.show();
            setTimeout(function(){
                para1.style.display='none';
            },2000)
            event.target.value='';
        } 
    }
    function getExtension(filename) {
        var parts = filename.split('.');
        return parts[parts.length - 1];
    }
  function count_tot() {
    var count = 0;
    var str = '';
    for (var i = 0; i < arr_ids.length; i++) {
      var ind = arr_ids[i];
      //str = str + arr_ids[i] +',';
      var amount = $("#p_amount" + ind).html() * 1;
      count = count + amount;
    }
    var tax = count * 15 / 100;

    $("#total_amt").val(count);
    $("#net_amt").val(count + tax);

  }
  setTimeout(function() {
    $("#failed_msg").fadeOut(3000);
  }, 2000);

  setTimeout(function() {
    $("#success_msg").fadeOut(3000);
  }, 2000);


  $('#city').keydown(function() {

    //allow  backspace, tab, ctrl+A, escape, carriage return
    if (event.keyCode == 8 || event.keyCode == 9 ||
      event.keyCode == 27 || event.keyCode == 13 ||
      (event.keyCode == 65 && event.ctrlKey === true))
      return;
    if ((event.keyCode < 48 || event.keyCode > 57))
      event.preventDefault();

    var length = $(this).val().length;


    if (length > 11) {

      var str = $("#acc_contact").val();
      $("#acc_contact").val(str.substring(0, 11));
    } else {
      if (length == 4)
        $(this).val($(this).val() + '-');
    }

  });



  function del_product_from_list_po(list_pro_id_sale, tab_id) {

    $.ajax({
      url: "backend.php",
      type: 'post',
      data: {
        list_pro_id_po: list_pro_id_sale,
        adder_id_del: <?php echo $_SESSION['MEMBER_ID']; ?>
      },
      success: function(data, status) {
        $("#my_id" + list_pro_id_sale).remove();
        var k = arr_ids.indexOf(tab_id);
        arr_ids.splice(k, 1);
        count_tot();
        document.getElementById('del_p_s_msg').innerHTML = "<center><b>Success...! Product Deleted From Sale Invoice List</b></center>";
        document.getElementById('p_s_msg').innerHTML = "";
        document.getElementById('p_f_msg').innerHTML = "";
        setTimeout(function() {
          $("#del_p_s_msg").empty();
        }, 1000);
      }
    });

  }

  function func1(id) {

    $("#p_qty" + id).on("input", function() {
      val_price = $(this).val();
      if (val_price.trim() < 0) {
        document.getElementById('p_qty' + id).value = 1;
      } else {
        var val_product = document.getElementById('p_ratee' + id).innerHTML;

        document.getElementById('p_amount' + id).innerHTML = (val_product * val_price);
        count_tot();
      }
    });
  }

  function func_price(id) {
    $("#p_price" + id).on("input", function() {

      val_price = $(this).val();
      var val_amount = document.getElementById('p_price' + id).value;
      var val_qty = document.getElementById('p_qty' + id).value;
      document.getElementById('p_amount' + id).innerHTML = val_amount * val_qty;
      count_tot();
    });
  }

  function check_invoice_status() {
    var val = $("#sale_status").val();
    if (val == 1) {
      $("#check_inv_status").html('<b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b><input onclick="Cal_Advance();"  onchange="Cal_Advance();" id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Advance">');
    } else {
      var val = $("#p_adv_amount").val() * 1;
      var val1 = document.getElementById('p_amount').value * 1;
      document.getElementById('p_amount').value = val + val1;

      $("#check_inv_status").html('<b class="col-lg-2 col-md-2 col-sm-12 setting" style="font-size: margin-top:20px;15px; font-weight: bold;color: black">Advance :</b><input id="p_adv_amount" name="p_adv_amount" class="form-control col-lg-3 col-md-3" type="number" value="0" placeholder="Advance" readonly>');

    }
  }
</script>

