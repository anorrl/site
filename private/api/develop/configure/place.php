<?php
	use anorrl\Place;
	use anorrl\enums\ChatOption;
	use anorrl\enums\Access;
	use anorrl\enums\Genre;
	use anorrl\enums\GearType;
	use anorrl\utilities\Utilities;

	set_content_type(ARLTYPEJSON);

	$result = ["success" => false, "reason" => "Request failed."];

	if(!ARLAUTH || !isset($id) || !isset($_SESSION['ANORRL$Asset$ID']) || 
		!isset($_POST['ANORRL$EditPlace$Name']) || 
		!isset($_POST['ANORRL$EditPlace$Description']) || 
		!isset($_POST['ANORRL$EditPlace$ServerSize']) || 
		!isset($_POST['ANORRL$EditPlace$Genre']) || 
		!isset($_POST['ANORRL$EditPlace$Access']) || 
		!isset($_POST['ANORRL$EditPlace$GearType']) || 
		!isset($_POST['ANORRL$EditPlace$ChatOption']))
		die(json_encode($result));

	if(intval($_SESSION['ANORRL$Asset$ID']) != $id)
		die(json_encode($result));

	$place = Place::FromID($id);

	if(!$place) {
		$result['reason'] = "Failed to retrieve asset.";
		die(json_encode($result));
	}

	if(!$place->isOwner(SESSION->user)) {
		$result['reason'] = "You are not authorised to perform this action.";
		die(json_encode($result));
	}

	$name = Utilities::StripUnicode($_POST['ANORRL$EditPlace$Name']);
	$description = Utilities::StripUnicode($_POST['ANORRL$EditPlace$Description']);
	$comments_enabled = isset($_POST['ANORRL$EditPlace$CommentsBox']);
	$server_size = intval($_POST['ANORRL$EditPlace$ServerSize']);
	$access = Access::index(intval($_POST['ANORRL$EditPlace$Access']));
	$genre = Genre::index(intval($_POST['ANORRL$EditPlace$Genre']));
	$gear_type = GearType::index(intval($_POST['ANORRL$EditPlace$GearType']));
	$chat_type = ChatOption::index(intval($_POST['ANORRL$EditPlace$ChatOption']));
	$copylocked = isset($_POST['ANORRL$EditPlace$CopylockedBox']);
	$comments_enabled = isset($_POST['ANORRL$EditPlace$CommentsBox']);
	$uploaded_thumbs = false;

	if(isset($_FILES['ANORRL$EditPlace$ThumbnailFile'])) {
		$uploaded_thumbs = $place->setThumbnail($_FILES['ANORRL$EditPlace$ThumbnailFile']);
	}

	$result = ["success" => $place->update([
		"name" => $name,
		"description" => $description,
		"public" => $access == Access::EVERYONE,
		"comments_enabled" => $comments_enabled,

		"access" => $access,
		"copylocked" => $copylocked,
		"serversize" => $server_size,
		"chat_option" => $chat_type,
		"genre" => $genre,
		"gears_allowed" => $gear_type,
	])];

	if(isset($_FILES['ANORRL$EditPlace$ThumbnailFile']) && !$uploaded_thumbs) {
		$result["reason"] = "Something went wrong with setting the thumbnail and thus was not updated.";
	}

	
	die(json_encode($result));
?>