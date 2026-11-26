<?php
	use anorrl\Asset;
	use anorrl\utilities\AssetTypeUtils;

	set_content_type(ARLTYPEJSON);

	if(!ARLAUTH || !isset($id))
		die(json_encode([ "success" => false, "reason" => "You are not authorised to perform this action." ]));

	$asset = Asset::FromID(intval($id));

	if(!$asset)
		die(json_encode([ "success" => false, "reason" => "Universe not found."]));

	if(!$asset->isOwner(SESSION->user))
		die(json_encode([ "success" => false, "reason" => "You are not authorised to perform this action." ]));

	if(!AssetTypeUtils::IsSellable($asset->type) && !$asset->onsale)
		die(json_encode([ "success" => false, "reason" => "This asset cannot be put on sale." ]));

	$sql_result = $asset->update([ "onsale" => !$asset->onsale ]);

	if($sql_result)
		die_json(["success" => true]);
	else
		die_json(["success" => false, "reason" => "Something went wrong when publishing changes!"]);
?>