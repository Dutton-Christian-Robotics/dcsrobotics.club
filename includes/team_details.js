import { FtcScoutApi, FtcTeam, DcsApi, LocalFtcEventApi, FtcEvent, FtcAwardGiven } from "/includes/api_library.js";
import { DomElement, el, div, p, button, i, ul, li, a, span, h, capitalize, toOrdinal, dialog, header, sortObjectArray } from "/includes/library.js";


function generateTeamDataForEvent(team, thisEvent, shouldShow = false) {
	// console.debug(team, thisEvent, shouldShow);
	const teamNumber = team.teamNumber ?? team.number;
	const eventStats = thisEvent.statsByTeam.get(teamNumber);
	const eventAwards = thisEvent.awardsByTeam.get(teamNumber.toString());
	// console.debug(team, thisEvent, thisEvent.awardsByTeam, thisEvent.awardsByTeam.has(team.teamNumber.toString(),), eventAwards);
	
	
	return div().setId(`team-details-for-event-${thisEvent.eventCode ?? thisEvent.code}`).addClass(!shouldShow ? 'd-none' : null).append(
		div().addClass('mb-3').append(
			div(thisEvent.name ?? thisEvent.eventName).addClass('event-name text-dark'),
			div().addClass('d-flex align-items-center justify-content-center gap-1 event-date').append(
				div(`${thisEvent.eventCity ?? thisEvent.city}, ${thisEvent.eventState ?? thisEvent.state}`),
				div("&bull;"),
				div(luxon.DateTime.fromISO(thisEvent.start ?? thisEvent.startDate).toFormat('cccc LLLL d, yyyy'))
			)
		),
		(!!eventStats
			? div().addClass('stats fs-3').append(
				div().setStyle("--stat-bg: var(--bs-success); --stat-color: white;").append(
					div().addClass('d-flex align-items-center gap-2').append(
						i('fa-solid opacity-50 fa-thumbs-up'),
						span('Wins'),
					),
					div().setText(eventStats.wins)
				),
				div().setStyle("--stat-bg: var(--bs-primary); --stat-color: white;").append(
					div().addClass('d-flex align-items-center gap-2').append(
						i('fa-solid opacity-50 fa-arrow-up-1-9'),
						span('Rank'),
					),
					div().setText(eventStats.rank),
				),
				div().setStyle("--stat-bg: var(--bs-danger); --stat-color: white;").append(
					div().addClass('d-flex align-items-center gap-2').append(
						i('fa-solid opacity-50 fa-thumbs-down'),
						span('Losses'),
					),
					div().setText(eventStats.losses),
				),
				div().setStyle("--stat-bg: var(--bs-primary); --stat-color: white;").append(
					div().addClass('d-flex align-items-center gap-2').append(
						i('fa-solid opacity-50 fa-calculator'),
						span('Avg RP'),
					),
					div().setText((eventStats.rp ?? eventStats.rankingPoints).toFixed()),
				),
				div().setStyle("--stat-bg: purple; --stat-color: white;").append(
					div().addClass('d-flex align-items-center gap-2').append(
						i('fa-solid opacity-50 fa-circle-equals'),
						span('Ties'),
					),
					div().setText(eventStats.ties),
				)
			)
			: div().addClass('d-flex justify-content-center align-items-center gap-2').append(
				i('fa-duotone fa-hourglass-clock fa-lg'),
				div("Results are not available for this event yet.").addClass('fst-italic'),
			)
		),
		(!!eventAwards && eventAwards.length > 0
			? div().addClass('awards').append(
				...sortObjectArray(eventAwards, (x) => ['Winner', 'Finalist'].includes(x.type) ? 0 : x.placement).map((award) => {
					let awardName, awardPosition, order;
					const awardMapping = {
						"Winner": {
							label: "Winning Alliance",
							icon: `fa-trophy-star`,
							order: 1
						},
						"Finalist": {
							label: "Finalist Alliance",
							icon: `fa-trophy`,
							order: 2
						}
					}
					if (Object.hasOwn(awardMapping, award.type)) {
						awardName = awardMapping[award.type].label;
						awardPosition = i(`${awardMapping[award.type].icon} fa-duotone fa-xl text-black-75`);
						order = awardMapping[award.type].order;
	
					} else {
						awardName = `${award.type} Award`;
						awardPosition = span(toOrdinal(award.placement).replace(/([a-z]+$)/i, (x) => `<sup>${x}</sup>`));
						order = award.placement;
					}
					return div().addClass(`award-block award-placement-${order}`).append(
						div().append(awardPosition),
						div(awardName)
					)
				})
			)
			: null
		)
	)
}

export async function showTeamDetailsDialog(teamInfo, ftcEvent, seasonCode) {
	let thisEvent = ftcEvent;

	const api = new FtcScoutApi({ seasonCode });
	
	const teamEvents = await api.getTeamEvents(teamInfo.teamNumber)
		.then((result) => !!result.ok ? result.json() : null)
		.then((teamEventsData) => 
			Promise.allSettled(
				teamEventsData.map((teamEventData) => {
					let eventPromise;

					if (window.allEvents.has(teamEventData.eventCode)) {
						const currentEvent = window.allEvents.get(teamEventData.eventCode);
						if (Object.hasOwn(currentEvent, 'awards') && currentEvent.awards.length > 0) {
							currentEvent.awardsByTeam = new Map(Object.entries(
								Object.groupBy(currentEvent.awards, (x) => x.teamNumber)
							));
						}
						eventPromise = Promise.resolve(currentEvent);

					} else {
						// console.debug(teamEventData);
						eventPromise = api.getEventData(teamEventData.eventCode)
							.then((fullEventResult) => !!fullEventResult.ok ? fullEventResult.json() : {})
							.then((fullEventData) => {
								let theEvent = FtcEvent.fromJson(fullEventData);
								window.allEvents.set(teamEventData.eventCode, theEvent);
								return theEvent;
							})
							.then((theEvent) => 
								api.getEventAwardsData(theEvent.eventCode ?? theEvent.code)
									.then((awardResults) => !!awardResults.ok ? awardResults.json() : {})
									// .then((result) => { console.debug(result); return result; })
									.then((awardsData) => {
										// console.debug(theEvent, awardsData);
										theEvent.awardsByTeam = new Map(
											Object.entries(
												Object.groupBy(
													awardsData.map((awardData) => {
														const award = new FtcAwardGiven();
														
														// console.debug(awardData);
														
														Object.entries(awardData).forEach(([k, v]) => award[k] = v);

														// Object.entries(FtcScoutApi.eventAwardMapper).forEach(([a, b]) => {
														// 	award[a] = awardData[b];
														// });
														// console.debug(award);
														return award;
													}),
													(x) => x.teamNumber
												)
											)
										);
										// console.debug(theEvent, theEvent.awardsByTeam);
										return theEvent;	
									})
									// .catch((err) => console.error(err))
							)
					}
					return eventPromise
						.then((theEvent) => {
							theEvent.statsByTeam.set(teamInfo.teamNumber, teamEventData.stats ?? null);
							// console.debug(theEvent);
							return theEvent;
						})
				})
				
			)
			.then((promises) => {
				// console.debug(promises);
				return promises.map((p) => p.status == 'fulfilled' ? p.value : null)//.filter((p) => !!p);
			})
		);

		// console.debug(teamEvents);
	// console.debug(team);

	let team;
	if (!!thisEvent) {
		team = thisEvent.team(teamInfo.teamNumber);
	} else {
		thisEvent = teamEvents[0];
		console.debug(teamEvents);
		team = await api.getTeamData(teamInfo.teamNumber)
			.then((result) => !!result.ok ? result.json() : {});
	}
	
	 
	let dialog = DomElement.from('#team-details');
	if (!!dialog || !DomElement.exists('#team-details')) {
		dialog = DomElement.dialog('team-details');
		DomElement.from('footer').prepend(dialog);
	}

	dialog.eraseContents().append(
		header().append(
			div().append(
				div().addClass('d-flex flex-column flex-md-row align-items-start align-items-md-center gap-2').append(
					h(2, team.name).addClass('m-0 p-0 fs-3'),
					div(team.teamNumber).addClass('badge text-bg-dark p-1 fs-6'),
				),
				div().append(
					div().addClass('d-flex align-items-center gap-4').append(
						div().addClass('btn-group').append(
							button('show-event-list dropdown-toggle position-relative').setDataAttribute('bs-toggle', 'dropdown').append(
								span().addClass('fa-layers fa-fw fa-xl').append(
									i('fa-solid fa-calendar'),
									span(teamEvents.length).addClass('fa-layers-text fa-inverse').setDataAttribute('fa-transform', 'shrink-11 down-3')
								)
								// span(teamEvents.length).addClass('position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-simple'),
								// i('fa-solid fa-calendar-star')	
							),
							ul('dropdown-menu shadow').append(
								...(!!teamEvents
									? sortObjectArray(teamEvents, (x) => x.start ?? x.startDate).map((event) => li().append(
										
										a(event.name ?? event.eventName, 'javascript: void(0);').addClass(`dropdown-item ${luxon.DateTime.fromISO(event.start ?? event.startDate) > luxon.DateTime.now() ? 'link-black-25' : 'link-dark'}`).setDataAttribute('event-code', event.code ?? event.eventCode)
											.onClick((clickEvent) => {
												dialog.qs('#team-details-for-event-wrapper').children().forEach((n) => n.removeClass('d-grid').addClass('d-none'));
												dialog.qs(`#team-details-for-event-wrapper #team-details-for-event-${event.code ?? event.eventCode}`).addClass('d-grid').removeClass('d-none');
											})
									))
									: null
									
								)
							)
						),
						button('close').append(
							i('fa-solid fa-times')
						).onClick(() => dialog.el.close())
					)
				)
			),
			div().addClass('team-data w-100 d-flex flex-column flex-md-row align-items-md-start justify-content-md-between').append(
				div().addClass('d-flex flex-column gap-0 fs-6 mt-2').append(
					(team.schoolName !== team.name
						? div(team.schoolName)
						: null
					),
					div(`${team.city}, ${team.state} &bull; ${team.country}`),
					div(`Rookie Year: ${team.rookieYear}`).addClass('mt-2'),
				),
				div().addClass('d-flex flex-column gap-0 fs-6 mt-2').append(
					(!!team.website
						? a("Visit the team's website", team.website)
							.addClass('link-dark link-underline-opacity-0 link-underline-opacity-100-hover link-underline-dark fs-6')
							.setAttribute('target', '_blank')
						: null
						
					),
					a("See team's FTC page", `https://ftc-events.firstinspires.org/${seasonCode}/team/${team.teamNumber}`)
						.addClass('link-dark link-underline-opacity-0 link-underline-opacity-100-hover link-underline-dark fs-6')
						.setAttribute('target', '_blank')
				)
			)
		),
		div().setId('team-details-for-event-wrapper').append(
			...sortObjectArray(teamEvents, (tEvent) => tEvent.start ?? tEvent.startDate, true).map((event, index) => generateTeamDataForEvent(team, event, (thisEvent.code ?? thisEvent.eventCode) == (event.code ?? event.eventCode)))
		)
	);
	dialog.el.showModal();
}