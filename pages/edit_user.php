<?php
include '../includes/connection.php';
include '../includes/sidebar.php';
if ($_SESSION['acc_level'] == '3') {
?>
  <script type="text/javascript">
    //var conf = confirm("You are not allowed to access edit page...!");
    //if(conf){                      
    window.location = "index.php";
    //}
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
    // $acc_level = $_POST['acc_level'];
    $status = $_POST['status'];
    $gender  = $_POST['gender'];
    $username = strtolower($_POST['username']);
    $password = $_POST['password'];
    $contact = $_POST['phone'];
    $city = $_POST['city'];
    $hint = 0;
    $result = $db->query("SELECT * FROM users WHERE id='" . $_POST['user_id'] . "'");
    while ($row = $result->fetch_assoc()) {
      if ($row['username'] == $username && $row['id'] != $_POST['user_id']) {
        $hint = 1;
      }
    }

    if ($hint == 0) {
      if ($db->query("UPDATE users SET first_name='$first_name', last_name='$last_name',username='$username', password='$password', contact='$contact', city='$city', active_status='$status', gender='$gender' WHERE id='" . $_POST['user_id'] . "'")) {
        echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>User Has Been Updated Successfully.</b>
                  </div></div>';
        echo '<br/>';
      } else {
        echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Username Not Allowed.</b>
                  </div></div>';
        echo '<br/>';
      }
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
  <?php
  if (isset($_POST['user_id'])) {
    $result = $db->query("SELECT * FROM users WHERE id='" . $_POST['user_id'] . "'")->fetch_assoc();
  } else {
    header("location:manage_users.php");
  }
  ?>
  <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">


    <form role="form" method="post">
      <input type="hidden" name="id" value="<?php echo $result['id']; ?>" />

      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">First Name:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" placeholder="First Name" value="<?php echo $result['first_name']; ?>" name="firstname" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Last Name:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" placeholder="Last Name" value="<?php echo $result['last_name']; ?>" name="lastname" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Status:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='status' required>
            <option value="<?php echo $result['active_status']; ?>"><?php if ($result['active_status'] == '0')
                                                                      echo 'Inactive';
                                                                    else
                                                                      echo 'Active';
                                                                    ?></option>
            <?php if ($result['active_status'] == '0') { ?>
              <option value="1" style="color: black">Active</option>
            <?php
            } else {
            ?>

              <option value="0" style="color: black">Inactive</option>
            <?php
            }
            ?>
          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Gender:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='gender' required>
            <option value="<?php echo $result['gender']; ?>"><?php echo $result['gender']; ?></option>
            <?php if ($result['gender'] == 'Female') {

            ?>
              <option value="Male" style="color: black">Male</option>
            <?php
            } else {
            ?>
              <option value="Female" style="color: black">Female</option>
            <?php
            }
            ?>
          </select>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Username:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" type="text" placeholder="Username" value="<?php echo $result['username']; ?>" name="username" required>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">Password:</b>
        </div>
        <div class="col-sm-5">
          <input type="password" class="form-control" placeholder="Password" value="<?php echo $result['password']; ?>" id="password" name="password" required>
            <i class="far fa-eye" id="togglePassword" style="margin-left: -30px; cursor: pointer;position:absolute;top:10px;right:25px;"></i>
        </div>
      </div>
      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;"> Contact #:</b>
        </div>
        <div class="col-sm-5">
          <input class="form-control" placeholder="Contact #" value="<?php echo $result['contact']; ?>" name="phone" required>
        </div>
      </div>

      <div class="form-group row text-left text-primary">
        <div class="col-sm-3" style="padding-top: 5px;">
          <b style="color:black;">City:</b>
        </div>
        <div class="col-sm-5">
          <select class='form-control' name='city' required>
            <?php
            $city_acc = $db->query("SELECT city_name FROM city WHERE id='" . $result['city'] . "'")->fetch_assoc(); ?>
            <option value="<?php echo $result['city_name']; ?>"><?php echo ucfirst($city_acc['city_name']); ?></option>
            <?php
            if ($_SESSION['acc_level'] == '2') {
              $city_ver = $db->query("SELECT city FROM users WHERE id='" . $_SESSION['MEMBER_ID'] . "'")->fetch_assoc();
              //$city = $db->query("SELECT id,location FROM branches WHERE id='".$city_ver['city']."'");
            } else {
              $city = $db->query("SELECT id,city_name FROM city WHERE id!='" . $result['city'] . "'");
            }
            //$city = $db->query("SELECT id,location FROM branches WHERE id!='".$result['city']."'");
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
      <input type="hidden" name="user_id" value="<?php echo $_POST['user_id']; ?>">
      <button type="submit" name="done" style="background-color: #4e73df; color: white" class="btn btn-block"><i class="fa fa-edit fa-fw"></i><b>Update</b></button>
    </form>
  </div>
</div>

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
        // document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
        document.getElementById("badge_id_1").innerHTML = '<b>' + data + '</b>';
      }
    });
  }
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('click', function (e) {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.classList.toggle('fa-eye-slash');
    });
</script>

<?php
include '../includes/footer.php';
?>