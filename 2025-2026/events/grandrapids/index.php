<html>
	<head>
		<title>Grand Rapids Qualifier, 11/8/25</title>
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
				<h1 class="display-3 text-shadow-3">Grand Rapids Qualifier, 11/8/25</h1>			
			</div>
		</div>
		

		
		
		
	<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>
	
		<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
		<script type="module">
			import { loadData } from "/includes/ftc_event.js";
			loadData("2526-FIM-KEQ", {
				// "ending": "TBD!",
				"captain": "Captain of Alliance 1",
				"awards": [
					"First place, Inspire Award"
				],
				"advancement": "Advanced to the State Championship",
				"notStarted": {
					"fa-map-location": "Ottawa Hills High School",
					"fa-clock": "7am - 7pm",
					"fa-calendar-star": "Saturday November 8, 2025",
				}
			}, {
				"ftcSeason": "2025",
				"ftcEventKey": "USMIGRQ",
				"xstreamUrl": "https://www.youtube.com/live/bktUyNzvGWY",
				"xeventInfo": "https://docs.google.com/document/d/e/2PACX-1vQl0g7kexs1imPOsSG1jGo6E1LN-AwiqwPKZRWvKUbLRr2NuWDTXoily3faqkBpIomYkgMNw8s-MhWu/pub"	
			}, {
				3: "https://www.youtube.com/embed/p_2zxwxncMc?si=N-DgKgubspAwhjSs",
				17: "https://www.youtube.com/embed/IC0HdxDT_sI?si=W4HWnoEMRiKX85nz",
				27: "https://www.youtube.com/embed/N8W6YTVZXJ4?si=gQNDvkAiG4P7bnhI",
				35: "https://www.youtube.com/embed/oTutsGU5Idk?si=jUnVGEx3GAQzZQzD",
				41: "https://www.youtube.com/embed/Ox-N6XPIjnk?si=ZHOTS8eT4AWv9ovj",
				23001: "https://www.youtube.com/embed/gU345tMQINw?si=AUdMfvZ3hTjw_pCT",
				25001: "https://www.youtube.com/embed/YxWi04YqpI4?si=JOPArGaen0Snbb0V",
				28001: "https://www.youtube.com/embed/ycrxPSC1RS8?si=T40ewEZymKK6Tx1D"
			}
			
		);
		</script>
	</body>
</html>