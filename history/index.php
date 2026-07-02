<? include "{$_SERVER['DOCUMENT_ROOT']}/history/seasons.php"; ?>
<html>
	<head>
		<title>DCS Defender Robotics</title>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/header.php"; ?>
  
	</head>
	<body>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/navbar.php"; ?>

		<div class="position-relative h-20rem">
			<div class="img-header"></div>
			<div class="position-absolute start-0 end-0 text-white text-center" style="bottom:1rem;">
				<h2>DCS Defender Robotics #15815</h2>
				<h1 class="display-3 text-shadow-3">Team History</h1>			
			</div>
		</div>
		
		<main class="p-3 p-md-5 d-flex gap-3 flex-column flex-md-row align-items-md-start justify-content-md-center flex-wrap">
			<? 
			$n = count($seasonInfo);
			foreach (array_reverse($seasonInfo) as $s) { ?>
				<article class="card flex-basis-auto flex-basis-sm-30rem">
					<div class="card-body">
							<h3 class="card-title fw-bold d-flex align-items-center justify-content-between text-dark">
								<div>
									<h5 class="text-dcs-blue mb-0">Season <?= $n-- ?>: <?= $s['start'] ?>&ndash;<?= $s['end'] ?></h5>
									<div><?= $s['name'] ?></div>
								</div>
								<i class="fa-duotone <?= $s['icon'] ?> fa-2x text-secondary"></i>
							</h3>
							<? if ($s['description']) { ?>
								<div class="mt-4 small text-secondary">
									<? foreach ($s['description'] as $d) { ?>
										<?= $d ?>
									<? } ?>
								</div>
							<? } ?>
							<? if ($s['gameDescription']) { ?>
								<div class="d-flex gap-3 mt-4">
									<div><i class="fa-duotone fa-file-pdf fa-3x text-secondary fa-fw"></i></div>
									<div>
										<div><a href="<?= $s['gameDescription']['url'] ?>" target="_blank"><?= !!$s['gameDescription']['title'] ? $s['gameDescription']['title'] : "Game Description" ?></a></div>
										<div class="small text-secondary"><?= $s['gameDescription']['description'] ?></div>
									</div>
								</div>
							<? } ?>
							<? if ($s['website']) { ?>

								<div class="d-flex gap-3 mt-4">
									<div><i class="fa-duotone fa-sitemap fa-3x text-secondary fa-fw"></i></div>
									<div>
										<div><a href="<?= $s['website']['url'] ?>"><?= !!$s['website']['title'] ? $s['website']['title'] : "Season Website" ?></a></div>
										<div class="small text-secondary"><?= !!$s['website']['description'] ? $s['website']['description'] : "More information about the season's game and the DCS team." ?></div>
									</div>
								</div>
							<? } ?>
							<? if ($s['highlights']) { ?>
								<div class="d-flex gap-3 mt-4">
									<div><i class="fa-duotone fa-asterisk fa-3x text-secondary fa-fw"></i></div>
									<div>
										<div><a xhref="/2020-2021">Highlights</a></div>
										<div class="small text-secondary"><?= $s['highlights'] ?></div>
									</div>
								</div>
							<? } ?>
					
					
					
						</div>
					</article>			
			<? } ?>
			

		
	</main>
<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>		
		<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
	</body>
</html>