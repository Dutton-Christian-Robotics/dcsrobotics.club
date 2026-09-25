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