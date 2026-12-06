<?
	header("Cache-Control: no-cache");
	header("Pragma: no-cache");
	header("Access-Control-Allow-Origin: *");
	header("Access-Control-Allow-Headers: Content-Type");
	header("Access-Control-Expose-Headers: x-json");
	header("Access-Control-Allow-Headers: Content-Type, X-Prototype-Version, X-Requested-With");
	header("Content-Type: application/json");

	$curl = curl_init();
	
	// return the transfer as a string, also with setopt()
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
	curl_setopt($curl, CURLOPT_FAILONERROR, true);
	curl_setopt($curl, CURLOPT_HTTPHEADER, array(
		"Authorization: Basic " . file_get_contents(".env")
	));



// 	if ($_SERVER['REMOTE_ADDR'] !== '127.0.0.1' && $_SERVER['REMOTE_ADDR'] !== '68.36.204.127' && $_SERVER['REMOTE_HOST'] !== 'dcsrobotics.club') {
// 		http_response_code(403);
// 
// 		echo json_encode(array(
// 			"error" => "not allowed",
// 			"your_addr" => $_SERVER['REMOTE_ADDR'],
// 			"your_host" => $_SERVER['REMOTE_HOST']
// 		));
// 		exit;
// 	}

	if ($_GET['what'] == "advancement") {
		
		guardPrerequisites(array(
			"season" => "season",
			"eventCode" => "event code"
		));
		
		makeRequest("https://ftc-api.firstinspires.org/v2.0/" . $_GET['season'] . "/advancement/" . $_GET['eventCode']);		

	} else if ($_GET['what'] == "leagues") {
		
		guardPrerequisites(array(
			"season" => "season"
		));

		$url = "https://ftc-api.firstinspires.org/v2.0/" . $_GET['season'] . "/leagues";
		makeRequest($url);		
		
	} else if ($_GET['what'] == "league-membership") {
		
		guardPrerequisites(array(
			"season" => "season",
			"leagueCode" => "league code",
			"regionCode" => "region code"
		));

		makeRequest("https://ftc-api.firstinspires.org/v2.0/" . $_GET['season'] . "/leagues/members/" . $_GET['regionCode'] . "/" . $_GET['leagueCode']);

	} else if ($_GET['what'] == "league-rankings") {
		
		guardPrerequisites(array(
			"season" => "season",
			"leagueCode" => "league code",
			"regionCode" => "region code"
		));

		makeRequest("https://ftc-api.firstinspires.org/v2.0/" . $_GET['season'] . "/leagues/rankings/" . $_GET['regionCode'] . "/" . $_GET['leagueCode']);

	} else if ($_GET['what'] == "event-rankings") {
		
		guardPrerequisites(array(
			"season" => "season",
			"eventCode" => "event code"
		));

		makeRequest("https://ftc-api.firstinspires.org/v2.0/" . $_GET['season'] . "/rankings/" . $_GET['eventCode']);

	} else if ($_GET['what'] == "event-matches") {
		
		guardPrerequisites(array(
			"season" => "season",
			"eventCode" => "league code"
		));

		makeRequest("https://ftc-api.firstinspires.org/v2.0/" . $_GET['season'] . "/matches/" . $_GET['eventCode']);
		
	} else {
		http_response_code(400);
		echo json_encode(array(
			"error" => "unknown type"
		));
		exit;

		
	}
	
	function guardPrerequisites($pr) {
		$missing = [];
		
		foreach ($pr as $v => $label) {
			if (!isset($_GET[$v])) {
				array_push($missing, $label);
			}
		}
		if (sizeof($missing) > 0) {
			http_response_code(412);


			echo json_encode(array(
				"error" => array_map(function ($l) {
					return "no " . $l . " specified";
				}, $missing)
			));
			exit;
			
		}

	}
	
	function makeRequest($url) {
		global $curl;
		curl_setopt($curl, CURLOPT_URL, $url);
		
		$output = curl_exec($curl);
		if ($output === false) {
			http_response_code(curl_getinfo($curl, CURLINFO_HTTP_CODE));
			echo json_encode(array(
				"error" => curl_error($curl),
				"url" => $url
			));
		} else {
			echo $output;
			return;
		}

		curl_close($curl);
	}


?>