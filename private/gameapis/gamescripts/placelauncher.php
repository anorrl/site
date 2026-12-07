<?php

	use anorrl\Database;
	use anorrl\Place;
	use anorrl\GameServer;
	use anorrl\GameSession;
	use anorrl\User;
	use anorrl\utilities\Arbiter;
	use anorrl\utilities\ClientDetector;
	
	set_content_type(ARLTYPEJSON);

	function errorOut(int $status = 0, string|null $sessionID = null, bool $teamcreate = false) {
		http_response_code(503);
		if($sessionID) {
			Database::singleton()->run(
				"DELETE FROM `active_players` WHERE `id` = :id AND `teamcreate` = :teamcreate",
				[
					":id" => $sessionID,
					":teamcreate" => $teamcreate
				]
			);
		}
		
		die(json_encode([
			"status" => $status,
			"message" => "Wow so much errors!"
		]));
	}

	// not sure how i missed this
	if(!ClientDetector::IsAClient())
		errorOut(1);

	function createResponse(GameServer $server, GameSession $session) {
		$domain = CONFIG->domain;
		$scheme = CONFIG->prefer_https ? "https" : "http";
		$arbiter_pub_ip = CONFIG->arbiter->location->public;

		$security = urlencode(base64_encode($session->player->security_key));

		$json = json_encode(
			[
				"jobId" => $server->jobid,
				"status" => 2,
				"joinScriptUrl" => "$scheme://$domain/game/join.ashx?serverToken={$server->id}&sessionToken={$session->id}&server=$arbiter_pub_ip",
				"authenticationUrl" => "$scheme://$domain/Login/Negotiate.ashx",
				"authenticationTicket" => $security,
				"message" => "HELLOOOOOOOO!!!!!"
			]
		);

		// i forgot why i did this but it works i guess.
		$json = str_replace("\\\\", "", $json);
		$json = str_replace("\\", "", $json); 

		return $json;
	}

	function startServer(Place $place, bool $teamcreate = false) {
		try {
			// universeId, url, isCloudEdit, testing
			$gsr = Arbiter::singleton()->request(
				"StartGame",
				[
					"Id" => $place->id,
					"Arguments" => [
						$place->universe,
						(CONFIG->prefer_https ? "https" : "https")."://".CONFIG->domain,
						$teamcreate,
						$place->server_size,
						false
					]
				]
			);

			if(!$gsr ||
				($gsr && isset($gsr->message)&& $gsr->message == "killed") ||
				($gsr && (!isset($gsr->jobId) || !isset($gsr->port) || !isset($gsr->pid)))
			) {
				throw new Exception("Failed to create gameserver.");
			}
			
			$port = $gsr->port;
			$pid = $gsr->pid;

			$server = GameServer::Create($gsr->jobId, $place, $port, $pid, $teamcreate);
			
			if(!$server || ($server && !$server->active())) {
				if(!$server)
					$reason = "Server was null";
				else
					$reason = "Server was somehow inactive";
				throw new Exception("Failed to create gameserver. ($reason)");
			}
			return $server;
		} catch(Exception $e) {
			error_log($e);
			errorOut(1);
		}
	}

	//
	// request=RequestGame
	// placeId=1818
	// isPartyLeader=false
	// gender=
	// isTeleport=false

	if(isset($_GET['request'])) {
		if(
			(isset($_GET['placeId']) || isset($_GET['serverId'])) &&
			$_GET['request'] == "RequestGame"
		) {
			$is_teleport = $_GET['isTeleport'] ?? false;
			$is_teleport = is_string($is_teleport) ? $is_teleport == "true" : false;
			$session = null;
			$server = null;
						
			$user = SESSION ? SESSION->user : null;

			if(!$user || $user && $user->isBanned())
				errorOut(1);
				
			if(isset($_GET['placeId'])) {
				$place = Place::FromID(intval($_GET['placeId']));

				if(!$place)
					errorOut(1);

				if(!$place->canVisit($user))
					errorOut(1);

				if($user->isInAGame()) {
					$active_server = $user->getActiveGame();
					if($active_server)
						$active_server->removePlayer($user);
				}
				
				if(!$place->anyActiveServers()) {
					$server = startServer($place);
				} else {
					$server = $place->getAnActiveServer($user);

					if(!$server)
						$server = startServer($place);
				}
			} else if(isset($_GET['serverId'])) {
				$server = GameServer::Get($_GET['serverId']);

				if(!$server)
					errorOut(1);

				if(!$server->place->canVisit($user))
					errorOut(1);

				if($user->isInAGame()) {
					$active_server = $user->getActiveGame();
					if($active_server)
						$active_server->removePlayer($user);
				}

				// what
				if(!$server->active()) {
					$server = $server->place->getAnActiveServer($user);

					if(!$server)
						$server = startServer($server->place);
				}
			}

			if($server)
				$session = GameSession::Create($server, $user);

			if($session && $server)
				die(createResponse($server, $session));
			else {
				error_log("Session or Server was null");
				errorOut(0);
			}
				

		}
		elseif($_GET['request'] == "CloudEdit" && isset($_GET['placeId'])) {

			$domain   = CONFIG->domain;
			$scheme   = CONFIG->prefer_https ? "https" : "http";
			$base_url = "$scheme://$domain/";
			
			$place = Place::FromID(intval($_GET['placeId']));
			$user = SESSION ? SESSION->user : null;

			if(!$place || !$user || $place && ($place->creator instanceof User && $place->creator->isBanned()) || $user && $user->isBanned())
				errorOut(1);

			if(!$place->canVisit($user))
				errorOut(1);

			if($user->isInAGame(true)) {
				$active_server = $user->getActiveGame(true);
				if($active_server)
					$active_server->removePlayer($user);
			}

			$server = null;
			$session = null;

			if(!$place->anyActiveServers(true)) {
				$server = startServer($place, true);
			} else {
				$server = $place->getAnActiveServer($user, true);
				if(!$server)
					$server = startServer($place, true);
			}

			if($server)
				$session = GameSession::Create($server, $user, true);
			
			if($server && $session) {
				$json = json_encode([
					"status" => 2,
					"settings" => [
						"ClientPort" => 0,
						"MachineAddress" => CONFIG->arbiter->location->public,
						"ServerPort" => $server->port,
						"PingUrl" => "",
						"PingInterval" => 120,
						"UserName" => $user->name,
						"UserId" => $user->id,
						"CharacterAppearance" => $user->getCharacterFetchURL(),
						"ClientTicket" => $session->getTicket(),
						"GameId" => $server->jobid,
						"PlaceId" => $place->id,
						"BaseUrl" => $base_url,
						"ChatStyle" => "ClassicAndBubble",
						"CreatorId" => $place->creator->id,
						"AccountAge" => $user->getAccountAge(),
						"SessionId" => base64_encode($user->security_key),
						"UniverseId" => $place->universe,
					]
				]);

				$json = str_replace("\\\\", "",$json);
				$json = str_replace("\\", "", $json); 
				die($json);
			}
			else {
				if(!$session)
					error_log("Session was null");
				if(!$server)
					error_log("Server was null");
			}
		}
	}
	error_log("never made contact");
	errorOut();
	
?>
