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
		.heading1 {
		background-color: #4e73df;
		color: white;
		margin-top:10px;
		margin-left:0px;
		margin-right:25px;
		border: 1px solid #4e73df;
		height: 40px;
		border-radius:10px;
		box-shadow: 0px 3px #4e73df;
		border-bottom-left-radius: 10px;
		border-bottom-right-radius:10px;
	}
	.main {
		border: 3px solid #4e73df;
		margin-left: 05px;
		margin-right: 0px;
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

<?php
if ($_SESSION['acc_level'] == '6') {
?>
		<div class="row main">
		<div class="col-lg-12 col-md-12 col-sm-12 heading">
			<div class="row" style="display:flex">
				<div style="width:80%">
					<p style="margin-left:15px;font-weight: bold"><i class="fas fa-list" style="margin-right: 2px;"></i> Payroll</p>
				</div>
				<div style="width:20%">
					<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip" onclick="arrow(this)"></span></p>
				</div>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="employee.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Employee</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<a href="reg_branch.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>City</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>

							<div class="col-lg-4 col-md-4">
					<a href="departments.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Departments</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>

							<div class="col-lg-4 col-md-4">
					<a href="designation.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Designation</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
											
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>
							<div class="col-lg-4 col-md-4">
					<a href="attendance.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Attendance</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
											
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>

							<div class="col-lg-4 col-md-4">
					<a href="overtime.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Other Incentives</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
										
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>

							<div class="col-lg-4 col-md-4">
					<a href="advances_form.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Advances</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
										
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>
							<div class="col-lg-4 col-md-4">
					<a href="advances_return_form.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Advances Deduction</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
										
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>
							<div class="col-lg-4 col-md-4">
					<a href="salary_sheet.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Salary Sheet</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
										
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
if ($_SESSION['acc_level'] == '5') {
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
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="coa.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Chart of Accounts</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<a href="cash_payment.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Cash Payment</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>

							<div class="col-lg-4 col-md-4">
					<a href="cash_received.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Cash Received</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>

							<div class="col-lg-4 col-md-4">
					<a href="bank_payment.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Bank Payment</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
											
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>
							<div class="col-lg-4 col-md-4">
					<a href="bank_received.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Bank Received</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
											
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>

							<div class="col-lg-4 col-md-4">
					<a href="journal_entry.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Journal Entry</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
										
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>

							<div class="col-lg-4 col-md-4">
					<a href="opening_balances_voucher.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Opening Balances</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
										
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
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="coa.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Chart of Accounts</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<a href="cash_payment.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Cash Payment</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
												
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>

							<div class="col-lg-4 col-md-4">
					<a href="cash_received.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Cash Received</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>

							<div class="col-lg-4 col-md-4">
					<a href="bank_payment.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Bank Payment</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
											
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>
							<div class="col-lg-4 col-md-4">
					<a href="bank_received.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Bank Received</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
											
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>

							<div class="col-lg-4 col-md-4">
					<a href="journal_entry.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Journal Entry</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
										
										</div>

									</div>
								</div>
							</div>
						</div>
					</a>

				</div>

							<div class="col-lg-4 col-md-4">
					<a href="opening_balances_voucher.php" style="text-decoration: none">
						<div class="col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">

										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Opening Balances</b></div>
											<div class="row no-gutters align-items-center">
												<div class="col-auto">
													<div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
														
													</div>
												</div>
											</div>
										</div>

										<div class="col-auto">
										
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
if ($_SESSION['acc_level'] == '3') {
?>
<div class="row">
				<div class="col-lg-3 col-md-3">
					<!-- Customer record -->
					<a href="unconfirmed_shipment.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Unconfirmed Shipment(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800 text-center" >
							                      <span class="badge bg-primary" style="color:white; font-weight:bold"><?php
							                 $query1 = "SELECT * FROM 3pl WHERE received_status!='1' AND confirmation_status='0' AND vehicle_no !='' ORDER BY id DESC";
                                        $exe1 = $db->query($query1);
                                            $num1 = 0;
            while($row = $exe1->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num1++;
                    
                }
            }
                                          $query2 = "SELECT * FROM haulage WHERE received_status!='1' AND confirmation_status='0' AND vehicle_no !='' ORDER BY id DESC";
                                          $exe2 = $db->query($query2);
                                            $num2 = 0;
            while($row1 = $exe2->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row1['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num2++;
                    
                }
            }
                                          $quer3 = "SELECT * FROM direct_outload WHERE received_status!='1' AND confirmation_status='0' AND vehicle_no !='' ORDER BY id DESC";
                                          $exe3 = $db->query($quer3);
                                            $num3 = 0;
            while($row2 = $exe3->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row2['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num3++;
                    
                }
            }
                                        echo $num1 + $num2 + $num3;
							                      ?></span>
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-3">
					<!-- Customer record -->
					<a href="confirmed_shipment.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Confirmed Shipment(s)</b></div>
			                           <div class="h6 mb-0 font-weight-bold text-gray-800 text-center" >
							                      <span class="badge bg-primary" style="color:white; font-weight:bold"><?php
                                          $query1 = "SELECT * FROM 3pl WHERE received_status!='1' AND confirmation_status='1' AND vehicle_no !='' ORDER BY id DESC";
                                          $exe1 = $db->query($query1);
                                                                                $num = 0;
            while($row = $exe1->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num++;
                    
                }
            }
                                          $query2 = "SELECT * FROM haulage WHERE received_status!='1' AND confirmation_status='1' AND vehicle_no !='' ORDER BY id DESC";
                                          $exe2 = $db->query($query2);
$num1 = 0;
            while($row1 = $exe2->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row1['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num1++;
                    
                }
            }
                                          $quer3 = "SELECT * FROM direct_outload WHERE received_status!='1' AND confirmation_status='1' AND vehicle_no !='' ORDER BY id DESC";
                                          $exe3 = $db->query($quer3);
$num2 = 0;
            while($row2 = $exe3->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row2['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num2++;
                    
                }
            }
                                     echo $num + $num1 + $num2;
							                      ?></span>
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-3">
					<!-- Customer record -->
					<a href="unreceived_shipment.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Unreceived Shipment(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800 text-center">
											    <span class="badge bg-primary" style="color:white; font-weight:bold"><?php 
											$query1 = "SELECT * FROM 3pl WHERE received_status!='1' AND confirmation_status='1' AND vehicle_no!='' ORDER BY id DESC";
                                          $exe1 = $db->query($query1);
                                          $num = 0;
            while($row = $exe1->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num++;
                    
                }
            }
                                          $query2 = "SELECT * FROM haulage WHERE received_status!='1' AND confirmation_status='1' AND vehicle_no!='' ORDER BY id DESC";
                                          $exe2 = $db->query($query2);
            $num1 = 0;
            while($row1 = $exe2->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row1['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num1++;
                    
                }
            }
                                          $quer3 = "SELECT * FROM direct_outload WHERE received_status!='1' AND confirmation_status='1' AND vehicle_no!='' ORDER BY id DESC";
                                          $exe3 = $db->query($quer3);
            $num2 = 0;
            while($row2 = $exe3->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row2['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num2++;
                    
                }
            }
                                		echo $num + $num1 + $num2;					    
											    
											    ?></span>
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-3">
					<!-- Customer record -->
					<a href="received_shipment.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Received Shipment(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800 text-center">
							            <span class="badge bg-primary" style="color:white; font-weight:bold">
							                
							                <?php
          $query1 = "SELECT * FROM 3pl WHERE received_status='1' AND confirmation_status='1' ORDER BY id DESC";
          $exe1 = $db->query($query1);
            $num = 0;
            while($row = $exe1->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num++;
                    
                }
            }
          $query2 = "SELECT * FROM haulage WHERE received_status='1' AND confirmation_status='1' ORDER BY id DESC";
          $exe2 = $db->query($query2);
            $num1 = 0;
            while($row1 = $exe2->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row1['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num1++;
                    
                }
            }
          $quer3 = "SELECT * FROM direct_outload WHERE received_status='1' AND confirmation_status='1' ORDER BY id DESC";
          $exe3 = $db->query($quer3);
            $num2 = 0;
            while($row2 = $exe3->fetch_assoc())
            {
                $v_r1=$db->query("SELECT * FROM vehicle_registration WHERE coa_num='".$row2['vehicle_no']."'")->fetch_assoc();
                if(isset($v_r1)) {
                    $num2++;
                    
                }
            }
                                		echo $num + $num1 + $num2;
							                ?>
							            </span>
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
	</div>
		<div class="row main">
		<div class="col-lg-12 col-md-12 col-sm-12 heading">
			<div class="row" style="display:flex">
				<div style="width:80%">
					<p style="margin-left:15px;font-weight: bold"><i class="fas fa-list" style="margin-right: 2px;"></i> Order Management (Outloads)</p>
				</div>
				<div style="width:20%">
					<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip" onclick="arrow(this)"></span></p>
				</div>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="3pl_outload.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Indirect</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="haulage_outload.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Haulage</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="direct_outload.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Direct</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="return_outload.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Way Bill</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="manage_return_outload.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Inload</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										  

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
if ($_SESSION['acc_level'] == '4') {
?>


		<div class="row main">
		<div class="col-lg-12 col-md-12 col-sm-12 heading">
			<div class="row" style="display:flex">
				<div style="width:80%">
					<p style="margin-left:15px;font-weight: bold"><i class="fas fa-list" style="margin-right: 2px;"></i> Source(s) & Destination(s)</p>
				</div>
				<div style="width:20%">
					<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip" onclick="arrow(this)"></span></p>
				</div>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="sending_location.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Sending Location(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="receiving_location.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Receiving Location(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="city_order_management.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>City</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="source_destination.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Indirect S & D</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="haulage_source_destination.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Haulage S & D</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="direct_source_destination.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Direct S & D</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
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
					<p style="margin-left:15px;font-weight: bold"><i class="fas fa-list" style="margin-right: 2px;"></i> Stock Keeping Units (SKUs)</p>
				</div>
				<div style="width:20%">
					<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip9" onclick="arrow(this)"></span></p>
				</div>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo9" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="pack.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>SKU Pack(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="brand.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>SKU Brand(s)</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="finished_goods.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Finished SKUs</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="direct.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Direct SKUs</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="haulage_source_destination.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Empty SKUs</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="rm.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>RM SKUs</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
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
					<p style="margin-left:15px;font-weight: bold"><i class="fas fa-list" style="margin-right: 2px;"></i> Freight Management</p>
				</div>
				<div style="width:20%">
					<p style="text-align:right;margin-right:15px"><span class="fa fa-angle-down" id="main-flip10" onclick="arrow(this)"></span></p>
				</div>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo10" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="freight_inward_report.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Freight Inward Report</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="freight_outward_report.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Freight Outward Report</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-4 col-md-4">
					<!-- Customer record -->
					<a href="freight_market.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Freight By Market</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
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
if ($_SESSION['acc_level'] == '7' || $_SESSION['acc_level'] == '8') {
?>
		
	    <div class="col-lg-12 col-md-12 col-sm-12 heading1">
			
					<div style="margin-top:10px">
						<p style="margin-left:15px;font-weight: bold"><i class="fas fa-fw fa-list" style="margin-right: 2px;"></i> Source & Dest.</p>
		</div>

		
			</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo" style="margin-top:20px">
			<div class="row">

				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="source_destination.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Indirect S & D</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="haulage_source_destination.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Haulage S & D</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="direct_source_destination.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b style="font-size:11px">Direct S & D</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>

			</div>

		</div>

	    <div class="col-lg-12 col-md-12 col-sm-12 heading1">
			
					<div style="margin-top:10px">
						<p style="margin-left:15px;font-weight: bold"><i class="fas fa-fw fa-gas-pump" style="margin-right: 2px;"></i> Fuel</p>
		</div>

		
			</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="odo_meter_opening.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Diesel Opening Balance</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="filling_station.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Filling Station Detail</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="odo_meter_purchase.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Diesel Purchase</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="vehicle_opening_reading.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b style="font-size:11px">Vehicle Odo Meter Opening</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="odo_meter_sale.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b style="font-size:11px">Odo Meter Filling</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="manual_diesel.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b style="font-size:11px">Manual Filling</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
			</div>

		</div>
		
	    <div class="col-lg-12 col-md-12 col-sm-12 heading1">
			
					<div style="margin-top:10px">
						<p style="margin-left:15px;font-weight: bold"><i class="fas fa-fw fa-file" style="margin-right: 2px;"></i> Document(s)</p>
		</div>

		
			</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo" style="margin-top:20px">
			<div class="row">
	
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="vehicle_registration.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Vehicle Registration</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="token_tax.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Token Tax</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="fitness_certificate.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Fitness Certificate</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="route_permit.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Route Permit</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="emission_test.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Emission Test</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="vehicle_challan.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Challan</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
			</div>

		</div>

	    <div class="col-lg-12 col-md-12 col-sm-12 heading1">
			
					<div style="margin-top:10px">
						<p style="margin-left:15px;font-weight: bold"><i class="fas fa-fw fa-wrench" style="margin-right: 2px;"></i> Repair/Maintenance</p>
		</div>

		
			</div>
		<div class="col-lg-12 col-md-12 col-sm-12" id="demoo" style="margin-top:20px">
			<div class="row">
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="inhouse_maintenance.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Inhouse Maintenance</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="outsource_maintenance.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Outsource Maintenance</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="product_register.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Material Register</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="purchase_register.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Purchase Register</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="issue_register.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Stock Issue</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<div class="col-lg-3 col-md-4">
					<!-- Customer record -->
					<a href="scrab_sale.php" style="text-decoration: none">
						<div class="col-lg-12 col-md-12 mb-3 zoom">
							<div class="card shadow h-100 py-2">
								<div class="card-body">
									<div class="row no-gutters align-items-center">
										<div class="col mr-0">
											<div class="text-xs font-weight-bold text-uppercase mb-1" style="color: black"><b>Scrap Sale</b></div>
											<div class="h6 mb-0 font-weight-bold text-gray-800">
							
											</div>
										</div>
										<div class="col-auto">
										</div>
									</div>
								</div>
							</div>
						</div>
					</a>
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
		$("#main-flip9").click(function() {
			$("#demoo9").slideToggle("slow");
		});
		$("#main-flip10").click(function() {
			$("#demoo10").slideToggle("slow");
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
</script>