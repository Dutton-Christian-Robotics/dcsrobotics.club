<?php
error_reporting(E_ERROR);
$private = $_GET['pwd'] == "6729";

include "{$_SERVER['DOCUMENT_ROOT']}/history/seasons.php";
?><html>
	<head>
		<title>DCS Defender Robotics: Wall of Family</title>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/header.php"; ?>
  
	</head>
	<body>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/navbar.php"; ?>

		<div class="position-relative h-20rem">
			<div class="img-header"></div>
			<div class="position-absolute start-0 end-0 text-white text-center d-flex flex-column align-items-center" style="bottom:1rem;">
				<h2>DCS Defender Robotics #15815</h2>
				<h1 class="display-3 text-shadow-3">Wall of Family</h1>		
				<div class="d-flex align-items-stretch gap-2">
					<select id="displayControl" class="form-select text-bg-warning border-dark w-max-content">
						<option selected>Show&hellip;</option>
						<option>Individuals</option>
						<option>By Season</option>
						<option>By Family</option>
						<option>By Role</option>
						<option>As Timeline</option>
					</select>	
					<button id="show-display-options" type="button" class="btn btn-transparent-white"><i class="fa-solid fa-ellipsis"></i></button>
					<div class="d-none align-items-center gap-4 ms-4" id="more-display-options">
						<div class="form-check form-switch">
							<input class="form-check-input warning" type="checkbox" role="switch" id="reverse-sort">
							<label class="form-check-label" for="reverse-sort">Reverse</label>
						</div>
						<? if ($private) { ?>
							<div class="form-check form-switch">
								<input class="form-check-input warning" type="checkbox" role="switch" id="toggle-photos">
								<label class="form-check-label" for="toggle-photos">Photos</label>
							</div>
						<? } ?>
						<input class="form-control bg-white-10 text-white border-white" type="search" placeholder="Filter..." aria-label="Filter..." id="search-filter">
						<button id="hide-display-options" type="button" class="text-white btn"><i class="fa-solid fa-times"></i></button>
					</div>
				</div>
			</div>
		</div>
		
		<div class="p-3 p-md-4 d-flex gap-3 align-items-md-start justify-content-md-center flex-wrap" id="content-wrapper">
			

		</div>
		<script type="module">
			import { people as rawPeople } from "/family/data.js";
			//import { seasonInfo } from "/history/seasons.js";
			<?
				echo("const seasonInfo = new Map([\n");
				foreach ($seasonInfo as $y => $s) {
					echo "\t\t\t\t[\"$y\", { name: \"".$s['name']."\", start: \"".$s['start']."\", end: \"".$s['end']."\", icon: \"".$s['icon']."\" } ],\n";
				}
				echo("\t\t\t]);\n");
			?>
			import { DomElement, el, div, p, img, button, i, ul, li, a, span, h, capitalize, toOrdinal, partition, sortObjectArray, debounce } from "/includes/library.js";
			
			let reverseSort = true;
			let showPhotos = false;
			rawPeople.forEach((p, i) => {
				p.id = i;
			});
			
			<? if (!$private) { ?>
				rawPeople.forEach((p, i) => {
					p.lastName = p.lastName.replaceAll(/[a-z]/g, "");
				});
			<? } ?>
	
			el('#show-display-options').onClick(() => {
				el('#more-display-options').show();
				el('#show-display-options').hide();
			});

			el('#hide-display-options').onClick(() => {
				el('#more-display-options').hide();
				el('#show-display-options').show();
			});
			
			el('#reverse-sort').onChange(() => {
				reverseSort = !reverseSort;
				changePeopleDisplay();
			});

			el('#toggle-photos').onChange(() => {
				showPhotos = !showPhotos;
				changePeopleDisplay();
			});

			el('#search-filter').onInput(debounce(() => {
				displayPeople(displayControl.value);
			}, 500, false));
			
			el('html').addEventListener("keyup", (event) => {
				if (event.key == '/') {
					el('#more-display-options').show();
					el('#show-display-options').hide();
					el('#search-filter').el.focus();
				}
			});
	
			const thisSeason = Math.max(...Array.from(seasonInfo.values()).map((s) => +s.start));
	
			const displayControl = DomElement.id('displayControl');
			const contentWrapper = DomElement.id('content-wrapper');
			
			const iconMapper = {
				"Member": "fa-user",
				"Mentor": "fa-user-vneck",
				"Jr Mentor": "fa-user-vneck",
				"Coach": "fa-user-vneck"
			}
			
			
			
			displayControl.onChange(() => changePeopleDisplay());
			
			sortObjectArray(rawPeople, (p) => `${p.lastName}, ${p.firstName}`).forEach((p) => {
				p.years = new Set(p.roles.flatMap((r) => {
					r.start = +r.start;
					if (r.end == "?") {
						r.end = thisSeason + 1;
					} else {
						r.end = +r.end;
					}
					return Array.from({ length: (r.end - r.start) }, (v, i) => i + r.start);
				}));
				
				p.seasons = Array.from(seasonInfo.values())
					.filter((s) => p.years.has(+s.start));
				
			});

			
			
			function changePeopleDisplay() {
				displayPeople(displayControl.value);
			}
			
			function displayPeople(grouping = null) {
				let matchingPeople;
				const searchFilter = el('#search-filter').value;
				const re = new RegExp(searchFilter, "i");
				if (/\w/.test(searchFilter)) {
					matchingPeople = [...rawPeople].filter((p) => 
						re.test(p.firstName)
						|| re.test(p.lastName)
					);
				} else {
					matchingPeople = [...rawPeople];
				}
				contentWrapper.eraseContents();
				let groups;
				
				if (grouping == "By Season") {
					groups = new Map(Array.from(seasonInfo.values()).map((s) => {
						return [`${s.start}&ndash;${s.end} &bull; ${s.name}`, matchingPeople.filter((p) => p.seasons.includes(s))];
					}));
				} else if (grouping == "By Role") {
					groups = new Map(["Member", "Coach", "Mentor", "Jr Mentor"].map((x) => {
						return [x, matchingPeople.filter((p) => p.roles.some((r) => r.role == x))];
					}));
					
					// const temp = partition(awards, (x) => x.season);
					// groups = new Map();
					// Object.keys(temp)
					// 	.toSorted((a, b) => +b - +a)
					// 	.forEach((k) => groups.set(k, temp[k]));

				} else if (grouping == "By Family") {
					const temp = partition(matchingPeople, (x) => (x.family ?? ''));
					groups = new Map();
					Object.keys(temp)
						.toSorted((a, b) => a.localeCompare(b))
						.forEach((k) => groups.set(k, temp[k]));

				} else if (grouping == "By Award") {
					// const temp = partition(awards, (x) => x.name);
					// groups = new Map();
					// Object.keys(temp)
					// 	.toSorted((a, b) => a.localeCompare(b))
					// 	.forEach((k) => groups.set(k, temp[k]));

				} else if (grouping == "By Position") {
					// const mapper = {
					// 	1: "First",
					// 	2: "Second",
					// 	3: "Third"
					// }
					// const temp = partition(awards, (x) => x.position);
					// groups = new Map();
					// Object.keys(temp)
					// 	.toSorted((a, b) => a.localeCompare(b))
					// 	.forEach((k) => groups.set(mapper[k], temp[k]));

				} else {
					groups = new Map([["", sortObjectArray(matchingPeople, (p) => `${p.lastName}, ${p.firstName}`, !reverseSort)]]);
				}
				
				if (grouping !== "As Timeline") {
					
					contentWrapper.append(
						...Array.from(groups.entries()).map(([groupLabel, groupPeople]) =>
							div().addClass('w-100 mb-5').append(
								!!groupLabel ? h(3, groupLabel).addClass('border-bottom border-dark mt-3 pb-2 mb-4 text-black-50') : null,
								div().addClass('d-grid gap-4 align-items-start').setStyle('grid-template-columns: repeat(auto-fill, minmax(16rem, 1fr));').append(
								// div().addClass('d-flex flex-row flex-wrap gap-4'+(!groupLabel ? ' justify-content-center' : '')).append(
									groupPeople.map((p) =>
										div().addClass(`flex-grow-0 flex-shrink-0 rounded-4 family-member person-${p.id}`).append(
											div().addClass("card-header d-flex flex-column align-items-center p-3").append(
												(
													!!showPhotos && Object.hasOwn(p, 'photos') && (p.photos.length > 0)
														? div().addClass('thumbnail').setStyle(`background-image: url(/family/photos/${p.photos[0].filename});`)
														: DomElement.i("fa-duotone fa-user fa-3x text-black-25 mb-2")
												),
												h(5, `${p.firstName} ${p.lastName}`).addClass("card-title p-0 m-0 text-white"),
												div().addClass('d-flex flex-wrap justify-content-center mt-2 pt-1 gap-2').append(
													p.seasons.map((x) => 
														a('', `/${x.start}-${x.end}`).addClass('link-black-50').append(
															i(`fa-duotone ${x.icon}`)
														)
													)
												),
				
											),
											div().addClass("card-body d-flex flex-column align-items-center pb-3 text-black-50").append(
												...(p.roles ?? []).map((r) =>
													div().addClass("d-flex gap-1").append(
														span(r.role),
														span("&bull;").addClass("text-black-25"),
														span(r.start + (!!r.end ? ` &ndash; ${r.end}` : ''))
														
													)
												),
												<? if ($private) { ?>
												(!!p.photos
													? div().addClass('mt-2').append(
														a().addClass('link-black-25').setAttribute(
															['data-bs-toggle', 'modal'],
															['data-bs-target', '#photoModal'],
															['data-photos-prefix', '/family/photos/'],
															['data-photos', encodeURI(JSON.stringify(p.photos))]
															// ['data-photo-url', `/family/photos/${p.photos[0].filename}`],
															// ['data-photo-caption', p.photos[0].caption]
														).append(
															i(`fa-duotone fa-camera`)
														)
													)
													: null
												)
												<? } ?>
											)
										)
									)
								)
							)
						),
						div(`${rawPeople.length} individuals`).addClass('text-black-25 fst-italic')
					);
				} else {
					// const roles = rawPeople.flatMap((p, id) => p.roles.map((r) => ({...r, lastName: p.lastName, firstName: p.firstName, id})));
					
					const roles = sortObjectArray([...matchingPeople], (p) => p.roles.reduce((sum, r) => sum + (+r.end - +r.start), 0), reverseSort).flatMap((p, id) => p.roles.map((r) => ({...r, lastName: p.lastName, firstName: p.firstName, pid: p.id, photos: p['photos'] ?? null, id})));
					
					// const byStart = partition(roles, (r) => r.start);
					contentWrapper.append(
						div().addClass('d-grid w-100 timeline').setStyle('grid-auto-flow: row dense; grid-template-columns: '+ Array.from(seasonInfo.values()).map((s) => `[s${s.start}] 1fr`).join(' ') + ` [s${thisSeason + 1}];`).append(
							...Array.from(seasonInfo.values()).map((s) => 
								div().addClass('d-flex flex-column gap-2 p-2 mb-3 border-bottom').setStyle('border-color: rgba(0, 0, 0, 0.25) !important;').append(
									i(`fa-duotone ${s.icon} fa-3x text-black-25`),
									div().append(
										div(s.name).addClass('fw-bold fs-5'),
										div(`${s.start} &ndash; ${s.end}`).addClass('small text-black-50')
									)
								)
							),
							...roles.map((r) => div().addClass(`family-member p-2 m-1 rounded-3 person-${r.pid}`).setStyle(`grid-column: s${r.start} / s${r.end};`).append(
									div().addClass('d-flex gap-2 align-items-center').append(
										(
											!!showPhotos && Object.hasOwn(r, 'photos') && !!r.photos && (r.photos.length > 0)
												? div().addClass('thumbnail mb-0').setStyle(`background-image: url(/family/photos/${r.photos[0].filename});`)
												: DomElement.i(`fa-duotone ${iconMapper[r.role]} fa-2x text-black-25`)
										),
	
										div().append(
											div().addClass('d-flex align-items-center gap-2').append(
												div(`${r.firstName} ${r.lastName}`).addClass('text-white'),
												<? if ($private) { ?>
												(!!r.photos && (r.photos.length > 0)
													? a().addClass('link-black-25').setAttribute(
															['data-bs-toggle', 'modal'],
															['data-bs-target', '#photoModal'],
															['data-photos-prefix', '/family/photos/'],
															['data-photos', encodeURI(JSON.stringify(r.photos))]
															// ['data-photo-url', `/family/photos/${p.photos[0].filename}`],
															// ['data-photo-caption', p.photos[0].caption]
														).append(
															i(`fa-duotone fa-camera`)
														)
													: null
												)
												<? } ?>
											),
											div().addClass('d-flex gap-1 small').append(
												div(r.role).addClass('text-black-50'),
												div('&bull;').addClass('text-black-25'),
												div(`${r.start} &ndash; ${r.end}`).addClass('text-black-50')
											)
										)
									)
								)
								.onMouseOver(() => {
									DomElement.all(`.person-${r.pid}`).forEach((e) => el(e).addClass('family-member-hover'))
								})
								.onMouseOut(() => {
									DomElement.all(`.person-${r.pid}`).forEach((e) => el(e).removeClass('family-member-hover'))
								})
							)
						)
					)
					
				}
			}
			
			displayPeople();			
		
		
		</script>
<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>
				<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/photoModal.php"; ?>						
	</body>
</html>