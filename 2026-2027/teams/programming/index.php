<?
	$cards = [
		array(
			"title" => "Learning to Program",
			"icon" => "fa-duotone fa-chalkboard-user text-black-25",
			"items" => [
				array(
					"title" => "DCS \"Learning to Code\" GitHub repository",
					"icon" => "fa-box",
					"description" => "This site contains the lessons we work through during programming practices, along with sample code.",
					"url" => "https://github.com/Dutton-Christian-Robotics/Learning-to-Code"
				),
				array(
					"title" => "Good Code",
					"icon" => "fa-circle-play",
					"description" => "Programming as a team means trying to write as much \"good code\" as possible. This video covers a few important computer science principles for writing good code.",
					"url" => "https://www.youtube.com/watch?v=UKKl83Nn5OU"
				),
				array(
					"title" => "DefenderFramework",
					"icon" => "fa-circle-play",
					"description" => "This video explains the concept of the DefenderFramework library and how it helps us write complex but maintainable code for our competition robots.",
					"url" => "https://www.youtube.com/watch?v=ScthKwPqX2I"
				),
				array(
					"title" => "Autonomous OpModes",
					"icon" => "fa-circle-play",
					"description" => "In this video we cover how to avoid code repetition when writing autonomous opmodes for competition.",
					"url" => "https://www.youtube.com/watch?v=EeGA4aSDrGE"
				),
			]	
		),
		array(
			"title" => "Programming Tools",
			"icon" => "fa-duotone text-black-25 fa-hammer",
			"items" => [
				array(
					"title" => "Android Studio",
					"icon" => "fa-brush",
					"description" => "FTC recommends that teams write their code using the Android Studio integrated development environment (IDE).",
					"url" => "https://developer.android.com/studio"
				),
				array(
					"title" => "REV Hardware Client",
					"icon" => "fa-hammer",
					"description" => "Software tool for updating and configuring REV hardware devices..",
					"url" => "https://docs.revrobotics.com/rev-hardware-client-2"
				),
				array(
					"title" => "Online Java",
					"icon" => "fa-mug-hot",
					"description" => "This simple site allows you to quickly run basic Java code.",
					"url" => "https://www.online-java.com"
				),
				array(
					"icon" => "fa-box",
					"title" => "virtual_robot GitHub repository",
					"url" => "https://github.com/Beta8397/virtual_robot",
					"description" => "Before we deploy code to the actual robot, we learn to program using FTC team Beta8397's virtual robot simulator."
				),

			]
		),
		array(
			"title" => "References",
			"icon" => "fa-duotone fa-books text-black-25",
			"items" => [				
				array(
					"icon" => "fa-book",
					"title" => "OnBot Java Guide",
					"url" => "https://www.firstinspires.org/sites/default/files/uploads/resource_library/ftc/onbot-java-guide.pdf",
					"description" => "This official guide from FTC covers the basics of setting up a robot and then programming it using the Java tools built into the Robot Controller."
				),
				array(
					"icon" => "fa-book",
					"title" => "Android Studio Guide",
					"url" => "https://www.firstinspires.org/sites/default/files/uploads/resource_library/ftc/android-studio-guide.pdf",
					"description" => "The FTC also provides this guide, which also covers the very basics of setting up a robot. For this guide, programming examples presume you will be using the Android studio IDE."
				),
				array(
					"title" => "Learn Java for FTC Book",
					"icon" => "fa-book",
					"description" => "While we don't use it when we're learning to code, this text is a great introduction to Java programming concepts&mdash;and it's written to include the basics of programming FTC robots.",
					"url" => "/media/LearnJavaForFTC.pdf"
				),
				array(
					"title" => "Game Manual 0",
					"icon" => "fa-book",
					"description" => "Perhaps the most complete and in-depth guide to everything FIRST Robotics that you could ever want.",
					"url" => "https://gm0.org/en/latest/"
				),
			]
		),
		array(
			"title" => "The Basics",
			"items" => [
				array(
					"icon" => "fa-presentation-screen",
					"title" => "Slides from Kettering University FTC Java Programming workshop",
					"url" => "http://paws.kettering.edu/~webe3546/FTCJavaProgramming.pdf",
					"description" => "Some of the content in these slides is slightly out-of-date, but it contains a good overview of basic ideas involved in programming FTC robots."
				),
				array(
					"icon" => "fa-circle-play",
					"title" => "Coach Brogan M. Pratt",
					"url" => "https://www.youtube.com/@BroganMPratt/videos",
					"description" => "Coach Pratt has led several teams to FTC national championships. His YouTube channel contains a lot of excellent videos explaining basic (and advanced) concepts in robotics programming."
				),
				array(
					"icon" => "fa-circle-play",
					"title" => "REV Electronics Tutorials",
					"url" => "https://www.youtube.com/playlist?list=PLEuGrYl8iBm6SyJ41h1qQdl6en5YNCydi",
					"description" => "These short YouTube videos, created by FTC, explore how to use various REV robotics components."
				),
				array(
					"icon" => "fa-box",
					"title" => "FtcRobotController repository",
					"xurl" => "https://github.com/Dutton-Christian-Robotics/FtcRobotController-BIOBUZZ",
					// "description" => "This repository contains the code for the FTC Robot Controller app. Version 10 is the official version for DECODE in 2025-2026."
					"description" => "This repository contains the code for the FTC Robot Controller app."
				),

			]	
		),
		array(
			"title" => "Team Resources",
			"items" => [
				array(
					"title" => "DCS DECODE repository",
					"icon" => "fa-box",
					"url" => "https://github.com/Dutton-Christian-Robotics/FtcRobotController-DCS-DECODE",
					"description" => "This repository contains our team's version of the FtcRobotController app, including our programming frameworks and opmodes."
				)
			]
		),
		array(
			"title" => "Advanced",
			"items" => [
				array(
					"icon" => "fa-book-open-cover",
					"title" => "FTC \"Advanced Topics\" Tutorials",
					"url" => "https://github.com/FIRST-Tech-Challenge/FtcRobotController/wiki/Advanced-Topics",
					"description" => "These tutorials cover topics like object detection, managing electrostatic discharge, etc."
				),
				array(
					"icon" => "fa-book-sparkles",
					"title" => "Programming \"Spellbooks\" from Wizards.exe",
					"url" => "https://wizards-exe.weebly.com/our-spellbooks.html",
					"description" => "These video tutorials from FTC team #9794 cover both basics and more advanced topics in robot development."
				),
				array(
					"icon" => "fa-arrow-trend-up",
					"title" => "CTRL ALT FTC",
					"url" => "https://www.ctrlaltftc.com",
					"description" => "This guide from FTC Team #19376 covers the basics of control theory."
				),
				array(
					"icon" => "fa-gauge",
					"title" => "FTC Dashboard",
					"url" => "https://acmerobotics.github.io/ftc-dashboard/",
					"description" => "A utility that aids in debugging FTC robots, allowing a web browser to connect to a special \"dashboard\" view of information from the robot."
				),

			]
		),
		array(
			"title" => "Localization",
			"icon" => "fa-duotone fa-compass text-black-25",
			"items" => [
				array(
					"icon" => "fa-circle-play",
					"title" => "How Robots Answer \"Where Am I?\"",
					"url" => "https://www.youtube.com/watch?v=8mTd01U6FEQ",
					"description" => "A video from coach Brogan M. Pratt about how robots determine where they are."
				),
				
				array(
					"icon" => "fa-circle-play",
					"title" => "The 5 Levels of FTC Localization",
					"url" => "https://www.youtube.com/watch?v=nQKSXxmwFMY",
					"description" => "A coach Pratt video about the different ways to do localization in FTC."
				),
				array(
					"icon" => "fa-circle-location-arrow",
					"title" => "Universal IMU Interface",
					"url" => "https://ftc-docs.firstinspires.org/programming_resources/imu/imu.html",
					"description" => "Details about setting up and accessing the newer API that covers both old and new IMUs."
				),
				
				array(
					"icon" => "fa-map-pin",
					"title" => "goBILDA Pinpoint",
					"url" => "https://www.gobilda.com/pinpoint-odometry-computer-imu-sensor-fusion-for-2-wheel-odometry",
					"description" => "This specially designed odometry computer, which can be purchased with pre-built odometry pods, simplifies much of the calculation involved in robot localization."
				),
				array(
					"icon" => "fa-message-lines",
					"title" => "Odometry and PID Control: Our Journey with goBILDA",
					"url" => "https://www.ignitepathways.org/post/odometry-and-pid-control",
					"description" => "Team X (#23512) from Silicon Valley talk about how they started using goBILDA's Pinpoint system. Also includes an excellent discussion of PID controllers."
				),

				array(
					"icon" => "fa-ruler",
					"title" => "OpenOdometry",
					"url" => "https://openodometry.weebly.com",
					"description" => "Information about building \"dead wheel\" odometry pods for more precise motion control."
				),

			]
		),
		array(
			"title" => "Motion Planning",
			"icon" => "fa-duotone fa-arrow-progress text-black-25",
			"items" => [
				array(
					"icon" => "fa-scribble",
					"title" => "Pedro Pathing",
					"url" => "https://pedropathing.com",
					"description" => "Pedro Pathing is a newer motion planning library that is growing in popularity among FTC teams."
				),
				array(
					"icon" => "fa-road",
					"title" => "RoadRunner",
					"url" => "https://learnroadrunner.com",
					"description" => "RoadRunner is a motion planning library that can be used for precision navigation."
				),
				
				
			]
		),
		array(
			"title" => "Mechanical Systems",
			"icon" => "fa-duotone fa-gears text-black-25",
			"items" => [
				array(
					"icon" => "fa-cannon",
					"title" => "Programming a shooter",
					"url" => "https://medium.com/@vikramaditya.nishant/programming-a-decode-shooter-4ab114dac01f",
					"description" => "A good discussion of the physics and math involved in optimizing a shooting system."
				),
			]
		),
		array(
			"title" => "Vision",
			"icon" => "fa-duotone fa-glasses-round text-black-25",
			"items" => [
				array(
					"icon" => "fa-eye",
					"title" => "VisionPortal Overview",
					"url" => "https://ftc-docs.firstinspires.org/en/latest/apriltag/vision_portal/visionportal_overview/visionportal-overview.html",
					"description" => "VisionPortal is the new FTC API for most vision tasks. It includes sensing for AprilTags, as well as the functionality of EasyOpenCV."
				),
				
				array(
					"icon" => "fa-box",
					"title" => "EasyOpenCV repository",
					"url" => "https://github.com/OpenFTC/EasyOpenCV",
					"description" => "The code in this repository, created by the OpenFTC group, provides a simplified way to use the OpenCV computer vision library with FTC robots."
				),
				
				array(
					"icon" => "fa-box",
					"title" => "EOCV-Sim repository",
					"url" => "https://github.com/deltacv/EOCV-Sim",
					"description" => "This repository contains a Java application that can be used for testing and debugging OpenCV pipelines."
				),
				
				array(
					"icon" => "fa-box",
					"title" => "AprilTags",
					"url" => "https://april.eecs.umich.edu/software/apriltag",
					"description" => "AprilTags are a two dimensional barcode technology that can be used in image recognition."
				),
				
				array(
					"icon" => "fa-box",
					"title" => "AprilTags Plugin",
					"url" => "https://github.com/OpenFTC/EOCV-AprilTag-Plugin",
					"description" => "A repository that adds the ability to detect AprilTags."
				),

			]
		)
	];


?><html>
	<head>
		<title>DCS Defender Robotics</title>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/header.php"; ?>
  
	</head>
	<body>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/navbar.php"; ?>

		<div id="page-header">
			<div class="img-header"></div>
			<div class="position-absolute start-0 end-0 text-white text-center" style="bottom:1rem;">
				<h2>DCS Defender Robotics #15815</h2>
				<h1 class="display-3 text-shadow-3">Programming</h1>			
			</div>
		</div>
		
		<div class="d-flex mt-lg-5 gap-4 flex-column flex-md-row align-items-start align-items-md-stretch justify-content-start justify-content-md-center flex-wrap p-3">
			<? foreach ($cards as $c) { ?>
				<div class="card card-standard">
					<div class="card-body p-lg-4">
						<h3 class="card-title ps-2 pt-3 d-flex align-items-center fw-bold <?= $c['icon'] ? "justify-content-between" : "" ?>">
							<span><?= $c['title'] ?></span>
							<? if ($c['icon']) { ?>
								<i class="<?= $c['icon'] ?> fa-2xl"></i>
							<? } ?>
						</h3>
						<? foreach ($c['items'] as $i) { ?>
							<div class="d-flex gap-3 mt-4">
								<div><i class="fa-duotone <?= $i['icon'] ?> fa-3x text-secondary fa-fw"></i></div>
								<div>
									<div><a href="<?= $i['url'] ?>" target="<?= substr($i['url'], 0, 1) == "h" ? " target=\"_blank\"" : "" ?>"><?= $i['title'] ?></a></div>
									<div class="small text-secondary"><?= $i['description'] ?></div>
								</div>
							</div>			
						<? } ?>
					</div>
				</div>
			<? } ?>
			

		</div>
	<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>
	
		<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
	</body>
</html>