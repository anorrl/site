<?php
	// Apis!
	route("GET",      "/api/background",      "/private/api/background.php", false);
	route("GET",      "/api/catalog",         "/private/api/catalog.php", false);
	route("GET",      "/api/games",           "/private/api/games.php", false);
	route("GET",      "/api/logout",          "/private/api/logout.php", false);
	route("POST",     "/api/purchase",        "/private/api/purchase.php");
	route("POST",     "/api/ticketer",        "/private/api/ticketer.php");
	route("GET|POST", "/api/user",            "/private/api/user.php", false);
	route("GET",      "/api/vandals",         "/private/api/vandals.php", false);
	route("GET",      "/api/gameservers/get", "/private/api/gameservers/get.php", false);
	route("POST",     "/api/messagebox",      "/private/api/messagebox.php", false);

	route("GET",      "/api/my/feeds",        "/private/api/my/feeds.php");
	route("GET",      "/api/my/stuff",        "/private/api/my/stuff.php");
	route("GET|POST", "/api/my/character",    "/private/api/my/character.php");
	route("GET|POST", "/api/my/home",         "/private/api/my/home.php");
	route("GET",      "/api/my/creations",    "/private/api/my/creations.php");
	route("POST",     "/api/my/account",      "/private/api/my/account.php");
	
	route("GET", "/thumbnail/avatar/[*:hash]/mtl",           "/private/api/thumbnail/avatar/getters/mtl.php", false);
	route("GET", "/thumbnail/avatar/[*:hash]/obj",           "/private/api/thumbnail/avatar/getters/obj.php", false);
	route("GET", "/thumbnail/avatar/[*:hash]/img/[*:image]", "/private/api/thumbnail/avatar/getters/img.php", false);
	route("GET", "/thumbnail/avatar/generate",               "/private/api/thumbnail/avatar/generate.php",    false);
	route("GET", "/thumbnail/asset/[*:hash]/mtl",            "/private/api/thumbnail/asset/getters/mtl.php",  false);
	route("GET", "/thumbnail/asset/[*:hash]/obj",            "/private/api/thumbnail/asset/getters/obj.php",  false);
	route("GET", "/thumbnail/asset/[*:hash]/img/[*:image]",  "/private/api/thumbnail/asset/getters/img.php",  false);
	route("GET", "/thumbnail/asset/generate",                "/private/api/thumbnail/asset/generate.php",     false);
	route("GET", "/thumbnail/get",                           "/private/api/thumbnail/get.php",                false);

	route("GET", "/asset/[i:id]/comments",  "/private/api/asset/getcomments.php", false);
	route("GET", "/asset/[i:id]/ratings",   "/private/api/asset/getratings.php",  false);
	route("GET", "/users/[i:id]/comments",  "/private/api/users/getcomments.php", false);
	route("GET", "/users/[i:id]/css",       "/private/api/users/css.php",         false);

	route("POST", "/asset/[i:id]/setversion/[i:vid]",   "/private/api/asset/setversion.php");
	route("POST", "/asset/[i:id]/render",   			"/private/api/asset/render.php");
	route("POST", "/asset/[i:id]/delete",    			"/private/api/asset/delete.php");
	route("POST", "/asset/[i:id]/refund",    			"/private/api/asset/refund.php");
	route("POST", "/asset/[i:id]/comment",   			"/private/api/asset/comment.php");
	route("POST", "/asset/[i:id]/favourite", 			"/private/api/asset/favourite.php");
	route("GET",  "/asset/[i:id]/versions",  			"/private/api/asset/versions.php");

	route("POST", "/asset/[i:id]/rate",   	  		"/private/api/asset/rate.php");
	route("POST", "/asset/[i:id]/resetthumbs",   	"/private/api/asset/resetthumbs.php");

	route("GET|POST", "/users/[i:id]/friend",       "/private/api/users/friend.php");
	route("GET|POST", "/users/[i:id]/follow",       "/private/api/users/follow.php");

	route("POST", "/users/[i:id]/comment",   "/private/api/users/comment.php");
	route("POST", "/users/update/pfp",       "/private/api/users/update/pfp.php");
	route("POST", "/users/update/banner",    "/private/api/users/update/banner.php");
	route("POST", "/users/remove/pfp",       "/private/api/users/remove/pfp.php");
	route("POST", "/users/remove/banner",    "/private/api/users/remove/banner.php");
	route("POST", "/users/update/bio",       "/private/api/users/update/bio.php");
	
	route("POST", "/asset/[i:id]/toggle-sale",	 "/private/api/asset/toggle-sale.php");
	route("POST", "/universes/[i:id]/setactive", "/private/api/universes/setactive.php");
	route("POST", "/universes/[i:id]/shutdown",  "/private/api/universes/shutdown.php");
	route("POST", "/place/[i:id]/shutdown",		 "/private/api/gameservers/shutdown.php");

	route("POST", "/develop/[i:id]/configure/settings",   "/private/api/develop/configure/settings.php");
	route("POST", "/develop/[i:id]/configure/place",      "/private/api/develop/configure/place.php");
	route("POST", "/develop/[i:id]/configure/pricing",    "/private/api/develop/configure/pricing.php");
	route("POST", "/develop/[i:id]/configure/publish",    "/private/api/develop/configure/publish.php");
	route("POST", "/develop/[i:id]/configure/audio",      "/private/api/develop/configure/audio.php");#

	route("POST", "/develop/publish/game", 	"/private/api/develop/publish/game.php");
	route("POST", "/develop/publish/decal", "/private/api/develop/publish/decal.php");
	route("POST", "/develop/publish/audio", "/private/api/develop/publish/audio.php");
	route("POST", "/develop/publish/mesh", 	"/private/api/develop/publish/mesh.php");
	route("POST", "/develop/publish/face", 	"/private/api/develop/publish/face.php");
	route("POST", "/develop/publish/shirt", "/private/api/develop/publish/shirt.php");
	route("POST", "/develop/publish/pants", "/private/api/develop/publish/pants.php");
	route("POST", "/develop/publish/t-shirt", "/private/api/develop/publish/t-shirt.php");

	route("GET",  "/develop/asset/[i:id]/get-thumbs",       "/private/api/develop/get-thumbs.php");
	
	route("POST", "/api/deploy/upload",      				"/private/api/deployer/upload.php");
	route("GET",  "/api/admin/applications/",				"/private/api/admin/applications.php", 		 true, true);
	route("POST", "/api/admin/application/[*:id]/accept",	"/private/api/admin/application/accept.php", true, true);
	route("POST", "/api/admin/application/[*:id]/reject",	"/private/api/admin/application/reject.php", true, true);
	
	route("GET", "/Login/Negotiate.ashx", 			"/private/api/auth/negotiate.php");
	route("GET", "/Thumbs/Avatar.ashx", 			"/private/thumbs/player.php");
	route("GET", "/thumbs/avatar.ashx", 			"/private/thumbs/player.php");
	route("GET", "/Thumbs/RawAsset.ashx", 			"/private/thumbs/rawasset.php");
	route("GET", "/Thumbs/Asset.ashx", 				"/private/thumbs/rawasset.php");
	route("GET", "/Game/Tools/ThumbnailAsset.ashx", "/private/thumbs/rawasset.php");
	route("GET", "/thumbnail/avatar-headshot", 		"/private/thumbs/headshot.php");
	
	route("GET|POST", "/Sets/SetHandler.ashx", "/private/api/sets/setshandler.php");
	
	route("GET|POST", "/ide/toolbox/items",						"/private/api/toolbox/items.php");
	route("GET|POST", "/IDE/Toolbox/Search", 					"/private/api/toolbox/search.php");
	route("GET|POST", "/IDE/Toolbox/GetTotalNumberOfResults",	"/private/api/toolbox/gettotalnumber.php");

?>