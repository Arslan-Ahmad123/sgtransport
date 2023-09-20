<?php
require('session.php');
confirm_logged_in();
include('connection.php');
$site_logo = $db->query("SELECT site_logo FROM configuration WHERE id='1'")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <style type="text/css">
    ::-webkit-scrollbar {
      width: 2px;
    }
    
    /* Track */
    ::-webkit-scrollbar-track {
    }
     
    /* Handle */
    ::-webkit-scrollbar-thumb {
      background: #375dce; 
    }
    
    /* Handle on hover */
    ::-webkit-scrollbar-thumb:hover {
      background: #375dce; 
    }
    #overlay {
      position: fixed;
      display: none;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 2;
      cursor: pointer;
    }

    #text {
      position: absolute;
      top: 50%;
      left: 50%;
      font-size: 50px;
      color: white;
      transform: translate(-50%, -50%);
      -ms-transform: translate(-50%, -50%);
    }

    @media only screen and (max-width: 767px) {
      .my_logo {
        display: none;
      }
    }

    @media only screen and (min-width: 768px) {
      .my_logo1 {
        display: none;
      }
    }

    @media only screen and (max-width: 768px) {
      #dashboard1 {
        display: none !important;
      }

      .noti_badge {
        display: none !important;
      }
    }

    @media only screen and (max-width: 450px) {
      #report {
        margin-left: -20px !important;
      }

    }

    @media only screen and (min-width: 769px) {
      #dashboard2 {
        display: none !important;
        ;
      }
    }
thead tr:first-child Th {
position: sticky;
z-index: 12;
top: 0;
background: white;
}
    .no-js #loader {
      display: none;
    }

    .js #loader {
      display: block;
      position: absolute;
      left: 100px;
      top: 0;
    }

    .se-pre-con {
      position: fixed;
      left: 0px;
      top: 0px;
      width: 100%;
      height: 100%;
      z-index: 9999;

      background: url("<?php echo $site_logo['site_logo']; ?>") center no-repeat #fff; 
    }
    @media only screen and (min-width:991px) {
        #accordionSideba {
            position:fixed;
            top:0;
            width:18% !important;
            overflow-y:auto !important;
            overflow-x:hidden !important;
            height:100%;
        }
        #content-wrapper {
            width:82%;
            margin-left:auto;
            min-height:100vh;
        }
    }
  </style>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title><?php
          $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
          echo $exe['site_title'];
          ?></title>
  <link rel="icon" href="<?php
                          $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
                          echo $exe['site_logo'];

                          ?>">

 <!-- Custom fonts for this template-->
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <!-- Custom styles for this template-->
  <link href="../css/sb-admin-2.min.css" rel="stylesheet">

  <!-- Custom styles for this page -->
  <link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
  <div class="se-pre-con"></div>
  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar" style="">

      <a class="sidebar-brand d-flex align-items-center justify-content-center" id="dashboard1" href="index.php">
        SG Transport
      </a>
      <a class="sidebar-brand d-flex align-items-center justify-content-center" id="dashboard2" href="index.php">
        SG
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      <li class="nav-item">
        <a class="nav-link" href="index.php">
          <i class="fas fa-fw fa-home"></i>
          <span><b>Home</b></span></a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="settings.php">
          <i class="fas fa-cogs  fa-fw"></i>
          <span><b>Profile Settings</b></span>
        </a>
      </li>
      <?php
      if ($_SESSION['acc_level'] == '1') {
      ?>
        <li class="nav-item">
          <a class="nav-link" href="configurations.php">
            <i class="fas fa-fw fa-cog"></i>
            <span><b>General Settings</b></span>
          </a>
        </li>
        <!--       <li class="nav-item">
      <a  class="nav-link" href="opening_balance.php">
                  <i class="fas fa-money-check  fa-fw"></i>
                  <span><b>Opening Balance</b></span>
                </a>
      </li> -->
        <!--    <li class="nav-item">
        <a class="nav-link" href="open_stk.php">
          <i class="fas fa-fw fa-table"></i>
          <span><b>Opening Stock</b></span>
        </a>
      </li> -->

      <?php
      }
      ?>
      <!--      <li class="nav-item noti_badge" id="noti_badge">
      <a  class="nav-link" href="stock_limiter.php">
                  <i class="fab fa-product-hunt  fa-fw"></i>
                  <span><b>Stk < Min. Stk </b><span class="badge" id="badge_id_1" style="background-color:black; margin-top:-20px; color:white; font-weight:bold"><b>0</b></span></b></span>
                </a>
      </li> -->

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading -->
      <div class="sidebar-heading">
        <b>Tables</b>
      </div>
      <?php
      if ($_SESSION['acc_level'] == '1') {
      ?>
        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards01" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-users"></i>
            <span><b>User Registration</b></span></a>
          <div class="collapse" id="navbar-dashboards01" style="padding-left: 30px; background-color: #375dce">
            <ul class="nav">
              <li class="nav-item">
                <a href="user_registration.php" class="nav-link">

                  <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">User Registration</b></span>
                </a>
              </li>

              <li class="nav-item">
                <a href="manage_users" class="nav-link">

                  <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Manage User(s)</b></span>
                </a>
              </li>
            </ul>
          </div>
        </li>
      <?php
      }
      ?>
      <?php
      if ($_SESSION['acc_level'] == '1'){
      ?>
        <li class="nav-item" style="">
          <a class="nav-link" href="#navbar-dashboards3" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-user"></i>
            <span><b>Account(s)</b></span></a>
          <div class="collapse" id="navbar-dashboards3" style="padding-left: 30px; background-color: #375dce;">
            <ul class="nav ">
              <li class="nav-item">
                <a href="coa.php" class="nav-link">
                  <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Charts of Accounts</b></span>
                </a>
              </li>
              <li class="nav-item">
                <a href="cash_payment.php" class="nav-link">

                  <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Cash Payment</b></span>
                </a>
              </li>
 
                <li class="nav-item">
                  <a href="cash_received.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Cash Received</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="bank_payment.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Bank Payment</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="bank_received.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Bank Received</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="journal_entry.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Journal Entry</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="opening_balances_voucher.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Opening Balances</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <span class="sidenav-normal">
                      <center><b id="report" style="color:white; margin-left:-100px; "><u style="font-size: 16px">Report(s)</u></b></center>
                    </span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="prints/coa_report.php" target="_blank" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Chart of Accounts</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="c_p_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Cash Payment Detail</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="c_r_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Cash Received Detail</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="b_p_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Bank Payment Detail</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="b_r_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Bank Received Detail</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="j_v_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Journal Voucher Detail</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="c_b_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Cash Book</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="d_b_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Day Book</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="g_l_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">General Ledger</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="p_s_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Party Statement</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="a_p_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Accounts Payable</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="a_r_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Accounts Receivable</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#p_l_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Profit/Loss Report</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#b_s_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Balance Sheet</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#t_b_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Trial Balance</b></span>
                  </a>
                </li>
            
            </ul>
          </div>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards31" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-money-bill"></i>
            <span><b>Payroll</b></span></a>
          <div class="collapse" id="navbar-dashboards31" style="padding-left: 30px; background-color: #375dce">
            <ul class="nav ">
                <li class="nav-item">
                  <a href="employee.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Employee</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="reg_branch.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">City</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="departments.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Departments</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="designation.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Designation</b></span>
                  </a>
                </li>
                <!--<li class="nav-item">-->
                <!--  <a href="holidays" class="nav-link">-->
                <!--    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Holidays</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <li class="nav-item">
                  <a href="attendance.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Attendance</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="overtime.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Other Incentives</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="advances_form.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advances</b></span>
                  </a>
                </li>
                <li class="nav-item w-100">
                  <a href="advances_return_form.php" class="nav-link w-100">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advances Deduction</b></span>
                  </a>
                </li>
                <!--<li class="nav-item">-->
                <!--  <a href="loan_to_employee" class="nav-link">-->
                <!--    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Loan To Employee</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="loan_return" class="nav-link">-->
                <!--    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Loan Return</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <li class="nav-item">
                  <a href="salary_sheet.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Salary Sheet</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <span class="sidenav-normal">
                      <center><b id="report" style="color:white; margin-left:-100px; "><u style="font-size: 16px">Report(s)</u></b></center>
                    </span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="employee_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Employee Report</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="attendance_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Attendance Sheet</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="employee_attendance_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Attendance Sheet</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="advance_summary_report.php" class="nav-link" style="width:100%">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advance Summary</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="employee_advance_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Advance Detail</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="advance_return_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advance Deduction Summary</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="other_incentives_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Other Incentives Summary</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="employee_other_incentives_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Other Incentives Summary</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="employee_salary_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Salary</b></span>
                  </a>
                </li>
            </ul>
          </div>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards420" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-list"></i>
            <span><b>Fleet Management</b></span></a>
          <div class="collapse" id="navbar-dashboards420" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
            <ul class="nav ">
                
               <!-- <li class="nav-item">-->
               <!--           <a href="#" class="nav-link pl-5">-->
               <!--             <span class="sidenav-normal" style="margin-left: -18px"><b style="color:white">Misc.</b></span>-->
               <!--           </a>-->
               <!--</li>-->
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards440" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Fuel</b></span></a>
                  <div class="collapse" id="navbar-dashboards440" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards470" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Diesel</b></span></a>
                          <div class="collapse" id="navbar-dashboards470" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="odo_meter_opening.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Diesel Opening Balance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="filling_station.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Filling Station Detail</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="odo_meter_purchase.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Diesel Purchase</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="vehicle_opening_reading" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Vehicle Odo Meter  <span style="margin-left:5px">(Opening Reading)</span></b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="odo_meter_sale.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Odo Meter Filling</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="diesel_expense_new.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Manual Filling with Order</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="manual_diesel.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Manual Filling</b></span>
                                  </a>
                                </li>
                                
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a href="#" class="nav-link">
                            <span class="sidenav-normal">
                              <center><b id="report" style="color:white;"><u style="font-size: 14px">Report(s)</u></b></center>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="manual_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style="">
                                <b style="color:white;">Manual Filling with Order</b>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="manual_diesel_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Manual Filling</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="filling_station_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Filling Station Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="odo_purchase_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Diesel Purchase</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="odo_sale_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Odo Meter Filling</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="odo_stock_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Fuel Ledger</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="new_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Vehicle Avg. Report</b></span>
                          </a>
                        </li>
                        
                        <!--<li class="nav-item">-->
                        <!--  <a href="lubricant.php" class="nav-link pl-5">-->
                        <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Lubricant</b></span>-->
                        <!--  </a>-->
                        <!--</li>-->
                       
                    </ul>
                  </div>
                </li>
 
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards4400" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Documents</b></span></a>
                    
                  <div class="collapse" id="navbar-dashboards4400" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4700" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Registration</b></span></a>
                          <div class="collapse" id="navbar-dashboards4700" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="vehicle_company.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Make</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="vehicle_size.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Size</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="vehicle_route.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Route</b></span>
                          </a>
                        </li>
                <li class="nav-item">
                  <a href="vehicle_registration.php" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Registration</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link pl-5">
                    <span class="sidenav-normal">
                      <center><b id="report" style="color:white; margin-left:-50px; "><u style="font-size: 16px">Report(s)</u></b></center>
                    </span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="prints/vehicle_company_report.php" target="_blank" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicle Make</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="prints/vehicle_size_report.php" target="_blank" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicle Size</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="prints/vehicle_registrations_report.php" target="_blank" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicles</b></span>
                  </a>
                </li>
                            </ul>
                          </div>
                        </li>
                       <li class="nav-item">
                          <a href="token_tax.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Token Tax</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="fitness_certificate.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Fitness Certificate</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="route_permit.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Route Permit</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="emission_test.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Emission Test</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="vehicle_challan.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Challan</b></span>
                          </a>
                        </li>
                        
                        
                        <li class="nav-item">
                          <a href="#" class="nav-link">
                            <span class="sidenav-normal">
                              <center><b id="report" style="color:white;"><u style="font-size: 14px">Report(s)</u></b></center>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="challan_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Challan</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="token_tax_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Token Tax Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="fitness_certificate_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Fitness Certificate Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="route_permit_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Route Permit Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="emission_test_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Emission Test Report</b></span>
                          </a>
                        </li>
                        
                        
                        
                        
                        
                        
                    </ul>
                  </div>
                </li>
               <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards4401" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Repair/Maintenance</b></span></a>
                    
                  <div class="collapse" id="navbar-dashboards4401" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4402" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Inhouse</b></span></a>
                          <div class="collapse" id="navbar-dashboards4402" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="inhouse_maintenance.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Maintenance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="inhouse_mechanics.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Mechanics</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4403" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Outsource</b></span></a>
                          <div class="collapse" id="navbar-dashboards4403" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="outsource_maintenance.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Maintenance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="outsource_vendor.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4404" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Material Management</b></span></a>
                          <div class="collapse" id="navbar-dashboards4404" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="product_category.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Material Category</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="product_register.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Material Register</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4405" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Purchase Management</b></span></a>
                          <div class="collapse" id="navbar-dashboards4405" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="purchase_vendor" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor Register</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="purchase_register.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Purchase Register</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4406" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Stock Issue</b></span></a>
                          <div class="collapse" id="navbar-dashboards4406" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <!--<li class="nav-item">-->
                                <!--  <a href="issue_vendor" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor Register</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
                                <li class="nav-item">
                                  <a href="issue_register.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Issue Register</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4407" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Stock Management</b></span></a>
                          <div class="collapse" id="navbar-dashboards4407" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="product_opening_stock.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Product Opening Balance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="prints/stock_register_report.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Stock Report</b></span>
                                  </a>
                                </li>
                                <!--<li class="nav-item">-->
                                <!--  <a href="stock_home" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Purchase Inv</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a href="scrab_sale.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Scrap Sale</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="#" class="nav-link">
                            <span class="sidenav-normal">
                              <center><b id="report" style="color:white;"><u style="font-size: 14px">Report(s)</u></b></center>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="inhouse_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Inhouse Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="outsource_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Outsource Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="scrap_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Scrap Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="purchase_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Purchase</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="sale_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Sale</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="available_stock_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Available Stock</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="product_ledger_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Product Ledger</b></span>
                          </a>
                        </li>
                    </ul>
                  </div>
                </li>
                <!--<li class="nav-item ml-3 pl-3">-->
                <!--  <a href="new_stock_report.php" target="_self" class="nav-link">-->
                <!--    <span class="sidenav-normal" style=""><b style="color:white">Stock</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                
                
                
                
                
                
                
                
                
                
                
            </ul>
          </div>
        </li>
        <!--<li class="nav-item">-->
        <!--  <a class="nav-link" href="#navbar-dashboards32" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">-->
        <!--    <i class="fas fa-fw fa-truck"></i>-->
        <!--    <span><b>FMS</b></span></a>-->
        <!--  <div class="collapse" id="navbar-dashboards32" style="padding-left: 30px; background-color: #375dce">-->
        <!--    <ul class="nav ">-->
      
        <!--        <li class="nav-item">-->
        <!--          <a href="vehicle_company" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Vehicle Make</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="vehicle_size" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Vehicle Size</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="vehicle_route" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Vehicle Route</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="vehicle_registration" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Vehicle Registration</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="#" class="nav-link">-->
        <!--            <span class="sidenav-normal">-->
        <!--              <center><b id="report" style="color:white; margin-left:-100px; "><u style="font-size: 16px">Report(s)</u></b></center>-->
        <!--            </span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="prints/vehicle_company_report" target="_blank" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">List of Vehicle Make</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="prints/vehicle_size_report" target="_blank" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">List of Vehicle Size</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="prints/vehicle_registrations_report" target="_blank" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">List of Vehicles</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
       
        <!--    </ul>-->
        <!--  </div>-->
        <!--</li>-->
        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards42" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-list"></i>
            <span><b>Order Management</b></span></a>
          <!--<div class="collapse" id="navbar-dashboards42" style="padding-left:0px;margin:0">-->
        <div class="collapse" id="navbar-dashboards42" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
            <ul class="nav ">
                
                
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards43" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Sources & Destinations</b></span></a>
                  <div class="collapse" id="navbar-dashboards43" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%;">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="sending_location.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px;"><b style="color:white">Sending Location(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="receiving_location.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Receiving Location(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="city_order_management.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">City</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Indirect S & D</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="haulage_source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Haulage S & D</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="direct_source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct S & D</b></span>
                          </a>
                        </li>
   
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards44" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>SKUs</b></span></a>
                  <div class="collapse" id="navbar-dashboards44" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="pack.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">SKU Pack(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="brand.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">SKU Brand(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="finished_goods.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Finished SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="direct.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="empty.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Empty SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="rm.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">RM SKUs</b></span>
                          </a>
                        </li>
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards46" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Outload</b></span></a>
                  <div class="collapse" id="navbar-dashboards46" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="3pl_outload.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Indirect</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="haulage_outload.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Haulage</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="direct_outload.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct</b></span>
                          </a>
                        </li>
                        
                        
                        
                        
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards47" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b>Return</b></span></a>
                          <div class="collapse" id="navbar-dashboards47" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="return_outload.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Way Bill</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="manage_return_outload.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Inload</b></span>
                                  </a>
                                </li>
                                
                            </ul>
                          </div>
                        </li>

                        <li class="nav-item">
                          <a href="unconfirmed_shipment.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Unconfirmed Shipment</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="confirmed_shipment.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Confirmed Shipment</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="unreceived_shipment.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Unreceived Shipment</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="received_shipment.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Received Shipment</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="transaction_history.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Transaction History</b></span>
                          </a>
                        </li>
                        
                        
                        
                        
                        
                        
                        
                        
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards47" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Expense</b></span></a>
                  <div class="collapse" id="navbar-dashboards47" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="sami_goods.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Sami Goods</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="route_expense.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Route Expense</b></span>
                          </a>
                        </li>
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards48" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Freight Management</b></span></a>
                  <div class="collapse" id="navbar-dashboards48" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="freight_inward_report.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Freight Inward</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="freight_outward_report.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Freight Outward</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="freight_market.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Freight By Market</b></span>
                          </a>
                        </li>
                                                <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4770" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b>Dedicated Vehicle</b></span></a>
                          <div class="collapse" id="navbar-dashboards4770" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="per_unit_cost.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Per Unit Cost</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="vehicle_bill.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Vehicle Bill</b></span>
                                  </a>
                                </li>
                                
                            </ul>
                          </div>
                        </li>
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <span class="sidenav-normal">
                      <center><b id="report" style="color:white; margin-left:-100px; "><u style="font-size: 14px">Report(s)</u></b></center>
                    </span>
                  </a>
                </li>
                <!--<li class="nav-item ml-3 pl-3">-->
                <!--  <a href="builty_detail" target="_self" class="nav-link">-->
                <!--    <span class="sidenav-normal" style=""><b style="color:white">Builty Detail</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <li class="nav-item ml-3 pl-3">
                  <a href="freight_inward_report1.php" target="_self" class="nav-link">
                    <span class="sidenav-normal" style=""><b style="color:white">Freight Inward & Outward</b></span>
                  </a>
                </li>
                <li class="nav-item ml-3 pl-3">
                  <a href="paishgee_report.php" target="_self" class="nav-link">
                    <span class="sidenav-normal" style=""><b style="color:white">Paishgee</b></span>
                  </a>
                </li>
                
                
            </ul>
          </div>
        </li>


      <?php
      }
      ?>

      <?php
      if ($_SESSION['acc_level'] == '2') {
      ?>
        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards42" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-list"></i>
            <span><b>Order Management</b></span></a>
          <div class="collapse" id="navbar-dashboards42" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
            <ul class="nav ">
                
                
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards43" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Sources & Destinations</b></span></a>
                  <div class="collapse" id="navbar-dashboards43" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%;">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="sending_location.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px;"><b style="color:white">Sending Location(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="receiving_location.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Receiving Location(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="city_order_management.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">City</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Indirect S & D</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="haulage_source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Haulage S & D</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="direct_source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct S & D</b></span>
                          </a>
                        </li>
   
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards44" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>SKUs</b></span></a>
                  <div class="collapse" id="navbar-dashboards44" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="pack.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">SKU Pack(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="brand.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">SKU Brand(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="finished_goods.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Finished SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="direct.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="empty.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Empty SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="rm.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">RM SKUs</b></span>
                          </a>
                        </li>
                    </ul>
                  </div>
                </li>
                
            </ul>
          </div>
        </li>

      <?php
      }
      ?>
            <?php
      if ($_SESSION['acc_level'] == '3') {
      ?>
        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards42" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-list"></i>
            <span><b>Order Management</b></span></a>
          <div class="collapse" id="navbar-dashboards42" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
            <ul class="nav ">
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards4400" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Documents</b></span></a>
                    
                  <div class="collapse" id="navbar-dashboards4400" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4700" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Registration</b></span></a>
                          <div class="collapse" id="navbar-dashboards4700" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="vehicle_company.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Make</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="vehicle_size.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Size</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="vehicle_route.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Route</b></span>
                          </a>
                        </li>
                <li class="nav-item">
                  <a href="vehicle_registration.php" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Registration</b></span>
                  </a>
                </li>
                <!--<li class="nav-item">-->
                <!--  <a href="#" class="nav-link pl-5">-->
                <!--    <span class="sidenav-normal">-->
                <!--      <center><b id="report" style="color:white; margin-left:-50px; "><u style="font-size: 16px">Report(s)</u></b></center>-->
                <!--    </span>-->
                <!--  </a>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="prints/vehicle_company_report" target="_blank" class="nav-link pl-5">-->
                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicle Make</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="prints/vehicle_size_report" target="_blank" class="nav-link pl-5">-->
                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicle Size</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="prints/vehicle_registrations_report" target="_blank" class="nav-link pl-5">-->
                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicles</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                            </ul>
                          </div>
                        </li>

                    </ul>
                  </div>
                </li>      
                              
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards43" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Sources & Destinations</b></span></a>
                  <div class="collapse" id="navbar-dashboards43" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%;">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="sending_location.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px;"><b style="color:white">Sending Location(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="receiving_location.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Receiving Location(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="city_order_management.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">City</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Indirect S & D</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="haulage_source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Haulage S & D</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="direct_source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct S & D</b></span>
                          </a>
                        </li>
   
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards44" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>SKUs</b></span></a>
                  <div class="collapse" id="navbar-dashboards44" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="pack.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">SKU Pack(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="brand.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">SKU Brand(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="finished_goods.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Finished SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="direct.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="empty.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Empty SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="rm.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">RM SKUs</b></span>
                          </a>
                        </li>
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards46" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Outload</b></span></a>
                  <div class="collapse" id="navbar-dashboards46" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="3pl_outload.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Indirect</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="haulage_outload.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Haulage</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="direct_outload.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct</b></span>
                          </a>
                        </li>
                        
                        
                        
                        
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards47" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b>Return</b></span></a>
                          <div class="collapse" id="navbar-dashboards47" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="return_outload.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Way Bill</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="manage_return_outload.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Inload</b></span>
                                  </a>
                                </li>
                                
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a href="unconfirmed_shipment.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Unconfirmed Shipment</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="confirmed_shipment.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Confirmed Shipment</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="unreceived_shipment.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Unreceived Shipment</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="received_shipment.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Received Shipment
                            </b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="transaction_history.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Transaction History</b></span>
                          </a>
                        </li>
                        
                        
                        
                        
                        
                        
                        
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards47" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Expense</b></span></a>
                  <div class="collapse" id="navbar-dashboards47" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="sami_goods.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Sami Goods</b></span>
                          </a>
                        </li>
                    </ul>
                  </div>
                </li>
                
            </ul>
          </div>
        </li>

      <?php
      }
      ?>
            <?php
      if ($_SESSION['acc_level'] == '4') {
      ?>
        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards42" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-list"></i>
            <span><b>Order Management</b></span></a>
          <div class="collapse" id="navbar-dashboards42" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
            <ul class="nav ">
                
                              
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards43" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Sources & Destinations</b></span></a>
                  <div class="collapse" id="navbar-dashboards43" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%;">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="sending_location.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px;"><b style="color:white">Sending Location(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="receiving_location.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Receiving Location(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="city_order_management.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">City</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Indirect S & D</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="haulage_source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Haulage S & D</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="direct_source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct S & D</b></span>
                          </a>
                        </li>
   
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards44" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>SKUs</b></span></a>
                  <div class="collapse" id="navbar-dashboards44" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="pack.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">SKU Pack(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="brand.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">SKU Brand(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="finished_goods.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Finished SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="direct.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="empty.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Empty SKUs</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="rm.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">RM SKUs</b></span>
                          </a>
                        </li>
                    </ul>
                  </div>
                </li>
<li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards48" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Freight Management</b></span></a>
                  <div class="collapse" id="navbar-dashboards48" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="freight_inward_report.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Freight Inward</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="freight_outward_report.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Freight Outward</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="freight_market.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Freight By Market</b></span>
                          </a>
                        </li>
                                                <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4770" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b>Dedicated Vehicle</b></span></a>
                          <div class="collapse" id="navbar-dashboards4770" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="per_unit_cost.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Per Unit Cost</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="vehicle_bill.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Vehicle Bill</b></span>
                                  </a>
                                </li>
                                
                            </ul>
                          </div>
                        </li>
                    </ul>
                  </div>
                </li>
                <!--<li class="nav-item">-->
                <!--  <a class="nav-link" href="#navbar-dashboards46" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">-->
                <!--    <span><b>Outload</b></span></a>-->
                <!--  <div class="collapse" id="navbar-dashboards46" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
                <!--    <ul class="nav " style="width:100%;">-->
                <!--        <li class="nav-item">-->
                <!--          <a href="3pl_outload" class="nav-link pl-5">-->
                <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Indirect</b></span>-->
                <!--          </a>-->
                <!--        </li>-->
                <!--        <li class="nav-item">-->
                <!--          <a href="haulage_outload" class="nav-link pl-5">-->
                <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Haulage</b></span>-->
                <!--          </a>-->
                <!--        </li>-->
                <!--        <li class="nav-item">-->
                <!--          <a href="direct_outload" class="nav-link pl-5">-->
                <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct</b></span>-->
                <!--          </a>-->
                <!--        </li>-->
                        
                        
                        
                        
                <!--        <li class="nav-item">-->
                <!--          <a class="nav-link" href="#navbar-dashboards47" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">-->
                <!--            <span><b>Return</b></span></a>-->
                <!--          <div class="collapse" id="navbar-dashboards47" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
                <!--            <ul class="nav " style="width:100%;">-->
                <!--                <li class="nav-item">-->
                <!--                  <a href="return_outload" class="nav-link pl-5">-->
                <!--                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Way Bill</b></span>-->
                <!--                  </a>-->
                <!--                </li>-->
                <!--                <li class="nav-item">-->
                <!--                  <a href="manage_return_outload" class="nav-link pl-5">-->
                <!--                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Inload</b></span>-->
                <!--                  </a>-->
                <!--                </li>-->
                                
                <!--            </ul>-->
                <!--          </div>-->
                <!--        </li>-->
                <!--        <li class="nav-item">-->
                <!--          <a href="unconfirmed_shipment" class="nav-link pl-5">-->
                <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Unconfirmed Shipment</b></span>-->
                <!--          </a>-->
                <!--        </li>-->
                <!--        <li class="nav-item">-->
                <!--          <a href="confirmed_shipment" class="nav-link pl-5">-->
                <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Confirmed Shipment</b></span>-->
                <!--          </a>-->
                <!--        </li>-->
                <!--        <li class="nav-item">-->
                <!--          <a href="unreceived_shipment" class="nav-link pl-5">-->
                <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Unreceived Shipment</b></span>-->
                <!--          </a>-->
                <!--        </li>-->
                <!--        <li class="nav-item">-->
                <!--          <a href="received_shipment" class="nav-link pl-5">-->
                <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Received Shipment-->
                <!--            </b></span>-->
                <!--          </a>-->
                <!--        </li>-->
                        
                        
                        
                        
                        
                        
                        
                        
                <!--    </ul>-->
                <!--  </div>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--  <a class="nav-link" href="#navbar-dashboards47" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">-->
                <!--    <span><b>Expense</b></span></a>-->
                <!--  <div class="collapse" id="navbar-dashboards47" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
                <!--    <ul class="nav " style="width:100%;">-->
                <!--        <li class="nav-item">-->
                <!--          <a href="sami_goods" class="nav-link pl-5">-->
                <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Sami Goods</b></span>-->
                <!--          </a>-->
                <!--        </li>-->
                <!--    </ul>-->
                <!--  </div>-->
                <!--</li>-->
                
            </ul>
          </div>
        </li>
        <!--<li class="nav-item">-->
        <!--  <a class="nav-link" href="#navbar-dashboards42" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">-->
        <!--    <i class="fas fa-fw fa-list"></i>-->
        <!--    <span><b>Order Management</b></span></a>-->
        <!--  <div class="collapse" id="navbar-dashboards42" style="padding-left:0px;margin:0">-->
        <!--    <ul class="nav ">-->
                
                
        <!--        <li class="nav-item">-->
        <!--          <a class="nav-link" href="#navbar-dashboards48" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">-->
        <!--            <span><b>Freight Management</b></span></a>-->
        <!--          <div class="collapse" id="navbar-dashboards48" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
        <!--            <ul class="nav " style="width:100%;">-->
        <!--                <li class="nav-item">-->
        <!--                  <a href="freight_inward_report" class="nav-link pl-5">-->
        <!--                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Freight Inward</b></span>-->
        <!--                  </a>-->
        <!--                </li>-->
        <!--                <li class="nav-item">-->
        <!--                  <a href="freight_outward_report" class="nav-link pl-5">-->
        <!--                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Freight Outward</b></span>-->
        <!--                  </a>-->
        <!--                </li>-->
        <!--                <li class="nav-item">-->
        <!--                  <a href="freight_market" class="nav-link pl-5">-->
        <!--                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Freight By Market</b></span>-->
        <!--                  </a>-->
        <!--                </li>-->
        <!--                                        <li class="nav-item">-->
        <!--                  <a class="nav-link" href="#navbar-dashboards4770" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">-->
        <!--                    <span><b>Dedicated Vehicle</b></span></a>-->
        <!--                  <div class="collapse" id="navbar-dashboards4770" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
        <!--                    <ul class="nav " style="width:100%;">-->
        <!--                        <li class="nav-item">-->
        <!--                          <a href="per_unit_cost" class="nav-link pl-5">-->
        <!--                            <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Per Unit Cost</b></span>-->
        <!--                          </a>-->
        <!--                        </li>-->
        <!--                        <li class="nav-item">-->
        <!--                          <a href="vehicle_bill" class="nav-link pl-5">-->
        <!--                            <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Vehicle Bill</b></span>-->
        <!--                          </a>-->
        <!--                        </li>-->
                                
        <!--                    </ul>-->
        <!--                  </div>-->
        <!--                </li>-->
        <!--            </ul>-->
        <!--          </div>-->
        <!--        </li>-->
                
        <!--    </ul>-->
        <!--  </div>-->
        <!--</li>-->


      <?php
      }
      if($_SESSION['acc_level']=='5'){
      ?>
        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards3" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-user"></i>
            <span><b>Account(s)</b></span></a>
          <div class="collapse" id="navbar-dashboards3" style="padding-left: 30px; background-color: #375dce">
            <ul class="nav ">
              <li class="nav-item">
                <a href="coa.php" class="nav-link">
                  <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Charts of Accounts</b></span>
                </a>
              </li>
              <li class="nav-item">
                <a href="cash_payment.php" class="nav-link">

                  <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Cash Payment</b></span>
                </a>
              </li>
 
                <li class="nav-item">
                  <a href="cash_received.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Cash Received</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="bank_payment.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Bank Payment</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="bank_received.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Bank Received</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="journal_entry.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Journal Entry</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="opening_balances_voucher.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Opening Balances</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <span class="sidenav-normal">
                      <center><b id="report" style="color:white; margin-left:-100px; "><u style="font-size: 16px">Report(s)</u></b></center>
                    </span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="prints/coa_report.php" target="_blank" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Chart of Accounts</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="c_p_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Cash Payment Detail</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="c_r_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Cash Received Detail</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="b_p_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Bank Payment Detail</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="b_r_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Bank Received Detail</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="j_v_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Journal Voucher Detail</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="c_b_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Cash Book</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="d_b_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Day Book</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="g_l_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">General Ledger</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="p_s_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Party Statement</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="a_p_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Accounts Payable</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="a_r_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Accounts Receivable</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#p_l_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Profit/Loss Report</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#b_s_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Balance Sheet</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#t_b_d_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Trial Balance</b></span>
                  </a>
                </li>
            
            </ul>
          </div>
        </li>
        <?php  } ?>
    <?php
      if($_SESSION['acc_level']=='6'){
      ?>
        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards31" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-money-bill"></i>
            <span><b>Payroll</b></span></a>
          <div class="collapse" id="navbar-dashboards31" style="padding-left: 30px; background-color: #375dce">
            <ul class="nav ">
                <li class="nav-item">
                  <a href="employee.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Employee</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="reg_branch.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">City</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="departments.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Departments</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="designation.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Designation</b></span>
                  </a>
                </li>
                <!--<li class="nav-item">-->
                <!--  <a href="holidays" class="nav-link">-->
                <!--    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Holidays</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <li class="nav-item">
                  <a href="attendance.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Attendance</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="overtime.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Other Incentives</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="advances_form.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advances</b></span>
                  </a>
                </li>
                <li class="nav-item w-100">
                  <a href="advances_return_form.php" class="nav-link w-100">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advances Deduction</b></span>
                  </a>
                </li>
                <!--<li class="nav-item">-->
                <!--  <a href="loan_to_employee" class="nav-link">-->
                <!--    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Loan To Employee</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="loan_return" class="nav-link">-->
                <!--    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Loan Return</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <li class="nav-item">
                  <a href="salary_sheet.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Salary Sheet</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <span class="sidenav-normal">
                      <center><b id="report" style="color:white; margin-left:-100px; "><u style="font-size: 16px">Report(s)</u></b></center>
                    </span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="employee_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Employee Report</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="attendance_report.php" class="nav-link">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Attendance Sheet</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="employee_attendance_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Attendance Sheet</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="advance_summary_report.php" class="nav-link" style="width:100%">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advance Summary</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="employee_advance_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Advance Detail</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="advance_return_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advance Deduction Summary</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="other_incentives_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Other Incentives Summary</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="employee_other_incentives_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Other Incentives Summary</b></span>
                  </a>
                </li>
                <li class="nav-item"  style="word-wrap: break-word;width:100%;">
                  <a href="employee_salary_report.php" class="nav-link" style="width:100%;">
                    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Salary</b></span>
                  </a>
                </li>
            </ul>
          </div>
        </li>
        <?php  } ?>
    <?php
      if($_SESSION['acc_level']=='7000000'){
      ?>
        <!--<li class="nav-item">-->
        <!--  <a class="nav-link" href="#navbar-dashboards31" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">-->
        <!--    <i class="fas fa-fw fa-money-bill"></i>-->
        <!--    <span><b>Payroll</b></span></a>-->
        <!--  <div class="collapse" id="navbar-dashboards31" style="padding-left: 30px; background-color: #375dce">-->
        <!--    <ul class="nav ">-->
        <!--        <li class="nav-item">-->
        <!--          <a href="employee.php" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Employee</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="reg_branch.php" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">City</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="departments.php" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Departments</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="designation.php" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Designation</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="holidays" class="nav-link">-->
                <!--    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Holidays</b></span>-->
                <!--  </a>-->
                <!--</li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="attendance.php" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Attendance</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="overtime.php" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Other Incentives</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="advances_form.php" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advances</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item w-100">-->
        <!--          <a href="advances_return_form.php" class="nav-link w-100">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advances Deduction</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="loan_to_employee" class="nav-link">-->
                <!--    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Loan To Employee</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="loan_return" class="nav-link">-->
                <!--    <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Loan Return</b></span>-->
                <!--  </a>-->
                <!--</li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="salary_sheet.php" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Salary Sheet</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="#" class="nav-link">-->
        <!--            <span class="sidenav-normal">-->
        <!--              <center><b id="report" style="color:white; margin-left:-100px; "><u style="font-size: 16px">Report(s)</u></b></center>-->
        <!--            </span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="employee_report.php" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Employee Report</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a href="attendance_report.php" class="nav-link">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Attendance Sheet</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item"  style="word-wrap: break-word;width:100%;">-->
        <!--          <a href="employee_attendance_report.php" class="nav-link" style="width:100%;">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Attendance Sheet</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item"  style="word-wrap: break-word;width:100%;">-->
        <!--          <a href="advance_summary_report.php" class="nav-link" style="width:100%">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advance Summary</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item"  style="word-wrap: break-word;width:100%;">-->
        <!--          <a href="employee_advance_report.php" class="nav-link" style="width:100%;">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Advance Detail</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item"  style="word-wrap: break-word;width:100%;">-->
        <!--          <a href="advance_return_report.php" class="nav-link" style="width:100%;">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Advance Deduction Summary</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item"  style="word-wrap: break-word;width:100%;">-->
        <!--          <a href="other_incentives_report.php" class="nav-link" style="width:100%;">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Other Incentives Summary</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item"  style="word-wrap: break-word;width:100%;">-->
        <!--          <a href="employee_other_incentives_report.php" class="nav-link" style="width:100%;">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Other Incentives Summary</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item"  style="word-wrap: break-word;width:100%;">-->
        <!--          <a href="employee_salary_report.php" class="nav-link" style="width:100%;">-->
        <!--            <span class="sidenav-normal" style="margin-left: -15px"><b style="color:white">Single Employee Salary</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
                
        <!--    </ul>-->
        <!--  </div>-->
        <!--</li>-->
        <!--<li class="nav-item">-->
        <!--  <a class="nav-link" href="#navbar-dashboards420" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">-->
        <!--    <i class="fas fa-fw fa-list"></i>-->
        <!--    <span><b>Fleet Management</b></span></a>-->
        <!--  <div class="collapse" id="navbar-dashboards420" style="padding-left:0px;margin:0">-->
        <!--    <ul class="nav ">-->
                
        <!--        <li class="nav-item">-->
        <!--                  <a href="#" class="nav-link pl-5">-->
        <!--                    <span class="sidenav-normal" style="margin-left: -18px"><b style="color:white">Misc.</b></span>-->
        <!--                  </a>-->
        <!--       </li>-->
        <!--        <li class="nav-item">-->
        <!--          <a class="nav-link" href="#navbar-dashboards440" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">-->
        <!--            <span><b>Fuel</b></span></a>-->
        <!--          <div class="collapse" id="navbar-dashboards440" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
        <!--            <ul class="nav " style="width:100%;">-->
                        
        <!--                <li class="nav-item">-->
        <!--                  <a class="nav-link" href="#navbar-dashboards470" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">-->
        <!--                    <span><b style="margin-left:2px">Deisel</b></span></a>-->
        <!--                  <div class="collapse" id="navbar-dashboards470" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
        <!--                    <ul class="nav " style="width:100%;">-->
        <!--                        <li class="nav-item">-->
        <!--                          <a href="odo_meter_deisel.php" class="nav-link pl-5">-->
        <!--                            <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Odo Meter</b></span>-->
        <!--                          </a>-->
        <!--                        </li>-->
        <!--                        <li class="nav-item">-->
        <!--                          <a href="diesel_expense_new.php" class="nav-link pl-5">-->
        <!--                            <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Manual Filling with Order</b></span>-->
        <!--                          </a>-->
        <!--                        </li>-->
                                
        <!--                    </ul>-->
        <!--                  </div>-->
        <!--                </li>-->
                        
        <!--                <li class="nav-item">-->
        <!--                  <a href="lubricant.php" class="nav-link pl-5">-->
        <!--                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Lubricant</b></span>-->
        <!--                  </a>-->
        <!--                </li>-->
                       
        <!--            </ul>-->
        <!--          </div>-->
        <!--        </li>-->
 
        <!--        <li class="nav-item">-->
        <!--          <a class="nav-link" href="#navbar-dashboards4400" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">-->
        <!--            <span><b>Documents</b></span></a>-->
                    
        <!--          <div class="collapse" id="navbar-dashboards4400" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
        <!--            <ul class="nav " style="width:100%;">-->
                <!--        <li class="nav-item">-->
                <!--          <a class="nav-link" href="#navbar-dashboards4700" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">-->
                <!--            <span><b style="margin-left:2px">Registration</b></span></a>-->
                <!--          <div class="collapse" id="navbar-dashboards4700" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
                <!--            <ul class="nav " style="width:100%;">-->
                <!--        <li class="nav-item">-->
                <!--          <a href="vehicle_company" class="nav-link pl-5">-->
                <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Make</b></span>-->
                <!--          </a>-->
                <!--        </li>-->
                <!--        <li class="nav-item">-->
                <!--          <a href="vehicle_size" class="nav-link pl-5">-->
                <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Size</b></span>-->
                <!--          </a>-->
                <!--        </li>-->
                <!--        <li class="nav-item">-->
                <!--          <a href="vehicle_route" class="nav-link pl-5">-->
                <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Route</b></span>-->
                <!--          </a>-->
                <!--        </li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="vehicle_registration" class="nav-link pl-5">-->
                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Registration</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="#" class="nav-link pl-5">-->
                <!--    <span class="sidenav-normal">-->
                <!--      <center><b id="report" style="color:white; margin-left:-50px; "><u style="font-size: 16px">Report(s)</u></b></center>-->
                <!--    </span>-->
                <!--  </a>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="prints/vehicle_company_report" target="_blank" class="nav-link pl-5">-->
                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicle Make</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="prints/vehicle_size_report" target="_blank" class="nav-link pl-5">-->
                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicle Size</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--  <a href="prints/vehicle_registrations_report" target="_blank" class="nav-link pl-5">-->
                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicles</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                <!--            </ul>-->
                <!--          </div>-->
                <!--        </li>-->
        <!--               <li class="nav-item">-->
        <!--                  <a href="token_tax.php" class="nav-link pl-5">-->
        <!--                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Token Tax</b></span>-->
        <!--                  </a>-->
        <!--                </li>-->
        <!--               <li class="nav-item">-->
        <!--                  <a href="fitness_certificate.php" class="nav-link pl-5">-->
        <!--                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Fitness Certificate</b></span>-->
        <!--                  </a>-->
        <!--                </li>-->
        <!--               <li class="nav-item">-->
        <!--                  <a href="route_permit.php" class="nav-link pl-5">-->
        <!--                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Route Permit</b></span>-->
        <!--                  </a>-->
        <!--                </li>-->
        <!--               <li class="nav-item">-->
        <!--                  <a href="emission_test.php" class="nav-link pl-5">-->
        <!--                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Emission Test</b></span>-->
        <!--                  </a>-->
        <!--                </li>-->
        <!--               <li class="nav-item">-->
        <!--                  <a href="vehicle_challan.php" class="nav-link pl-5">-->
        <!--                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Challan</b></span>-->
        <!--                  </a>-->
        <!--                </li>-->
        <!--            </ul>-->
        <!--          </div>-->
        <!--        </li>-->
        <!--       <li class="nav-item">-->
        <!--          <a class="nav-link" href="#navbar-dashboards4401" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">-->
        <!--            <span><b>Repair/Maintenance</b></span></a>-->
                    
        <!--          <div class="collapse" id="navbar-dashboards4401" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
        <!--            <ul class="nav " style="width:100%;">-->
        <!--                <li class="nav-item">-->
        <!--                  <a class="nav-link" href="#navbar-dashboards4402" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">-->
        <!--                    <span><b style="margin-left:2px">Inhouse</b></span></a>-->
        <!--                  <div class="collapse" id="navbar-dashboards4402" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
        <!--                    <ul class="nav " style="width:100%;">-->
        <!--                        <li class="nav-item">-->
        <!--                          <a href="inhouse_maintenance.php" class="nav-link pl-5">-->
        <!--                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Maintenance</b></span>-->
        <!--                          </a>-->
        <!--                        </li>-->
                                <!--<li class="nav-item">-->
                                <!--  <a href="inhouse_mechanics" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Mechanics</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
        <!--                    </ul>-->
        <!--                  </div>-->
        <!--                </li>-->
        <!--                <li class="nav-item">-->
        <!--                  <a class="nav-link" href="#navbar-dashboards4403" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">-->
        <!--                    <span><b style="margin-left:2px">Outsource</b></span></a>-->
        <!--                  <div class="collapse" id="navbar-dashboards4403" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
        <!--                    <ul class="nav " style="width:100%;">-->
        <!--                        <li class="nav-item">-->
        <!--                          <a href="outsource_maintenance.php" class="nav-link pl-5">-->
        <!--                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Maintenance</b></span>-->
        <!--                          </a>-->
        <!--                        </li>-->
                                <!--<li class="nav-item">-->
                                <!--  <a href="outsource_vendor" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
        <!--                    </ul>-->
        <!--                  </div>-->
        <!--                </li>-->
                        <!--<li class="nav-item">-->
                        <!--  <a class="nav-link" href="#navbar-dashboards4404" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">-->
                        <!--    <span><b style="margin-left:2px">Material Management</b></span></a>-->
                        <!--  <div class="collapse" id="navbar-dashboards4404" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
                        <!--    <ul class="nav " style="width:100%;">-->
                        <!--        <li class="nav-item">-->
                        <!--          <a href="product_category" class="nav-link pl-5">-->
                        <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Material Category</b></span>-->
                        <!--          </a>-->
                        <!--        </li>-->
                        <!--        <li class="nav-item">-->
                        <!--          <a href="product_register" class="nav-link pl-5">-->
                        <!--            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Material Register</b></span>-->
                        <!--          </a>-->
                        <!--        </li>-->
                        <!--    </ul>-->
                        <!--  </div>-->
                        <!--</li>-->
        <!--                <li class="nav-item">-->
        <!--                  <a class="nav-link" href="#navbar-dashboards4405" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">-->
        <!--                    <span><b style="margin-left:2px">Purchase Management</b></span></a>-->
        <!--                  <div class="collapse" id="navbar-dashboards4405" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
        <!--                    <ul class="nav " style="width:100%;">-->
                                <!--<li class="nav-item">-->
                                <!--  <a href="purchase_vendor" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor Register</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
        <!--                        <li class="nav-item">-->
        <!--                          <a href="purchase_register.php" class="nav-link pl-5">-->
        <!--                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Purchase Register</b></span>-->
        <!--                          </a>-->
        <!--                        </li>-->
        <!--                    </ul>-->
        <!--                  </div>-->
        <!--                </li>-->
        <!--                <li class="nav-item">-->
        <!--                  <a class="nav-link" href="#navbar-dashboards4406" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">-->
        <!--                    <span><b style="margin-left:2px">Stock Issue</b></span></a>-->
        <!--                  <div class="collapse" id="navbar-dashboards4406" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
        <!--                    <ul class="nav " style="width:100%;">-->
                                <!--<li class="nav-item">-->
                                <!--  <a href="issue_vendor" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor Register</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
        <!--                        <li class="nav-item">-->
        <!--                          <a href="issue_register.php" class="nav-link pl-5">-->
        <!--                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Issue Register</b></span>-->
        <!--                          </a>-->
        <!--                        </li>-->
        <!--                    </ul>-->
        <!--                  </div>-->
        <!--                </li>-->
        <!--                <li class="nav-item">-->
        <!--                  <a class="nav-link" href="#navbar-dashboards4407" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">-->
        <!--                    <span><b style="margin-left:2px">Stock Management</b></span></a>-->
        <!--                  <div class="collapse" id="navbar-dashboards4407" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">-->
        <!--                    <ul class="nav " style="width:100%;">-->
                                <!--<li class="nav-item">-->
                                <!--  <a href="product_opening_stock" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Product Opening Balance</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
        <!--                        <li class="nav-item">-->
        <!--                          <a href="prints/stock_register_report.php" class="nav-link pl-5">-->
        <!--                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Stock Report</b></span>-->
        <!--                          </a>-->
        <!--                        </li>-->
                                <!--<li class="nav-item">-->
                                <!--  <a href="stock_home" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Purchase Inv</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
        <!--                    </ul>-->
        <!--                  </div>-->
        <!--                </li>-->
        <!--                <li class="nav-item">-->
        <!--                  <a href="scrab_sale.php" class="nav-link pl-5">-->
        <!--                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Scrap Sale</b></span>-->
        <!--                  </a>-->
        <!--                </li>-->
        <!--       <li class="nav-item">-->
        <!--          <a href="#" class="nav-link">-->
        <!--            <span class="sidenav-normal">-->
        <!--              <center><b id="report" style="color:white; margin-left:-100px; "><u style="font-size: 14px">Report(s)</u></b></center>-->
        <!--            </span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="inhouse_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Inhouse Report</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="outsource_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Outsource Report</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="scrap_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Scrap Report</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="challan_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Challan</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="purchase_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Purchase</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="sale_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Sale</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
                <!--<li class="nav-item ml-3 pl-3">-->
                <!--  <a href="new_stock_report.php" target="_self" class="nav-link">-->
                <!--    <span class="sidenav-normal" style=""><b style="color:white">Stock</b></span>-->
                <!--  </a>-->
                <!--</li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="manual_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Manual Filling with Order</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="odo_purchase_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Odo Meter Purchase</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="odo_sale_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Odo Meter Sale</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="odo_stock_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Odo Meter Stock</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="available_stock_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Available Stock</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
        <!--        <li class="nav-item ml-3 pl-3">-->
        <!--          <a href="product_ledger_report.php" target="_self" class="nav-link">-->
        <!--            <span class="sidenav-normal" style=""><b style="color:white">Product Ledger</b></span>-->
        <!--          </a>-->
        <!--        </li>-->
 
                        
        <!--            </ul>-->
        <!--          </div>-->
        <!--        </li>-->
                
                
                
                
                
                
                
                
        <!--    </ul>-->
        <!--  </div>-->
        <!--</li>-->
        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards420" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-list"></i>
            <span><b>Fleet Management</b></span></a>
          <div class="collapse" id="navbar-dashboards420" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
            <ul class="nav ">
                
               <!-- <li class="nav-item">-->
               <!--           <a href="#" class="nav-link pl-5">-->
               <!--             <span class="sidenav-normal" style="margin-left: -18px"><b style="color:white">Misc.</b></span>-->
               <!--           </a>-->
               <!--</li>-->
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards440" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Fuel</b></span></a>
                  <div class="collapse" id="navbar-dashboards440" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards470" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Diesel</b></span></a>
                          <div class="collapse" id="navbar-dashboards470" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="odo_meter_opening.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Diesel Opening Balance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="filling_station.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Filling Station Detail</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="odo_meter_purchase.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Diesel Purchase</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="vehicle_opening_reading" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Vehicle Odo Meter  <span style="margin-left:5px">(Opening Reading)</span></b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="odo_meter_sale.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Odo Meter Filling</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="diesel_expense_new.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Manual Filling with Order</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="manual_diesel.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Manual Filling</b></span>
                                  </a>
                                </li>
                                
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a href="#" class="nav-link">
                            <span class="sidenav-normal">
                              <center><b id="report" style="color:white;"><u style="font-size: 14px">Report(s)</u></b></center>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="manual_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style="">
                                <b style="color:white;">Manual Filling with Order</b>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="manual_diesel_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Manual Filling</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="filling_station_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Filling Station Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="odo_purchase_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Diesel Purchase</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="odo_sale_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Odo Meter Filling</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="odo_stock_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Fuel Ledger</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="new_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Vehicle Avg. Report</b></span>
                          </a>
                        </li>
                        
                        <!--<li class="nav-item">-->
                        <!--  <a href="lubricant.php" class="nav-link pl-5">-->
                        <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Lubricant</b></span>-->
                        <!--  </a>-->
                        <!--</li>-->
                       
                    </ul>
                  </div>
                </li>
 
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards4400" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Documents</b></span></a>
                    
                  <div class="collapse" id="navbar-dashboards4400" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4700" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Registration</b></span></a>
                          <div class="collapse" id="navbar-dashboards4700" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="vehicle_company.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Make</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="vehicle_size.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Size</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="vehicle_route.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Route</b></span>
                          </a>
                        </li>
                <li class="nav-item">
                  <a href="vehicle_registration.php" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Registration</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link pl-5">
                    <span class="sidenav-normal">
                      <center><b id="report" style="color:white; margin-left:-50px; "><u style="font-size: 16px">Report(s)</u></b></center>
                    </span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="prints/vehicle_company_report.php" target="_blank" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicle Make</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="prints/vehicle_size_report.php" target="_blank" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicle Size</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="prints/vehicle_registrations_report.php" target="_blank" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicles</b></span>
                  </a>
                </li>
                            </ul>
                          </div>
                        </li>
                       <li class="nav-item">
                          <a href="token_tax.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Token Tax</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="fitness_certificate.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Fitness Certificate</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="route_permit.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Route Permit</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="emission_test.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Emission Test</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="vehicle_challan.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Challan</b></span>
                          </a>
                        </li>
                        
                        
                        <li class="nav-item">
                          <a href="#" class="nav-link">
                            <span class="sidenav-normal">
                              <center><b id="report" style="color:white;"><u style="font-size: 14px">Report(s)</u></b></center>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="challan_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Challan</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="token_tax_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Token Tax Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="fitness_certificate_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Fitness Certificate Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="route_permit_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Route Permit Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="emission_test_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Emission Test Report</b></span>
                          </a>
                        </li>
                        
                        
                        
                        
                        
                        
                    </ul>
                  </div>
                </li>
               <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards4401" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Repair/Maintenance</b></span></a>
                    
                  <div class="collapse" id="navbar-dashboards4401" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4402" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Inhouse</b></span></a>
                          <div class="collapse" id="navbar-dashboards4402" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="inhouse_maintenance.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Maintenance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="inhouse_mechanics.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Mechanics</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4403" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Outsource</b></span></a>
                          <div class="collapse" id="navbar-dashboards4403" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="outsource_maintenance.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Maintenance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="outsource_vendor.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4404" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Material Management</b></span></a>
                          <div class="collapse" id="navbar-dashboards4404" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="product_category.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Material Category</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="product_register.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Material Register</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4405" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Purchase Management</b></span></a>
                          <div class="collapse" id="navbar-dashboards4405" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="purchase_vendor" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor Register</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="purchase_register.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Purchase Register</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4406" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Stock Issue</b></span></a>
                          <div class="collapse" id="navbar-dashboards4406" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <!--<li class="nav-item">-->
                                <!--  <a href="issue_vendor" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor Register</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
                                <li class="nav-item">
                                  <a href="issue_register.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Issue Register</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4407" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Stock Management</b></span></a>
                          <div class="collapse" id="navbar-dashboards4407" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="product_opening_stock.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Product Opening Balance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="prints/stock_register_report.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Stock Report</b></span>
                                  </a>
                                </li>
                                <!--<li class="nav-item">-->
                                <!--  <a href="stock_home" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Purchase Inv</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a href="scrab_sale.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Scrap Sale</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="#" class="nav-link">
                            <span class="sidenav-normal">
                              <center><b id="report" style="color:white;"><u style="font-size: 14px">Report(s)</u></b></center>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="inhouse_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Inhouse Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="outsource_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Outsource Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="scrap_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Scrap Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="purchase_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Purchase</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="sale_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Sale</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="available_stock_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Available Stock</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="product_ledger_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Product Ledger</b></span>
                          </a>
                        </li>
                    </ul>
                  </div>
                </li>
                <!--<li class="nav-item ml-3 pl-3">-->
                <!--  <a href="new_stock_report.php" target="_self" class="nav-link">-->
                <!--    <span class="sidenav-normal" style=""><b style="color:white">Stock</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                
                
                
                
                
                
                
                
                
                
                
            </ul>
          </div>
        </li>
        <?php  } ?>
  <?php
      if($_SESSION['acc_level']=='8' || $_SESSION['acc_level']=='7' ){
      ?>
        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards4200" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-list"></i>
            <span><b>Source & Dest.</b></span></a>
          <div class="collapse" id="navbar-dashboards4200" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
            <ul class="nav ">
                        <li class="nav-item">
                          <a href="sending_location.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px;"><b style="color:white">Sending Location(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="receiving_location.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Receiving Location(s)</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="city_order_management.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">City</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Indirect S & D</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="haulage_source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Haulage S & D</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="direct_source_destination.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Direct S & D</b></span>
                          </a>
                        </li>
   
                    </ul>
                  </div>
                </li>
     

        <li class="nav-item">
          <a class="nav-link" href="#navbar-dashboards420" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards">
            <i class="fas fa-fw fa-list"></i>
            <span><b>Fleet Management</b></span></a>
          <div class="collapse" id="navbar-dashboards420" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
            <ul class="nav ">
                
               <!-- <li class="nav-item">-->
               <!--           <a href="#" class="nav-link pl-5">-->
               <!--             <span class="sidenav-normal" style="margin-left: -18px"><b style="color:white">Misc.</b></span>-->
               <!--           </a>-->
               <!--</li>-->
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards440" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Fuel</b></span></a>
                  <div class="collapse" id="navbar-dashboards440" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards470" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Diesel</b></span></a>
                          <div class="collapse" id="navbar-dashboards470" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="odo_meter_opening.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Diesel Opening Balance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="filling_station.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Filling Station Detail</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="odo_meter_purchase.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Diesel Purchase</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="vehicle_opening_reading" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Vehicle Odo Meter  <span style="margin-left:5px">(Opening Reading)</span></b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="odo_meter_sale.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Odo Meter Filling</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="diesel_expense_new.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Manual Filling with Order</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="manual_diesel.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: 5px"><b style="color:white">Manual Filling</b></span>
                                  </a>
                                </li>
                                
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a href="#" class="nav-link">
                            <span class="sidenav-normal">
                              <center><b id="report" style="color:white;"><u style="font-size: 14px">Report(s)</u></b></center>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="manual_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style="">
                                <b style="color:white;">Manual Filling with Order</b>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="manual_diesel_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Manual Filling</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="filling_station_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Filling Station Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="odo_purchase_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Diesel Purchase</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="odo_sale_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Odo Meter Filling</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="odo_stock_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Fuel Ledger</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="new_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Vehicle Avg. Report</b></span>
                          </a>
                        </li>
                        
                        <!--<li class="nav-item">-->
                        <!--  <a href="lubricant.php" class="nav-link pl-5">-->
                        <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Lubricant</b></span>-->
                        <!--  </a>-->
                        <!--</li>-->
                       
                    </ul>
                  </div>
                </li>
 
                <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards4400" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Documents</b></span></a>
                    
                  <div class="collapse" id="navbar-dashboards4400" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4700" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Registration</b></span></a>
                          <div class="collapse" id="navbar-dashboards4700" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a href="vehicle_company.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Make</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="vehicle_size.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Size</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="vehicle_route.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Route</b></span>
                          </a>
                        </li>
                <li class="nav-item">
                  <a href="vehicle_registration.php" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vehicle Registration</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link pl-5">
                    <span class="sidenav-normal">
                      <center><b id="report" style="color:white; margin-left:-50px; "><u style="font-size: 16px">Report(s)</u></b></center>
                    </span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="prints/vehicle_company_report.php" target="_blank" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicle Make</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="prints/vehicle_size_report.php" target="_blank" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicle Size</b></span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="prints/vehicle_registrations_report.php" target="_blank" class="nav-link pl-5">
                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">List of Vehicles</b></span>
                  </a>
                </li>
                            </ul>
                          </div>
                        </li>
                       <li class="nav-item">
                          <a href="token_tax.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Token Tax</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="fitness_certificate.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Fitness Certificate</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="route_permit.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Route Permit</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="emission_test.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Emission Test</b></span>
                          </a>
                        </li>
                       <li class="nav-item">
                          <a href="vehicle_challan.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Challan</b></span>
                          </a>
                        </li>
                        
                        
                        <li class="nav-item">
                          <a href="#" class="nav-link">
                            <span class="sidenav-normal">
                              <center><b id="report" style="color:white;"><u style="font-size: 14px">Report(s)</u></b></center>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="challan_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Challan</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="token_tax_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Token Tax Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="fitness_certificate_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Fitness Certificate Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="route_permit_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Route Permit Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="emission_test_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Emission Test Report</b></span>
                          </a>
                        </li>
                        
                        
                        
                        
                        
                        
                    </ul>
                  </div>
                </li>
               <li class="nav-item">
                  <a class="nav-link" href="#navbar-dashboards4401" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:30px;">
                    <span><b>Repair/Maintenance</b></span></a>
                    
                  <div class="collapse" id="navbar-dashboards4401" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                    <ul class="nav " style="width:100%;">
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4402" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Inhouse</b></span></a>
                          <div class="collapse" id="navbar-dashboards4402" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="inhouse_maintenance.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Maintenance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="inhouse_mechanics.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Mechanics</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4403" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Outsource</b></span></a>
                          <div class="collapse" id="navbar-dashboards4403" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="outsource_maintenance.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Maintenance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="outsource_vendor.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4404" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Material Management</b></span></a>
                          <div class="collapse" id="navbar-dashboards4404" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="product_category.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Material Category</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="product_register.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Material Register</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4405" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Purchase Management</b></span></a>
                          <div class="collapse" id="navbar-dashboards4405" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="purchase_vendor" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor Register</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="purchase_register.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Purchase Register</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4406" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Stock Issue</b></span></a>
                          <div class="collapse" id="navbar-dashboards4406" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <!--<li class="nav-item">-->
                                <!--  <a href="issue_vendor" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Vendor Register</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
                                <li class="nav-item">
                                  <a href="issue_register.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Issue Register</b></span>
                                  </a>
                                </li>
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#navbar-dashboards4407" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-dashboards" style="font-size:14px;padding-left:40px;">
                            <span><b style="margin-left:2px">Stock Management</b></span></a>
                          <div class="collapse" id="navbar-dashboards4407" style="background-color: #375dce;margin:0;box-sizing:border-box !important;width:100%">
                            <ul class="nav " style="width:100%;">
                                <li class="nav-item">
                                  <a href="product_opening_stock.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Product Opening Balance</b></span>
                                  </a>
                                </li>
                                <li class="nav-item">
                                  <a href="prints/stock_register_report.php" class="nav-link pl-5">
                                    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Stock Report</b></span>
                                  </a>
                                </li>
                                <!--<li class="nav-item">-->
                                <!--  <a href="stock_home" class="nav-link pl-5">-->
                                <!--    <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Purchase Inv</b></span>-->
                                <!--  </a>-->
                                <!--</li>-->
                            </ul>
                          </div>
                        </li>
                        <li class="nav-item">
                          <a href="scrab_sale.php" class="nav-link pl-5">
                            <span class="sidenav-normal" style="margin-left: -5px"><b style="color:white">Scrap Sale</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="#" class="nav-link">
                            <span class="sidenav-normal">
                              <center><b id="report" style="color:white;"><u style="font-size: 14px">Report(s)</u></b></center>
                            </span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="inhouse_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Inhouse Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="outsource_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Outsource Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="scrap_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Scrap Report</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="purchase_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Purchase</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="sale_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Sale</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="available_stock_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Available Stock</b></span>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="product_ledger_report.php" target="_self" class="nav-link" style="padding-left:40px;">
                            <span class="sidenav-normal" style=""><b style="color:white">Product Ledger</b></span>
                          </a>
                        </li>
                    </ul>
                  </div>
                </li>
                <!--<li class="nav-item ml-3 pl-3">-->
                <!--  <a href="new_stock_report.php" target="_self" class="nav-link">-->
                <!--    <span class="sidenav-normal" style=""><b style="color:white">Stock</b></span>-->
                <!--  </a>-->
                <!--</li>-->
                
                
                
                
                
                
                
                
                
                
                
            </ul>
          </div>
        </li>
        <?php  } ?>
      <li class="nav-item">
        <a class="nav-link" href="logout.php">
          <i class="fas fa-sign-out-alt  fa-fw"></i>
          <span><b>Logout</b></span>
        </a>
      </li>

      <hr class="sidebar-divider d-none d-md-block">




    </ul>
    <?php include_once 'topbar.php'; ?>
    <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->

    <script>
    //   event.preventDefault();
    //   localStorage.setItem('aria-expanded', 'true');
    //   localStorage.getItem('aria-expanded');

      function screenSize(x) {
        if (x.matches) {
          document.getElementById("page-top").classList.add("sidebar-toggled");
          document.getElementById("accordionSidebar").classList.add("toggled");

        } else {
          document.getElementById("page-top").classList.remove("sidebar-toggled");
          document.getElementById("accordionSidebar").classList.remove("toggled");

        }
      }

      var x = window.matchMedia("(max-width:500px)")
      screenSize(x);
      x.addListener(screenSize)
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.js"></script>
    <script>
      $(document).bind("contextmenu", function(e) {
        return false;
      });

      document.onkeydown = function(e) {
        if (event.keyCode == 123) {
          return false;
        }
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
          return false;
        }
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
          return false;
        }
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
          return false;
        }
        if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
          return false;
        }
        if (e.ctrlKey && e.keyCode == 'S'.charCodeAt(0)) {
          return false;
        }
      }
      document.addEventListener('keydown', e => {
  if (e.ctrlKey && e.key === 's') {
    // Prevent the Save dialog to open
    e.preventDefault();
    // Place your code here
   document.getElementById("done").click();
  }
});
      document.addEventListener('keydown', e => {
  if (e.ctrlKey && e.key === 'S') {
    // Prevent the Save dialog to open
    e.preventDefault();
    // Place your code here
  document.getElementById("done").click();
  }
});
      $(window).load(function() {
        // Animate loader off screen
        $(".se-pre-con").fadeOut(1500);
      });
      
    </script>