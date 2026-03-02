<header class="main-header">
	<a href="<?php echo BASE_URL; ?>" class="logo">
		<span class="logo-mini"><b>P</b>M S</span>
		<span class="logo-lg"><b>Payroll</b> M S</span>
	</a>
	<nav class="navbar navbar-static-top" role="navigation">
		<a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
			<span class="sr-only">Toggle navigation</span>
		</a>
		<div class="navbar-custom-menu">
			<ul class="nav navbar-nav">
				<!-- Language Selector -->
				<li class="dropdown">
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">
						<?php 
						$current_lang = isset($GLOBALS['current_language']) ? $GLOBALS['current_language'] : 'en';
						$available_langs = isset($GLOBALS['available_languages']) ? $GLOBALS['available_languages'] : array();
						
						if (isset($available_langs[$current_lang])) {
							echo $available_langs[$current_lang]['flag'] . ' ' . $available_langs[$current_lang]['name'];
						} else {
							echo '🇬🇧 English';
						}
						?>
						<span class="caret"></span>
					</a>
					<ul class="dropdown-menu">
						<?php 
						if (!empty($available_langs)) {
							foreach ($available_langs as $lang_code => $lang_info) {
								$active_style = ($lang_code == $current_lang) ? 'background-color: #f0f0f0; font-weight: bold;' : '';
								$lang_url = BASE_URL . basename($_SERVER['PHP_SELF']) . '?lang=' . $lang_code;
								echo '<li style="' . $active_style . '"><a href="' . htmlspecialchars($lang_url) . '">' . $lang_info['flag'] . ' ' . $lang_info['name'] . '</a></li>';
							}
						}
						?>
					</ul>
				</li>
				<li class="dropdown user user-menu">
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">
						<?php if ( $_SESSION['Login_Type'] == 'admin' ) { ?>
							<img src="<?php echo BASE_URL; ?>dist/img/admin-bg.png" class="user-image" alt="User Image">
							<span class="hidden-xs"><?php echo $userData['admin_name']; ?></span>
						<?php } else { ?>
							<img src="<?php echo REG_URL; ?>photos/<?php echo $userData['photo']; ?>" class="user-image" alt="User Image">
							<span class="hidden-xs"><?php echo $userData['first_name']; ?> <?php echo $userData['last_name']; ?></span>
						<?php } ?>
					</a>
					<ul class="dropdown-menu">
						<li class="user-header">
							<?php if ( $_SESSION['Login_Type'] == 'admin' ) { ?>
								<img src="<?php echo BASE_URL; ?>dist/img/admin-bg.png" class="img-circle" alt="User Image">
							<?php } else { ?>
								<img src="<?php echo REG_URL; ?>photos/<?php echo $userData['photo']; ?>" class="img-circle" alt="User Image">
							<?php } ?>
							<p>
								<?php if ( $_SESSION['Login_Type'] == 'admin' ) { ?>
									<?php echo __('Administrator'); ?>
								<?php } else { ?>
									<?php echo __('Employee'); ?>
								<?php } ?>
								<small><?php echo COMPANY_NAME; ?></small>
							</p>
						</li>
						<li class="user-footer">
							<div class="pull-left">
								<a href="<?php echo BASE_URL; ?>profile.php" class="btn btn-default btn-flat"><?php echo __('Profile'); ?></a>
							</div>
							<div class="pull-right">
								<a href="<?php echo BASE_URL; ?>logout.php" class="btn btn-default btn-flat"><?php echo __('Logout'); ?></a>
							</div>
						</li>
					</ul>
				</li>
			</ul>
		</div>
	</nav>
</header>