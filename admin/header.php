<?php
	require('email_script.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Learn is a modern and fully responsive Template by WebThemez.">
	<meta name="author" content="WebRibs.com">
	<title>Admin | Cms</title>
	<link rel="favicon" href="../assets/images/favicon.png">
	<link rel="stylesheet" media="screen" href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,700">
	<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="../assets/css/font-awesome.min.css">
	<!-- Custom styles for our template -->
	<link rel="stylesheet" href="../assets/css/bootstrap-theme.css" media="screen">
	<link rel="stylesheet" type="text/css" href="../assets/css/da-slider.css" />
	<link rel="stylesheet" href="../assets/css/style.css">
	
	<link rel="stylesheet" href="../assets/css/custom.css">
	
    <link href="calander/bootstrap-datetimepicker.min.css" rel="stylesheet" media="screen">
	<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!--[if lt IE 9]>
	<script src="assets/js/html5shiv.js"></script>
	<script src="assets/js/respond.min.js"></script>
	<![endif]-->
	<style>
		@media screen and (max-width: 992px){
			.navbar-collapse{
				margin-left: 200px;
			}
		}
		a:hover{
			text-decoration: none;
		}
		.fa-trash-o{
			color: red;
		}
	</style>
</head>
<body>
<?php
	if(isset($_GET['logout'])){
		session_unset();
		header('LOCATION: ../login.php');
	}
?>
	<!-- Fixed navbar -->
	<div class="navbar navbar-inverse">
		<div class="container">
			<div class="navbar-header">
				<!-- Button for smallest screens -->
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse"><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></button>
				<div class="logo-head">
					<a class="navbar-brand" href="index.html">
					<img src="../assets/images/IUB-Logo.jpeg" alt="IUB-Logo" /></a>
				</div>
			</div>
			<div class="navbar-collapse collapse">
				<ul class="nav navbar-nav pull-right mainNav">
					<li class=""><a href="index.php">Home</a></li>
					<li class=""><a href="event.php">Event</a></li>
					<li class=""><a href="facility.php">Facility</a></li>
					<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown">Students / Teachers<b class="caret"></b></a>
						<ul class="dropdown-menu">
							<li><a href="view_students.php">View Students</a></li>
							<li><a href="add_students.php">Add Students</a></li>
							<li><a href="view_teachers.php">View Teachers</a></li>
							<li><a href="add_teachers.php">Add Teachers</a></li>
						</ul>
					</li>
					<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown">Program<b class="caret"></b></a>
						<ul class="dropdown-menu">
							<li><a href="view_Program.php">View Program</a></li>
							<li><a href="add_program.php">Add Program</a></li>
						</ul>
					</li>
					
					<li class=""><a href="contactus.php">Contact Us view</a></li>
					<li><a href="index.php?logout" name='logout'>Logout</a></li>
				</ul>
			</div>
			<!--/.nav-collapse -->
		</div>
	</div>
	<!-- /.navbar -->

	<!-- Header -->