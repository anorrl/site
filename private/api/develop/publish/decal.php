<?php
	use anorrl\Asset;
	use anorrl\enums\AssetType;
	use anorrl\utilities\AssetUploader;

	set_content_type(ARLTYPEJSON);

	if(!ARLAUTH)
		die_json(["success" => false, "reason" => "Not authorised to perform this action."]);

	$user = SESSION->user;

	if(
		isset($_POST['ANORRL$PublishDecal$Name']) &&
		isset($_POST['ANORRL$PublishDecal$Description']) &&
		isset($_FILES['ANORRL$PublishDecal$File'])
	) {
		$name             = trim($_POST['ANORRL$PublishDecal$Name']);
		$description      = trim($_POST['ANORRL$PublishDecal$Description']);
		$public           = isset($_POST['ANORRL$PublishDecal$PublicBox']);
		$comments_enabled = isset($_POST['ANORRL$PublishDecal$CommentsBox']);
		
		$result = AssetUploader::UploadAsset(
			$_FILES['ANORRL$PublishDecal$File'],
			AssetType::DECAL,
			$name,
			$description,
			$public,
			false,
			$comments_enabled,
			$user
		);

		if($result['success'])
			die_json(["success" => true, "url" => Asset::FromID($result['id'])->getURL()]);
		else
			die_json($result);
	}

	die_json(["success" => false, "reason" => "Request failed."]);
?>