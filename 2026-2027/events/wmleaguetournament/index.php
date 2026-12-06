<html>
	<head>
		<title>West Michigan League Tournament, 12/04/26 - 12/05/26</title>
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

		<div id="page-header">
			<div class="img-header"></div>
			<div class="position-absolute start-0 end-0 text-white text-center" style="bottom:1rem;">
				<h2>DCS Defender Robotics #15815</h2>
				<h1 class="display-3 text-shadow-3">West Michigan League Tournament, 12/04/26 &ndash; 12/05/26</h1>			
			</div>
		</div>
		

		
		
		
	<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>
	
		<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
		<script type="module">
			import { loadData } from "/includes/ftc_event.js";
			loadData("2627-FIM-USMINWCMP", {
				"ending": "Member of the Finalist Alliance",
				"captain": "Captain of Alliance 3",
				"awards": [
					"First place, Inspire Award"
				],
				"advancement": "Advanced to the State Championship",
				"notStarted": {
					"fa-map-location": "Grand Rapids University Preparatory; Grand Rapids, MI",
					// "fa-clock": "7am - 7pm",
					"fa-calendar-star": "Friday December 4, 2026 to<br/>Saturday December 5, 2026",
				}
			}, {
				"ftcSeason": "2026",
				"ftcEventKey": "USMIWMLT",
				"streamUrl": "https://www.youtube.com/live/Yw2Q-juhGfQ",
				// "itinerary": "https://dcsrobotics.club/2025-2026/events/mistate/dcs_itinerary.pdf",
				"xeventInfo": "https://docs.google.com/document/d/e/2PACX-1vQl0g7kexs1imPOsSG1jGo6E1LN-AwiqwPKZRWvKUbLRr2NuWDTXoily3faqkBpIomYkgMNw8s-MhWu/pub"	
			}
			
		);
		</script>
	</body>
</html>