<html>
	<head>
		<title>Michigan State Championship NW, 12/13/24 - 12/14/24</title>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/header.php"; ?>
		<style>
			.if-loading {
				display: none;
			}
			.loading > .if-loading {
				display: flex;
			}
			.loading > *:not(.if-loading) {
				display: none;
			}
			
			#rank {
				font-weight: bold;
			}
		</style>
		<script src="https://cdn.jsdelivr.net/npm/luxon@3.5.0/build/global/luxon.min.js"></script>

	</head>
	<body>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/navbar.php"; ?>

		<div class="position-relative h-20rem">
			<div class="img-header"></div>
			<div class="position-absolute start-0 end-0 text-white text-center" style="bottom:1rem;">
				<h2>DCS Defender Robotics #15815</h2>
				<h1 class="display-3 text-shadow-3">Michigan State Championship NW, 12/13/24 - 12/14/24</h1>			
			</div>
		</div>
		
	<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>
	
		<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
		
		<script type="module">
			import { loadData } from "/includes/ftc_event.js";
			loadData("2425-FIM-CMP2",
				{
					"alliance": "Picked as partner for Alliance 4",					
				},
				{
					"ftcSeason": "2024",
					"ftcEventKey": "USMICMPFLWR",
					"eventInfo": "https://firstinmichigan.us/FTC/states-nw/",
					"eventStart": "2024-12-13T12:00",
					"schedule": "/2024-2025/events/mistate/schedule.php",
					"streamUrl": "https://www.twitch.tv/theorangealliance1"
				}			
			);
		</script>

	</body>
</html>