<?php
	// studio
	route('GET',      '/develop/projects', '/private/views/develop/projects.php', '/develop/login');
	route('GET|POST', '/ide/publish', '/private/views/develop/projects.php');

	// game apis
	route('GET',      '/thumbs/', '/private/thumbs/index.php');
	
	route('GET',      '//asset/', '/private/gameapis/assetdeliverer.php');
	route('GET',      '/asset/', '/private/gameapis/assetdeliverer.php');
	route('GET',      '/Asset/', '/private/gameapis/assetdeliverer.php');
	
	route('GET',      '/Users/[i:userId]', '/private/gameapis/users/data.php');
	route('GET',      '/users/[i:userId]/canmanage/[i:placeId]', '/private/gameapis/users/canmanage.php');
	route('GET',      '//users/[i:userId]/canmanage/[i:placeId]', '/private/gameapis/users/canmanage.php');
	route('GET',      '/users/get-by-username', '/private/gameapis/users/get-by-username.php');
	route('GET',      '/users/emotes', '/private/gameapis/users/get-emotes.php');
	route('GET',      '/users/get-icon', '/private/gameapis/users/get-icon.php');

	route('GET',      '/IDE/Upload.aspx', '/private/views/ide/publish.php');
	route('GET|POST', '/IDE/PublishNewPlace.aspx', '/private/views/ide/publishnewplace.php');
	route('GET',      '/IDE/ClientToolbox.aspx', '/private/views/ide/toolbox.php');
	route('GET',      '/ide/toolbox', '/private/views/ide/toolbox.php', false);
	route('GET|POST', '/Data/Upload.ashx', '/private/gameapis/ide/upload.php');
	route('GET|POST', '/Game/Upload.ashx', '/private/views/ide/goingupload.php');

	route('GET|POST', '/ide/toolbox/items', '/private/api/toolbox/items.php');
	route('GET|POST', '/IDE/Toolbox/Search', '/private/api/toolbox/search.php');
	route('GET|POST', '/IDE/Toolbox/GetTotalNumberOfResults', '/private/api/toolbox/gettotalnumber.php');

	route('GET|POST', '/Sets/SetHandler.ashx', '/private/gameapis/sets/setshandler.php');

	route('GET',      '/Game/Tools/ThumbnailAsset.ashx', '/private/thumbs/rawasset.php');
	route('GET',      '/Thumbs/Avatar.ashx', '/private/thumbs/player.php');
	route('GET',      '/thumbs/avatar.ashx', '/private/thumbs/player.php');
	route('GET',      '/Thumbs/RawAsset.ashx', '/private/thumbs/rawasset.php');
	route('GET',      '/Thumbs/Asset.ashx', '/private/thumbs/rawasset.php');
	route('GET',      '/thumbnail/avatar-headshot', '/private/thumbs/headshot.php');

	route('GET',      '/Game/LuaWebService/HandleSocialRequest.ashx', '/private/gameapis/social/socialrequests.php');
	route('GET|POST', '/game/PlaceLauncher.ashx', '/private/gameapis/gamescripts/placelauncher.php');
	route('GET|POST', '/Game/PlaceLauncher.ashx', '/private/gameapis/gamescripts/placelauncher.php');

	// signed luas
	route('GET',      '/Game/PlaceSpecificScript.slua', '/private/gameapis/gamescripts/placespecificscript.php');
	route('GET',      '/Game/LoadPlaceInfo.slua', '/private/gameapis/gamescripts/loadplaceinfo.php');
	route('GET',      '/game/gameserver.slua', '/private/gameapis/gamescripts/gameserver.php');
	route('GET',      '/game/visit.slua', '/private/gameapis/gamescripts/visit.php');
	route('GET',      '/game/edit.slua', '/private/gameapis/gamescripts/edit.php');

	route('GET',      '/Game/PlaceSpecificScript.ashx', '/private/gameapis/gamescripts/placespecificscript.php');
	route('GET',      '/Game/LoadPlaceInfo.ashx', '/private/gameapis/gamescripts/loadplaceinfo.php');
	route('GET',      '/game/join.ashx', '/private/gameapis/gamescripts/join.php');

	route('GET',      '/game/load-place-info', '/private/gameapis/places/load-place-info.php');

	route('GET',      '/GetAllowedMD5Hashes/', '/private/gameapis/authentication/getallowedmd5hashes.json');
	route('GET',      '/GetAllowedSecurityKeys/', '/private/gameapis/authentication/getallowedsecuritykeys.json');
	route('GET',      '/GetAllowedSecurityVersions/', '/private/gameapis/authentication/getallowedsecurityversions.json');

	route('GET',      '/Setting/QuietGet/AndroidAppSettings/', '/private/gameapis/settings/ClientSettings.json');
	route('GET',      '/Setting/QuietGet/ClientAppSettings/', '/private/gameapis/settings/ClientSettings.json');
	route('GET',      '/Setting/QuietGet/StudioAppSettings/', '/private/gameapis/settings/ClientSettings.json');
	route('GET',      '/Setting/QuietGet/ClientSettings/', '/private/gameapis/settings/ClientSettings.json');

	route('GET',      '/Setting/QuietGet/ACCService'.CONFIG->arbiter->key.'/', '/private/gameapis/settings/ACCService.json');
	route('GET',      '/Setting/QuietGet/ACCSettings'.CONFIG->arbiter->key.'/', '/private/gameapis/settings/ACCService.json');
	route('GET',      '/Setting/QuietGet/WindowsBootstrapperSettings/', '/private/gameapis/settings/Bootstrapper.json');
	route('GET',      '/Setting/QuietGet/WindowsStudioBootstrapperSettings/', '/private/gameapis/settings/Bootstrapper.json');

	route('GET|POST', '/v1.0/MultiIncrement/', '/private/templates/responses/nothing.txt');
	route('GET|POST', '/Error/Dmp.ashx', '/private/templates/responses/nothing.txt');
	route('GET|POST', '/v1.1/Counters/Increment/', '/private/templates/responses/nothing.txt');
	route('GET|POST', '/v1.1/counters/increment/', '/private/templates/responses/nothing.txt');
	route('GET|POST', '/game/report-stats', '/private/templates/responses/nothing.txt');
	route('GET|POST', '/game/validate-machine', '/private/templates/responses/success.json');
	route('GET|POST', '/mac-address/validate-machine', '/private/templates/responses/success.json');
	
	route("POST",     "/login/v1", "/private/api/login.php");
	route('GET',      '/Login/Negotiate.ashx', '/private/gameapis/authentication/negotiate.php');
	route('GET',      '/Login/RequestAuth.ashx', '/private/gameapis/authentication/requestauth.php');
	route('GET',      '/login/RequestAuth.ashx', '/private/gameapis/authentication/requestauth.php');
	route('GET',      '/game/GetCurrentUser.ashx', '/private/gameapis/authentication/getcurrentuser.php');
	route('GET',      '/Game/GetCurrentUser.ashx', '/private/gameapis/authentication/getcurrentuser.php');

	route('GET',      '/game/logout.aspx', '/private/api/logout.php');
	route('GET',      '/Game/logout.aspx', '/private/api/logout.php');
	
	// kinda useless tbh
	route('GET',      '/game/players/[*:id]', '/private/gameapis/users/players.php');
	route('GET',      '/game/players/[*:id]/', '/private/gameapis/users/players.php');
	
	route('GET|POST', '/persistence/getV2', '/private/gameapis/persistence/getv2.php');
	route('POST',     '/persistence/getSortedValues', '/private/gameapis/persistence/getsortedvalues.php');
	route('POST',     '/persistence/increment', '/private/gameapis/persistence/increment.php');
	route('POST',     '/persistence/set', '/private/gameapis/persistence/set.php');
	route('GET|POST', '/Persistence/SetBlob.ashx', '/private/gameapis/datastores/setblob.php');
	route('GET|POST', '/Persistence/GetBlob.ashx', '/private/gameapis/datastores/getblob.php');

	route('GET',      '/userblock/getblockedusers', '/private/gameapis/social/getblockedusers.php');
	route('GET',      '/user/following-exists', '/private/gameapis/social/following-exists.php');
	route('GET',      '/user/get-friendship-count', '/private/gameapis/social/get-friendship-count.php');
	route('GET|POST', '/user/follow', '/private/gameapis/social/follow.php');
	route('GET|POST', '/user/unfollow', '/private/gameapis/social/unfollow.php');
	route('GET|POST', '/user/request-friendship', '/private/gameapis/social/request-friendship.php');
	route('GET|POST', '/user/decline-friend-request', '/private/gameapis/social/decline-friend-request.php');
	route('GET|POST', '/Game/AreFriends', '/private/gameapis/social/arefriends.php');

	route('POST',     '/Game/Badge/AwardBadge.ashx', '/private/gameapis/badges/award.php');
	route('GET|POST', '/Game/Badge/HasBadge.ashx', '/private/gameapis/badges/has.php');
	route('GET|POST', '/Game/Badge/IsBadgeDisabled.ashx', '/private/gameapis/badges/isdisabled.php');

	route('GET',      '/universes/get-universe-containing-place', '/private/gameapis/universes/get-universe-containing-place.php');
	route('GET',      '/places/[i:placeId]/settings', '/private/gameapis/places/settings.php');
	route('GET',      '/universes/get-info', '/private/gameapis/universes/get-info.php');
	route('GET',      '/universes/validate-place-join', '/private/gameapis/universes/validate-place-join.php');
	route('GET',      '/universes/[i:universeId]/get-places', '/private/gameapis/universes/get-universe-places.php');
	route('POST',     '/universes/[i:universeId]/removeplace',     '/private/gameapis/universes/removeplace.php');
	route('POST',     '/universes/[i:universeId]/setrootplace',    '/private/gameapis/universes/setrootplace.php');
	route('POST',     '/universes/[i:universeId]/removebadge',    '/private/gameapis/universes/removebadge.php');
	route('POST',     '/universes/[i:universeId]/togglebadge',    '/private/gameapis/universes/togglebadge.php');

	route('GET',      '/developerproducts/list', '/private/gameapis/universes/developerproducts.php');
	route('GET',      '/universes/[i:universeId]/badges', '/private/gameapis/universes/badges.php');
	
	route('GET',      '/ide/places/defaultsettings', '/private/gameapis/places/defaultsettings.php');
	route('POST',     '/ide/places/create',          '/private/gameapis/places/new.php');
	route('POST',     '/ide/places/[i:placeId]/updatesettings', '/private/gameapis/places/edit.php');

	// aliases
	route('GET',      '/universes/get-aliases',  '/private/gameapis/universes/alias/get.php');
	route('POST',     '/universes/create-alias', '/private/gameapis/universes/alias/create.php');
	route('POST',     '/universes/update-alias', '/private/gameapis/universes/alias/update.php');
	route('POST',     '/universes/delete-alias', '/private/gameapis/universes/alias/remove.php');
	
	// cloud editing
	route('GET',      '/universes/[i:universeId]/cloudeditenabled', '/private/gameapis/universes/cloudedit/isenabled.php');
	route('POST',     '/universes/[i:universeId]/enablecloudedit',  '/private/gameapis/universes/cloudedit/enable.php');
	route('POST',     '/universes/[i:universeId]/disablecloudedit', '/private/gameapis/universes/cloudedit/disable.php');

	route('GET',      '/universes/[i:universeId]/listcloudeditors', '/private/gameapis/universes/cloudedit/editors/list.php');
	route('POST',     '/universes/[i:universeId]/addcloudeditor',   '/private/gameapis/universes/cloudedit/editors/add.php');
	route('POST',     '/universes/[i:universeId]/removecloudeditor','/private/gameapis/universes/cloudedit/editors/remove.php');
	
	route('POST',     '/data/upload/json', '/private/gameapis/universes/upload.php');

	route('GET',      '/Asset/BodyColors.ashx', '/private/gameapis/character/bodycolors.php');
	route('GET',      '/Asset/CharacterFetch.ashx', '/private/gameapis/character/characterfetch.php');

	route('GET|POST', '/game/MachineConfiguration.ashx', '/private/gameapis/authentication/machineconfiguration.txt');
	route('GET|POST', '/Game/MachineConfiguration.ashx', '/private/gameapis/authentication/machineconfiguration.txt');

	route('GET',      '/Game/Tools/InsertAsset.ashx', '/private/api/insertasset.php');

	route('GET',      '/UploadMedia/PostImage.aspx', '/private/gameapis/uploadmedia/postimage.php');
	route('GET',      '/UploadMedia/UploadVideo.aspx', '/private/gameapis/uploadmedia/uploadvideo.php');

	route('GET|POST', '/moderation/v2/filtertext', '/private/gameapis/moderation/filtertext.php');
	route('GET|POST', '//moderation/filtertext/', '/private/gameapis/moderation/filtertext.php');
	route('GET|POST', '/moderation/filtertext/', '/private/gameapis/moderation/filtertext.php');

	route('GET',      '/marketplace/productinfo', '/private/gameapis/marketplace/productinfo.php');
	route('GET',      '/Marketplace/ProductInfo', '/private/gameapis/marketplace/productinfo.php');
	route('GET',      '/marketplace/productDetails', '/private/gameapis/marketplace/productinfo.php');
	route('GET',      '/marketplace/purchase', '/private/gameapis/marketplace/purchase.php');
	route('GET',      '/ownership/hasasset', '/private/gameapis/marketplace/hasasset.php');
	route('GET',      '/ownership/hasAsset', '/private/gameapis/marketplace/hasasset.php');
	route('GET',      '/gametransactions/getpendingtransactions/', '/private/gameapis/marketplace/getpendingtransactions.php');
	route('GET',      '/gametransactions/getpendingtransactions', '/private/gameapis/marketplace/getpendingtransactions.php');
	route('GET',      '/currency/balance', '/private/gameapis/marketplace/balance.php');

	route('GET',      '/signup/is-username-valid', '/private/api/mobile/is-username-valid.php');
	route('GET',      '/signup/is-password-valid', '/private/api/mobile/is-password-valid.php');
	route('GET',      '/UserCheck/getrecommendedusername', '/private/api/mobile/getrecommendedusername.php');

	route('GET|POST', '/mobileapi/login', '/private/api/mobile/login.php');
	route('GET|POST', '/mobileapi/securesignup', '/private/api/mobile/securesignup.php');

	route('GET',      '/UserCheck/getrecommendedusername', '/private/api/mobile/getrecommendedusername.php');

	route('GET',      '/asset', '/private/gameapis/assetdeliverer.php');
?>
