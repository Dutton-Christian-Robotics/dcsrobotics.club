export const events = [
	{
		name: "Parents' Meeting",
		start: "2026-09-02T19:00",
		end: "2026-09-02T20:00",
		icon: "fa-screen-users"
	},
	{
		name: "Practice",
		start: "2026-09-08T18:00",
		end: "2026-09-08T20:00",
		repeat: ["M", "Tu", "W", "Th"],
		until: "2026-11-12",
		except: [
			'2026-09-10',
			'2026-09-16',
			'2026-09-30',
			'2026-11-09'
		],
		icon: "fa-screwdriver-wrench"
	},
	{
		name: 'Visit Tech Week GR',
		start: '2026-09-16T18:00',
		end: '2026-09-16T19:30',
		icon: "fa-robot",
		description: [
			"Meet at school at 6pm"
		],
		links: [{
			url: "https://www.techweekgr.com/2026-events/open-house-combat-robotics-league-kickoff-tournament",
			text: "Learn more about Tech Week",
			target: "_blank"
		}]
	},
	{
		name: "Caledonia Harvest Festival",
		start: "2026-09-26T10:00",
		end: "2026-09-26T14:00",
		icon: "fa-wheat",
		location: "The Caledonia Community Green",
		description: [
			`<div style="font-size: 1rem;"><p>Our team will host a booth at the Caledonia Harvest Festival on Saturday, Sept 26. We will have our PIT display set-up, our robot to demo, a STEM activity for kids, and candy to hand out. Team members can sign up for one of two "shifts":</p>
			<ul>
			<li>Set-Up Crew: 9:00am to 11:45am</li>
			<li>Clean-Up Crew: 11:30am to 2:30pm</li>
			</ul>
			<p>WHERE: The Caledonia Community Green, in front of the Caledonia Township Branch Library at 92nd Avenue and Dobber-Wenger. We will be BOOTH 31 located toward the South exit.</p></div>`
		]
	},
	{
		name: "Metal4Metal",
		start: "2026-10-02T07:30",
		end: "2026-10-02T08:00",
		icon: "fa-recycle",
		location: "North Campus",
		description: [
			"Support your DCS Robotics team by donating your pop cans and bottles! We'll turn them into cash to help pay for robot parts, practice materials, and competition fees. You can donate at any time, but special collections will happen at morning drop off on Friday, October 2 at the north campus. Team members will be at the curb ready to help unload!"
		]
	},
	{
		name: "Metal4Metal",
		start: "2026-10-30T07:30",
		end: "2026-10-30T08:00",
		icon: "fa-recycle",
		location: "North Campus",
		description: [
			"Support your DCS Robotics team by donating your pop cans and bottles! We'll turn them into cash to help pay for robot parts, practice materials, and competition fees. You can donate at any time, but special collections will happen at morning drop off on Friday, October 30 at the north campus. Team members will be at the curb ready to help unload!"
		]
	},
	{
		name: "Encounter Church Trunk or Treat",
		start: "2026-10-09T17:30",
		end: "2026-10-09T20:00",
		icon: "fa-jack-o-lantern"
	},
	{
		name: "Kentwood Qualifier",
		start: "2026-11-14T07:00",
		end: "2026-11-14T19:00",
		icon: "fa-trophy",
		location: "East Kentwood Freshman Campus",		
		links: [{
			url: "/2026-2027/events/kentwood",
			text: "Visit the event page"
		}],
		description: [

		]
	},
	// {
	// 	name: "Fruitport Qualifier TBD",
	// 	start: "2026-11-21T07:00",
	// 	end: "2026-11-21T19:00",
	// 	icon: "fa-trophy",
	// 	description: [
	// 		"Whether we attend this event depends on how many teams want to sign-up."
	// 	]
	// },
	{
		name: "West MI League Meet",
		start: "2026-11-06T17:00",
		end: "2026-11-06T20:00",
		icon: "fa-trophy",
		location: "GVSU Shape Innovation Design Center",
		links: [{
			url: "https://maps.app.goo.gl/6Gb48WnQ5CBzSXVC7",
			text: "Map to Location",
			target: "_blank"
		}],
		description: [
		]
	},
	{
		name: "West MI League Meet",
		start: "2026-11-07T08:00",
		end: "2026-11-07T11:00",
		icon: "fa-trophy",
		location: "GVSU Shape Innovation Design Center",
		links: [{
			url: "https://maps.app.goo.gl/6Gb48WnQ5CBzSXVC7",
			text: "Map to Location",
			target: "_blank"
		}],
		description: [
		]
	},
	{
		name: "West MI League Meet",
		start: "2026-11-07T12:00",
		end: "2026-11-07T15:00",
		icon: "fa-trophy",
		location: "GVSU Shape Innovation Design Center",
		links: [{
			url: "https://maps.app.goo.gl/6Gb48WnQ5CBzSXVC7",
			text: "Map to Location",
			target: "_blank"
		}],
		description: [
		]
	},
	{
		name: "MI State Championship NW",
		start: "2026-12-11T07:00",
		end: "2026-12-12T19:00",
		icon: "fa-trophy-star",
		location: "Northwood University; Midland, MI",
		links: [
			{
				url: "https://maps.app.goo.gl/qZ1QfL2jiaSwq6TJ9",
				text: "Map to Location",
				target: "_blank"
			},
			{
				url: "/2026-2027/events/mistatenw",
				text: "Event details page",
			}
		],

	},
	{
		name: "West MI League Tournament",
		start: "2026-12-04T07:00",
		end: "2026-12-05T19:00",
		icon: "fa-trophy-star",
		location: "Grand Rapids University Preparatory",
		links: [
			{
				url: "https://maps.app.goo.gl/aRCkHwngFFMaTUsU8",
				text: "Map to Location",
				target: "_blank"
			},
			{
				url: "/2026-2027/events/wmleaguetournament",
				text: "Event details page",
			}

		],
		description: [
		]
	},
	{
		name: "No Practice",
		start: "2026-11-16",
		end: "2026-11-16",
		icon: "fa-calendar-xmark",
		allDay: true,
		description: [
			"A day of rest after our busy competition weekend."
		]
	},
	{
		name: "No Practice",
		start: "2026-11-19",
		end: "2026-11-19",
		icon: "fa-calendar-xmark",
		allDay: true,
		description: [
			"No pratice due to parent-teacher conferences."
		]
	},
	{
		name: "No Practice",
		start: "2026-11-23",
		end: "2026-11-23",
		icon: "fa-calendar-xmark",
		allDay: true,
		description: [
			"No pratice due to parent-teacher conferences."
		]
	},
	{
		name: "Thanksgiving",
		start: "2026-11-26",
		end: "2026-11-26",
		icon: "fa-turkey",
		allDay: true,
		description: [

		]
	},
	{
		name: "Practice",
		start: "2026-12-01T18:00",
		end: "2026-12-01T20:00",
		icon: "fa-screwdriver-wrench",
		description: [
			"We'll be visiting the Legacy Christian robotics team and helping each other with judging practice. Students are to be picked up from Legacy."
		]

	},
	{
		name: "Practice",
		start: "2026-12-03T18:00",
		end: "2026-12-03T20:00",
		icon: "fa-screwdriver-wrench",
	
	},

]