<?php
	use anorrl\Application;
	use anorrl\enums\AssetStatus;

	set_content_type(ARLTYPEJSON);

	if(!$id || !isset($_POST['ANORRL$Application$Reason']))
		die_json(["success" => false, "reason" => "Application not found!"]);

	$application = Application::FromID($id);
	if(!$application)
		die_json(["success" => false, "reason" => "Application not found!"]);

	if($application->status != AssetStatus::PENDING)
		die_json(["success" => false, "reason" => "Application already managed."]);

	

	$application->accept(SESSION->user, trim($_POST['ANORRL$Application$Reason']));

	die_json(["success" => true]);
?>