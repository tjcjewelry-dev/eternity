<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>The Jewelry Co</title>

	<link rel="shortcut icon" type="image/x-icon" href="<?= base_url(); ?>assets/images/logo.png">

	<script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>

	<link rel="stylesheet" href="<?= base_url(); ?>assets/master/css/bootstrap.min.css">

	<link rel="stylesheet" href="<?= base_url(); ?>assets/master/css/fontawesome.min.css">
	<link rel="stylesheet" href="<?= base_url(); ?>assets/master/css/all.min.css">
	<link rel="stylesheet" href="<?= base_url(); ?>assets/master/css/datatables.min.css">
	<link rel="stylesheet" href="<?= base_url(); ?>assets/master/css/feathericon.min.css">
	<link rel="stylesheet" href="<?= base_url(); ?>assets/master/css/morris.css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="<?= base_url(); ?>assets/master/css/custom.css">
	<script src="<?= base_url(); ?>assets/master/js/jquery-3.7.0.min.js"></script>

	<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script> -->

	<!-- cryptojs cdn -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js" integrity="sha512-E8QSvWZ0eCLGk4km3hxSsNmGWbLtSCSUcewDQPQWZF6pEU8GlT8a5fF32wOl1i8ftdMhssTrF/OhyGWwonTcXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	
	<script>SITE_URL='<?= base_url(); ?>';</script>
	<script src="<?= base_url('assets/master/js/utilities/normal-handlers.js'); ?>"></script>
</head>

<body>
	<style>
		.subscribe-form {
			display: flex;
			flex-direction: column;
			gap: 5px;
			margin-bottom: 10px;
		}

		.table-responsive {
			overflow-x: hidden;
		}

		i.active {
			color: #26af48 !important;
			font-weight: bold;
		}

		i.block {
			color: #e63c3c !important;
			font-weight: bold;
		}
	</style>

	<div class="main-wrapper">

		<div class="header">

			<div class="header-left">
				<a href="<?= base_url('master/dashboard'); ?>" class="logo">
					<img src="<?= base_url(); ?>assets/master/images/logo.png" alt="Logo">
				</a>
				<a href="<?= base_url('master/dashboard'); ?>" class="logo logo-small">
					<img src="<?= base_url(); ?>assets/master/images/logo.png" alt="Logo" width="30" height="30">
				</a>
			</div>

			<a href="javascript:void(0);" id="toggle_btn">
				<i class="fa fa-align-left" aria-hidden="true"></i>
			</a>
			<div class="top-nav-search">
				<form id="main-searching-form" action="#">
					<?php 
						$searchedVal = trim($_GET['s']);

						if(isset($searchedVal)) {
							$searchedVal = str_replace('+', ' ', $searchedVal);
							$searchedVal = str_replace('*-', '/', $searchedVal);
						}
					?>
					<input type="text" class="form-control search-input" value="<?= $searchedVal; ?>" placeholder="Search here">
					<button class="btn" type="submit"><i class="fa fa-search"></i></button>
				</form>
			</div>

			<a class="mobile_btn" id="mobile_btn">
				<i class="fa fa-bars"></i>
			</a>

			<ul class="nav user-menu">
				<li class="nav-item dropdown has-arrow">
					<a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
						<span class="user-img"><img class="rounded-circle" src="<?= base_url(); ?>assets/master/images/user.gif" width="31" alt="<?= $_SESSION['log_username']; ?>"></span>
					</a>

					<div class="dropdown-menu">
						<div class="user-header">
							<div class="avatar avatar-sm">
								<img src="<?= base_url(); ?>assets/master/images/avatar.gif" alt="User Image" class="avatar-img rounded-circle">
							</div>
							<div class="user-text">
								<h6 style="text-transform: capitalize;"><?= $_SESSION['log_username']; ?></h6>
								<p class="text-muted mb-0"><?= $_SESSION['log_domainname']; ?></p>
							</div>
						</div>
						<a class="dropdown-item" href="<?= base_url(); ?>master/profile">My Profile</a>
						<a class="dropdown-item" href="<?= base_url(); ?>master/settings">Settings</a>
						<a class="dropdown-item" href="<?= base_url('docs');?>" target="_blank">API Docs &nbsp;&nbsp; <i class="fa fa-external-link" aria-hidden="true"></i></a>
						<a class="dropdown-item" href="<?= base_url(); ?>master/logout">Logout</a>
					</div>
				</li>
			</ul>
		</div>