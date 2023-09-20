<?php
include '../includes/connection.php';
include '../includes/sidebar.php';
if ($_SESSION['acc_level'] != '1') {
?>
  <script type="text/javascript">
    window.location = "index";
  </script>
<?php
}
?>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<div class="panel" style="margin-top: 0px">
  <?php
  if (isset($_POST['done'])) {

    $first_name = $_POST['firstname'];
    $last_name = $_POST['lastname'];
    $acc_level = $_POST['acc_level'];
    $status = $_POST['status'];
    $gender  = $_POST['gender'];
    $username = strtolower($_POST['username']);
    $password = $_POST['password'];
    $contact = $_POST['phone'];
    $city = $_POST['city'];
    $created_by = $_SESSION['MEMBER_ID'];
    $created_date = date("Y-m-d");
    if ($db->query("INSERT INTO users(first_name, last_name, account_type, gender, username, password, contact, city, active_status, created_by, created_date) VALUES ('$first_name','$last_name','$acc_level','$gender','$username','$password','$contact','$city','$status','$created_by','$created_date')")) {
      echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>User Has Been Registered Successfully.</b>
                  </div></div>';
      echo '<br/>';
    } else {
      echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Username Not Allowed.</b>
                  </div></div>';
      echo '<br/>';
    }
  }
  ?>
  <a href="manage_users.php" style="text-decoration:none;">
    <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage User(s)</b></button>
  </a>
  <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
    <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> User Registration</b></h3>

  </div>

  <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">


    <form role="form" method="post">
      <input type="hidden" name="id" value="<?php echo $_SESSION['MEMBER_ID']; ?>" />

      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">First Name:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" placeholder="First Name" name="firstname" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Last Name:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" placeholder="Last Name" name="lastname" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Access Level:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='acc_level' required>
            <option value="">Select Access Level</option>
            <?php
            if ($_SESSION['acc_level'] == 1) {
            ?>

              <option value="1" style="color: black">Master Account</option>
            <?php
            }
            ?>
            <option value="2" style="color: black">Master Entry (OM)</option>
            <option value="3" style="color: black">Outloads & Exp. (OM)</option>
            <option value="4" style="color: black">Freight Operator (OM)</option>
            <option value="5" style="color: black">Accounts Management</option>
            <option value="6" style="color: black">HR Management</option>
            <option value="7" style="color: black">Fleet Operator (FMS)</option>
            <option value="8" style="color: black">Master Operator (FMS)</option>
          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Status:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='status' required>
            <option value="">Select Status</option>
            <option value="1" style="color: black">Active</option>
            <option value="0" style="color: black">Inactive</option>
          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Gender:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='gender' required>
            <option value="">Select Gender</option>
            <option value="Male" style="color: black">Male</option>
            <option value="Female" style="color: black">Female</option>
          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Username:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="text" placeholder="Username" name="username" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Password:</b>
        </div>
        <div class="col-sm-5">
          <input type="text" class="form-control" placeholder="Password" name="password" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Contact #:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" placeholder="Contact #" name="phone" required>
        </div>
      </div>

      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">City:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='city' required>
            <option value="">Select City</option>
            <?php
            if ($_SESSION['acc_level'] == '2') {
              $city_ver = $db->query("SELECT city FROM users WHERE id='" . $_SESSION['MEMBER_ID'] . "'")->fetch_assoc();
              $city = $db->query("SELECT * FROM city WHERE id='" . $city_ver['city'] . "'");
            } else {
              $city = $db->query("SELECT * FROM city");
            }
            if ($city->num_rows > 0) {
              while ($row_city = $city->fetch_assoc()) {

            ?>
                <option value="<?php echo $row_city['id']; ?>" style="color: black"><?php echo ucfirst($row_city['city_name']); ?></option>
            <?php
              }
            }
            ?>

          </select>
        </div>
      </div>
      <hr>

      <button type="submit" name="done" style="background-color: #4e73df; color: white" class="btn btn-block"><i class="fa fa-thumbs-up fa-fw"></i><b>Register</b></button>
    </form>
  </div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript">
  setTimeout(function() {
    $("#failed_msg").fadeOut(3000);
  }, 2000);

  setTimeout(function() {
    $("#success_msg").fadeOut(3000);
  }, 2000);
  cal_noti();

  function cal_noti() {
    var cal_noti = "cal_noti";
    $.ajax({
      url: 'backend2.php',
      type: 'post',
      data: {
        cal_noti: cal_noti
      },
      success: function(data) {

        //document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
        document.getElementById("badge_id_1").innerHTML = '<b>' + data + '</b>';

      }
    });

  }
</script>

<?php
include '../includes/footer.php';
?>