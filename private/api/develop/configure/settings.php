<?php
	use anorrl\Asset;
	use anorrl\enums\AssetType;
	use anorrl\utilities\Utilities;

	set_content_type(ARLTYPEJSON);

	$result = ["success" => false, "reason" => "Request failed."];

	if(!ARLAUTH || !isset($id) || !isset($_SESSION['ANORRL$Asset$ID']) || !isset($_POST['ANORRL$EditItem$Name']) || !isset($_POST['ANORRL$EditItem$Description']))
		die(json_encode($result));

	if(intval($_SESSION['ANORRL$Asset$ID']) != $id)
		die(json_encode($result));

	$asset = Asset::FromID($id);

	if(!$asset) {
		$result['reason'] = "Failed to retrieve asset.";
		die(json_encode($result));
	}

	if(!$asset->isOwner(SESSION->user)) {
		$result['reason'] = "You are not authorised to perform this action.";
		die(json_encode($result));
	}

	$name = Utilities::StripUnicode($_POST['ANORRL$EditItem$Name']);
	$description = Utilities::StripUnicode($_POST['ANORRL$EditItem$Description']);
	$public = isset($_POST['ANORRL$EditItem$PublicBox']);
	$on_sale = $asset->onsale;
	if($asset->type == AssetType::BADGE)
		$public = !$public;
	$comments_enabled = isset($_POST['ANORRL$EditItem$CommentsBox']);

	$settings = [
		"name" => $name,
		"description" => $description,
		"public" => $public,
		"comments_enabled" => $comments_enabled,
		
	];

	if(isset($_POST['ANORRL$EditItem$Price'])) {
		$settings["onsale"] = isset($_POST['ANORRL$EditItem$OnSaleBox']);
		
		$price = intval($_POST['ANORRL$EditItem$Price']);
		if($price < 0)
			die_json(["success" => false, "reason" => "Can't have a negative price!!!!"]);

		if($price > 99999)
			die_json(["success" => false, "reason" => "Can't be higher than $99999!!!!"]);

		$settings['price'] = $price;
	}

	$result = $asset->update($settings);

	die(json_encode(["success" => $result]));
?>