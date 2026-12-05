<?php
	use anorrl\GameServer;
	use anorrl\utilities\Arbiter;
	use anorrl\utilities\ClientDetector;

	if(!ClientDetector::HasAccess())
		exit_http(403);

	if(!isset($jobID) && !isset($player))
		exit_http(503);


	$gameserver = GameServer::GetFromJobID($jobID);

	if($gameserver)
		die($gameserver->removePlayer(intval($player)));
	
	else {
		$job = Arbiter::singleton()->getGSMJob($jobID);

		if($job) 
			Arbiter::singleton()->request("StopGame", ["pid" => $job->pid]);
	}

	exit_http(503);
?>
