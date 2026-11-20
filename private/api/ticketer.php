<?php
	use anorrl\GameServer;
	use anorrl\Place;
	use anorrl\User;

	$user = SESSION->user;
	$domain = CONFIG->domain;
	$scheme = CONFIG->prefer_https ? "https" : "http";

	set_content_type(ARLTYPEJSON);

	function construct_uri(string $clientticket, string $scripturl, int $place_id, bool $studio = false) {
		$header     = $studio ? "anorrl-studio:1+script:" : "anorrl-player:1+placelauncherurl:";
		$launchmode = $studio ? "studio" : "play";
		return "{$header}{$scripturl}+placeid:{$place_id}+launchmode:{$launchmode}+gameinfo:{$clientticket}";
	}

	function construct_scripturl(string $path, array $parameters = []) {
		global $domain, $scheme;

		$query = "";
		foreach($parameters as $key => $value) {
			$val = strval($value);
			$query .= "{$key}={$val}";
		}

		return "{$scheme}://{$domain}/game/{$path}".(count($parameters) > 0 ? "?{$query}" : "");
	}

	function handle_user(User $user, GameServer|null $server = null) {
		if(!$user->isInAGame())
			return;

		$active_server = $user->getActiveGame();
		if($active_server && (($server && $server->id != $active_server->id) || !$server))
			$active_server->removePlayer($user);
	}

	enum PostType { case EDIT; case PLACE; case SERVER; case ABORT; case NONE; };
	$post_type = PostType::NONE;

	$result = ["success" => false, "reason" => "" ];

	if(!$user)
		$result['reason'] = "You need to be logged in to play!";
	elseif($user && !isset($_POST['editID']) && !isset($_POST['placeID']) && !isset($_POST['serverID']))
		$result['reason'] = "Incomplete request.";

	if(strlen($result['reason']) != 0);
		die_json($result);

	$post_id = $_GET['editID'] ?? $_GET['placeID'] ?? $_GET['serverID'] ?? null;

	if(isset($_POST['editID'])   && Place::Exists(intval($post_id)))
		$post_type = PostType::EDIT;
	if(isset($_POST['placeID'])  && Place::Exists(intval($post_id)))
		$post_type = PostType::PLACE;
	if(isset($_POST['serverID']) && GameServer::Exists($post_id))
		$post_type = PostType::SERVER;

	if($post_type != PostType::SERVER)
		$post_id = intval($post_id);

	$clientticket = base64_encode($user->security_key);
	$scripturl = null;

	switch($post_type) {
		case PostType::EDIT:
			if(!Place::FromID($post_id)->isEditable($user)) {
				$post_type = PostType::NONE;
				$result['result'] = "This place is not available for editing!";
				break;
			}

			$scripturl = construct_scripturl("edit.slua?placeId={$post_id}");
			break;
		case PostType::PLACE:
			handle_user($user);

			$scripturl = construct_scripturl("PlaceLauncher.ashx",[
				"request" => "RequestGame",
				"placeId" => $post_id,
			]);
			break;
		case PostType::SERVER:
			$server = GameServer::Get($post_id);
			if(!$server->active())
				break;

			handle_user($user, $server);
			$scripturl = construct_scripturl("PlaceLauncher.ashx",[
				"request" => "RequestGame",
				"serverId" => $server->id,
			]);
			$post_id = $server->place->id;
			break;
	}

	if($scripturl)
		$result['result'] = construct_uri($clientticket, urlencode($scripturl), $post_id, $post_type == PostType::EDIT);

	die_json($result);
?>
