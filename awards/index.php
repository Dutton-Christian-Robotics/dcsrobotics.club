<html>
	<head>
		<title>DCS Defender Robotics: Awards</title>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/header.php"; ?>
  
	</head>
	<body>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/navbar.php"; ?>

		<div id="page-header">
			<div class="img-header"></div>
			<div class="position-absolute start-0 end-0 text-white text-center d-flex flex-column align-items-center" style="bottom:1rem;">
				<h2>DCS Defender Robotics #15815</h2>
				<h1 class="display-3 text-shadow-3">Awards</h1>		
				<select id="groupingControl" class="form-select text-bg-warning border-dark w-max-content">
				  <option selected>Display awards&hellip;</option>
				  <option>Together</option>
				  <option>By Season</option>
				  <option>By Event</option>
				  <option>By Award</option>
				  <option>By Position</option>
				</select>	
			</div>
		</div>
		
		<div class="p-3 p-md-5 d-flex gap-5 flex-column align-items-md-start justify-content-md-center flex-wrap" id="content-wrapper">
			

		</div>
<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>		
		<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
		<script type="module">
			import { DomElement, el, div, p, button, i, ul, li, a, span, h, capitalize, toOrdinal, partition } from "/includes/library.js";
	
			const groupingControl = DomElement.id('groupingControl');
			const contentWrapper = DomElement.id('content-wrapper');
			
			groupingControl.onChange(() => changeAwardDisplay());

			const awards = [
				{
					name: "Inspire Award",
					type: "inspire",
					positionLabel: "First Place",
					position: "1",
					season: "2026",
					seasonName: "BIOBUZZ",
					seasonLink: "/2026-2027",
					eventName: "West Michigan League Tournament",
					eventLink: "/2026-2027/events/wmleaguetournament"
				},
				{
					name: "Finalist Alliance",
					type: "winner",
					// positionLabel: "First Place",
					position: "2",
					season: "2026",
					seasonName: "BIOBUZZ",
					seasonLink: "/2026-2027",
					eventName: "West Michigan League Tournament",
					eventLink: "/2026-2027/events/wmleaguetournament"
				},
				{
					name: "Advanced To States",
					type: "stateadvance",
					// positionLabel: "Third Place",
					position: "0",
					season: "2026",
					seasonName: "BIOBUZZ",
					seasonLink: "/2026-2027",
					eventName: "West Michigan League Tournament",
					eventLink: "/2026-2027/events/wmleaguetournament"
				},
				{
					name: "Advanced To States",
					type: "stateadvance",
					// positionLabel: "Third Place",
					position: "0",
					season: "2026",
					seasonName: "BIOBUZZ",
					seasonLink: "/2026-2027",
					eventName: "Kentwood Qualifier",
					eventLink: "/2026-2027/events/grandrapids"
				},
				{
					name: "Inspire Award",
					type: "inspire",
					positionLabel: "Third Place",
					position: "3",
					season: "2026",
					seasonName: "BIOBUZZ",
					seasonLink: "/2026-2027",
					eventName: "Kentwood Qualifier",
					eventLink: "/2026-2027/events/grandrapids"
				},
				{
					name: "Advanced To States",
					type: "stateadvance",
					// positionLabel: "Third Place",
					position: "0",
					season: "2025",
					seasonName: "DECODE",
					seasonLink: "/2025-2026",
					eventName: "Grand Rapids Qualifier",
					eventLink: "/2025-2026/events/grandrapids"
				},
				{
					name: "Advanced To States",
					type: "stateadvance",
					// positionLabel: "Third Place",
					position: "0",
					season: "2025",
					seasonName: "DECODE",
					seasonLink: "/2025-2026",
					eventName: "Kentwood Qualifier",
					eventLink: "/2025-2026/events/kentwood"
				},
				{
					name: "Inspire Award",
					type: "inspire",
					positionLabel: "First Place",
					position: "1",
					season: "2025",
					seasonName: "DECODE",
					seasonLink: "/2025-2026",
					eventName: "Grand Rapids Qualifier",
					eventLink: "/2025-2026/events/grandrapids"
				},
				{
					name: "Think Award",
					type: "think",
					positionLabel: "First Place",
					position: "1",
					season: "2025",
					seasonLink: "/2025-2026",
					seasonName: "DECODE",
					eventName: "Kentwood Qualifier",
					eventLink: "/2025-2026/events/kentwood"
				},
				{
					name: "Advanced To States",
					type: "stateadvance",
					// positionLabel: "Third Place",
					position: "0",
					season: "2024",
					seasonLink: "/2024-2025",
					seasonName: "Into the Deep",
					eventName: "Fruitport Qualifier",
					eventLink: "/2024-2025/events/fruitport"
				},
				{
					name: "Inspire Award",
					type: "inspire",
					positionLabel: "Third Place",
					position: "3",
					season: "2024",
					seasonLink: "/2024-2025",
					seasonName: "Into the Deep",
					eventName: "Fruitport Qualifier",
					eventLink: "/2024-2025/events/fruitport"
				},
				{
					name: "Finalist Alliance",
					type: "winner",
					// positionLabel: "Third Place",
					position: "2",
					season: "2024",
					seasonLink: "/2024-2025",
					seasonName: "Into the Deep",
					eventName: "Fruitport Qualifier",
					eventLink: "/2024-2025/events/fruitport"
				},
				{
					name: "Design Award",
					type: "design",
					positionLabel: "First Place",
					position: "1",
					season: "2024",
					seasonLink: "/2024-2025",
					seasonName: "Into the Deep",
					eventName: "Kentwood Qualifier",
					eventLink: "/2024-2025/events/kentwood"
				},
				{
					name: "Motivate Award",
					type: "motivate",
					positionLabel: "Third Place",
					position: "3",
					season: "2023",
					seasonLink: "/2023-2024",
					seasonName: "CenterStage",
					eventName: "Fruitport Qualifier",
					eventLink: "/2023-2024/events/fruitport"
				},
				{
					name: "Innovate Award",
					type: "innovate",
					positionLabel: "Second Place",
					position: "2",
					season: "2023",
					seasonLink: "/2023-2024",
					seasonName: "CenterStage",
					eventName: "Kentwood Qualifier",
					eventLink: "/2023-2024/events/kentwood"
				},
				{
					name: "Division Finalist Alliance",
					type: "divisionwinner",
					// positionLabel: "First Place",
					position: "2",
					season: "2022",
					seasonLink: "/2022-2023",
					seasonName: "PowerPlay",
					eventName: "Michigan State Championship NW",
					eventLink: "/2022-2023/events/mistate"
				},
				{
					name: "Advanced To States",
					type: "stateadvance",
					// positionLabel: "Third Place",
					position: "0",
					season: "2022",
					seasonLink: "/2022-2023",
					seasonName: "PowerPlay",
					eventName: "Fruitport Qualifier",
					eventLink: "/2022-2023/events/fruitport"
				},
				{
					name: "Inspire Award",
					type: "inspire",
					positionLabel: "First Place",
					position: "1",
					season: "2022",
					seasonLink: "/2022-2023",
					seasonName: "PowerPlay",
					eventName: "Fruitport Qualifier",
					eventLink: "/2022-2023/events/fruitport"
				},
				{
					name: "Finalist Alliance",
					type: "winner",
					// positionLabel: "First Place",
					position: "2",
					season: "2022",
					seasonLink: "/2022-2023",
					seasonName: "PowerPlay",
					eventName: "Fruitport Qualifier",
					eventLink: "/2022-2023/events/fruitport"
				},
				{
					name: "Design Award",
					type: "design",
					positionLabel: "Second Place",
					position: "2",
					season: "2022",
					seasonLink: "/2022-2023",
					seasonName: "PowerPlay",
					eventName: "Fruitport Qualifier",
					eventLink: "/2022-2023/events/fruitport"
				},
				{
					name: "Innovate Award",
					type: "innovate",
					positionLabel: "Third Place",
					position: "3",
					season: "2022",
					seasonLink: "/2022-2023",
					seasonName: "PowerPlay",
					eventName: "Fruitport Qualifier",
					eventLink: "/2022-2023/events/fruitport"
				},
				{
					name: "Design Award",
					type: "design",
					positionLabel: "First Place",
					position: "1",
					season: "2022",
					seasonLink: "/2022-2023",
					seasonName: "PowerPlay",
					eventName: "Kentwood Qualifier",
					eventLink: "/2022-2023/events/kentwood"
				},
				{
					name: "Advanced To States",
					type: "stateadvance",
					// positionLabel: "Third Place",
					position: "0",
					season: "2019",
					seasonLink: "/2019-2020",
					seasonName: "SkyStone",
					eventName: "Kentwood Qualifier",
					eventLink: "/2019-2020/events/kentwood"
				},
				{
					name: "Winning Alliance",
					type: "winner",
					// positionLabel: "First Place",
					position: "1",
					season: "2019",
					seasonLink: "/2019-2020",
					seasonName: "SkyStone",
					eventName: "Kentwood Qualifier",
					eventLink: "/2019-2020/events/kentwood"
				},
				
			];
			
			function changeAwardDisplay() {
				displayAwards(groupingControl.value);
			}
			
			function displayAwards(grouping = null) {
				contentWrapper.eraseContents();
				let groups;
				
				if (grouping == "By Season") {
					const temp = partition(awards, (x) => x.season);
					groups = new Map();
					Object.keys(temp)
						.toSorted((a, b) => +b - +a)
						.forEach((k) => groups.set(k, temp[k]));

				} else if (grouping == "By Event") {
					const temp = partition(awards, (x) => x.eventName);
					groups = new Map();
					Object.keys(temp)
						.toSorted((a, b) => a.localeCompare(b))
						.forEach((k) => groups.set(k, temp[k]));

				} else if (grouping == "By Award") {
					const temp = partition(awards, (x) => x.name);
					groups = new Map();
					Object.keys(temp)
						.toSorted((a, b) => a.localeCompare(b))
						.forEach((k) => groups.set(k, temp[k]));

				} else if (grouping == "By Position") {
					const mapper = {
						0: "n/a",
						1: "First",
						2: "Second",
						3: "Third"
					}
					const temp = partition(awards, (x) => x.position);
					groups = new Map();
					Object.keys(temp)
						.toSorted((a, b) => a.localeCompare(b))
						.forEach((k) => groups.set(mapper[k], temp[k]));

				} else {
					groups = new Map(Object.entries({
						"": awards
					}));

				}
				
				contentWrapper.append(
					Array.from(groups.entries()).map(([groupLabel, groupAwards]) =>
						div().addClass('w-100').append(
							!!groupLabel ? h(3, groupLabel).addClass('border-bottom border-dark pb-2 mb-4 text-black-50') : null,
							div().addClass('d-flex flex-row flex-wrap gap-4'+(!groupLabel ? ' justify-content-center' : '')).append(
								groupAwards.map((x) => 
									div().addClass('d-flex flex-column align-items-scenter gap-2').setStyle("width", "15rem").append(
										DomElement.img(`/awards/images/${x.type}_${x.position}.png`),
										div().addClass('d-flex flex-column align-items-center').append(
											a(`${x.season} / ${x.seasonName}`, x.seasonLink).addClass('link-dark fs-4 link-underline-opacity-0 link-underline-opacity-100-hover fw-bold mb-0'),
											a(x.eventName, x.eventLink).addClass('link-dark')
										)
				
									)
								)
							)
						)
					)
				)
			}
			
			displayAwards();			
		
		
		</script>
	</body>
</html>