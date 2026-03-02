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

	<title>Leaves - Payroll</title>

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
</head>
<body class="hold-transition skin-blue sidebar-mini">
	<div class="wrapper">
		
		<?php require_once(dirname(__FILE__) . '/partials/topnav.php'); ?>

		<?php require_once(dirname(__FILE__) . '/partials/sidenav.php'); ?>

		<div class="content-wrapper">
			<section class="content-header">
				<h1><?php echo __('Leaves'); ?></h1>
				<ol class="breadcrumb">
					<li><a href="<?php echo BASE_URL; ?>"><i class="fa fa-dashboard"></i> <?php echo __('Home'); ?></a></li>
					<li class="active"><?php echo __('Leaves'); ?></li>
				</ol>
			</section>

			<section class="content">
				<div class="row">
					<?php if ( $_SESSION['Login_Type'] == 'admin' ) { ?>
						<div class="col-xs-12">
							<div class="box">
								<div class="box-header">
									<h3 class="box-title"><?php echo __('All Leave Requests'); ?></h3>
									<div class="pull-right">
										<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#AddLeaveModal">
											<i class="fa fa-plus"></i> <?php echo __('Add Leave Request'); ?>
										</button>
									</div>
								</div>
								<div class="box-body">
									<table id="allleaves" class="table table-bordered table-stripe">
										<thead>
											<tr>
												<th>#</th>
											<th><?php echo __('EMP CODE'); ?></th>
											<th><?php echo __('SUBJECT'); ?></th>
											<th><?php echo __('DATES'); ?></th>
											<th><?php echo __('MESSAGE'); ?></th>
											<th><?php echo __('TYPE'); ?></th>
											<th><?php echo __('STATUS'); ?></th>
											<th><?php echo __('ACTIONS'); ?></th>
											</tr>
										</thead>
									</table>
								</div>
							</div>
						</div>
					<?php } else { ?>
						<div class="col-lg-4">
							<div class="box">
								<div class="box-header">
								<h3 class="box-title"><?php echo __('Apply for Leave'); ?></h3>
								</div>
								<div class="box-body">
									<form method="post" role="form" data-toggle="validator" id="leave-form">
										<div class="form-group">
											<label for="leave_subject"><?php echo __('Leave Subject'); ?> <span class="text-danger">*</span></label>
											<input type="text" class="form-control" name="leave_subject" id="leave_subject" placeholder="<?php echo __('Leave Subject'); ?>" required />
										</div>
										<div class="form-group">
											<label for="leave_dates"><?php echo __('Leave Dates'); ?> (MM/DD/YYYY) <span class="text-danger">*</span></label>
											<input type="text" class="form-control multidatepicker" name="leave_dates" id="leave_dates" placeholder="<?php echo __('Select dates'); ?>" required />
											<small class="text-muted">You can select multiple dates separated by comma.</small>
										</div>
										<div class="form-group">
											<label for="leave_message"><?php echo __('Leave Message'); ?> <span class="text-danger">*</span></label>
											<textarea class="form-control" name="leave_message" id="leave_message" rows="10" placeholder="<?php echo __('Leave Message'); ?>" required></textarea>
										</div>
										<div class="form-group">
											<label for="leave_type"><?php echo __('Leave Type'); ?> <span class="text-danger">*</span></label>
											<select class="form-control" name="leave_type" id="leave_type" required>
												<option value="">Please make a choice</option>
												<option value="Casual Leave"><?php echo __('Casual Leave'); ?></option>
												<option value="Earned Leave"><?php echo __('Earned Leave'); ?></option>
												<option value="Sick Leave"><?php echo __('Sick Leave'); ?></option>
												<option value="Maternity Leave"><?php echo __('Maternity Leave'); ?></option>
												<option value="Leave Without Pay"><?php echo __('Leave Without Pay'); ?></option>
											</select>
										</div>
										<div class="form-group">
											<button type="submit" class="btn btn-primary btn-block">
												<i class="fa fa-send"></i> <?php echo __('Apply for Leave Button'); ?>
											</button>
										</div>
									</form>
								</div>
							</div>
						</div>
						<div class="col-lg-8">
							<div class="box">
								<div class="box-header">
									<h3 class="box-title"><?php echo __('My Leaves'); ?></h3>
								</div>
								<div class="box-body">
									<table id="myleaves" class="table table-bordered table-stripe">
										<thead>
											<tr>
												<th>#</th>
											<th><?php echo __('SUBJECT'); ?></th>
											<th><?php echo __('DATES'); ?></th>
											<th><?php echo __('MESSAGE'); ?></th>
											<th><?php echo __('TYPE'); ?></th>
											<th><?php echo __('STATUS'); ?></th>
											</tr>
										</thead>
									</table>
								</div>
							</div>
						</div>
					<?php } ?>
				</div>
			</section>
		</div>

		<!-- Add Leave Modal for Admin -->
		<div class="modal fade" id="AddLeaveModal" tabindex="-1" role="dialog">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
						<h4 class="modal-title"><i class="fa fa-plus"></i> <?php echo __('Add Leave Request'); ?></h4>
					</div>
					<form method="post" role="form" data-toggle="validator" id="admin-leave-form">
						<div class="modal-body">
							<div class="form-group">
								<label for="admin_emp_code"><?php echo __('Employee Code'); ?> <span class="text-danger">*</span></label>
								<select class="form-control" name="emp_code" id="admin_emp_code" required>
									<option value=""><?php echo __('Select Employee'); ?></option>
									<!-- Options will be populated via AJAX -->
								</select>
							</div>
							<div class="form-group">
								<label for="admin_leave_subject"><?php echo __('Leave Subject'); ?> <span class="text-danger">*</span></label>
								<input type="text" class="form-control" name="leave_subject" id="admin_leave_subject" placeholder="<?php echo __('Leave Subject'); ?>" required />
							</div>
							<div class="form-group">
								<label for="admin_leave_dates"><?php echo __('Leave Dates'); ?> (MM/DD/YYYY) <span class="text-danger">*</span></label>
								<input type="text" class="form-control multidatepicker" name="leave_dates" id="admin_leave_dates" placeholder="<?php echo __('Select dates'); ?>" required />
								<small class="text-muted">You can select multiple dates separated by comma.</small>
							</div>
							<div class="form-group">
								<label for="admin_leave_message"><?php echo __('Leave Message'); ?> <span class="text-danger">*</span></label>
								<textarea class="form-control" name="leave_message" id="admin_leave_message" rows="6" placeholder="<?php echo __('Leave Message'); ?>" required></textarea>
							</div>
							<div class="form-group">
								<label for="admin_leave_type"><?php echo __('Leave Type'); ?> <span class="text-danger">*</span></label>
								<select class="form-control" name="leave_type" id="admin_leave_type" required>
									<option value="">Please make a choice</option>
									<option value="Casual Leave"><?php echo __('Casual Leave'); ?></option>
									<option value="Earned Leave"><?php echo __('Earned Leave'); ?></option>
									<option value="Sick Leave"><?php echo __('Sick Leave'); ?></option>
									<option value="Maternity Leave"><?php echo __('Maternity Leave'); ?></option>
									<option value="Leave Without Pay"><?php echo __('Leave Without Pay'); ?></option>
								</select>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">
								<i class="fa fa-times"></i> <?php echo __('Close'); ?>
							</button>
							<button type="submit" class="btn btn-primary">
								<i class="fa fa-check"></i> <?php echo __('Submit'); ?>
							</button>
						</div>
					</form>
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
	<script src="<?php echo BASE_URL; ?>plugins/jquery-validator/validator.min.js"></script>
	<script src="<?php echo BASE_URL; ?>plugins/bootstrap-notify/bootstrap-notify.min.js"></script>
	<script src="<?php echo BASE_URL; ?>plugins/datepicker/bootstrap-datepicker.js"></script>
	<script src="<?php echo BASE_URL; ?>dist/js/app.min.js"></script>
	<script type="text/javascript">var baseurl = '<?php echo BASE_URL; ?>';</script>
	<script src="<?php echo BASE_URL; ?>dist/js/language-switch.js"></script>
	<script src="<?php echo BASE_URL; ?>dist/js/script.js?rand=<?php echo rand(); ?>"></script>
	
	<script>
	// Load employees when modal opens
	$('#AddLeaveModal').on('show.bs.modal', function () {
		$.ajax({
			type: "POST",
			dataType: "json",
			url: baseurl + "ajax/index.php?case=GetAllEmployees",
			success: function(result) {
				if (result.code == 0) {
					$('#admin_emp_code').html('<option value="">Select Employee</option>');
					for (var i in result.result) {
						$('#admin_emp_code').append(
							'<option value="' + result.result[i].emp_code + '">' +
							result.result[i].emp_code + ' - ' + 
							result.result[i].first_name + ' ' + result.result[i].last_name +
							'</option>'
						);
					}
				}
			}
		});
		
		// Re-initialize datepicker for modal
		$('#admin_leave_dates').datepicker({
			format: 'mm/dd/yyyy',
			startDate: new Date(),
			multidate: true,
			autoclose: false
		});
	});

	// Reset form when modal closes
	$('#AddLeaveModal').on('hidden.bs.modal', function () {
		$('#admin-leave-form')[0].reset();
	});
	</script>
</body>
</html>