<?php
	use anorrl\Asset;
	use anorrl\utilities\AssetTypeUtils;

	set_content_type(ARLTYPEJSON);

	$result = ["success" => false, "reason" => "Request failed."];

	if(!ARLAUTH || !isset($id))
		die(json_encode($result));

	$asset = Asset::FromID($id);

	if(!$asset) {
		$result['reason'] = "Failed to find item.";
		die_json($result);
	}

	if(!AssetTypeUtils::IsImage($asset->type)) {
		$result['reason'] = "This item is not an image.";
		die_json($result);
	}

	if(!$asset->isOwner(SESSION->user)) {
		$result['reason'] = "You are not authorised to use this item.";
		die_json($result);
	}

	die(json_encode([
		"success" => true,
		"url" => $asset->getThumbsUrl()
	]));
?>