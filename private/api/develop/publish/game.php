<?php
    use anorrl\Place;
    use anorrl\enums\Access;
    use anorrl\enums\AssetType;
    use anorrl\enums\Genre;
    use anorrl\enums\ChatOption;
    use anorrl\enums\GearType;
    use anorrl\utilities\AssetUploader;

    set_content_type(ARLTYPEJSON);

    if(!ARLAUTH)
        die_json(["success" => false, "reason" => "Not authorised to perform this action."]);

    $user = SESSION->user;
    $username = str_ends_with($user->name, "s") ? "{$user->name}'" : "{$user->name}'s";

    if(
        isset($_POST['ANORRL$PublishGame$Name']) &&
        isset($_POST['ANORRL$PublishGame$Description']) &&
        isset($_POST['ANORRL$PublishGame$Genre']) &&
        isset($_POST['ANORRL$PublishGame$ServerSize']) &&
        isset($_POST['ANORRL$PublishGame$Access']) &&
        isset($_POST['ANORRL$PublishGame$ChatOption']) &&
        isset($_POST['ANORRL$PublishGame$GearType'])
    ) {
        $name        = trim($_POST['ANORRL$PublishGame$Name']);
        $description = trim($_POST['ANORRL$PublishGame$Description']);
        $server_size = intval($_POST['ANORRL$PublishGame$ServerSize']);

        $genre         = Genre::index(intval($_POST['ANORRL$PublishGame$Genre']));
        $access        = Access::index(intval($_POST['ANORRL$PublishGame$Access']));
        $chatoption    = ChatOption::index(intval($_POST['ANORRL$PublishGame$ChatOption']));
        $allowed_gears = GearType::index(intval($_POST['ANORRL$PublishGame$GearType']));

        $copylock_enabled = isset($_POST['ANORRL$PublishGame$CopylockedBox']);
        $comments_enabled = isset($_POST['ANORRL$PublishGame$CommentsBox']);

        if(strlen($name) <= 0) {
            $uni_count = $user->getOwnedAssetsCount(AssetType::GAME, "", true);
            $name = "{$username} Game Number: {$uni_count}";
        }

        // reset to default size of 10 if size is out of bounds.
        if($server_size <= 0 || $server_size > 100)
            $server_size = 10;

        $result = AssetUploader::CreatePlace(
            $name,
            $description,
            
            $access,
            $comments_enabled,
            $server_size,
            $copylock_enabled,
            
            $allowed_gears,
            $genre,
            $chatoption,
            true,
        $user);

        $place = null;
		if($result['success'])
			$place = Place::FromID($result['id']);
        else 
            die_json($result);

        if($place && isset($_FILES['ANORRL$PublishGame$Thumbnail'])) {
            $place->setThumbnail($_FILES['ANORRL$PublishGame$Thumbnail']);
        }

        die_json(["success" => true, "url" => $place->getURL()]);
    }

    die_json(["success" => false, "reason" => "Request failed."]);

?>