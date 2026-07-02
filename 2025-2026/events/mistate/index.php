<html>
	<head>
		<title>Michigan State Championship NW, 12/12/25 - 12/13/25</title>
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
				<h1 class="display-3 text-shadow-3">Michigan State Championship NW, 12/12/25 - 12/13/25</h1>			
			</div>
		</div>
		

		
		
		
	<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>
	
		<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
		<script type="module">
			import { loadData } from "/includes/ftc_event.js";
			loadData("2526-FIM-CMP2MC", {
				// "ending": "TBD!",
				// "captain": "Captain of Alliance 1",
				// "awards": [
				// 	"First place, Inspire Award"
				// ],
				// "advancement": "Advanced to the State Championship",
				"notStarted": {
					"fa-map-location": "Trinity Health Arena; Muskegon, MI",
					// "fa-clock": "7am - 7pm",
					"fa-calendar-star": "Friday December 12, 2025 to<br/>Saturday December 13, 2025",
				}
			}, {
				"ftcSeason": "2025",
				"ftcEventKey": "USMICMP2MC",
				"streamUrl": "https://fimav.us/live/USMICMP2MC",
				// "itinerary": "https://dcsrobotics.club/2025-2026/events/mistate/dcs_itinerary.pdf",
				"xeventInfo": "https://docs.google.com/document/d/e/2PACX-1vQl0g7kexs1imPOsSG1jGo6E1LN-AwiqwPKZRWvKUbLRr2NuWDTXoily3faqkBpIomYkgMNw8s-MhWu/pub"	
			}
			
		);
		</script>
	</body>
</html>