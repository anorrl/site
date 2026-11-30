<?php
	use anorrl\Asset;
	use anorrl\enums\AssetType;
	$type = AssetType::AUDIO;
	$callback = function(Asset|null $asset = null) {
		if(!$asset)
			return;

		if(isset($_POST['ANORRL$PublishAudio$CoverArt'])) {
			$asset_thumbs = Asset::FromID(intval($_POST['ANORRL$PublishAudio$CoverArt']));

			if(!$asset_thumbs)
				return;

			if(!$asset->creator->owns($asset_thumbs))
				return;
			
			$asset->setThumbnailTo($asset_thumbs);
		}
			
	};
	require "item.php"
?>