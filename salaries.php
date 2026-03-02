<?php require_once(dirname(__FILE__) . '/config.php'); 
if ( !isset($_SESSION['Admin_ID']) || !isset($_SESSION['Login_Type']) ) {
   	header('location:' . BASE_URL);
} ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

	<title>Salaries - Payroll</title>

	<link rel="stylesheet" href="<?php echo BASE_URL; ?>bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>plugins/datatables/dataTables.bootstrap.css">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>plugins/datatables/jquery.dataTables_themeroller.css">
	
	<!-- DataTables Buttons CSS -->
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap.min.css">
	
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>dist/css/AdminLTE.css">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>dist/css/skins/_all-skins.min.css">

	<style>
		/* Custom styling for export buttons */
		.dt-buttons {
			margin-bottom: 10px;
		}
		.dt-buttons .btn {
			margin-right: 5px;
		} 
		.dataTables_wrapper .row:first-child {
			margin-bottom: 15px;
		}
	</style>

	<!--[if lt IE 9]>
		<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
		<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->
</head>
<body class="hold-transition skin-blue sidebar-mini">
	<div class="wrapper">
		
		<?php require_once(dirname(__FILE__) . '/partials/topnav.php'); ?>

		<?php require_once(dirname(__FILE__) . '/partials/sidenav.php'); ?>

		<div class="content-wrapper">
			<section class="content-header">
			<h1><?php echo __('Salaries'); ?></h1>
			<ol class="breadcrumb">
				<li><a href="<?php echo BASE_URL; ?>"><i class="fa fa-dashboard"></i> <?php echo __('Home'); ?></a></li>
				<li class="active"><?php echo __('Salaries'); ?></li>
			</section>

			<section class="content">
				<?php if ( $_SESSION['Login_Type'] == 'admin' ) { ?>
				<!-- All Employees Salary Overview -->
				<div class="row">
        			<div class="col-xs-12">
						<div class="box">
							<div class="box-header">
							<h3 class="box-title"><?php echo __('Employee Salary Overview'); ?></h3>
							<button type="button" class="btn btn-success pull-right" data-toggle="modal" data-target="#GenerateSalaryModal">
								<i class="fa fa-plus"></i> <?php echo __('Generate Salary'); ?>
								</button>
							</div>
							<div class="box-body">
								<table id="all-employee-salary" class="table table-bordered table-striped">
									<thead>
										<tr>
										<th><?php echo __('EMP CODE'); ?></th>
										<th><?php echo __('NAME'); ?></th>
										<th><?php echo __('DEPARTMENT'); ?></th>
										<th><?php echo __('DESIGNATION'); ?></th>
										<th><?php echo __('TOTAL EARNINGS'); ?></th>
										<th><?php echo __('TOTAL DEDUCTIONS'); ?></th>
										<th><?php echo __('DAY WORKED'); ?></th>
										<th><?php echo __('NET SALARY'); ?></th>
										<th><?php echo __('ACTIONS'); ?></th>
										</tr>
									</thead>
								</table>
							</div>
						</div>
					</div>
				</div>

				<!-- Generated Salary Slips -->
				<div class="row">
        			<div class="col-xs-12">
						<div class="box">
							<div class="box-header">
								<h3 class="box-title"><?php echo __('Generated Salary Slips'); ?></h3>
							</div>
							<div class="box-body">
								<table id="admin-salary" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th>EMP CODE</th>
											<th>NAME</th>
											<th>SALARY MONTH</th>
											<th>EARNINGS</th>
											<th>DEDUCTIONS</th>
											<th>NET SALARY</th>
										</tr>
									</thead>
								</table>
							</div>
						</div>
					</div>
				</div>
				<?php } else { ?>
				<!-- Employee View -->
				<div class="row">
        			<div class="col-xs-12">
						<div class="box">
							<div class="box-header">
								<h3 class="box-title"><?php echo __('My Salary Slips'); ?></h3>
							</div>
							<div class="box-body">
								<table id="emp-salary" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th>SALARY MONTH</th>
											<th>EARNINGS</th>
											<th>DEDUCTIONS</th>
											<th>NET SALARY</th>
										</tr>
									</thead>
								</table>
							</div>
						</div>
					</div>
				</div>
				<?php } ?>
			</section>
		</div>

		<!-- Generate Salary Modal -->
		<div class="modal fade in" id="GenerateSalaryModal" tabindex="-1">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
						<h4 class="modal-title"><?php echo __('Generate Salary for Employee'); ?></h4>
					</div>
					<form method="post" role="form" data-toggle="validator" id="generate-salary-form">
						<div class="modal-body">
							<div class="form-group">
							<label for="gen_emp_code"><?php echo __('Select Employee'); ?></label>
							<select class="form-control" name="emp_code" id="gen_emp_code" required>
								<option value="">-- <?php echo __('Select Employee'); ?> --</option>
									<?php
									$empQuery = mysqli_query($db, "SELECT emp_code, first_name, last_name FROM `" . DB_PREFIX . "employees` ORDER BY first_name ASC");
									while ($empRow = mysqli_fetch_assoc($empQuery)) {
										echo '<option value="' . $empRow['emp_code'] . '">' . $empRow['emp_code'] . ' - ' . $empRow['first_name'] . ' ' . $empRow['last_name'] . '</option>';
									}
									?>
								</select>
							</div>
							<div class="form-group">
							<label for="gen_salary_month"><?php echo __('Salary Month'); ?></label>
							<select class="form-control" name="salary_month" id="gen_salary_month" required>
								<option value="">-- <?php echo __('Select Month'); ?> --</option>
									<?php 
									$months = array(); $years = array();
									$before2Month = (int)date('m') - 2;
									for ( $i = $before2Month; $i < $before2Month + 16; $i++ ) {
										$months[$i] = date('F', mktime(0, 0, 0, $i, 1));
										$years[$i] = date('Y', mktime(0, 0, 0, $i, 1));
									}
									foreach ( $months as $key => $month ) {
										$value = $month . ', ' . $years[$key];
										$selected = ($month == date('F') && $years[$key] == date('Y')) ? 'selected' : '';
										echo '<option value="' . $value . '" ' . $selected . '>' . $value . '</option>';
									}
									?>
								</select>
							</div>
							<div class="alert alert-info">
								<i class="fa fa-info-circle"></i> This will generate salary slip based on the employee's assigned payheads and their default amounts.
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal"><?php echo __('Cancel'); ?></button>
							<button type="submit" name="submit" class="btn btn-success"><?php echo __('Generate Salary'); ?></button>
						</div>
					</form>
				</div>
			</div>
		</div>

		<!-- View Salary Details Modal -->
		<div class="modal fade in" id="ViewSalaryModal" tabindex="-1">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
						<h4 class="modal-title"><?php echo __('Employee Salary Details'); ?></h4>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="col-sm-6">
							<h4><?php echo __('Employee Information'); ?></h4>
							<table class="table table-bordered">
								<tr>
									<th width="40%"><?php echo __('EMP CODE'); ?>:</th>
									<td id="view_emp_code"></td>
								</tr>
								<tr>
									<th><?php echo __('Name'); ?>:</th>
									<td id="view_emp_name"></td>
								</tr>
								<tr>
									<th><?php echo __('DEPARTMENT'); ?>:</th>
									<td id="view_department"></td>
								</tr>
								<tr>
									<th><?php echo __('DESIGNATION'); ?>:</th>
									<td id="view_designation"></td>
								</tr>
							</table>
							</div>
							<div class="col-sm-6">
								<h4><?php echo __('Salary Summary'); ?></h4>
								<table class="table table-bordered">
									<tr class="success">
										<th width="40%"><?php echo __('Total Earnings'); ?>:</th>
										<td><strong id="view_earnings">0.00</strong></td>
									</tr>
									<tr class="danger">
										<th><?php echo __('Total Deductions'); ?>:</th>
										<td><strong id="view_deductions">0.00</strong></td>
									</tr>
									<tr class="info">
										<th><?php echo __('Net Salary'); ?>:</th>
										<td><strong id="view_net_salary">0.00</strong></td>
									</tr>
									<tr>
										<th><?php echo __('Days Worked'); ?>:</th>
										<td><strong id="view_days_worked">30</strong></td>
									</tr>
								</table>
							</div>
						</div>
						<div class="row">
							<div class="col-sm-6">
								<h4><?php echo __('Earnings Breakdown'); ?></h4>
								<table class="table table-bordered" id="earnings_table">
									<thead>
										<tr>
											<th>Payhead</th>
											<th class="text-right">Amount</th>
										</tr>
									</thead>
									<tbody></tbody>
								</table>
							</div>
							<div class="col-sm-6">
								<h4><?php echo __('Deductions Breakdown'); ?></h4>
								<table class="table table-bordered" id="deductions_table">
									<thead>
										<tr>
											<th>Payhead</th>
											<th class="text-right">Amount</th>
										</tr>
									</thead>
									<tbody></tbody>
								</table>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div>
				</div>
			</div>
		</div>

		<footer class="main-footer">
			<strong> &copy; <?php echo date("Y");?> Developed By B-Tech</strong>
		</footer>
	</div>

	<script src="<?php echo BASE_URL; ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
	<script src="<?php echo BASE_URL; ?>bootstrap/js/bootstrap.min.js"></script>
	<script src="<?php echo BASE_URL; ?>plugins/datatables/jquery.dataTables.min.js"></script>
	<script src="<?php echo BASE_URL; ?>plugins/datatables/dataTables.bootstrap.min.js"></script>
	
	<!-- DataTables Buttons JS -->
	<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
	
	<script src="<?php echo BASE_URL; ?>plugins/jquery-validator/validator.min.js"></script>
	<script src="<?php echo BASE_URL; ?>plugins/bootstrap-notify/bootstrap-notify.min.js"></script>
	<script src="<?php echo BASE_URL; ?>dist/js/app.min.js"></script>
	<script type="text/javascript">var baseurl = '<?php echo BASE_URL; ?>';</script>
	<script src="<?php echo BASE_URL; ?>dist/js/language-switch.js"></script>
	<script src="<?php echo BASE_URL; ?>dist/js/script.js?rand=<?php echo rand(); ?>"></script>
</body>
</html>