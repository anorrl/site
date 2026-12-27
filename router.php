<?php

	// base code lifted from pixie by parakeet
	$override_dir = $special_route_dir ?? __DIR__;
	$dir = $override_dir."/private";
	$router = new AltoRouter();

	function route($method, $path, $file, bool|string $auth_reroute = true, bool $admin_only = false) {
		global $router, $override_dir;
		$router->map($method, $path, function(...$params) use ($path, $file, $auth_reroute, $admin_only, $override_dir) {

			if(is_string($auth_reroute) && !ARLAUTH) {
				redirect($auth_reroute."?redirect=".$_SERVER['REQUEST_URI']);
			}
			if(($auth_reroute || $admin_only) && str_starts_with($file, "/private/views/") && (!ARLAUTH || (ARLAUTH && $admin_only && !SESSION->user->admin))) {
				redirect("/?redirect=".$_SERVER['REQUEST_URI']);
			}

			foreach ($params as $key => $value) {
				$$key = $value;
			}

			    if(str_ends_with($file, ".json")) { set_content_type(ARLTYPEJSON); disable_cache();  }
			elseif(str_ends_with($file,  ".js") ) { set_content_type(ARLTYPEJS); }
			elseif(str_ends_with($file,  ".txt")) { set_content_type(ARLTYPEPLAIN); }
			
			if(str_ends_with($file, ".json") || str_ends_with($file, ".js") || str_ends_with($file, ".txt")) {
				$file = file_get_contents($override_dir.$file);
				$file = str_replace("{domain}", CONFIG->domain, $file);
				$file = str_replace("{baseurl}", CONFIG->baseurl, $file);
				$file = str_replace("{gamedomain}", "assetgame.".CONFIG->baseurl, $file);
				$file = str_replace("{scheme}",CONFIG->prefer_https ? "https" : "http", $file);

				exit($file);
			} else {
				if(!file_exists($override_dir.$file)) {
					header($_SERVER["SERVER_PROTOCOL"] . ' 404 Not Found');
					if(ARL_ROUTER_TYPE == "base")
						require $override_dir.'/private/views/errors/404.php';
					exit();
				}

				require $override_dir.$file;
			}
		});
	}

	function route_redirect($method, $path, $file, $auth_reroute = true) {
		global $router;
		$router->map($method, $path, function() use ($file, $auth_reroute) {
			if($auth_reroute && str_starts_with($file, "/private/views/") && !SESSION) {
				redirect("/");
			}

			redirect($file);
		});
	}

	function load(string $name) {
		global $override_dir;
		if(strlen(trim($name)) == 0)
			return;

		$path = $override_dir."/router.{$name}.php";

		if(!file_exists($path))
			return;

		require $path;
	}

	route('GET',      '/test', '/private/views/test.php', false);

	if(ARL_ROUTER_TYPE == "base") {
		load("main");
		load("api");
		load("gameapi");
		load("reverse");
	} else {
		// assume out of dir
		require $special_route_dir."/router.php";
	}

	$match = $router->match();

	if (is_array($match) && is_callable($match['target'])) {
		call_user_func_array($match['target'], $match['params']);
	} else {
		header($_SERVER["SERVER_PROTOCOL"] . ' 404 Not Found');
		if(ARL_ROUTER_TYPE == "base")
			require $override_dir.'/private/views/errors/404.php';
		
		exit();
	}
?>
