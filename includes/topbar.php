
    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column" style="">

      <!-- Main Content -->
      <div id="content" class="content1">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>

          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">
            <!--<li class="nav-item dropdown no-arrow">-->
            <!--  <a class="nav-link" href="stock_limiter.php" role="button">-->
            <!--    <i class="fa fa-bell" style="font-size: 23px; color:#4e73df"></i><span class="badge" id="badge_id" style="background-color:#4e73df; margin-top:-20px; color:white; font-weight:bold">0</span>-->
            <!--  </a>-->
            <!--</li>-->
            <!--   <li class="nav-item dropdown no-arrow">-->
            <!--  <a class="nav-link" href="check_bal_result.php" role="button">-->
            <!--    <i class="fa fa-calendar" style="font-size: 23px; color:#4e73df"></i><span class="badge" id="badge_id_2" style="background-color:#4e73df; margin-top:-20px;margin-left:3px; color:white; font-weight:bold">0</span>-->
            <!--  </a>-->
            <!--</li>-->
            <div class="topbar-divider d-none d-sm-block"></div>
                <?php $id = $_SESSION['MEMBER_ID'];
                $result =  $db->query("SELECT * FROM users WHERE id='$id'")->fetch_assoc();?>
            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="settings" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php  
                
                echo  ucfirst($result['first_name']). ' '.ucfirst($result['last_name']) ;?></span>
                <img class="img-profile rounded-circle"
                <?php
                  if($result['gender']=='Male'){
                    echo 'src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTS0rikanm-OEchWDtCAWQ_s1hQq1nOlQUeJr242AdtgqcdEgm0Dg"';
                  }else{
                    echo 'src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSNngF0RFPjyGl4ybo78-XYxxeap88Nvsyj1_txm6L4eheH8ZBu"';
                  }
                ?> />

              </a>
                <?php 

                $result = $db->query("SELECT * FROM users WHERE id='".$_SESSION['MEMBER_ID']."'")->fetch_assoc();
                          
            ?>

              <!-- Dropdown - User Information -->
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                
                <a class="dropdown-item" href="settings.php">
                  <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                  Settings
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="logout.php" >
                  <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                  Logout
                </a>
              </div>

            </li>

          </ul>

        </nav>
        <!-- End of Topbar -->
          
        <!-- Begin Page Content -->
        <div class="container-fluid">