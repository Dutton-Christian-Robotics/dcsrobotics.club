<html>
	<head>
		<title>West Michigan League Event 2, 11/07/26 PM</title>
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
				<h1 class="display-3 text-shadow-3">West Michigan League Event 3, 11/07/26 PM</h1>			
			</div>
		</div>
		

		
		
		
	<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>
	
		<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
		<script type="module">
			import { loadData } from "/includes/ftc_event.js";
			loadData("2627-FIM-WMM2", 
				{
					// "ending": "Started the season with a 4-1 record",
				// 	"alliance": "Picked as partner for Alliance 2",
				// 	"awards": [
				// 		"First place, Think Award"
				// 	],
				// 	"advancement": "Advanced to the State Championship",
				// 	"notStarted": {
				// 		"fa-map-location": "East Kentwood High School, Freshman Campus",
				// 		"fa-clock": "7am - 7pm",
				// 		"fa-calendar-star": "Saturday November 1, 2025",
				// 	}
				},
				{
					"ftcSeason": "2026",
					"ftcEventKey": "USMIWMM3",
					// "streamUrl": "https://www.youtube.com/watch?v=1K5DNOqzuIg",
					// "eventInfo": "https://docs.google.com/document/d/e/2PACX-1vQl0g7kexs1imPOsSG1jGo6E1LN-AwiqwPKZRWvKUbLRr2NuWDTXoily3faqkBpIomYkgMNw8s-MhWu/pub"	
				},
				// {
				// 	3: "https://www.youtube.com/embed/frkBi3i3X1w?si=UWzLPcgyylB_60wL",
				// 	18: "https://www.youtube.com/embed/23r2LvXjw2I?si=GVs3Hysq9Zj9xaFe",
				// 	25: "https://www.youtube.com/embed/SSuEU1Inbt4?si=WBAZGiyj5z9FZWt8",
				// 	35: "https://www.youtube.com/embed/WMzZnZ640NI?si=fdPHZCgJhS_Eohtd",
				// 	42: "https://www.youtube.com/embed/oGYRqvvYm8w?si=PnqtkNLd-gSoUzCW",
				// 	24001: "https://www.youtube.com/embed/U4JaibJmkdA?si=tN9LuZ8JX2rCjkmA",
				// 	27001: "https://www.youtube.com/embed/QkCLziHiOu8?si=lGS5LOa8uK40vSxZ",
				// 	29001: "https://www.youtube.com/embed/V5oiLc2w484?si=TZTw0Mqrq7WTULTv"
				// }
			
			
		);
		</script>
	</body>
</html>