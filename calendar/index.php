<?php
error_reporting(E_ERROR);
$private = $_GET['pwd'] == "6729";

include "{$_SERVER['DOCUMENT_ROOT']}/history/seasons.php";
?><html>
	<head>
		<title>DCS Defender Robotics: Calendar</title>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/header.php"; ?>
		<script src="https://cdn.jsdelivr.net/npm/luxon@3.7.2/build/global/luxon.min.js"></script>
	</head>
	<body>
		<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/navbar.php"; ?>

		<div id="page-header">
			<div class="img-header"></div>
			<div class="position-absolute start-0 end-0 text-white text-center d-flex flex-column align-items-center" style="bottom:1rem;">
				<h2>DCS Defender Robotics #15815</h2>
				<h1 class="display-3 text-shadow-3">Calendar</h1>	
				<div class="d-flex align-items-center gap-2">
					<button type="button" class="calendar-button fs-3" id="minus">
						<i class="fa-solid fa-caret-large-left"></i>
					</button>
					<div id="month-name" class="fw-bold fs-3"></div>
					<button type="button" class="calendar-button fs-3" id="plus">
						<i class="fa-solid fa-caret-large-right"></i>
					</button>
				</div>
			</div>
		</div>
		
		<div class="p-3 p-md-4 d-flex gap-3 align-items-md-start justify-content-md-center flex-wrap" id="content-wrapper">
			<div id="calendar"></div>
			<dialog id="event-detail"></dialog>
			<dialog id="date-picker">
				<select class="form-select form-select-lg text-bg-dark" id="month-picker">
					<option>January</option>
					<option>February</option>
					<option>March</option>
					<option>April</option>
					<option>May</option>
					<option>June</option>
					<option>July</option>
					<option>August</option>
					<option>September</option>
					<option>October</option>
					<option>November</option>
					<option>December</option>
				</select>
				<select class="form-select form-select-lg text-bg-dark" id="year-picker"></select>
				<button type="button" class="btn btn-warning" id="goto-date"><i class="fa-solid fa-arrow-right"></i></button>
			</dialog>
		</div>
		<script type="module">
			import { events as rawEvents } from "/calendar/events.js";
			import { DomElement, el, div, p, img, button, i, ul, li, a, span, h, capitalize, toOrdinal, partition, sortObjectArray, debounce, objectArrayToMap, label } from "/includes/library.js";
			
			let date;

			const daysOfTheWeek = {
				'Sunday': 'Su',
				'Monday': 'M',
				'Tuesday': 'Tu',
				'Wednesday': 'W',
				'Thursday': 'Th',
				'Friday': 'F',
				'Saturday': 'Sa'
			};
			DomElement.from('#minus').onClick(() => generateCalendar("-1"));
			DomElement.from('#plus').onClick(() => generateCalendar("+1"));
			DomElement.from('#month-name').onClick(() => showDatePicker());
			DomElement.from('#goto-date').onClick(() => {
				const m = DomElement.from('#month-picker').value;
				const y = DomElement.from('#year-picker').value;
				generateCalendar(luxon.DateTime.fromFormat(`${m} ${y}`, 'LLLL yyyy').toISODate());
				DomElement.from('#date-picker').el.close();
			});
			
			DomElement.from('body').addEventListener('keyup', (event) => {
				if (!isModalOpen()) {
					if (["ArrowLeft", "KeyA"].includes(event.code)) {
						generateCalendar('-1');
						event.preventDefault();	
	
					} else if (["ArrowRight", "KeyD"].includes(event.code)) {
						generateCalendar('+1');
						
						event.preventDefault();	
	
					} else if (["KeyT"].includes(event.code)) {
						generateCalendar();
						
						event.preventDefault();	
	
					} else if (["KeyG"].includes(event.code)) {
						showDatePicker();
					}
				}
			});
			
			function generateCalendar(change) {
				
				DomElement.from('#calendar').eraseContents();
				
				if (!change) {
					date = luxon.DateTime.now();
					
				} else if (change == "-1") {
					date = date.plus({months: -1});

				} else if (change == "+1") {
					date = date.plus({months: 1});					

				} else {
					date = luxon.DateTime.fromISO(change);
				}
				
				const firstDate = date.startOf('month');
				const lastDate = date.endOf('month').plus({});
				const year = firstDate.year;
				const month = firstDate.month;
				
				DomElement.from('#month-name').setValue(`${date.monthLong} ${date.year}`);
	
	
				let dates = numberRange(firstDate.day, lastDate.day)
					.map((n) => ({
						ISO: firstDate.set({day: n}).toISODate(),
						dt: firstDate.set({day: n}),
						n,
						isToday: firstDate.set({day: n}).hasSame(luxon.DateTime.now(), 'day'),
						events: []
					}));

				const startOfFirstWeekDate = firstDate.startOf('week').minus({days: 1});
				if (!startOfFirstWeekDate.hasSame(firstDate, 'month')) {
					dates.unshift(
						...numberRange(startOfFirstWeekDate.day, startOfFirstWeekDate.endOf('month').day)
							.map((n) => ({
								ISO: startOfFirstWeekDate.set({day: n}).toISODate(),
								dt: startOfFirstWeekDate.set({day: n}),
								n,
								dim: true,
								events: []
							}))
					);
				}
				let endOfLastWeekDate = lastDate.endOf('week').minus({days: 1});
				if (endOfLastWeekDate <= lastDate) {
					endOfLastWeekDate = endOfLastWeekDate.plus({weeks: 1});
				}
				if (!endOfLastWeekDate.hasSame(firstDate, 'month')) {
					dates.push(
						...numberRange(1, endOfLastWeekDate.day)
							.map((n) => ({
								ISO: endOfLastWeekDate.set({day: n}).toISODate(),
								dt: endOfLastWeekDate.set({day: n}),
								n,
								dim: true,
								events: []
							}))
					);
				}
				
				const dayMap = objectArrayToMap(dates, "ISO");
				rawEvents.forEach((e) => {
					const eventStartDate = luxon.DateTime.fromISO(e.start);
					const eventEndDate = luxon.DateTime.fromISO(e.end);
					e.startDt = eventStartDate;
					e.endDt = eventEndDate;
					if (!eventStartDate.hasSame(eventEndDate, 'day')) {
						e.allDay = true;
					}
					if (Object.hasOwn(e, 'repeat')) {
						const eventUntilDate = luxon.DateTime.fromISO(e.until);
						if (!eventUntilDate.isValid) {
							console.warn(`${e.until} is not a valid date.`);
						}
						dates.forEach((d) => {
							if (d.dt.startOf('day') >= eventStartDate.startOf('day') &&
								d.dt.startOf('day') <= eventUntilDate.startOf('day') &&
								e.repeat.includes(daysOfTheWeek[d.dt.toFormat('cccc')]) &&
								(!e.except || !e.except.includes(d.ISO))
							) {
								d.events.push({
									...e,
									instanceStart: d.dt.set({ hour: e.startDt.hour, minute: e.startDt.minute }),
									instanceEnd: d.dt.set({ hour: e.endDt.hour, minute: e.endDt.minute })
								});
							}
						});
					} else if (e.allDay) {
						luxon.Interval.fromDateTimes(
							eventStartDate.startOf("day"), 
							eventEndDate.endOf("day")
						)
						.splitBy({ day: 1 }).map(d => d.start.toISODate())
						.forEach((d) => dayMap[d]?.events.push(e));
						
						
					} else {
						if (Object.hasOwn(dayMap, eventStartDate.toISODate())) {
							dayMap[eventStartDate.toISODate()].events.push(e);
						}
					}
				});
				
				const showDetails = (e) => {
					const dialog = DomElement.from('#event-detail')
					let startDateAsText;
					let endDateAsText;
					let startExtraAsText;
					let endExtraAsText;
					
					if (!!e.allDay) {
						startDateAsText = e.startDt.toFormat('cccc LLLL d, yyyy');
						startExtraAsText = e.startDt.toFormat('h:mma').toLowerCase();
						endDateAsText = e.endDt.toFormat('cccc LLLL d, yyyy');
						endExtraAsText = e.endDt.toFormat('h:mma').toLowerCase();
						
						
					} else {
						startDateAsText = (!!e.instanceStart ? e.instanceStart : e.startDt).toFormat('h:mma').toLowerCase();
						endDateAsText = (!!e.instanceEnd ? e.instanceEnd : e.endDt).toFormat('h:mma').toLowerCase();
					}
					
					
					dialog.eraseContents().append(
						(!!e.icon
							? div().addClass('icon').append(
								i(`fa-duotone ${e.icon}`)
							)
							: null
						),
						div().addClass('info').addClass(!!e.allDay ? 'all-day' : null).append(
							h(2, e.name),
							(!e.allDay || e.start == e.end
								? h(3, e.startDt.toFormat('cccc LLLL d, yyyy'))
								: null
							),
							(e.start !== e.end
								? div().addClass('info-grid').append(
									label("Starts:"),
									div(startDateAsText),
									div(startExtraAsText),
									label("Ends:"),
									div(endDateAsText),
									div(endExtraAsText)
								)
								: null
							),
							(!!e.location
								? div().addClass('mt-2 d-flex align-items-baseline gap-2').append(
									label("Where:"),
									div(e.location)
								)
								: null
							),
							(!!e.description && Array.isArray(e.description) && e.description.length > 0
								? div().addClass('description').append(
									e.description.map((p) => div(p))
								)
								: null
							),
							(!!e.links && Array.isArray(e.links) && e.links.length > 0
								? div().addClass('links').append(
									e.links.map((x) => 
										a(x.text, x.url)
											.setAttribute('target', x.target ?? '')
									)
								)
								: null
							)
						),
						button('close').append(
							i('fa-solid fa-times')
						).onClick(() => dialog.el.close())
					)
					dialog.el.showModal();
				};
				
				dates = dates.flatMap((d) => {
					if (d.dt.weekday == 7) {
						return [{
							week: d.dt.weekNumber
						}, d];
					} else {
						return d;
					}
				});
				
				DomElement.from('#calendar').append(
					...Object.values(daysOfTheWeek).map((d) => div().setValue(d).addClass('header')),
					...dates.map((d) => 
						Object.hasOwn(d, 'week')
							? div(`Week ${d.week}`)
								.addClass('week')
							: div()
								.addClass('date')
								.addClass(d.dim ? 'off-month' : null)
								.addClass(d.isToday ? 'today' : null)
								.append(
									div().addClass('day-number').append(
										span(d.dt.toFormat('cccc')).addClass('weekday'),
										span().addClass('d-flex align-items-center gap-2').append(
											span(d.dt.toFormat('LLLL')).addClass('weekday'),
											span(d.n)
										)
									),
									...(d.events.map((e) => {
										if (!!e.allDay) {
											return div().addClass('event all-day small').append(
												a(e.name, "javascript:void(0);").addClass("link-black text-decoration-only-on-hover")
													.onClick(() => showDetails(e))
											);
										} else {
											return div().addClass('event small').append(
												span(`${e.startDt.toFormat(e.startDt.minute == 0 ? "ha" : "h:mma").toLowerCase()}`),
												span("&bull;").addClass('bull'),
												a(e.name, "javascript:void(0);").addClass("link-black text-decoration-only-on-hover")
													.onClick(() => showDetails(e))
											);
										}
									}))
								)
					)
				);
				if (DomElement.exists('.today') && (window.innerWidth < 800)) {
					DomElement.from('.today').el.scrollIntoView({ block: "center" });
				}
			};

			
			generateCalendar();			
		
			function numberRange(s, e) {
				return Array.from(
					Array(e - s + 1).keys(),
					(i) => i + s
				);
			}
			
			function showDatePicker() {
				DomElement.from('#year-picker').eraseContents().append(
					...numberRange(Math.min(date.year, luxon.DateTime.now().year) - 2, date.year + 2).map((d) => `<option>${d}</option>`)
				).setValue(date.year);
				DomElement.from('#month-picker').setValue(date.monthLong);
				DomElement.from('#date-picker').el.showModal();
			}
			
			function isModalOpen() {
				return !!DomElement.exists('dialog[open]');
			}
		</script>
<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>
				<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/photoModal.php"; ?>						
	</body>
</html>