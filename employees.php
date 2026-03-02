<?php require_once(dirname(__FILE__) . '/config.php'); 
if ( !isset($_SESSION['Admin_ID']) || $_SESSION['Login_Type'] != 'admin' ) {
   	header('location:' . BASE_URL);
} ?>
 
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

	<title>Employees - Payroll</title>

	<link rel="stylesheet" href="<?php echo BASE_URL; ?>bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>plugins/datatables/dataTables.bootstrap.css">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>plugins/datatables/jquery.dataTables_themeroller.css">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>dist/css/AdminLTE.css">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>plugins/datepicker/datepicker3.css">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>dist/css/skins/_all-skins.min.css">

	<!--[if lt IE 9]>
		<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
		<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->
	<style>
		/* ManageModal 4-column layout styles */
#ManageModal .modal-dialog.modal-lg {
    width: 95%;
    max-width: 1100px;
}

#ManageModal .form-control[multiple] {
    min-height: 250px;
    font-size: 13px;
}

#ManageModal #selected_payamount {
    max-height: 250px;
    overflow-y: auto;
}

#ManageModal #selected_payamount input {
    margin-bottom: 5px;
}

#ManageModal #days_worked {
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    border: 2px solid #3c8dbc;
}

#ManageModal .text-success {
    color: #00a65a !important;
}
 
#ManageModal .text-danger {
    color: #dd4b39 !important;
}

#ManageModal .help-block {
    font-size: 11px;
    margin-top: 10px;
    line-height: 1.4;
}

/* Scrollbar for amount inputs */
#selected_payamount::-webkit-scrollbar {
    width: 6px;
}

#selected_payamount::-webkit-scrollbar-track {
    background: #f1f1f1;
}

#selected_payamount::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

#selected_payamount::-webkit-scrollbar-thumb:hover {
    background: #555;
}
	</style>
</head>
<body class="hold-transition skin-blue sidebar-mini">
	<div class="wrapper">
		
		<?php require_once(dirname(__FILE__) . '/partials/topnav.php'); ?>

		<?php require_once(dirname(__FILE__) . '/partials/sidenav.php'); ?>

		<div class="content-wrapper">
			<section class="content-header">
				<h1>
					<?php echo __('Employees'); ?>
				</h1>
				<ol class="breadcrumb">
					<li><a href="<?php echo BASE_URL; ?>"><i class="fa fa-dashboard"></i> <?php echo __('Home'); ?></a></li>
					<li class="active"><?php echo __('Employees'); ?></li>
				</ol>
			</section>

			<section class="content">
				<div class="row">
        			<div class="col-xs-12">
						<div class="box">
							<div class="box-header">
								<h3 class="box-title"><?php echo __('All Employee List'); ?></h3>
									<button type="button" class="btn btn-primary pull-right" data-toggle="modal" data-target="#AddEmpModal">
										<i class="fa fa-plus"></i> <?php echo __('Add Employee'); ?>
									</button>
							</div>
							<div class="box-body">
								<div class="table-responsiove">
									<table id="employees" class="table table-bordered table-striped">
										<thead>
											<tr>
												<th><?php echo __('ID'); ?></th> 
												
												<th><?php echo __('NAME'); ?></th>
												<th><?php echo __('EMAIL'); ?></th>
												<th><?php echo __('CONTACT'); ?></th>
												<th><?php echo __('IDENTITY'); ?></th> 
												<th><?php echo __('DOB'); ?></th>
												<th><?php echo __('JOINING'); ?></th>
												<th><?php echo __('BLOOD'); ?></th>
												<th><?php echo __('EMP TYPE'); ?></th>
												<th width="6%"><?php echo __('ACTION'); ?></th>
											</tr>
										</thead>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>

		

		<div class="modal fade in" id="ManageModal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<h4 class="modal-title text-center"><?php echo __('Add Payheads to Employee'); ?></h4>
			</div>
			<form method="post" role="form" data-toggle="validator" id="assign-payhead-form">
				<div class="modal-body">
					<div class="row">
						<div class="col-sm-3">
							<label for="all_payheads"><?php echo __('List of Pay Heads'); ?></label>
							<button type="button" id="selectHeads" class="btn btn-success btn-xs pull-right">
								<i class="fa fa-arrow-circle-right"></i>
							</button>
							<select class="form-control" id="all_payheads" name="all_payheads[]" multiple size="10"></select>
						</div>
						<div class="col-sm-3">
							<label for="selected_payheads"><?php echo __('Selected Pay Heads'); ?></label>
							<button type="button" id="removeHeads" class="btn btn-danger btn-xs pull-right">
								<i class="fa fa-arrow-circle-left"></i>
							</button>
							<select class="form-control" id="selected_payheads" name="selected_payheads[]" data-error="Pay Heads is required" multiple size="10" required></select>
						</div>
						<div class="col-sm-3">
							<label for="selected_payamount"><?php echo __('HEAD NAME'); ?></label>
							<div id="selected_payamount"></div>
						</div>
						<div class="col-sm-3">
							<label for="days_worked"><?php echo __('Days to Work'); ?></label>
							<input type="number" class="form-control" id="days_worked" name="days_worked" value="30" min="1" max="31" required />
							<div class="help-block with-errors"></div>
							<small class="text-muted">
								<i class="fa fa-info-circle"></i> <?php echo __('Default: 30 days/month'); ?><br>
								<?php echo __('Salary = (Amount / 30) × Days'); ?>
							</small>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<input type="hidden" name="empcode" id="empcode" />
					<button type="submit" name="submit" class="btn btn-primary"><?php echo __('Add Payheads to Employee'); ?></button>
				</div>
			</form>
		</div>
	</div>
</div>

		<div class="modal fade in" id="EditEmpModal" tabindex="-1">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
						<h4 class="modal-title"><?php echo __('Update Employee Details'); ?></h4>
					</div>
					<form method="post" role="form" data-toggle="validator" id="edit-emp-form">
						<div class="modal-body">
							<div class="form-group">
								<div class="row">
									<div class="col-sm-4">
										<label for="emp_code"><?php echo __('Emp. Code'); ?></label>
										<div class="form-control" id="emp_code" id="emp_code"></div>
										<input type="hidden" name="emp_id" id="emp_id" />
									</div>
									<div class="col-sm-4">
										<label for="first_name"><?php echo __('First Name'); ?></label>
										<input type="text" class="form-control" name="first_name" id="first_name" required />
									</div>
									<div class="col-sm-4">
										<label for="last_name"><?php echo __('Last Name'); ?></label>
										<input type="text" class="form-control" name="last_name" id="last_name" required />
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-sm-4">
										<label for="dob"><?php echo __('Emp. DOB (MM/DD/YYYY)'); ?></label>
										<input type="text" class="form-control datepicker" name="dob" id="dob" required />
									</div>
									<div class="col-sm-4">
										<label for="gender"><?php echo __('Gender'); ?></label>
										<select class="form-control" name="gender" id="gender" required>
											<option value=""><?php echo __('Please make a choice'); ?></option>
											<option value="male"><?php echo __('Male'); ?></option>
											<option value="female"><?php echo __('Female'); ?></option>
										</select>
									</div>
									<div class="col-sm-4">
										<label for="merital_status"><?php echo __('Marital Status'); ?></label>
										<input type="text" class="form-control" name="merital_status" id="merital_status" required />
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-sm-4">
										<label for="nationality"><?php echo __('Nationality'); ?></label>
										<input type="text" class="form-control" name="nationality" id="nationality" required />
									</div>
									<div class="col-sm-4">
										<label for="blood_group"><?php echo __('Blood Group'); ?></label>
										<input type="text" class="form-control" name="blood_group" id="blood_group" required />
									</div>
									<div class="col-sm-4">
										<label for="city"><?php echo __('City'); ?></label>
										<input type="text" class="form-control" name="city" id="city" required />
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-sm-12">
										<label for="address"><?php echo __('Address'); ?></label>
										<textarea class="form-control" name="address" id="address" required></textarea>
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-sm-4">
										<label for="state"><?php echo __('State'); ?></label>
										<input type="text" class="form-control" name="state" id="state" required />
									</div>
									<div class="col-sm-4">
										<label for="country"><?php echo __('Country'); ?></label>
										<input type="text" class="form-control" name="country" id="country" required />
									</div>
									<div class="col-sm-4">
										<label for="email"><?php echo __('Email'); ?></label>
										<input type="email" class="form-control" name="email" id="email" required />
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-sm-4">
										<label for="mobile"><?php echo __('Mobile'); ?></label>
										<input type="text" class="form-control" name="mobile" id="mobile" required />
									</div>
									<div class="col-sm-4">
										<label for="telephone"><?php echo __('Telephone'); ?></label>
										<input type="text" class="form-control" name="telephone" id="telephone" />
									</div>
									<div class="col-sm-4">
										<label for="identity_doc"><?php echo __('Identity Document'); ?></label>
										<select class="form-control" name="identity_doc" id="identity_doc" required>
											<option value=""><?php echo __('Please make a choice'); ?></option>
											<option value="Voter Id"><?php echo __('Voter Id'); ?></option>
											<option value="Id Card"><?php echo __('ID Card'); ?></option>
											<option value="Driving License"><?php echo __('Driving License'); ?></option>
											<option value="Passport"><?php echo __('Passport'); ?></option>
										</select>
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-sm-4">
										<label for="identity_no"><?php echo __('Identity No'); ?></label>
										<input type="text" class="form-control" name="identity_no" id="identity_no" required />
									</div>
									<div class="col-sm-4">
										<label for="emp_type"><?php echo __('Emp. Type'); ?></label>
										<select class="form-control" name="emp_type" id="emp_type" required>
											<option value=""><?php echo __('Please make a choice'); ?></option>
											<option value="Part-time employee"><?php echo __('Part-time employee'); ?></option>
											<option value="Intern"><?php echo __('Intern'); ?></option>
											<option value="Holiday worker"><?php echo __('Holiday worker'); ?></option>
											<option value="Permanent position"><?php echo __('Permanent position'); ?></option>
										</select>
									</div>
									<div class="col-sm-4">
										<label for="joining_date"><?php echo __('DOJ (MM/DD/YYYY)'); ?></label>
										<input type="text" class="form-control datepicker" name="joining_date" id="joining_date" required />
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-sm-4">
										<label for="designation"><?php echo __('Designation'); ?></label>
										<input type="text" class="form-control" name="designation" id="designation" required />
									</div>
									<div class="col-sm-4">
										<label for="department"><?php echo __('Department'); ?></label>
										<input type="text" class="form-control" name="department" id="department" required />
									</div>
									<div class="col-sm-4">
										<label for="pan_no"><?php echo __('PAN No.'); ?></label>
										<input type="text" class="form-control" name="pan_no" id="pan_no" required />
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-sm-4">
										<label for="bank_name"><?php echo __('Bank Name'); ?></label>
										<input type="text" class="form-control" name="bank_name" id="bank_name" required />
									</div>
									<div class="col-sm-4">
										<label for="account_no"><?php echo __('Bank A/C No.'); ?></label>
										<input type="text" class="form-control" name="account_no" id="account_no" required />
									</div>
									<div class="col-sm-4">
										<label for="ifsc_code"><?php echo __('IFSC Code'); ?></label>
										<input type="text" class="form-control" name="ifsc_code" id="ifsc_code" required />
									</div>
								</div>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-sm-4">
										<label for="pf_account"><?php echo __('PF A/C No.'); ?></label>
										<input type="text" class="form-control" name="pf_account" id="pf_account" required />
									</div>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" name="submit" class="btn btn-primary"><?php echo __('Update Employee'); ?></button>
						</div>
					</form>
				</div>
			</div>
		</div>
		<!-- Adding Employee Model -->
		 <!-- Add Employee Modal -->
			<div class="modal fade in" id="AddEmpModal" tabindex="-1">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							<h4 class="modal-title"><?php echo __('Add New Employee'); ?></h4>
						</div>
						<form method="post" role="form" data-toggle="validator" id="add-emp-form" enctype="multipart/form-data">
							<div class="modal-body">
								<div class="form-group">
									<div class="row">
										<div class="col-sm-4">
											<label for="add_first_name"><?php echo __('First Name'); ?></label>
											<input type="text" class="form-control" name="first_name" id="add_first_name" required />
										</div>
										<div class="col-sm-4">
											<label for="add_last_name"><?php echo __('Last Name'); ?></label>
											<input type="text" class="form-control" name="last_name" id="add_last_name" required />
										</div>
										<div class="col-sm-4">
											<label for="add_photo"><?php echo __('Photo'); ?></label>
											<input type="file" class="form-control" name="photo" id="add_photo" accept="image/*" />
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="row">
										<div class="col-sm-4">
											<label for="add_dob"><?php echo __('Emp. DOB (MM/DD/YYYY)'); ?></label>
											<input type="text" class="form-control datepicker" name="dob" id="add_dob" required />
										</div>
										<div class="col-sm-4">
											<label for="add_gender"><?php echo __('Gender'); ?></label>
											<select class="form-control" name="gender" id="add_gender" required>
												<option value=""><?php echo __('Please make a choice'); ?></option>
												<option value="male"><?php echo __('Male'); ?></option>
												<option value="female"><?php echo __('Female'); ?></option>
											</select>
										</div>
										<div class="col-sm-4">
											<label for="add_merital_status"><?php echo __('Marital Status'); ?></label>
											<input type="text" class="form-control" name="merital_status" id="add_merital_status" required />
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="row">
										<div class="col-sm-4">
											<label for="add_nationality"><?php echo __('Nationality'); ?></label>
											<input type="text" class="form-control" name="nationality" id="add_nationality" required />
										</div>
										<div class="col-sm-4">
											<label for="add_blood_group"><?php echo __('Blood Group'); ?></label>
											<input type="text" class="form-control" name="blood_group" id="add_blood_group" required />
										</div>
										<div class="col-sm-4">
											<label for="add_city"><?php echo __('City'); ?></label>
											<input type="text" class="form-control" name="city" id="add_city" required />
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="row">
										<div class="col-sm-12">
											<label for="add_address"><?php echo __('Address'); ?></label>
											<textarea class="form-control" name="address" id="add_address" rows="3" required></textarea>
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="row">
										<div class="col-sm-4">
											<label for="add_state"><?php echo __('State'); ?></label>
											<input type="text" class="form-control" name="state" id="add_state" required />
										</div>
										<div class="col-sm-4">
											<label for="add_country"><?php echo __('Country'); ?></label>
											<input type="text" class="form-control" name="country" id="add_country" required />
										</div>
										<div class="col-sm-4">
											<label for="add_email"><?php echo __('Email'); ?></label>
											<input type="email" class="form-control" name="email" id="add_email" required />
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="row">
										<div class="col-sm-4">
											<label for="add_mobile"><?php echo __('Mobile'); ?></label>
											<input type="text" class="form-control" name="mobile" id="add_mobile" required />
										</div>
										<div class="col-sm-4">
											<label for="add_telephone"><?php echo __('Telephone'); ?></label>
											<input type="text" class="form-control" name="telephone" id="add_telephone" />
										</div>
										<div class="col-sm-4">
											<label for="add_identity_doc"><?php echo __('Identity Document'); ?></label>
											<select class="form-control" name="identity_doc" id="add_identity_doc" required>
												<option value=""><?php echo __('Please make a choice'); ?></option>
												<option value="Voter Id"><?php echo __('Voter Id'); ?></option>
												<option value="Id Card"><?php echo __('ID Card'); ?></option>
												<option value="Driving License"><?php echo __('Driving License'); ?></option>
												<option value="Passport"><?php echo __('Passport'); ?></option>
											</select>
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="row">
										<div class="col-sm-4">
											<label for="add_identity_no"><?php echo __('Identity No'); ?></label>
											<input type="text" class="form-control" name="identity_no" id="add_identity_no" required />
										</div>
										<div class="col-sm-4">
											<label for="add_emp_type"><?php echo __('Emp. Type'); ?></label>
											<select class="form-control" name="emp_type" id="add_emp_type" required>
												<option value=""><?php echo __('Please make a choice'); ?></option>
												<option value="Part-time employee"><?php echo __('Part-time employee'); ?></option>
												<option value="Intern"><?php echo __('Intern'); ?></option>
												<option value="Holiday worker"><?php echo __('Holiday worker'); ?></option>
												<option value="Permanent position"><?php echo __('Permanent position'); ?></option>
											</select>
										</div>
										<div class="col-sm-4">
											<label for="add_joining_date"><?php echo __('DOJ (MM/DD/YYYY)'); ?></label>
											<input type="text" class="form-control datepicker" name="joining_date" id="add_joining_date" required />
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="row">
										<div class="col-sm-4">
											<label for="add_designation"><?php echo __('Designation'); ?></label>
											<input type="text" class="form-control" name="designation" id="add_designation" required />
										</div>
										<div class="col-sm-4">
											<label for="add_department"><?php echo __('Department'); ?></label>
											<input type="text" class="form-control" name="department" id="add_department" required />
										</div>
										<div class="col-sm-4">
											<label for="add_pan_no"><?php echo __('PAN No.'); ?></label>
											<input type="text" class="form-control" name="pan_no" id="add_pan_no" required />
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="row">
										<div class="col-sm-4">
											<label for="add_bank_name"><?php echo __('Bank Name'); ?></label>
											<input type="text" class="form-control" name="bank_name" id="add_bank_name" required />
										</div>
										<div class="col-sm-4">
											<label for="add_account_no"><?php echo __('Bank A/C No.'); ?></label>
											<input type="text" class="form-control" name="account_no" id="add_account_no" required />
										</div>
										<div class="col-sm-4">
											<label for="add_ifsc_code"><?php echo __('IFSC Code'); ?></label>
											<input type="text" class="form-control" name="ifsc_code" id="add_ifsc_code" required />
										</div>
									</div>
								</div>
								<div class="form-group">
									<div class="row">
										<div class="col-sm-4">
											<label for="add_pf_account"><?php echo __('PF A/C No.'); ?></label>
											<input type="text" class="form-control" name="pf_account" id="add_pf_account" required />
										</div>
										<div class="col-sm-4">
											<label for="add_emp_password"><?php echo __('Default Password'); ?></label>
											<input type="password" class="form-control" name="emp_password" id="add_emp_password" required />
										</div>
										<div class="col-sm-4">
											<label for="add_emp_password_conf"><?php echo __('Confirm Password'); ?></label>
											<input type="password" class="form-control" name="emp_password_conf" id="add_emp_password_conf" required />
										</div>
									</div>
								</div>
							</div>
							<div class="modal-footer">
								<button type="submit" name="submit" class="btn btn-primary"><?php echo __('Add Employee'); ?></button>
							</div>
						</form>
					</div>
				</div>
			</div>

		<!-- end of Adding Employee Model -->

		<footer class="main-footer">
		<strong> &copy; <?php echo date("Y");?> Developed By B-Tech
		</footer>
	</div>

	<script src="<?php echo BASE_URL; ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
	<script src="<?php echo BASE_URL; ?>bootstrap/js/bootstrap.min.js"></script>
	<script src="<?php echo BASE_URL; ?>plugins/jquery-validator/validator.min.js"></script>
	<script src="<?php echo BASE_URL; ?>plugins/datatables/jquery.dataTables.min.js"></script>
	<script src="<?php echo BASE_URL; ?>plugins/datatables/dataTables.bootstrap.min.js"></script>
	<script src="<?php echo BASE_URL; ?>plugins/bootstrap-notify/bootstrap-notify.min.js"></script>
	<script src="<?php echo BASE_URL; ?>plugins/datepicker/bootstrap-datepicker.js"></script>
	<script src="<?php echo BASE_URL; ?>dist/js/app.min.js"></script>
	<script type="text/javascript">var baseurl = '<?php echo BASE_URL; ?>';</script>
	<script src="<?php echo BASE_URL; ?>dist/js/language-switch.js"></script>
	<script src="<?php echo BASE_URL; ?>dist/js/script.js?rand=<?php echo rand(); ?>"></script>
</body>
</html>