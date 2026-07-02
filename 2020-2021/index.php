<?php
	error_reporting(E_ERROR);
	$private = $_GET['pwd'] == "6729";

	$seasonInfo = array(
		"years" => "2020-2021",
		"gameName" => "Ultimate Goal",
		// "logoImageUrl" => "/images/decode_logo_side-by-side.png",
		// "fieldImageUrl" => "/images/decode_field.jpg",
		// "additionalFieldInfo" => [
		// 	array(
		// 		"url" => "/images/decode_field_detailed.jpg",
		// 		"label" => "Detailed Field Diagram"
		// 	)
		// ]
		
	);

	
	$botInfo = array(
		"photos" => [
			"/images/robots/decode/decode_render_1.png",
		],
		"features" => array(
			// array(
			// 	"key" => "Name",
			// 	"value" => "Little Tut",
			// 	"icon" => "fa-hand-wave"
			// ),
			// array(
			// 	"key" => "Drivetrain",
			// 	"value" => "four wheel mecanum, each wheel powered by a REV HD Hex motor with UltraPlanetary Gearbox and per-wheel drive belts",
			// 	"icon" => "fa-conveyor-belt"
			// ),
			// array(
			// 	"key" => "Shooter",
			// 	"value" => "double custom-molded compliant wheels powered by per-wheel REV HD Hex motors with UltraPlanetary Gearbox, with a double GoBilda SuperSpeed servo scissor lift mechanism",
			// 	"icon" => "fa-star-shooting"
			// ),
			// array(
			// 	"key" => "Intake",
			// 	"value" => "horizontally-mounted lower intake with custom-molded compliant wheels powered by a GoBilda continuous rotation servo; two vertically-mounted middle intakes with custom-molded compliant wheels each powered by a GoBilda continuous rotation servo; upper horizontally-mounted intake wheel with surgical tubing, powered by double GoBilda continuous rotation servos",
			// 	"icon" => "fa-arrow-right-to-bracket"
			// ),
			// array(
			// 	"key" => "Carousel",
			// 	"value" => "plexiglass and wire spring wheel for moving artifacts throughout the bot, powered by a REV HD Hex motor with UltraPlantary Gearbox and 90 Degree Gearbox",
			// 	"icon" => "fa-rotate-right"
			// ),
			// array(
			// 	"key" => "Lighting",
			// 	"value" => "full-color LED light strip powered by REV Blinkin Driver, capable of indicating alliance and bot status by way of color and light patterns",
			// 	"icon" => "fa-lightbulb-on"
			// ),
			// array(
			// 	"key" => "Vision",
			// 	"value" => "triple detection zone with mean saturation comparison, powered by Aluratek Ultra 2K Live camera and VisionPortal",
			// 	"icon" => "fa-lightbulb-on"
			// ),
			// array(
			// 	"key" => "Awards",
			// 	"value" => "Inspire Award, 1st Place (Grand Rapids); Think Award, 1st Place (Kentwood); Advanced to MI State Championship (Kentwood and Grand Rapids)",
			// 	"icon" => "fa-trophy"
			// ),
		)
	);
	
	$teamPhotos = [
		array(
			"url" => "/images/photos_kentwood25/team.jpg",
			"caption" => "Team photo taken on November 1, 2025"
		)	
	];
	
	$seasonResources = [
		// array(
		// 	"icon" => "fa-hourglass-half",
		// 	"title" => "Coming Soon",
		// 	"description" => "Materials for the DECODE game will be available after the reveal on September 6, 2025."
		// ),
		array(
			"icon" => "fa-circle-play",
			"title" => "Description of the Game",
			"url" => "https://www.youtube.com/watch?v=LCqWA6gSCXA",
			"description" => "This video gives an overview of how the season's game is played."
		),
		array(
			"icon" => "fa-book",
			"title" => "Competition Manual",
			"url" => "https://ftc-resources.firstinspires.org/ftc/game/manual",
			"description" => "This manual describes the general setup and play of the DECODE game."
		),
		array(
			"icon" => "fa-hundred-points",
			"title" => "Scoring Summary",
			"url" => "../images/decode_point_summary.jpg",
			"target" => "_blank",
			"description" => "This is a copy of the table from the Competition Manual which describes how to score points in the game."
		),
		array(
			"icon" => "fa-map-location",
			"title" => "Detailed Field Diagram",
			"url" => "/images/decode_field_detailed.jpg",
			"target" => "_blank",
			"description" => "A more detailed image of  what is where on the field."
		),
		array(
			"icon" => "fa-chart-line-up",
			"title" => "Advancement Summary",
			"url" => "../images/decode_advancement_summary.jpg",
			"target" => "_blank",
			"description" => "This is a copy of the table from the Competition Manual which explains how teams advance from qualification events to higher-level events."
		),
		// array(
		// 	"icon" => "fa-file-pdf",
		// 	"title" => "One Page Game Description",
		// 	"url" => "https://ftc-resources.firstinspires.org/file/ftc/game/game-one-page",
		// 	"description" => "This document is a quick summary of how the game is played and, more importantly, a summary of how points can be scored."
		// ),
		array(
			"icon" => "fa-messages-question",
			"title" => "FTC Question and Answer System",
			"url" => "https://ftc-qa.firstinspires.org",
			"description" => "This board is considered the official place to get answers to questions about the rules, gameplay, or strategy."
		),
	];

	$seasonItems = [

	];

	$seasonPhotos = [
		// array(
		// 	"url" => "images/photos_kentwood25/3855474955267872856.jpg",
		// 	"caption" => ""
		// ),
		// array(
		// 	"url" => "images/photos_kentwood25/IMG_3543.jpg",
		// 	"caption" => ""
		// ),
		// array(
		// 	"url" => "images/photos_kentwood25/PXL_20251011_133110617.jpg",
		// 	"caption" => ""
		// ),
		// array(
		// 	"url" => "images/photos_kentwood25/20251009_184823.jpg",
		// 	"caption" => ""
		// ),
		// array(
		// 	"url" => "images/photos_kentwood25/PXL_20250911_230526550.jpg",
		// 	"caption" => ""
		// ),
		// array(
		// 	"url" => "images/photos_grandrapids25/IMG_20251108_172957903.jpg",
		// 	"caption" => "Kenny, captain for our Grand Rapids qualifier. Captain Shark doo doot doo doot..."
		// ),
		// array(
		// 	"url" => "images/photos_grandrapids25/IMG_20251108_184929186.jpg",
		// 	"caption" => ""
		// ),
		// array(
		// 	"url" => "images/photos_grandrapids25/IMG_20251108_111506426_HDR.jpg",
		// 	"caption" => ""
		// ),
		// array(
		// 	"url" => "images/photos_grandrapids25/IMG_20251108_120920068.jpg",
		// 	"caption" => ""
		// ),
	];
	
	$showPageNavigation = false;
	
?><html>
	<head>
		<title><?= $seasonInfo['years'] ?>: <?= $seasonInfo['gameName'] ?></title>
		<?php include "{$_SERVER['DOCUMENT_ROOT']}/includes/header.php"; ?>
  
	</head>
	<body>
		<?php include "{$_SERVER['DOCUMENT_ROOT']}/includes/navbar.php"; ?>

		<div class="position-relative h-20rem">
			<div class="img-header"></div>
			<div class="position-absolute start-0 end-0 text-white text-center" style="bottom:1rem;">
				<h2>DCS Defender Robotics #15815</h2>
				<h1 class="display-3 text-shadow-3"><?= $seasonInfo['gameName'] ?></h1>			
			</div>
		</div>	
		
		<? if ($showPageNavigation) { ?>
			<nav xclass="d-none" class="p-3 pb-md-2 d-flex flex-wrap justify-content-center align-items-start bg-dark text-white gap-4">
				<div class="d-flex flex-column align-items-center gap-1 col-1 cursor-pointer" onclick="self.location.href='#bot'">
					<i class="fa-solid fa-robot-astromech fa-2x"></i>
					<span class="d-none d-md-block">Bot</span>
				</div>
				<div xclass="d-none" class="d-flex flex-column align-items-center gap-1 col-1 cursor-pointer" onclick="self.location.href='#team'">
					<i class="fa-solid fa-users fa-2x"></i>
					<span class="d-none d-md-block">Team</span>
				</div>
				<div class="d-flex flex-column align-items-center gap-1 col-1 cursor-pointer" onclick="self.location.href='#season'">
					<i class="fa-solid fa-calendar fa-2x"></i>
					<span class="d-none d-md-block">Season</span>
				</div>
				<div class="d-flex flex-column align-items-center gap-1 col-1 cursor-pointer" onclick="self.location.href='#game'">
					<i class="fa-solid fa-hexagon-image fa-2x"></i>
					<span class="d-none d-md-block">Game</span>
				</div>
				<div class="d-flex flex-column align-items-center gap-1 col-1 cursor-pointer" onclick="self.location.href='#organization'">
					<i class="fa-solid fa-sitemap fa-2x"></i>
					<span class="d-none d-md-block">Organization</span>
				</div>
			
			</nav>
		<? } ?>
		
		<? if (isset($botInfo)) { ?>
			<article xclass="d-none" class="p-3 p-md-5 mt-0 gap-3 d-flex flex-column flex-sm-row justify-content-sm-center align-items-start flex-wrap">
				
				<div class="d-flex flex-column text-white rounded rounded-4 bg-black-10 p-4 align-items-center" style="max-width: 50rem;">
					<h5 class="w-auto text-headline fw-normal fs-2 fw-normal text-align-center d-inline-block text-shadow-1"><a name="bot">Meet Our Bot</a></h5>
					<table class="mt-md-3">
						<tbody class="text-white fs-5 align-text-top">
							<? foreach ($botInfo['features'] as $f) { ?>
								<tr class="t">
									<td class="p-2 ps-0 text-end" style="vertical-align: middle;"><div class="bg-dark d-flex flex-column align-items-center justify-content-center rounded-3 gap-4 pt-4 pb-2 px-2"><i class="fa-solid <?= $f['icon'] ?> fa-lg text-warning"></i><span class="small"><?= $f['key'] ?></span></div></td>
									<td class="p-2" style="vertical-align: middle;"><?= $f['value'] ?></td>
								</tr>
							<? } ?>		
						</tbody>
					</table>
				</div>
				<? foreach ($botInfo['photos'] as $p) { ?>
					<div class="d-flex flex-basis-sm-20rem p-2 flex-column align-items-center">			
						<img src="<?= $p ?>" class="w-100 rounded"/>
					</div>
				<? } ?>
				<div class="d-none" xclass="d-flex flex-basis-sm-20rem flex-column  align-items-center">				
					<img src="/images/robots/intothedeep/back_perspective.png" class="w-100 bg-white p-1 rounded"/>
				</div>
				
			</article>
		<? } ?>
		
		<? if (isset($teamPhotos)) { ?>
			<article xclass="d-none" class="d-flex align-items-center justify-content-center flex-column p-3 p-md-5  bg-dark bg-opacity-50">
				<h5 class="w-auto text-headline fw-normal fs-2 text-white fw-normal text-align-center d-inline-block text-shadow-1"><a name="team">Meet the Team</a></h5>
				<div xclass="d-none" class="d-flex justify-content-center flex-column flex-md-row">
					<? foreach ($teamPhotos as $p) { ?>
						<a data-bs-toggle="modal" data-bs-target="#photoModal" data-photo-caption="<?= $p['caption'] ?>" class="cursor-pointer"><img src="<?= $p['url'] ?>" alt="<?= $p['caption'] ?>" class="mh-6rem border border-3 border-white rounded"/></a>
					<? } ?>
				</div>
			</article>		
		<? } ?>
		
		<article class="d-flex flex-column p-3 p-md-5 gap-2 justify-content-center align-items-center">
			<h5 class="w-auto text-headline text-align-center text-md-start fw-normal fs-2 text-white fw-normal d-inline-block text-shadow-1"><a name="season">Our Season</a></h5>
			
			<div class="d-flex m-md-0 gap-3 flex-wrap justify-content-center w-100">
				
				<? foreach ($seasonItems as $i) { ?>
					<div class="card bg-warning flex-grow-1 flex-lg-grow-0 flex-basis-md-30rem">
						<div class="card-body p-4 d-flex gap-3">
							<i class="<?= $i['icon'] ?> fa-3x text-dark"></i>
							<div>
								<div class="fw-bold text-black-50"><span class="fs-5"><?= $i['title'] ?></span><? if (!!$i['when']) { ?><br/><span><?= $i['when'] ?></span><? } ?></div>
								<? if (!!$i['description']) { ?>
									<div class="mt-2"><?= $i['description'] ?></div>
								<? } ?>
								<? if (!!$i['points']) { ?>
									<ul class="mt-2 mb-0 pb-0">
										<? foreach ($i['points'] as $p) { ?>
											<li><?= $p ?></li>
										<? } ?>
									</ul>
								<? } ?>
							</div>	
						</div>
						<? if (!!$i['buttons']) { ?>
							<div class="card-footer d-flex justify-content-between gap-2">
							
								<div class="d-flex gap-2">
									<? foreach ($i['buttons']['left'] as $b) { ?>
										<a href="<?= $b['url'] ?>" class="btn <?= $b['class'] ?> btn-sm text-white" role="button" <?= substr($b['url'], 0, 1) == "h" ? " target=\"_blank\"" : "" ?>><?= $b['title'] ?></a>
									<? } ?>
								</div>
								<div class="d-flex gap-2">
									<? foreach ($i['buttons']['right'] as $b) { ?>
										<a href="<?= $b['url'] ?>" class="btn <?= $b['class'] ?> btn-sm text-white" role="button"<?= substr($b['url'], 0, 1) == "h" ? " target=\"_blank\"" : "" ?>><?= $b['title'] ?></a>
									<? } ?>
								</div>
							
							</div>
						<? } ?>
					</div>
				<? } ?>
			</div>
		</article>

		<article xclass="d-none" class="p-3 py-md-4 d-flex flex-row flex-wrap justify-content-center gap-3 bg-dark align-items-center">
			<? foreach ($seasonPhotos as $p) { ?>
				<a data-bs-toggle="modal" data-bs-target="#photoModal" data-photo-caption="<?= $p['caption'] ?>" class="cursor-pointer"><img src="<?= $p['url'] ?>" class="mh-6rem border border-3 border-white rounded"/></a>
			<? } ?>
		</article>


		<article class="d-flex align-items-center justify-content-center flex-column p-3 p-md-5 bg-dark bg-opacity-50">
			<h5 class="w-auto text-headline fw-normal fs-2 text-white fw-normal text-align-center d-inline-block text-shadow-1"><a name="game">Meet the Game</a></h5>
		
			<div class="d-flex gap-3 mt-3 flex-column flex-md-row align-items-md-start justify-content-md-center">
				<div class="d-flex flex-basis-sm-40rem p-2 flex-column bg-white align-items-center rounded">
					<img src="<?= $seasonInfo['logoImageUrl'] ?> " class="" style="padding-top:0.5rem;max-height:8rem;width:auto;aspect-ratio:inherit;"/>
					<img src="/images/unknown_field.png" class="w-100 d-none"/>
					<img src="<?= $seasonInfo['fieldImageUrl'] ?>" class="w-100"/>
					<? if ($seasonInfo['additionalFieldInfo']) {
						foreach ($seasonInfo['additionalFieldInfo'] as $i) { ?>
							<div><a href="<?= $i['url'] ?>" target="_new" class="mt-3"><?= $i['label'] ?></a></div>
						<? }
					} ?>
				</div>
				<div xclass="d-none" class="card flex-basis-auto flex-basis-sm-40rem">
					<div class="card-body p-4">
						
						<h3 class="card-title fw-bold"><?= $seasonInfo['years'] ?> Season Resources</h3>
						<? foreach ($seasonResources as $r) { ?>
							<div class="d-flex gap-3 mt-4">
								<div><i class="fa-duotone <?= $r['icon'] ?> fa-3x text-secondary fa-fw"></i></div>
								<div>
									<? if (array_key_exists("url", $r)) { ?>
										<div class="mb-1"><a href="<?= $r['url'] ?>" <?= !!$r['target'] ? " target=\"" . $r['target'] . "\"" : (substr($r['url'], 0, 1) == "h" ? " target=\"_blank\"" : "") ?>><?= $r['title'] ?></a></div>
									<? } else { ?>
										<div class="mb-1 fw-bold"><?= $r['title'] ?></div>
									<? } ?>
									<div class="small text-secondary role-label"><?= $r['description'] ?></div>
								</div>
							</div>
							
						<? } ?>
						
					</div>
				</div>
		
			</div>
		</article>

		<? if (!!$subteams) { ?>
			<article xclass="d-none" class="d-flex align-items-center justify-content-center flex-column p-3 p-md-5">
				<h5 class="w-auto text-headline fw-normal fs-2 text-white fw-normal text-align-center d-inline-block text-shadow-1 mb-3"><a name="organization">Our Team Organization</a></h5>
				<div class="d-flex align-items-start flex-column flex-md-row">
					<div class="d-flex gap-3 flex-column flex-md-row justify-content-sm-center flex-wrap flex-grow-md-1">
						<? foreach ($subteams as $t) { ?>
							<? if (!array_key_exists('private', $t) || !$t['private']) { ?>
								<div class="card flex-basis-sm-25rem">
									<div class="card-body text-secondary">
										<h5 class="card-title d-flex align-items-center justify-content-between text-dark fw-bold">
											<span><?= $t['title'] ?></span>
											<i class="fa-duotone <?= $t['icon'] ?> fa-3x text-secondary"></i>
										</h5>
										<p class=""><?= $t['description'] ?></p>
										<? if (!!$t['url']) { ?>
											<div class="">
												<a href="<?= $t['url'] ?>" class="btn btn-warning text-dark">Go</a>
											</div>
										<? } ?>
									</div>
									<? if ($private && !!$t['members']) { ?>
										<div class="card-footer pt-3 <?= count($t['members']) > 1 ? "team-members" : "" ?>">
											<? foreach ($t['members'] as $m) { ?>
												<div class="team-member">
													<div><i class="fa-duotone <?= $m['role'] == "Coach" || $m['role'] == "Mentor" ? "fa-user-vneck" : "fa-user" ?> fa-2x text-opacity-50 text-body fa-fw"></i></div>
													<div>
														<div class="text-dark"><?= $m['name'] ?></div>
														<div class="small text-secondary role-label"><?= $m['role'] ?></div>
													</div>
												</div>
											<? } ?>
										</div>
									<? } ?>
								</div>
							<? } ?>
						<? } ?>
					</div>
				</div>
			</article>
		<? } ?>
<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>
		<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/photoModal.php"; ?>				
	</body>
</html>