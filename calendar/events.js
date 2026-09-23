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
			'2026-09-16'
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
		end: "2026-09-26T13:00",
		icon: "fa-wheat"
	},
	{
		name: "Encounter Church Trunk or Treat",
		start: "2026-10-09T17:30",
		end: "2026-10-09T20:00",
		icon: "fa-jack-o-lantern"
	},
	{
		name: "Kentwood Qualifier?",
		start: "2026-11-14T07:00",
		end: "2026-11-14T19:00",
		icon: "fa-trophy",
		links: [{
			url: "/2026-2027/events/kentwood",
			text: "Visit the event page"
		}]
	},
	{
		name: "Fruitport Qualifier?",
		start: "2026-11-21T07:00",
		end: "2026-11-21T19:00",
		icon: "fa-trophy"
	},
	{
		name: "MI State Championship NW",
		start: "2026-12-11T07:00",
		end: "2026-12-12T19:00",
		icon: "fa-trophy-star",
		description: [
			"To be invited to this event we need to win an advancement ticket at a qualifying event."
		]
	}
]