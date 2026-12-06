<html>
	<head>
		<title>West Michigan FIRST Tech Challenge League</title>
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
				<h1 class="display-3 text-shadow-3">West Michigan FIRST Tech Challenge League Rankings</h1>			
			</div>
		</div>
		<main class="d-flex flex-wrap align-items-start justify-content-center px-1 py-3 gap-3"></main>

		
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>
	
		<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
		<script type="module">
			import { LocalFtcEventApi } from "/includes/api_library.js";
			import { DomElement, div, span, h, i, chunkArray } from "/includes/library.js";
			import { showTeamDetailsDialog } from "/includes/team_details.js";
			
			window.allEvents = new Map();

			
			function generateTeamRowForRanking(t, extraClasses = null) {
				let d;
				if (!/d\-/.test(extraClasses)) {
					d = 'd-contents ';
				} else {
					d = '';
				}
				return div().addClass(`${d}align-items-stretch${!!extraClasses ? ' ' + extraClasses : ''}`).append(
					div().addClass('mt-2').append(
						span(t.rank).addClass('badge'),
					),
					span(t.teamNumber).addClass('mt-2'),
					div().addClass('d-flex flex-column gap-2 mt-1 mt-md-2').append(
						div(t.teamName),
						div().addClass('d-flex align-items-center flex-wrap gap-1 gap-md-2 mb-1 mb-md-2').append(
							span().addClass(`badge rounded-pill d-flex align-items-center gap-2 text-bg-simple-dark`).append(
								i(`fa-solid fa-thumbs-up`),
								span().setText(t.wins)
							),
							span().addClass(`badge rounded-pill d-flex align-items-center gap-2 text-bg-simple-dark`).append(
								i(`fa-solid fa-thumbs-down`),
								span().setText(t.losses)
							),
							span().addClass(`badge rounded-pill d-flex align-items-center gap-2 text-bg-simple-dark`).append(
								i(`fa-solid fa-circle-equals`),
								span().setText(t.ties)
							),
							span().addClass(`badge rounded-pill d-flex align-items-center gap-2 text-bg-simple-dark`).append(
								i(`fa-solid fa-calculator`),
								span().setText(`${t.sortOrder1} &bull; ${t.sortOrder2}`)
							),
							span().addClass(`badge rounded-pill d-flex align-items-center gap-2 text-bg-simple-dark`).append(
								i(`fa-solid fa-hashtag`),
								span().setText(`${t.matchesCounted} / ${t.matchesPlayed}`)
							)
						)
						// div(`${t.wins} &bull; ${t.losses} &bull; ${t.ties}`).addClass('text-white-50')
					)
				)
			
			}
			
			const api = new LocalFtcEventApi({seasonCode: '2026'});
			api.getLeagueRankings('USMI', 'WM')
				.then((response) => {
					return response.ok ? response.json() : null;
				})
				.then((data) => {
					if (!data || data.rankings.length == 0) return;
					
					chunkArray(data.rankings, 10).forEach((arr, n) => 
						
						DomElement.from('main').append(
							div().addClass('card event-rankings flex-basis-auto flex-basis-sm-30rem mx-3 m-md-0 rounded-4 overflow-hidden').append(
								div().addClass('card-header py-3 border-bottom').setStyle('--bs-card-cap-bg: rgba(0, 0, 0, .25); --bs-border-color: rgba(255, 255, 255, .35);').append(
									h(3, `${10 * n + 1} &ndash; ${10* (n + 1)}`).addClass('card-title fw-bold text-center p-0 m-0'),
								),
								div().addClass('card-body d-grid align-items-stretch alternate-rows').append(
									...arr.map((t) => generateTeamRowForRanking(t).onClick(() => showTeamDetailsDialog(t, '', '2026'))),
								)
							)
						)
					)
				})

		</script>
	</body>
</html>