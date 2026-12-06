<?php
	error_reporting(E_ERROR);
	$private = $_GET['pwd'] == "6729";

	$seasonInfo = array(
		"years" => "2026-2027",
		"gameName" => "BIOBUZZ",
		"logoImageUrl" => "/images/first_canopy_ftc_biobuzz_logo_vertical_rgb_fullcolor.png",
		"fieldImageUrl" => "/images/biobuzz_field_labeled.jpg",
		// "additionalFieldInfo" => [
		// 	array(
		// 		"url" => "/images/decode_field_detailed.jpg",
		// 		"label" => "Detailed Field Diagram"
		// 	)
		// ]
		
	);

	$botInfo = array(
		"photos" => [
			"/images/robots/biobuzz/biobuzz_render_1.png",
			"/images/robots/biobuzz/biobuzz_render_2.png",
			"/images/robots/biobuzz/biobuzz_photo_1.png",
		],
		"features" => array(
			array(
				"key" => "Name",
				"value" => "The Pollinator!",
				"icon" => "fa-hand-wave"
			),
			array(
				"key" => "Drivetrain",
				"value" => "four wheel mecanum, each powered by a REV HD Hex motor with UltraPlanetary Gearbox and per-wheel drive belts",
				"icon" => "fa-conveyor-belt"
			),
			array(
				"key" => "Shooter",
				"value" => "four custom-molded compliant wheels powered by dual REV HD Hex motors with UltraPlanetary Gearboxes, with a servo-controlled element control gate and a REV Core Hex motor-driven lift wheel. Dual side-mounted agitators powered by servos push scoring elements towards the center of the robot.",
				"icon" => "fa-star-shooting"
			),
			array(
				"key" => "Intake",
				"value" => "horizontally-mounted lower intake with custom-molded intake teeth, amd upper horizontally-mounted intake wheel with surgical tubing, both powered by a REV HD Hex motor with a chain drive",
				"icon" => "fa-arrow-right-to-bracket"
			),
			array(
				"key" => "Proboscis",
				"value" => "horizontally extending tray that slides out from under the robot to help remove pollen from flowers, powered by two continuous rotation servos",
				"icon" => "fa-hand-holding"
			),
			// array(
			// 	"key" => "Carousel",
			// 	"value" => "plexiglass and wire spring wheel for moving artifacts throughout the bot, powered by a REV HD Hex motor with UltraPlantary Gearbox and 90 Degree Gearbox",
			// 	"icon" => "fa-rotate-right"
			// ),
			array(
				"key" => "Lighting",
				"value" => "full-color LED light strip powered by REV Blinkin Driver, capable of indicating alliance and bot status by way of color and light patterns",
				"icon" => "fa-lightbulb-on"
			),
			array(
				"key" => "Navigation",
				"value" => "two dead-wheel odometry pods feeding data to a goBILDA Pinpoint computer",
				"icon" => "fa-compass"
			),
			array(
				"key" => "Vision",
				"value" => "Aluratek Ultra 2K Live camera for AprilTag detection through VisionPortal",
				"icon" => "fa-video"
			),
			array(
				"key" => "Awards",
				"value" => "Inspire Award, 1st Place (West Michigan League Tournament); Inspire Award, 3rd Place (Kentwood); Advanced to MI State Championship (Kentwood and West Michigan League Tournament)",
				"icon" => "fa-trophy"
			),
		)
	);
	
	$teamPhotos = [
		array(
			"url" => "/images/photos_biobuzz/team_11-14-26.jpg",
			"caption" => "Team photo taken on November 14, 2026 at the Kentwood Qualifer after earning advancement to states."
		)	
	];

	$seasonResources = [
		// array(
		// 	"icon" => "fa-hourglass-half",
		// 	"title" => "Coming Soon",
		// 	"description" => "Materials for the DECODE game will be available after the reveal on September 6, 2025."
		// ),
		array(
			"icon" => "fa-circle-play",
			"title" => "Description of the Game",
			"url" => "https://youtu.be/sUH3z5a5S9I",
			"description" => "This video gives an overview of how the season's game is played.",
			"xdescription" => "More information about this year's game will be available after September 12, 2026."
		),
		array(
			"icon" => "fa-book",
			"title" => "Competition Manual",
			"url" => "https://ftc-resources.firstinspires.org/ftc/game/manual",
			"description" => "This manual describes the general setup and play of the BIOBUZZ game."
		),
		array(
			"icon" => "fa-map",
			"title" => "Topdown View of the Field",
			"url" => "../images/biobuzz_field_topdown.jpg",
			"target" => "_blank",
			"description" => "Useful for planning, this image provides a clear overview of the field for BIOBUZZ."
		),
		array(
			"icon" => "fa-map",
			"title" => "Topdown View of the Field, with Coordinate Axes",
			"url" => "../images/biobuzz_field_coordinates.jpg",
			"target" => "_blank",
			"description" => "Useful for planning autonomous."
		),
		array(
			"icon" => "fa-hundred-points",
			"title" => "Scoring Summary",
			"url" => "../images/biobuzz_point_summary.jpg",
			"target" => "_blank",
			"description" => "This is a copy of the table from the Competition Manual which describes how to score points in the game."
		),
/*		
		array(
			"icon" => "fa-map-location",
			"title" => "Detailed Field Diagram",
			"url" => "/images/decode_field_detailed.jpg",
			"target" => "_blank",
			"description" => "A more detailed image of what is where on the field."
		),
		array(
			"icon" => "fa-chart-line-up",
			"title" => "Advancement Summary",
			"url" => "../images/decode_advancement_summary.jpg",
			"target" => "_blank",
			"description" => "This is a copy of the table from the Competition Manual which explains how teams advance from qualification events to higher-level events."
		),
*/		
		array(
			"icon" => "fa-messages-question",
			"title" => "FTC Question and Answer System",
			"url" => "https://game-qa.firstinspires.org/",
			"description" => "This board is considered the official place to get answers to questions about the rules, gameplay, or strategy. The board will open several weeks after the game reveal."
		),
		// array(
		// 	"icon" => "fa-file-pdf",
		// 	"title" => "One Page Game Description",
		// 	"url" => "https://ftc-resources.firstinspires.org/file/ftc/game/game-one-page",
		// 	"description" => "This document is a quick summary of how the game is played and, more importantly, a summary of how points can be scored."
		// ),
	];

	$seasonEvents = [
/*
		array(
			"title" => "MI State Championship NW",
			"icon" => "fa-duotone fa-calendar-star",
			"when" => "12/12/25 &ndash; 12/13/25",
			"points" => [
				// "Trinity Health Arena; Muskegon, MI",
				// "Details coming soon!",
				"After two days of competition, 3 wins and 4 losses.",
				"Ranked 19th after the qualification matches.",
				// "Picked to be a member of Alliance 4!",
				// "Made it to Match 6 of the tournament",
			],
			"buttons" => array(
				"left" => [
					array(
						"title" => "FTC Event Results",
						"url" => "https://ftc-events.firstinspires.org/2025/USMICMP2",
						"class" => "btn-secondary"
					),
					// array(
					// 	"title" => "Itinerary",
					// 	"url" => "/2025-2026/events/mistate/dcs_itinerary.pdf",
					// 	"class" => "btn-secondary"
					// ),
					// array(
					// 	"title" => "Live Stream",
					// 	"url" => "https://www.twitch.tv/theorangealliance3",
					// 	"class" => "btn-secondary"
					// ),
					// array(
					// 	"title" => "Event Info",
					// 	"url" => "https://firstinmichigan.us/FTC/states-nw",
					// 	"class" => "btn-secondary"
					// ),
					// array(
					// 	"title" => "Event Info",
					// 	"url" => "https://docs.google.com/document/d/1VY1JWbrDPFXlznyh6ETuRHf18rO2PrGK2RrdO6pnHGg/pub",
					// 	"class" => "btn-secondary"
					// )
				],
				"right" => [
					array(
						"title" => "Details",
						"url" => "/2025-2026/events/mistate",
						"class" => "btn-dark"
					)
				]
			)
		),
*/		
		// array(
		// 	"title" => "Fruitport Qualifier",
		// 	"icon" => "fa-duotone fa-calendar-star",
		// 	"when" => "Saturday 11/22/25",
		// 	"points" => [
		// 		"Fruitport High School",
		// 		"More details coming soon",
		// 		"Ranked ninth at the end of qualifying matches",
		// 		"Chosen as partner for Alliance 3",
		// 		"Advanced to Playoff Round 5",
		// 		"Winner of the Design Award",
		// 	],
		// 	"buttons" => array(
		// 		"left" => [
		// 			array(
		// 				"title" => "FTC Event Results",
		// 				"url" => "https://ftc-events.firstinspires.org/2025/USMICMP2",
		// 				"class" => "btn-secondary"
		// 			),
		// 			// array(
		// 			// 	"title" => "Live Steram",
		// 			// 	"url" => "https://www.twitch.tv/theorangealliance3",
		// 			// 	"class" => "btn-secondary"
		// 			// ),
		// 			// array(
		// 			// 	"title" => "Event Info",
		// 			// 	"url" => "https://firstinmichigan.us/FTC/states-nw",
		// 			// 	"class" => "btn-secondary"
		// 			// ),
		// 			// array(
		// 			// 	"title" => "Event Info",
		// 			// 	"url" => "https://docs.google.com/document/d/1VY1JWbrDPFXlznyh6ETuRHf18rO2PrGK2RrdO6pnHGg/pub",
		// 			// 	"class" => "btn-secondary"
		// 			// )
		// 		],
		// 		"right" => [
		// 			array(
		// 				"title" => "Details",
		// 				"url" => "/2025-2026/events/mistate",
		// 				"class" => "btn-dark"
		// 			)
		// 		]
		// 	)
		// ),

/*
		array(
			"title" => "Grand Rapids Qualifier",
			"icon" => "fa-duotone fa-calendar-star",
			"when" => "Saturday 11/8/25",
			"points" => [
				// "Ottawa Hills High School",
				// "More details coming soon",
				"Ranked first at the end of qualifying matches",
				"Captain of Alliance 1",
				"Winner of the Inspire Award",
				"Advanced to State Championship",
			],
			"buttons" => array(
				"left" => [
					array(
						"title" => "FTC Event Results",
						"url" => "https://ftc-events.firstinspires.org/2025/USMIGRQ",
						"class" => "btn-secondary"
					),
					// array(
					// 	"title" => "Live Stream",
					// 	"url" => "https://www.youtube.com/live/bktUyNzvGWY",
					// 	"class" => "btn-secondary"
					// ),
					// array(
					// 	"title" => "Event Info",
					// 	"url" => "https://firstinmichigan.us/FTC/states-nw",
					// 	"class" => "btn-secondary"
					// ),
					// array(
					// 	"title" => "Event Info",
					// 	"url" => "https://docs.google.com/document/d/1VY1JWbrDPFXlznyh6ETuRHf18rO2PrGK2RrdO6pnHGg/pub",
					// 	"class" => "btn-secondary"
					// )
				],
				"right" => [
					array(
						"title" => "Details",
						"url" => "/2025-2026/events/grandrapids",
						"class" => "btn-dark"
					)
				]
			)
		),
		array(
			"title" => "Kentwood Qualifier",
			"icon" => "fa-duotone fa-calendar-star",
			"when" => "Saturday 11/1/25",
			"points" => [
				// "East Kentwood High School, Freshman Campus",
				// "More details coming soon",
				"Ranked ninth at the end of qualifying matches",
				"Chosen as partner for Alliance 2",
				"Winner of the Think Award",
				"Advanced to State Championship",
			],
			"buttons" => array(
				"left" => [
					array(
						"title" => "FTC Event Results",
						"url" => "https://ftc-events.firstinspires.org/2025/USMIKEQ",
						"class" => "btn-secondary"
					),
					// array(
					// 	"title" => "Live Steram",
					// 	"url" => "https://www.youtube.com/watch?v=rNXn5fO0kLs",
					// 	"class" => "btn-secondary"
					// ),
					// array(
					// 	"title" => "Event Info",
					// 	"url" => "https://firstinmichigan.us/FTC/states-nw",
					// 	"class" => "btn-secondary"
					// ),
					// array(
					// 	"title" => "Event Info",
					// 	"url" => "https://docs.google.com/document/d/1VY1JWbrDPFXlznyh6ETuRHf18rO2PrGK2RrdO6pnHGg/pub",
					// 	"class" => "btn-secondary"
					// )
				],
				"right" => [
					array(
						"title" => "Details",
						"url" => "/2025-2026/events/kentwood",
						"class" => "btn-dark"
					)
				]
			)
		),
		array(
			"title" => "Scrimmage",
			"icon" => "fa-duotone fa-calendar-star",
			"when" => "October",
			"points" => [
				"More details coming soon",
			],
		),
*/		
		array(
			"title" => "MI State Championship NW",
			"icon" => "fa-duotone fa-calendar-star",
			"when" => "December 11-12, 2026",
			"points" => [
				"We're headed to states!. Our state event will be in Midland, MI this year.",
				"More details as the event approaches."
			],
			"buttons" => array(
				"right" => [
					array(
						"title" => "Details",
						"url" => "/2026-2027/events/mistatenw",
						"class" => "btn-dark"
					)
				]
			)
		),
		array(
			"title" => "West MI League Tournament",
			"icon" => "fa-duotone fa-calendar-star",
			"when" => "December 4-5, 2026",
			"points" => [
				"Ranked 5th at the end of qualifying matches",
				"Captain of Alliance 3",
				"First place for the Inspire Award",
				"Advanced to State Championship",
			],
			"buttons" => array(
				"right" => [
					array(
						"title" => "Details",
						"url" => "/2026-2027/events/wmleaguetournament",
						"class" => "btn-dark"
					),
					array(
						"title" => "Watch Live",
						"url" => "https://www.youtube.com/live/Yw2Q-juhGfQ",
						"class" => "btn-dark"
					)
				]
			)
		),
		array(
			"title" => "Kentwood Qualifier",
			"icon" => "fa-duotone fa-calendar-star",
			"when" => "November 13-14, 2026",
			"points" => [
				"Ranked 20th at the end of qualifying matches",
				"Chosen as partner for Alliance 3",
				"Third place for the Inspire Award",
				"Advanced to State Championship",
			],
			"buttons" => array(
				"right" => [
					array(
						"title" => "Details",
						"url" => "/2026-2027/events/kentwood",
						"class" => "btn-dark"
					)
				]
			)
		),
		array(
			"title" => "West MI League Meets",
			"icon" => "fa-duotone fa-calendar-star",
			"when" => "Friday November 6 and Saturday November 7",
			"points" => [
				"League 1: 4-1 record, ranked 1st at the end",
				"League 2: 3-2 record, ranked 4th at the end",
				"League 3: 2-3 record, ranked 5th at the end, first in cummulative league rankings",
			],
			"buttons" => array(
				"left" => [
					array(
						"title" => "11/06 PM",
						"url" => "/2026-2027/events/league1",
						"class" => "btn-dark"
					),
					array(
						"title" => "11/07 AM",
						"url" => "/2026-2027/events/league2",
						"class" => "btn-dark"
					),
					array(
						"title" => "11/07 PM",
						"url" => "/2026-2027/events/league3",
						"class" => "btn-dark"
					),
					array(
						"title" => "11/21 AM",
						"url" => "/2026-2027/events/league8",
						"class" => "btn-dark"
					),
					array(
						"title" => "11/21 PM",
						"url" => "/2026-2027/events/league9",
						"class" => "btn-dark"
					),
				],
				"right" => [
					array(
						"title" => "Rankings",
						"url" => "/2026-2027/events/wmleague",
						"class" => "btn-dark"
					)
				]
			),
		),
		// array(
		// 	"title" => "Fruitport Qualifier?",
		// 	"icon" => "fa-duotone fa-calendar-star",
		// 	"when" => "November 20-21, 2026",
		// 	"points" => [
		// 		"At this moment we don't yet know which events we have been accepted to. This page will be updated when we have a definitive schedule.",
		// 	],
		// ),

		// array(
		// 	"title" => "Scrimmage with Calvin Christian and Potter's House",
		// 	"icon" => "fa-duotone fa-hockey-sticks",
		// 	"when" => "10/26/24",
		// ),
		// array(
		// 	"title" => "Practice Schedule",
		// 	"icon" => "fa-duotone fa-clipboard-list",
		// 	// "when" => "Saturday 11/1/25",
		// 	"description" => "An up-to-date calendar of practices and competitions for the season.",
		// 	"buttons" => array(
		// 		"left" => [
		// 		],
		// 		"right" => [
		// 			array(
		// 				"title" => "Download",
		// 				"url" => "/2025-2026/practice_schedule_25-26.pdf",
		// 				"class" => "btn-dark"
		// 			)
		// 		]
		// 	)
		// ),
		// array(
		// 	"title" => "Official Registration Form",
		// 	"icon" => "fa-duotone fa-file-pen",
		// 	// "when" => "Saturday 11/1/25",
		// 	"description" => "To be an official member of our team, FTC asks that all students be registered in the official FTC system. If you're interested, <a href=\"https://www.firstinspires.org/resource-library/youth-registration-system\" target=\"_new\" class=\"text-black\">you can learn more about this process</a>.",
		// 	"buttons" => array(
		// 		"left" => [
		// 		],
		// 		"right" => [
		// 			array(
		// 				"title" => "Register Now",
		// 				"url" => "https://my.firstinspires.org/JoinTeam/Welcome/cbf89751-883c-11f0-b4d4-00505699b848",
		// 				"class" => "btn-dark"
		// 			)
		// 		]
		// 	),
		// ),
		// array(
		// 	"title" => "To Be Determined",
		// 	"icon" => "fa-duotone fa-calendar-star",
		// 	// "when" => "Saturday 11/1/25",
		// 	"points" => [
		// 		// "East Kentwood High School, Freshman Campus",
		// 		// "More details coming soon",
		// 		"As in previous seasons, we anticipate competing at two tournament events as well as a local scrimmage.",
		// 		"Participation at state or national championships is conditional upon performance at tournaments.",
		// 	],
		// )
	];


	$seasonPhotos = [
		array(
			"url" => "/images/photos_league26/IMG_20261107_114334404_HDR.jpg",
			"caption" => "The team pitches in to repair the robot before a league match."
		),
		array(
			"url" => "/images/photos_league26/PXL_20261107_004047643.jpg",
			"caption" => "Ready to start a league match."
		),
	];

	
	$subteams = [
		array(
			"title" => "Programming Team",
			"icon" => "fa-rectangle-terminal",
			"description" => "Tutorials, resources, and instructions for members of the programming team&mdash;or anyone interested in learning more about programming an FTC robot.",
			"url" => "/2026-2027/teams/programming",
			"members" => [
				array(
					"name" => "Matt Roberts",
					"role" => "Coach"
				),
				array(
					"name" => "Sam K",
					"role" => "8th Grade"
				),
				array(
					"name" => "Colin DV",
					"role" => "8th Grade"
				),
				array(
					"name" => "Royce D",
					"role" => "8th Grade"
				),
			]
		),
		array(
			"title" => "Mechanical Team",
			"icon" => "fa-gears",
			"description" => "Responsible for design and construction of the the robot's mechanical systems.",
			"members" => [
				array(
					"name" => "Weston B",
					"role" => "7th Grade"
				),
				array(
					"name" => "Yeshaya B",
					"role" => "8th Grade"
				),
				array(
					"name" => "Maeli F",
					"role" => "7th Grade"
				),
				array(
					"name" => "Kevin H",
					"role" => "8th Grade"
				),
				array(
					"name" => "Matt Hirdes",
					"role" => "Mentor"
				),
				array(
					"name" => "Joe Klynstra",
					"role" => "Mentor"
				),
				array(
					"name" => "Jay N",
					"role" => "8th Grade"
				),
			]
		),
		array(
			"title" => "Marketing &amp; Promotions Team",
			"icon" => "fa-megaphone",
			"description" => "In charge of pit design, sponsorships, fundraising, apparel design, and other public elements of the team.",
			"members" => [
				array(
					"name" => "Will C",
					"role" => "7th Grade"
				),
				array(
					"name" => "Betsy DV",
					"role" => "8th Grade"
				),
				array(
					"name" => "Jackie DeVries",
					"role" => "Mentor"
				),
				array(
					"name" => "Maggie DV",
					"role" => "7th Grade"
				),
				array(
					"name" => "Kate Klynstra",
					"role" => "Mentor"
				),
				array(
					"name" => "Mike R",
					"role" => "7th Grade"
				),
				array(
					"name" => "Ashlee VK",
					"role" => "8th Grade"
				),
				array(
					"name" => "Clara W",
					"role" => "7th Grade"
				),
			]
		),
		array(
			"title" => "Strategy Team",
			"icon" => "fa-chess",
			"description" => "Responsible for high-level game strategy, oversight of competition scouting, and field management.",
			"members" => [
				array(
					"name" => "Collin DV",
					"role" => "7th Grade"
				),
				array(
					"name" => "Maeli F",
					"role" => "7th Grade"
				),
				array(
					"name" => "Kevin H",
					"role" => "8th Grade"
				),
				array(
					"name" => "Ashlee VK",
					"role" => "8th Grade"
				),
				array(
					"name" => "Dan VanKalker",
					"role" => "Mentor"
				),


			]
		),
		array(
			"title" => "Drive Team",
			"icon" => "fa-steering-wheel",
			"description" => "Responsible for play of the game during competitions.",
			"members" => [
				array(
					"name" => "Kevin H",
					"role" => "8th Grade"
				),
				array(
					"name" => "Ashlee VK",
					"role" => "8th Grade"
				),
				array(
					"name" => "Collin DV",
					"role" => "7th Grade"
				),
				array(
					"name" => "Maeli F",
					"role" => "7th Grade"
				),
			]
		),
		array(
			"title" => "6th Grade",
			"icon" => "fa-circle-6",
			"description" => "The next generation of roboticists.",
			"private" => true,
			"members" => [
				// array(
				// 	"name" => "Elly B",
				// 	"role" => "6th Grade"
				// ),
				array(
					"name" => "Heather Gilman",
					"role" => "Mentor"
				),
				array(
					"name" => "Kenna G",
					"role" => "6th Grade"
				),
				array(
					"name" => "Cayden M",
					"role" => "6th Grade"
				),
				array(
					"name" => "Caleb W",
					"role" => "6th Grade"
				),
				array(
					"name" => "Steve Weldon",
					"role" => "Mentor"
				),
			// 	array(
			// 		"name" => "Mike VanLaan",
			// 		"role" => "Mentor"
			// 	),
			// 	array(
			// 		"name" => "Mikayla VL",
			// 		"role" => "6th Grade"
			// 	),
			]
		),
		array(
			"title" => "Other",
			"icon" => "fa-Asterisk",
			"description" => "Miscellaneous duties as needed.",
			"private" => true,
			"members" => [
				array(
					"name" => "Mike Faber",
					"role" => "Coach"
				),
				array(
					"name" => "Rachel Clover",
					"role" => "Mentor"
				),
				array(
					"name" => "Kate DeVries",
					"role" => "Mentor"
				),
			]
		)

	];
	
	$showPageNavigation = true;
	
?><html>
	<head>
		<title><?= $seasonInfo['years'] ?>: <?= $seasonInfo['gameName'] ?></title>
		<?php include "{$_SERVER['DOCUMENT_ROOT']}/includes/header.php"; ?>
  
	</head>
	<body>
		<?php include "{$_SERVER['DOCUMENT_ROOT']}/includes/navbar.php"; ?>

		<div id="page-header">
			<div class="img-header"></div>
			<div class="position-absolute start-0 end-0 text-white text-center" style="bottom:1rem;">
				<h2>DCS Defender Robotics #15815</h2>
				<h1 class="display-3 text-shadow-3"><?= $seasonInfo['gameName'] ?></h1>			
			</div>
		</div>	
		
		<? if ($showPageNavigation) { ?>
			<nav xclass="d-none" class="p-3 pb-md-2 d-flex flex-wrap justify-content-center align-items-start bg-dark text-white gap-4">
				<? if(isset($botInfo)) { ?>
				<div class="d-flex flex-column align-items-center gap-1 col-1 cursor-pointer" onclick="self.location.href='#bot'">
					<i class="fa-solid fa-robot-astromech fa-2x"></i>
					<span class="d-none d-md-block">Bot</span>
				</div>
				<? } ?>
				<div class="d-none" xclass="d-flex flex-column align-items-center gap-1 col-1 cursor-pointer" onclick="self.location.href='#team'">
					<i class="fa-solid fa-users fa-2x"></i>
					<span class="d-none d-md-block">Team</span>
				</div>
				<div class="d-flex flex-column align-items-center gap-1 col-1 cursor-pointer" onclick="self.location.href='#season'">
					<i class="fa-solid fa-calendar fa-2x"></i>
					<span class="d-none d-md-block">Season</span>
				</div>
				<div class="d-flex flex-column align-items-center gap-1 col-1 cursor-pointer" onclick="self.location.href='#game'">
					<i class="fa-solid fa-hexagon-image fa-2x"></i>
					<span class="d-none d-md-block">Game</span>
				</div>
				<div class="d-flex flex-column align-items-center gap-1 col-1 cursor-pointer" onclick="self.location.href='#organization'">
					<i class="fa-solid fa-sitemap fa-2x"></i>
					<span class="d-none d-md-block">Organization</span>
				</div>
			
			</nav>
		<? } ?>
		
		<? if (isset($botInfo)) { ?>
			<article xclass="d-none" class="p-3 p-md-5 mt-0 gap-3 d-flex flex-column flex-sm-row justify-content-sm-center align-items-start flex-wrap">
				
				<div class="d-flex flex-column text-white rounded rounded-4 bg-black-10 p-4 align-items-center" style="max-width: 50rem;">
					<h5 class="w-auto text-headline fw-normal fs-2 fw-normal text-align-center d-inline-block text-shadow-1"><a name="bot">Meet Our Bot</a></h5>
					<table class="mt-md-3">
						<tbody class="text-white fs-5 align-text-top">
							<? foreach ($botInfo['features'] as $f) { ?>
								<tr class="t">
									<td class="p-2 ps-0 text-end" style="vertical-align: middle;"><div class="bg-dark d-flex flex-column align-items-center justify-content-center rounded-3 gap-4 pt-4 pb-2 px-2"><i class="fa-solid <?= $f['icon'] ?> fa-lg text-warning"></i><span class="small"><?= $f['key'] ?></span></div></td>
									<td class="p-2" style="vertical-align: middle;"><?= $f['value'] ?></td>
								</tr>
							<? } ?>		
						</tbody>
					</table>
				</div>
				<div class="d-flex flex-basis-sm-20rem p-2 flex-column align-items-center gap-4">			
				<? foreach ($botInfo['photos'] as $p) { ?>
					<img src="<?= $p ?>" class="w-100 rounded"/>
				<? } ?>
				</div>
				<div class="d-none" xclass="d-flex flex-basis-sm-20rem flex-column  align-items-center">				
					<img src="/images/robots/intothedeep/back_perspective.png" class="w-100 bg-white p-1 rounded"/>
				</div>
				
			</article>
		<? } ?>
		
		<article xclass="d-none" class="d-flex align-items-center justify-content-center flex-column p-3 p-md-5  bg-dark bg-opacity-50">
		<? if (isset($teamPhotos)) { ?>
				<h5 class="w-auto text-headline fw-normal fs-2 text-white fw-normal text-align-center d-inline-block text-shadow-1"><a name="team">Meet the Team</a></h5>
				<div xclass="d-none" class="d-flex justify-content-center flex-column flex-md-row">
					<? foreach ($teamPhotos as $p) { ?>
						<a data-bs-toggle="modal" data-bs-target="#photoModal" data-photo-caption="<?= $p['caption'] ?>" class="cursor-pointer"><img src="<?= $p['url'] ?>" alt="<?= $p['caption'] ?>" class="mh-6rem border border-3 border-white rounded"/></a>
					<? } ?>
				</div>
		<? } ?>
		</article>		
		
		<article class="d-flex flex-column p-3 p-md-5 gap-2 justify-content-center align-items-center">
			<h5 class="w-auto text-headline text-align-center text-md-start fw-normal fs-2 text-white fw-normal d-inline-block text-shadow-1"><a name="season">Our Season</a></h5>
			
			<div class="d-flex m-md-0 gap-3 flex-wrap justify-content-center w-100">
				
				<? foreach ($seasonEvents as $i) { ?>
					<div class="card bg-warning flex-grow-1 flex-lg-grow-0 flex-basis-md-30rem">
						<div class="card-body p-4 d-flex gap-3">
							<i class="<?= $i['icon'] ?> fa-3x text-dark"></i>
							<div>
								<div class="fw-bold text-black-50"><span class="fs-5"><?= $i['title'] ?></span><? if (!!$i['when']) { ?><br/><span><?= $i['when'] ?></span><? } ?></div>
								<? if (!!$i['description']) { ?>
									<div class="mt-2"><?= $i['description'] ?></div>
								<? } ?>
								<? if (!!$i['points']) { ?>
									<ul class="mt-2 mb-0 pb-0">
										<? foreach ($i['points'] as $p) { ?>
											<li><?= $p ?></li>
										<? } ?>
									</ul>
								<? } ?>
							</div>	
						</div>
						<? if (!!$i['buttons']) { ?>
							<div class="card-footer d-flex justify-content-between gap-2">
							
								<div class="d-flex gap-2 left-buttons">
									<? foreach ($i['buttons']['left'] as $b) { ?>
										<a href="<?= $b['url'] ?>" class="btn <?= $b['class'] ?> btn-sm text-white" role="button" <?= substr($b['url'], 0, 1) == "h" ? " target=\"_blank\"" : "" ?>><?= $b['title'] ?></a>
									<? } ?>
								</div>
								<div class="d-flex gap-2 right-buttons">
									<? foreach ($i['buttons']['right'] as $b) { ?>
										<a href="<?= $b['url'] ?>" class="btn <?= $b['class'] ?> btn-sm text-white" role="button"<?= substr($b['url'], 0, 1) == "h" ? " target=\"_blank\"" : "" ?>><?= $b['title'] ?></a>
									<? } ?>
								</div>
							
							</div>
						<? } ?>
					</div>
				<? } ?>
			</div>
		</article>

		<article xclass="d-none" class="p-3 py-md-4 d-flex flex-row flex-wrap justify-content-center gap-3 bg-dark align-items-center">
			<? foreach ($seasonPhotos as $p) { ?>
				<a data-bs-toggle="modal" data-bs-target="#photoModal" data-photo-caption="<?= $p['caption'] ?>" class="cursor-pointer"><img src="<?= $p['url'] ?>" class="mh-6rem border border-3 border-white rounded"/></a>
			<? } ?>
		</article>


		<article class="d-flex align-items-center justify-content-center flex-column p-3 p-md-5 bg-dark bg-opacity-50">
			<h5 class="w-auto text-headline fw-normal fs-2 text-white fw-normal text-align-center d-inline-block text-shadow-1"><a name="game">Meet the Game</a></h5>
		
			<div class="d-flex gap-3 mt-3 flex-column flex-md-row align-items-md-start justify-content-md-center">
				<div class="d-flex flex-basis-sm-60ch p-2 flex-column bg-white align-items-center rounded">
					<img src="<?= $seasonInfo['logoImageUrl'] ?> " class="" style="padding-top:0.5rem;max-height:8rem;width:auto;aspect-ratio:inherit;"/>
					<img src="<?= $seasonInfo['fieldImageUrl'] ?>" class="w-100"/>
					<? if ($seasonInfo['additionalFieldInfo']) {
						foreach ($seasonInfo['additionalFieldInfo'] as $i) { ?>
							<div><a href="<?= $i['url'] ?>" target="_new" class="mt-3"><?= $i['label'] ?></a></div>
						<? }
					} ?>
				</div>
				<div xclass="d-none" class="card flex-basis-auto flex-basis-sm-60ch">
					<div class="card-body p-4">
						
						<h3 class="card-title fw-bold"><?= $seasonInfo['years'] ?> Season Resources</h3>
						<? foreach ($seasonResources as $r) { ?>
							<div class="d-flex gap-3 mt-4">
								<div><i class="fa-duotone <?= $r['icon'] ?> fa-3x text-secondary fa-fw"></i></div>
								<div>
									<? if (array_key_exists("url", $r)) { ?>
										<div class="mb-1"><a href="<?= $r['url'] ?>" <?= !!$r['target'] ? " target=\"" . $r['target'] . "\"" : (substr($r['url'], 0, 1) == "h" ? " target=\"_blank\"" : "") ?>><?= $r['title'] ?></a></div>
									<? } else { ?>
										<div class="mb-1 fw-bold"><?= $r['title'] ?></div>
									<? } ?>
									<div class="small text-secondary role-label"><?= $r['description'] ?></div>
								</div>
							</div>
							
						<? } ?>
						
					</div>
				</div>
		
			</div>
		</article>

		<? if (!!$subteams) { ?>
			<article xclass="d-none" class="d-flex align-items-center justify-content-center flex-column p-3 p-md-5">
				<h5 class="w-auto text-headline fw-normal fs-2 text-white fw-normal text-align-center d-inline-block text-shadow-1 mb-3"><a name="organization">Our Team Organization</a></h5>
				<div class="d-flex align-items-start flex-column flex-md-row">
					<div class="d-flex gap-3 flex-column flex-md-row justify-content-sm-center flex-wrap flex-grow-md-1">
						<? foreach ($subteams as $t) { ?>
							<? if (!array_key_exists('private', $t) || !$t['private'] || (!!$t['private'] && !!$private)) { ?>
								<div class="card flex-basis-sm-25rem">
									<div class="card-body text-secondary">
										<h5 class="card-title d-flex align-items-center justify-content-between text-dark fw-bold">
											<span><?= $t['title'] ?></span>
											<i class="fa-duotone <?= $t['icon'] ?> fa-3x text-secondary"></i>
										</h5>
										<p class=""><?= $t['description'] ?></p>
										<? if (!!$t['url']) { ?>
											<div class="">
												<a href="<?= $t['url'] ?>" class="btn btn-warning text-dark">Go</a>
											</div>
										<? } ?>
									</div>
									<? if ($private && !!$t['members']) { ?>
										<div class="card-footer pt-3 <?= count($t['members']) > 1 ? "team-members" : "" ?>">
											<? foreach ($t['members'] as $m) { ?>
												<div class="team-member">
													<div><i class="fa-duotone <?= $m['role'] == "Coach" || $m['role'] == "Mentor" ? "fa-user-vneck" : "fa-user" ?> fa-2x text-opacity-50 text-body fa-fw"></i></div>
													<div>
														<div class="text-dark"><?= $m['name'] ?></div>
														<div class="small text-secondary role-label"><?= $m['role'] ?></div>
													</div>
												</div>
											<? } ?>
										</div>
									<? } ?>
								</div>
							<? } ?>
						<? } ?>
					</div>
				</div>
			</article>
		<? } ?>
<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/footer.php"; ?>
		<script src="/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<? include "{$_SERVER['DOCUMENT_ROOT']}/includes/photoModal.php"; ?>				
	</body>
</html>