<?php
	use anorrl\GameServer;
	use anorrl\Place;
	use anorrl\User;

	$user = SESSION->user;

	set_content_type(ARLTYPEJSON);

	function construct_studio(string $clientticket) {
		return construct_uri($clientticket, null, null, true);
	}
	function construct_uri(string $clientticket, string|null $scripturl = null, int|null $place_id = null, bool $studio = false) {
		$header     = $studio ? "anorrl-studio:1+script:" : "anorrl-player:1+placelauncherurl:";
		$launchmode = $studio ? "studio" : "play";
		if(!$scripturl && !$place_id && $studio)
			return "anorrl-studio:1+launchmode:studio+gameinfo:{$clientticket}";

		return "{$header}{$scripturl}+placeid:{$place_id}+launchmode:{$launchmode}+gameinfo:{$clientticket}";
	}

	function construct_scripturl(string $path, array $parameters = []) {
		global $scheme;

		$domain = "assetgame.".CONFIG->baseurl;
		$scheme = CONFIG->prefer_https ? "https" : "http";

		$query = "";
		foreach($parameters as $key => $value) {
			if($key == "ticket" && (!isset(CONFIG->arbiter->hackyticket) || isset(CONFIG->arbiter->hackyticket) && !CONFIG->arbiter->hackyticket))
				continue;
			
			$val = strval($value);
			$query .= "{$key}={$val}&";
		}

		if(count($parameters) > 0)
			$query = substr($query, 0, strlen($query)-1);

		return "{$scheme}://{$domain}/game/{$path}".(count($parameters) > 0 ? "?{$query}" : "");
	}

	function handle_user(User $user, GameServer|null $server = null) {
		if(!$user->isInAGame())
			return;

		$active_server = $user->getActiveGame();
		if($active_server && (($server && $server->id != $active_server->id) || !$server))
			$active_server->removePlayer($user);
	}

	enum PostType { case EDIT; case PLACE; case SERVER; case STUDIO; case ABORT; case NONE; };
	$post_type = PostType::NONE;

	$result = ["success" => false, "reason" => "" ];

	if(!$user)
		$result['reason'] = "You need to be logged in to play!";
	//elseif($user && !isset($_POST['editID']) && !isset($_POST['placeID']) && !isset($_POST['serverID']))
	//	$result['reason'] = "Incomplete request.";

	if(strlen($result['reason']) != 0)
		die_json($result);

	$post_id = $_POST['editID'] ?? $_POST['placeID'] ?? $_POST['serverID'] ?? null;

	if(!$post_id)
		$post_type = PostType::STUDIO;
	else {
		if(isset($_POST['editID'])   && Place::Exists(intval($post_id)))
			$post_type = PostType::EDIT;
		if(isset($_POST['placeID'])  && Place::Exists(intval($post_id)))
			$post_type = PostType::PLACE;
		if(isset($_POST['serverID']) && GameServer::Exists($post_id))
			$post_type = PostType::SERVER;

		if($post_type != PostType::SERVER)
			$post_id = intval($post_id);
	}

	$should_die = CONFIG->arbiter->disabled && !match($post_type) {
		PostType::EDIT => true,
		PostType::STUDIO => true,
		default => false
	};

	if($should_die) {
		$result['reason'] = "Servers are disabled temporarily!";
		die_json($result);
	}


	$clientticket = base64_encode($user->security_key);
	$scripturl = null;

	switch($post_type) {
		case PostType::STUDIO:
			$result['success'] = true;
			$result['result'] = construct_studio($clientticket);
			die_json($result);
			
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
				"ticket"  => $clientticket
			]);
			break;
		case PostType::SERVER:
			$server = GameServer::Get($post_id);
			if(!$server || !$server->active()) {
				$result['reason'] = "Server not found!";
				break;
			}
				

			handle_user($user, $server);
			$scripturl = construct_scripturl("PlaceLauncher.ashx",[
				"request" => "RequestGame",
				"serverId" => $server->id,
				"ticket"  => $clientticket
			]);
			$post_id = $server->place->id;
			break;
	}

	

	if($scripturl) {
		$result['success'] = true;
		$result['result'] = construct_uri($clientticket, urlencode($scripturl), $post_id, $post_type == PostType::EDIT);
	}
		

	die_json($result);
?>
