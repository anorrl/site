<?php
	// studio
	route('GET|POST', '/ide/publish', '/private/views/develop/projects.php');
	route('GET',      '/IDE/Upload.aspx', '/private/views/ide/publish.php');
	route('GET|POST', '/IDE/PublishNewPlace.aspx', '/private/views/ide/publishnewplace.php');
	route('GET|POST', '/Game/Upload.ashx', '/private/views/ide/goingupload.php');

	route('GET',      '/ide/publishas', '/private/views/ide/publish.php');
	route('GET',      '/ide/toolbox', '/private/views/ide/toolbox.php', false);
	route('GET',      '/IDE/ClientToolbox.aspx', '/private/views/ide/toolbox.php', false);
	route('GET',      '/develop/projects', '/private/views/develop/projects.php', '/login');
	
	route('GET|POST', '/', '/private/views/index.php', false);
	route('GET',      '/catalog', '/private/views/catalog.php', false);
	route('GET',      '/games', '/private/views/games.php', false);
	route('GET',      '/vandals', '/private/views/vandals.php', false);
	route('GET',      '/badges', '/private/views/badges.php', false);

	route('GET|POST', '/item/[i:id]/[*:name]', '/private/views/item_old.php', false);
	route('GET|POST', '/catalog/[i:id]/[*:name]/sales', '/private/views/sales.php', false);
	route('GET|POST', '/catalog/[i:id]/[*:name]', '/private/views/item.php', false);
	route('GET|POST', '/games/[i:id]/[*:name]', '/private/views/place.php', false);

	route('GET|POST', '/users/[i:id]/profile', '/private/views/users/profile.php', false);
	route('GET',      '/users/[i:id]/followers', '/private/views/users/followers.php', false);
	route('GET',      '/users/[i:id]/following', '/private/views/users/following.php', false);
	route('GET',      '/users/[i:id]/friends', '/private/views/users/friends.php', false);

	route('GET|POST', '/my/home', '/private/views/my/home.php');
	route('GET|POST', '/my/account', '/private/views/my/account.php');
	route('GET|POST', '/my/avatar', '/private/views/my/avatar.php');
	route('GET|POST', '/my/inventory', '/private/views/my/inventory.php');
	route('GET|POST', '/my/friends', '/private/views/my/friends.php');

	route('GET',      '/info/credits', '/private/views/info/credits.php');
	route('GET',      '/info/about', '/private/views/info/about.php', false);
	route('GET',      '/info/privacy', '/private/views/info/privacy.php', false);
	route('GET',      '/info/terms', '/private/views/info/terms.php', false);
	
	route('GET',      '/develop', '/private/views/develop/index.php', false);
	route('GET',      '/develop/', '/private/views/develop/index.php', false);

	// replace with creations
	route('GET|POST', '/develop/create_old/[*:type]', '/private/views/develop/create_old.php');
	route('GET',      '/develop/create_old/', '/private/views/develop/create_old.php');
	route('GET',      '/develop/create_old',  '/private/views/develop/create_old.php');

	route('GET|POST', '/develop/create/model', '/private/views/develop/create/model.php');
	route('GET|POST', '/develop/create/hat', '/private/views/develop/create/hat.php');
	route('GET|POST', '/develop/create/anim', '/private/views/develop/create/anim.php');
	route('GET|POST', '/develop/create/new/model', '/private/views/develop/create/new/model.php');
	route('GET|POST', '/develop/create/new/hat', '/private/views/develop/create/new/hat.php');
	route('GET|POST', '/develop/create/new/anim', '/private/views/develop/create/new/anim.php');

	route('GET|POST', '/develop/create/game', '/private/views/develop/create/game.php');
	route('GET|POST', '/develop/create/decal', '/private/views/develop/create/decal.php');
	route('GET|POST', '/develop/create/face', '/private/views/develop/create/face.php');
	route('GET|POST', '/develop/create/audio', '/private/views/develop/create/audio.php');
	route('GET|POST', '/develop/create/mesh', '/private/views/develop/create/mesh.php');
	route('GET|POST', '/develop/create/shirt', '/private/views/develop/create/shirt.php');
	route('GET|POST', '/develop/create/pants', '/private/views/develop/create/pants.php');
	route('GET|POST', '/develop/create/t-shirt', '/private/views/develop/create/t-shirt.php');
	route_redirect('GET', '/develop/create/', '/develop/creations');
	route_redirect('GET', '/develop/create', '/develop/creations');
	
	route('GET',      '/develop/creations/[*:type]',  '/private/views/develop/creations.php');
	route('GET',      '/develop/creations/',  '/private/views/develop/creations.php');
	route('GET',      '/develop/creations',  '/private/views/develop/creations.php');

	route('GET|POST', '/develop/[i:id]/configure', '/private/views/develop/configure.php');
	route('GET|POST', '/develop/places/[i:id]/configure', '/private/views/develop/places/configure.php');

	route('GET',      '/mobile/inbox', '/private/views/mobile/inbox.php');
	route('GET',      '/mobile/home', '/private/views/mobile/home.php');
	route('GET',      '/mobile-app-upgrades/native-ios/bc', '/private/views/mobile/nocurrencylol.php');
	route('GET',      '/mobile-app-upgrades/native-ios/robux', '/private/views/mobile/nocurrencylol.php');
	route('GET',      '/mobile/games', '/private/views/mobile/games.php');
	route('GET',      '/mobile/games/', '/private/views/mobile/games.php');

	route('GET',      '/applications', '/private/views/applications.php', false);
	route('GET|POST', '/application',  '/private/views/application.php',  false);
	route('GET|POST', '/login', '/private/views/login.php', false);
	route('GET|POST', '/register/[*:id]/', '/private/views/register.php', false);

	route('GET',      '/admin/applications/view/[*:id]',  '/private/views/admin/application.php', true, true);

	route('GET',      '/admin/[*:type]',  '/private/views/admin/index.php', true, true);
	route('GET',      '/admin/',  '/private/views/admin/index.php', true, true);
	route('GET',      '/admin',  '/private/views/admin/index.php', true, true);

	route('GET',      '/public/js/studio-publish.js',  '/private/js/studio-publish.js', true);


	
	route_redirect('GET', '/users/', '/my/home');
	route_redirect('GET', '/my/',    '/my/home');
?>