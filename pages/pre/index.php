<?php
include '../includes/connection.php';
include '../includes/sidebar.php';
?>
<style type="text/css">
	.zoom:hover {
		box-shadow: 0 0 0px 0 rgba(0, 0, 0, 0.1);
		transform: translateY(-5px);
		transition: 0.4s ease;
	}
	.heading {
		background-color: #4e73df;
		color: white;
		border: 1px solid #4e73df;
		height: 40px;
		box-shadow: 0px 3px #264296;
		border-bottom-left-radius: 10px;
		border-bottom-right-radius: 10px;
	}
	.heading p {
		padding-top: 6px;
		font-weight: bold;
	}
	.main {
		border: 3px solid #4e73df;
		margin-left: 11px;
		margin-right: -11px;
		border-bottom-left-radius: 20px;
		border-bottom-right-radius: 20px;

		box-shadow: 0px 1px #264296;
		border-top: none;
	}
	@media only screen and (max-width: 500px) {
		.down {
			margin-top: 15px;
		}
	}
</style>
	<div class="row">
				<div class="col-lg-6 col-md-6">
					<!-- Customer record -->
					<a href="stock_limiter.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Stk < Min. Stk</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
											<span id="badge_id">0</span> Record(s)
											</div>
										</div>
										<div class="col-auto">
											<i class="fab fa-product-hunt fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-6 col-md-6">
					<a href="check_bal_result.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Debiters</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												<!--<span id="badge_id_2">0</span> Record(s)-->
											</div>
										</div>
										<div class="col-auto">
											<i class="fas fa-users fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
			</div>
<?php
$date_q = $db->query("SELECT * FROM opening_balance ORDER BY id DESC LIMIT 1")->fetch_assoc();
$date = date("Y-m-d");
if($date > $date_q['cur_date'])
{
    	$credit = 0;
    $debit = 0;
    $total = 0;
	$query = $db->query("SELECT * FROM day_book WHERE e_date='".$date_q['cur_date']."'");
    if ($query->num_rows > 0) {
     
          while ($row_1 = $query->fetch_assoc()) {
              if ($row_1['list_hint'] == 'credit') {
                                                  
                                                  $credit = $credit + $row_1['amount'];
                                                }
              if ($row_1['list_hint'] == 'debit') {
                                                  
                                                  $debit = $debit + $row_1['amount'];
                                                }
          }
          $total =  $credit - $debit;
           $db->query("UPDATE opening_balance SET opening_balance='$total', closing_balance='$total', cur_date='$date' WHERE id = '".$date_q['id']."'");
      }
   
}
if ($_SESSION['acc_level'] == '2') {
?>
	<div class="row main">
		<div class="col-lg-12 col-md-12 col-sm-12 heading">
			<div class="row" style="display:flex">
				<div style="width:80%">
					<p style="margin-left:15px;font-weight: bold"><i class="fas fa-users" style="margin-right: 2px;"></i> Account(s)</p>
				</div>
				<div style="width:20%">
					<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip" onclick="arrow(this)"></span></p>
				</div>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-6 col-md-6">
					<!-- Customer record -->
					<a href="manage_customers.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Customer(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												<?php
												$query = "SELECT COUNT(*) FROM customer_account";
												$result = mysqli_query($db, $query) or die(mysqli_error($db));
												while ($row = mysqli_fetch_array($result)) {
													echo "$row[0]";
												}
												?> Record(s)
											</div>
										</div>
										<div class="col-auto">
											<i class="fas fa-users fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-6 col-md-6">
					<a href="manage_vendors.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Vendor(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												<?php
												$query = "SELECT COUNT(*) FROM vendor_account";
												$result = mysqli_query($db, $query) or die(mysqli_error($db));
												while ($row = mysqli_fetch_array($result)) {
													echo "$row[0]";
												}
												?> Record(s)
											</div>
										</div>
										<div class="col-auto">
											<i class="fas fa-users fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-12 col-md-12">
					<a href="manage_employee.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Whole Sale</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														<?php
														$query = "SELECT COUNT(*) FROM employee_aacount";
														$result = mysqli_query($db, $query) or die(mysqli_error($db));
														while ($row = mysqli_fetch_array($result)) {
															echo "$row[0]";
														}
														?> Record(s)
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
											<i class="fas fa-users fa-2x text-dark-300"></i>
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>
			</div>

		</div>
	</div>

	<br>
	<div class="row main">
		<div class="col-lg-12 col-md-12 col-sm-12 heading">
			<div class="row" style="display:flex">
				<div style="width:80%">
					<p style="margin-left:15px;font-weight: bold"><i class="fas fa-truck-pickup" style="margin-right: 2px;"></i> Loader Information</p>
				</div>
				<div style="width:20%">
					<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip7" onclick="arrow(this)"></span></p>
				</div>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo7" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-6 col-md-6">
					<!-- Customer record -->
					<a href="add_loader.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color:black"><b>Add Loader</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												
											</div>
										</div>
										<div class="col-auto">
											<i class="fas fa-truck-pickup fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-6 col-md-6">
					<a href="manage_loader.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card  shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Manage Loader(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												<?php
												$query = "SELECT COUNT(*) FROM loader";
												$result = mysqli_query($db, $query) or die(mysqli_error($db));
												while ($row = mysqli_fetch_array($result)) {
													echo "$row[0]";
												}
												?> Record(s)
											</div>
										</div>
										<div class="col-auto">
											<i class="fas fa-truck-pickup fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>

			</div>

		</div>
	</div>
	<br>
	<div class="row main">
		<div class="col-lg-12 col-md-12 col-sm-12 heading">
			<div class="row" style="display:flex">
				<div style="width:80%">
					<p style="margin-left:15px;font-weight: bold"><i class="fa fa-money-bill" style="margin-right: 2px;"></i> Loader Receiving</p>
				</div>
				<div style="width:20%">
					<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip8" onclick="arrow(this)"></span></p>
				</div>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo8" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-6 col-md-6">
					<!-- Customer record -->
					<a href="add_loader_rec.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color:black"><b>Add Loader Receiving</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												
											</div>
										</div>
										<div class="col-auto">
											<i class="fa fa-money-bill fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-6 col-md-6">
					<a href="manage_loader_rec.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Manage Loader Receiving</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												<?php
												$query = "SELECT COUNT(*) FROM loader_rec WHERE l_status=0";
												$result = mysqli_query($db, $query) or die(mysqli_error($db));
												while ($row = mysqli_fetch_array($result)) {
													echo "$row[0]";
												}
												?> Record(s)
											</div>
										</div>
										<div class="col-auto">
											<i class="fa fa-money-bill fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>

			</div>

		</div>
	</div>

	
<?php
}
?>
<?php
if ($_SESSION['acc_level'] == '1') {
?>
	<div class="row main">
		<div class="col-lg-12 col-md-12 col-sm-12 heading">
			<div class="row" style="display:flex">
				<div style="width:80%">
					<p style="margin-left:15px;font-weight: bold"><i class="fas fa-users" style="margin-right: 2px;"></i> Account(s)</p>
				</div>
				<div style="width:20%">
					<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip" onclick="arrow(this)"></span></p>
				</div>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-6 col-md-6">
					<!-- Customer record -->
					<a href="manage_customers.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Customer(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												<?php
												$query = "SELECT COUNT(*) FROM customer_account";
												$result = mysqli_query($db, $query) or die(mysqli_error($db));
												while ($row = mysqli_fetch_array($result)) {
													echo "$row[0]";
												}
												?> Record(s)
											</div>
										</div>
										<div class="col-auto">
											<i class="fas fa-users fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-6 col-md-6">
					<a href="manage_vendors.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Vendor(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												<?php
												$query = "SELECT COUNT(*) FROM vendor_account";
												$result = mysqli_query($db, $query) or die(mysqli_error($db));
												while ($row = mysqli_fetch_array($result)) {
													echo "$row[0]";
												}
												?> Record(s)
											</div>
										</div>
										<div class="col-auto">
											<i class="fas fa-users fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>

				<div class="col-lg-6 col-md-6">
					<a href="manage_misc.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Misc.</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														<?php
														$query = "SELECT COUNT(*) FROM misc_account";
														$result = mysqli_query($db, $query) or die(mysqli_error($db));
														while ($row = mysqli_fetch_array($result)) {
															echo "$row[0]";
														}
														?> Record(s)
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
											<i class="fas fa-users fa-2x text-dark-300"></i>
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>
								<div class="col-lg-6 col-md-6">
					<a href="manage_employee.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Whole Sale</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														<?php
														$query = "SELECT COUNT(*) FROM employee_aacount";
														$result = mysqli_query($db, $query) or die(mysqli_error($db));
														while ($row = mysqli_fetch_array($result)) {
															echo "$row[0]";
														}
														?> Record(s)
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
											<i class="fas fa-users fa-2x text-dark-300"></i>
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>
			</div>

		</div>
	</div>

	<br>
		<div class="row main">
		<div class="col-lg-12 col-md-12 col-sm-12 heading">
			<div class="row" style="display:flex">
				<div style="width:80%">
					<p style="margin-left:15px;font-weight: bold"><i class="fas fa-truck-pickup" style="margin-right: 2px;"></i> Loader Information</p>
				</div>
				<div style="width:20%">
					<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip7" onclick="arrow(this)"></span></p>
				</div>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo7" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-6 col-md-6">
					<!-- Customer record -->
					<a href="add_loader.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color:black"><b>Add Loader</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												
											</div>
										</div>
										<div class="col-auto">
											<i class="fas fa-truck-pickup fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-6 col-md-6">
					<a href="manage_loader.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Manage Loader(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												<?php
												$query = "SELECT COUNT(*) FROM loader";
												$result = mysqli_query($db, $query) or die(mysqli_error($db));
												while ($row = mysqli_fetch_array($result)) {
													echo "$row[0]";
												}
												?> Record(s)
											</div>
										</div>
										<div class="col-auto">
											<i class="fas fa-truck-pickup fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>

			</div>

		</div>
	</div>

	<br>
	<div class="row main">
		<div class="col-lg-12 col-md-12 col-sm-12 heading">
			<div class="row" style="display:flex">
				<div style="width:80%">
					<p style="margin-left:15px;font-weight: bold"><i class="fa fa-money-bill" style="margin-right: 2px;"></i> Loader Receiving</p>
				</div>
				<div style="width:20%">
					<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip8" onclick="arrow(this)"></span></p>
				</div>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo8" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-6 col-md-6">
					<!-- Customer record -->
					<a href="add_loader_rec.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color:black"><b>Add Loader Receiving</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												
											</div>
										</div>
										<div class="col-auto">
											<i class="fa fa-money-bill fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-6 col-md-6">
					<a href="manage_loader_rec.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Manage Loader Receiving</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												<?php
												$query = "SELECT COUNT(*) FROM loader_rec WHERE l_status=0";
												$result = mysqli_query($db, $query) or die(mysqli_error($db));
												while ($row = mysqli_fetch_array($result)) {
													echo "$row[0]";
												}
												?> Record(s)
											</div>
										</div>
										<div class="col-auto">
											<i class="fa fa-money-bill fa-2x text-dark-300"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>

			</div>

		</div>
	</div>

	<br>
<?php
}
?>

<div class="row ">
	<?php
	if ($_SESSION['acc_level'] == '1') {
	?>
		<div class="col-lg-6 col-md-6 col-sm-12  ">
			<div class="row main shadow">
				<div class="col-lg-12 col-md-12 col-sm-12 heading">
					<div class="row" style="display:flex">
						<div style="width:80%">
							<p style="margin-left:15px;font-weight: bold"><i class="fas fa-fw fa-users" style="margin-right: 2px;"></i> User(s)</p>
						</div>
						<div style="width:20%">
							<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip3" onclick="arrow(this)"></span></p>
						</div>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12" id="demoo3" style="margin-top:20px">
					<div class="row">
						<div class="col-lg-12 col-md-12">

							<a href="user_registration.php" style="text-decoration: none">
								<div class="col-lg-12 col-md-12 mb-3 zoom">
									<div class="card shadow h-100 py-2">
										<div class="card-body">
											<div class="row no-gutters align-items-center">
												<div class="col mr-0">
													<div class="text-xs font-weight-bold text-dark text-uppercase mb-1"><b style="color: black">User Registration</b></div>
													<div class="h6 mb-0 font-weight-bold text-gray-800">

													</div>
												</div>
												<div class="col-auto">
													<i class="fas fa-user fa-2x text-dark-300"></i>
												</div>
											</div>
										</div>
									</div>
								</div>
							</a>
						</div>
						<div class="col-lg-12 col-md-12">
							<a href="manage_users.php" style="text-decoration: none">
								<div class="col-md-12 mb-3 zoom">
									<div class="card shadow h-100 py-2">
										<div class="card-body">
											<div class="row no-gutters align-items-center">
												<div class="col mr-0">
													<div class="text-xs font-weight-bold text-dark text-uppercase mb-1"><b style="color: black">Manage User(s)</b></div>
													<div class="h6 mb-0 font-weight-bold text-gray-800">
														<?php
														$query = "SELECT COUNT(*) FROM users";
														$result = mysqli_query($db, $query) or die(mysqli_error($db));
														while ($row = mysqli_fetch_array($result)) {
															echo "$row[0]";
														}
														?> Record(s)
													</div>
												</div>
												<div class="col-auto">
													<i class="fas fa-users fa-2x text-dark-300"></i>
												</div>
											</div>
										</div>
									</div>
								</div>
							</a>
						</div>


					</div>

				</div>
			</div>
		</div>
	<?php
	}
	?>
	<?php
	if ($_SESSION['acc_level'] == '3' || $_SESSION['acc_level'] == '1') {
	?>
		<div class="col-lg-6 col-md-6 col-sm-12 down">
			<div class="row main shadow">
				<div class="col-lg-12 col-md-12 col-sm-12 heading">
					<div class="row" style="display:flex">
						<div style="width:80%">
							<p style="margin-left:15px;font-weight: bold"><i class="fas fa-fw fa-file-invoice" style="margin-right: 2px;"></i> Products</p>
						</div>
						<div style="width:20%">
							<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip4" onclick="arrow(this)"></span></p>
						</div>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12" id="demoo4" style="margin-top:20px">
					<div class="row">
						<div class="col-lg-12 col-md-12">
							<a href="add_product.php" style="text-decoration: none">
								<div class="col-lg-12 col-md-12 mb-3 zoom">
									<div class="card shadow h-100 py-2">
										<div class="card-body">
											<div class="row no-gutters align-items-center">
												<div class="col mr-0">
													<div class="text-xs font-weight-bold text-dark text-uppercase mb-1"><b style="color: black">Add Product(s)</b></div>
													<div class="h6 mb-0 font-weight-bold text-gray-800">
													</div>
												</div>
												<div class="col-auto">
													<i class="fab fa-product-hunt fa-2x text-dark-300"></i>
												</div>
											</div>
										</div>
									</div>
								</div>
							</a>
						</div>
						<div class="col-lg-12 col-md-12">
							<a href="manage_product.php" style="text-decoration: none">
								<div class="col-md-12 mb-3 zoom">
									<div class="card shadow h-100 py-2">
										<div class="card-body">
											<div class="row no-gutters align-items-center">
												<div class="col mr-0">
													<div class="text-xs font-weight-bold text-dark text-uppercase mb-1"><b style="color: black">Manage Products</b></div>
													<div class="h6 mb-0 font-weight-bold text-gray-800">
														<?php
														$query = "SELECT COUNT(*) FROM products";
														$result = mysqli_query($db, $query) or die(mysqli_error($db));
														while ($row = mysqli_fetch_array($result)) {
															echo "$row[0]";
														}
														?> Record(s)
													</div>
												</div>
												<div class="col-auto">
													<i class="fab fa-product-hunt fa-2x text-dark-300"></i>
												</div>
											</div>
										</div>
									</div>
								</div>
							</a>
						</div>


					</div>

				</div>
			</div>
		</div>
	<?php
	}
	?>
</div>
<br>
<?php
if ($_SESSION['acc_level'] == '1' || $_SESSION['acc_level'] == '2') {
?>
	<div class="row">
		<div class="col-lg-6 col-md-6 col-sm-12  ">
			<div class="row main shadow">
				<div class="col-lg-12 col-md-12 col-sm-12 heading">
					<div class="row" style="display:flex">
						<div style="width:80%">
							<p style="margin-left:15px;font-weight: bold"><i class="fas fa-fw fa-file-invoice" style="margin-right: 2px;"></i> Purchase Inv.</p>
						</div>
						<div style="width:20%">
							<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip5" onclick="arrow(this)"></span></p>
						</div>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12" id="demoo5" style="margin-top:20px">
					<div class="row">
						<div class="col-lg-12 col-md-12">
							<!-- Customer record -->
							<a href="purchase_invoice.php" style="text-decoration: none">
								<div class="col-lg-12 col-md-12 mb-3 zoom">
									<div class="card  shadow h-100 py-2">
										<div class="card-body">
											<div class="row no-gutters align-items-center">
												<div class="col mr-0">
													<div class="text-xs font-weight-bold text-dark text-uppercase mb-1"><b style="color: black">Add Purchase Invoice(s)</b></div>
													<div class="h6 mb-0 font-weight-bold text-gray-800">

													</div>
												</div>
												<div class="col-auto">
													<i class="fas fa-book fa-2x text-dark-300"></i>
												</div>
											</div>
										</div>
									</div>
								</div>
							</a>
						</div>
						<div class="col-lg-12 col-md-12">
							<a href="manage_purchase_lists.php" style="text-decoration: none">
								<div class="col-md-12 mb-3 zoom">
									<div class="card shadow h-100 py-2">
										<div class="card-body">
											<div class="row no-gutters align-items-center">
												<div class="col mr-0">
													<div class="text-xs font-weight-bold  text-dark text-uppercase mb-1"><b style="color: black">Post Purchase Invoice(s)</b></div>
													<div class="h6 mb-0 font-weight-bold text-gray-800">
														<?php
														$query = "SELECT COUNT(*) FROM purchase_invoices WHERE status='1'";
														$result = mysqli_query($db, $query) or die(mysqli_error($db));
														while ($row = mysqli_fetch_array($result)) {
															echo "$row[0]";
														}
														?> Record(s)
													</div>
												</div>
												<div class="col-auto">
													<i class="fas fa-book fa-2x text-dark-300"></i>
												</div>
											</div>
										</div>
									</div>
								</div>
							</a>
						</div>
						<!--<div class="col-lg-12 col-md-12">-->
						<!--	<a href="manage_unpost_purchase_list.php" style="text-decoration: none">-->
						<!--		<div class="col-md-12 mb-3 zoom">-->
						<!--			<div class="card shadow h-100 py-2">-->
						<!--				<div class="card-body">-->
						<!--					<div class="row no-gutters align-items-center">-->
						<!--						<div class="col mr-0">-->
						<!--							<div class="text-xs font-weight-bold  text-dark text-uppercase mb-1"><b style="color: black">Unpost Purchase Invoice(s)</b></div>-->
						<!--							<div class="h6 mb-0 font-weight-bold text-gray-800">-->
						<!--							
						<!--							</div>-->
						<!--						</div>-->
						<!--						<div class="col-auto">-->
						<!--							<i class="fas fa-book fa-2x text-dark-300"></i>-->
						<!--						</div>-->
						<!--					</div>-->
						<!--				</div>-->
						<!--			</div>-->
						<!--		</div>-->
						<!--	</a>-->
						<!--</div>-->


					</div>

				</div>
			</div>
		</div>
		<div class="col-lg-6 col-md-6 col-sm-12 down">
			<div class="row main shadow">
				<div class="col-lg-12 col-md-12 col-sm-12 heading">
					<div class="row" style="display:flex">
						<div style="width:80%">
							<p style="margin-left:15px;font-weight: bold"><i class="fas fa-fw fa-file-invoice" style="margin-right: 2px;"></i> Sale Inv.</p>
						</div>
						<div style="width:20%">
							<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip6" onclick="arrow(this)"></span></p>
						</div>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12" id="demoo6" style="margin-top:20px">
					<div class="row">
						<div class="col-lg-12 col-md-12">
							<a href="sale_invoice.php" style="text-decoration: none">
								<div class="col-lg-12 col-md-12 mb-3 zoom">
									<div class="card shadow h-100 py-2">
										<div class="card-body">
											<div class="row no-gutters align-items-center">
												<div class="col mr-0">
													<div class="text-xs font-weight-bold text-dark text-uppercase mb-1"><b style="color: black">Add Sale Invoice(s)</b></div>
													<div class="h6 mb-0 font-weight-bold text-gray-800">
													</div>
												</div>
												<div class="col-auto">
													<i class="fas fa-book fa-2x text-dark-300"></i>
												</div>
											</div>
										</div>
									</div>
								</div>
							</a>
						</div>
						<div class="col-lg-12 col-md-12">
							<a href="manage_sale_lists.php" style="text-decoration: none">
								<div class="col-md-12 mb-3 zoom">
									<div class="card shadow h-100 py-2">
										<div class="card-body">
											<div class="row no-gutters align-items-center">
												<div class="col mr-0">
													<div class="text-xs font-weight-bold text-dark text-uppercase mb-1"><b style="color: black">Post Sale Invoice(s)</b></div>
													<div class="h6 mb-0 font-weight-bold text-gray-800">
														<?php
														$query = "SELECT COUNT(*) FROM sale_invoices WHERE status='1'";
														$result = mysqli_query($db, $query) or die(mysqli_error($db));
														while ($row = mysqli_fetch_array($result)) {
															echo "$row[0]";
														}
														?> Record(s)
													</div>
												</div>
												<div class="col-auto">
													<i class="fas fa-book fa-2x text-dark-300"></i>
												</div>
											</div>
										</div>
									</div>
								</div>
							</a>
						</div>
						<!--<div class="col-lg-12 col-md-12">-->
						<!--	<a href="manage_unpost_sale_list.php" style="text-decoration: none">-->
						<!--		<div class="col-md-12 mb-3 zoom">-->
						<!--			<div class="card shadow h-100 py-2">-->
						<!--				<div class="card-body">-->
						<!--					<div class="row no-gutters align-items-center">-->
						<!--						<div class="col mr-0">-->
						<!--							<div class="text-xs font-weight-bold text-dark text-uppercase mb-1"><b style="color: black">Unpost Sale Invoice(s)</b></div>-->
						<!--							<div class="h6 mb-0 font-weight-bold text-gray-800">-->
						<!--							
						<!--							</div>-->
						<!--						</div>-->
						<!--						<div class="col-auto">-->
						<!--							<i class="fas fa-book fa-2x text-dark-300"></i>-->
						<!--						</div>-->
						<!--					</div>-->
						<!--				</div>-->
						<!--			</div>-->
						<!--		</div>-->
						<!--	</a>-->
						<!--</div>-->


					</div>

				</div>
			</div>
		</div>
	</div>
	<br>
	<div class="row">
		<div class="col-lg-12 col-md-12 col-sm-12">
			<div class="row main shadow">
				<div class="col-lg-12 col-md-12 col-sm-12 heading">
					<div class="row" style="display:flex">
						<div style="width:80%">
							<p style="margin-left:15px;font-weight: bold"><i class="fas fa-fw fa-file-invoice" style="margin-right: 2px;"></i> Return Inv.</p>
						</div>
						<div style="width:20%">
							<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip5" onclick="arrow(this)"></span></p>
						</div>
					</div>
				</div>
				<div class="col-lg-12 col-md-4 col-sm-12" id="demoo5" style="margin-top:20px">
					<div class="row">
						<div class="col-lg-6 col-md-6">
							<!-- Customer record -->
							<a href="return_invoice.php" style="text-decoration: none">
								<div class="col-lg-12 col-md-12 mb-3 zoom">
									<div class="card  shadow h-100 py-2">
										<div class="card-body">
											<div class="row no-gutters align-items-center">
												<div class="col mr-0">
													<div class="text-xs font-weight-bold text-dark text-uppercase mb-1"><b style="color: black">Add Return Invoice(s)</b></div>
													<div class="h6 mb-0 font-weight-bold text-gray-800">

													</div>
												</div>
												<div class="col-auto">
													<i class="fas fa-book fa-2x text-dark-300"></i>
												</div>
											</div>
										</div>
									</div>
								</div>
							</a>
						</div>
						<div class="col-lg-6 col-md-6">
							<a href="manage_return_list.php" style="text-decoration: none">
								<div class="col-md-12 mb-3 zoom">
									<div class="card shadow h-100 py-2">
										<div class="card-body">
											<div class="row no-gutters align-items-center">
												<div class="col mr-0">
													<div class="text-xs font-weight-bold  text-dark text-uppercase mb-1"><b style="color: black">Post Return Invoice(s)</b></div>
													<div class="h6 mb-0 font-weight-bold text-gray-800">
														<?php
														$query = "SELECT COUNT(*) FROM return_invoices WHERE status='1'";
														$result = mysqli_query($db, $query) or die(mysqli_error($db));
														while ($row = mysqli_fetch_array($result)) {
															echo "$row[0]";
														}
														?> Record(s)
													</div>
												</div>
												<div class="col-auto">
													<i class="fas fa-book fa-2x text-dark-300"></i>
												</div>
											</div>
										</div>
									</div>
								</div>
							</a>
						</div>
						<!--<div class="col-lg-4 col-md-12">-->
						<!--	<a href="manage_unpost_return_list.php" style="text-decoration: none">-->
						<!--		<div class="col-md-12 mb-3 zoom">-->
						<!--			<div class="card shadow h-100 py-2">-->
						<!--				<div class="card-body">-->
						<!--					<div class="row no-gutters align-items-center">-->
						<!--						<div class="col mr-0">-->
						<!--							<div class="text-xs font-weight-bold  text-dark text-uppercase mb-1"><b style="color: black">Unpost Return Invoice(s)</b></div>-->
						<!--							<div class="h6 mb-0 font-weight-bold text-gray-800">-->
						<!--							
						<!--							</div>-->
						<!--						</div>-->
						<!--						<div class="col-auto">-->
						<!--							<i class="fas fa-book fa-2x text-dark-300"></i>-->
						<!--						</div>-->
						<!--					</div>-->
						<!--				</div>-->
						<!--			</div>-->
						<!--		</div>-->
						<!--	</a>-->
						<!--</div>-->


					</div>

				</div>
			</div>
		</div>

	</div>
<?php
}
?>
<?php
include '../includes/footer.php';
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>

	$(document).ready(function() {
	  
		$("#main-flip").click(function() {
			$("#demoo").slideToggle("slow");
		});
		$("#main-flip1").click(function() {
			$("#demoo1").slideToggle("slow");
		});
		$("#main-flip2").click(function() {
			$("#demoo2").slideToggle("slow");
		});
		$("#main-flip3").click(function() {
			$("#demoo3").slideToggle("slow");
		});
		$("#main-flip4").click(function() {
			$("#demoo4").slideToggle("slow");
		});
		$("#main-flip5").click(function() {
			$("#demoo5").slideToggle("slow");
		});
		$("#main-flip6").click(function() {
			$("#demoo6").slideToggle("slow");
		});
		$("#main-flip7").click(function() {
			$("#demoo7").slideToggle("slow");
		});
		$("#main-flip8").click(function() {
			$("#demoo8").slideToggle("slow");
		});
	});

	function arrow(e) {

		if (e.classList.contains("fa-angle-down")) {
			e.classList.remove("fa-angle-down");
			e.classList.add("fa-angle-up");
		} else {
			e.classList.remove("fa-angle-up");
			e.classList.add("fa-angle-down");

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
              
                 document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }

                 //cal_noti_check();
    // function cal_noti_check()
    //     {
    // var cal_noti = "check_balance";
    //     $.ajax({
    //       url: 'check_balance.php',
    //       type: 'post',
    //       data: {
    //         check_balance : cal_noti
    //       },
    //       success: function(data) {
              
                 
    //               document.getElementById("badge_id_2").innerHTML = '<b>'+data+'</b>';

    //       }
    //     });
            
    //     }

</script>