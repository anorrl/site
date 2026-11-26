<?php
	use anorrl\Asset;
	use anorrl\enums\AssetType;
	use anorrl\utilities\AssetUploader;
	use anorrl\utilities\AssetTypeUtils;

	set_content_type(ARLTYPEJSON);

	if(!ARLAUTH)
		die_json(["success" => false, "reason" => "Not authorised to perform this action."]);

	$user = SESSION->user;

	if(!isset($type) || $type == null || !($type instanceof AssetType))
		die(throw new Exception("No type set, perhaps die."));

	$type_name = str_replace(["-", " "], "", $type->label());
	$template = "ANORRL\$Publish$type_name\$";

	if(
		isset($_POST["{$template}Name"]) &&
		isset($_POST["{$template}Description"]) &&
		isset($_FILES["{$template}File"])
	) {
		$name             = trim($_POST["{$template}Name"]);
		$description      = trim($_POST["{$template}Description"]);
		$public           = isset($_POST["{$template}PublicBox"]);
		$comments_enabled = isset($_POST["{$template}CommentsBox"]);
		
		$result = AssetUploader::UploadAsset(
			$_FILES["{$template}File"],
			$type,
			$name,
			$description,
			$public,
			isset($_POST["{$template}OnSaleBox"]) && AssetTypeUtils::IsSellable($type),
			$comments_enabled,
			$user
		);

		if($result["success"]) {
			$asset = Asset::FromID($result["id"]);

			if(isset($_POST["{$template}OnSaleBox"]) && AssetTypeUtils::IsSellable($type)) {
				$onsale = isset($_POST["{$template}OnSaleBox"]);
				
				$price = intval($_POST["{$template}Price"]);
				if($price < 0 || $price > 99999) {
					$onsale = false;
					$price = 0;
				}

				$asset->update([
					"onsale" => $onsale,
					"price" => $price
				]);

				// if it errors who gaf, they can fix it if it breaks
			}

			if(isset($callback)) {
				$callback($asset);
			}

			die_json(["success" => true, "url" => $asset->getURL()]);
		}
			
		else
			die_json($result);
	}

	die_json(["success" => false, "reason" => "Request failed."]);
?>