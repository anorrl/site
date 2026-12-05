<?php
	use anorrl\Script;
	use anorrl\Place;

	set_content_type(ARLTYPEPLAIN);

	$username = "Player";
	$userid = 1;
	$userage = 0;
	$place_id = 0;
	$universe_id = 0;
	$creatorid = 0;
	$character_fetch_url = "{scheme}://{domain}/Asset/CharacterFetch.ashx?userId=1&placeId=0";

	if(SESSION) {
		$user = SESSION->user;
		$username = $user->name;
		$userid = $user->id;
		$userage = $user->getAccountAge();
		$character_fetch_url = $user->getCharacterFetchURL();
		$pid = get_header("ANORRL-Place-Id");

		if($pid) {
			$place_id = intval($pid);
			$place = Place::FromID($place_id);

			if(!$place)
				$place_id = 0;
			else {
				$universe_id = $place->universe;
				$creatorid = $place->creator->id;
			}
		}
	}

	/*
	local function GetNameValue(pName)
		local value = 0
		for index = 1, #pName do
			local cValue = string.byte(string.sub(pName, index, index))
			local reverseIndex = #pName - index + 1
			if #pName%2 == 1 then
				reverseIndex = reverseIndex - 1
			end
			if reverseIndex%4 >= 2 then
				cValue = -cValue
			end
			value = value + cValue
		end
		return value
	end
	*/

	$rgb = 0;
	for($i = 0; $i < strlen($username); $i++) {
		$rgb += ord(substr($username, $i, 1));
	}
	$rgb *= rand(26, 106);

	$r = ($rgb >> 16) & 0xFF;
	$g = ($rgb >> 8) & 0xFF;
	$b = $rgb & 0xFF;


	die(Script::load("visit")->prepend("preload")->sign(
	[
		"userid" => $userid,
		"username" => $username,
		"accountage" => $userage,
		"placeid" => $place_id,
		"universeid" => $universe_id,
		"creatorid" => $creatorid,
		"charapp" => $character_fetch_url,
		"changehistory" => false,
		"colorhex" => sprintf("%02x%02x%02x", $r, $g, $b)
	]));
?>
