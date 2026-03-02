<?php
$page_name = basename($_SERVER["SCRIPT_FILENAME"], '.php');

global $userData;
$attendanceSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "attendance` WHERE `emp_code` = '" . $userData['emp_code'] . "' AND `attendance_date` = '" . date('Y-m-d') . "'");
if ( $attendanceSQL ) {
	$attendanceROW = mysqli_num_rows($attendanceSQL);
	if ( $attendanceROW == 0 ) {
		$action_name = 'Punch In';
	} else {
		$attendanceDATA = mysqli_fetch_assoc($attendanceSQL);
		if ( $attendanceDATA['action_name'] == 'punchin' ) {
			$action_name = 'Punch Out';
		} else {
			$action_name = 'Punch In';
		}
	}
} else {
	$attendanceROW = 0;
	$action_name = 'Punch In';
} ?>

<aside class="main-sidebar">
	<section class="sidebar">
		<div class="user-panel">
			<div class="pull-left image">
				<?php if ( $_SESSION['Login_Type'] == 'admin' ) { ?>
					<img src="<?php echo BASE_URL; ?>dist/img/admin.png" class="img-circle" alt="User Image">
				<?php } else { ?>
					<img src="<?php echo REG_URL; ?>photos/<?php echo $userData['photo']; ?>" class="img-circle" alt="User Image">
				<?php } ?>
			</div>
			<div class="pull-left info">
				<?php if ( $_SESSION['Login_Type'] == 'admin' ) { ?>
					<p><?php echo $userData['admin_name']; ?></p>
				<?php } else { ?>
					<p><?php echo $userData['first_name']; ?> <?php echo $userData['last_name']; ?></p>
				<?php } ?>
				<a href="#"><i class="fa fa-circle text-success"></i> <?php echo __('Online'); ?></a>
			</div>
		</div>
		<?php if ( $_SESSION['Login_Type'] != 'admin' ) { ?>
			<?php if ( $attendanceROW < 2 ) { ?>
				<form method="POST" class="employee sidebar-form" role="form" id="attendance-form">
	                <div class="input-group">
	                    <input type="text" class="form-control" id="desc" name="desc" placeholder="<?php echo __('Comment (if any)'); ?>" />
	                    <span class="input-group-btn">
	                    	<button type="submit" id="action_btn" class="btn btn-warning"><?php echo $action_name; ?></button>
	                    </span>
	                </div>
	            </form>
	        <?php } ?>
	    <?php } ?>

		<ul class="sidebar-menu">
			<li class="header"><?php echo __('NAVIGATION'); ?></li>
			<?php if ( $_SESSION['Login_Type'] == 'admin' ) { ?>
				<li class="<?php echo $page_name == "employees" ? 'active' : ''; ?>">
					<a href="<?php echo BASE_URL; ?>employees.php">
						<i class="fa fa-users"></i> <span><?php echo __('Employees Section'); ?></span>
					</a>
				</li>
				<li class="<?php echo $page_name == "salaries" ? 'active' : ''; ?>">
					<a href="<?php echo BASE_URL; ?>salaries.php">
						<i class="fa fa-money"></i> <span><?php echo __('Salary Slips'); ?></span>
					</a>
				</li>
				
				
				<li class="<?php echo $page_name == "payheads" ? 'active' : ''; ?>">
					<a href="<?php echo BASE_URL; ?>payheads.php">
						<i class="fa fa-gratipay"></i> <?php echo __('Pay Heads'); ?>
					</a>
				</li>
				<li class="<?php echo $page_name == "leaves" ? 'active' : ''; ?>">
					<a href="<?php echo BASE_URL; ?>leaves.php">
						<i class="fa fa-calendar"></i> <?php echo __('Leaves'); ?>
					</a>
				</li>
				
			<?php }  ?>
			
		</ul>
	</section>
</aside>
