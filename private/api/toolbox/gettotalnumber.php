<?php

	use anorrl\enums\AssetType;
	use anorrl\utilities\AssetUtils;

	//?keyword=&type=FreeModels&sortBy=Relevance&startOffset=0&resultSize=26&_=1770476003587

	set_content_type(ARLTYPEJSON);

	$result = [
        [
            "TotalNumberOfResults" => 0
        ]
    ];

	if(
		isset($_GET['keyword']) &&
		isset($_GET['type']) &&
		isset($_GET['sortBy'])
	) {
		$query = trim($_GET['keyword']);
		$type = $_GET['type'];
		$sort = $_GET['sortBy'];

		if($type == "FreeModels") {
			$result[0]['TotalNumberOfResults'] = count(AssetUtils::Get(AssetType::MODEL, $query));
		} elseif($type == "FreeDecals") {
			$result[0]['TotalNumberOfResults'] = count(AssetUtils::Get(AssetType::DECAL, $query));
        } elseif($type == "FreeAudio") {
			$result[0]['TotalNumberOfResults'] = count(AssetUtils::Get(AssetType::AUDIO, $query));
        } elseif($type == "FreeMeshes") {
			$result[0]['TotalNumberOfResults'] = count(AssetUtils::Get(AssetType::MESH, $query));
        }
		
	}

	die(json_encode($result));
?>