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

			    if(str_ends_with($file, ".json")) { set_content_type(ARLTYPEJSON);  }
			elseif(str_ends_with($file,  ".txt")) { set_content_type(ARLTYPEPLAIN); }
			
			if(str_ends_with($file, ".json") || str_ends_with($file, ".js")) {
				$file = file_get_contents($override_dir.$file);
				$file = str_replace("{domain}", CONFIG->domain, $file);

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
		global $router, $override_dir;
		$router->map($method, $path, function() use ($file, $auth_reroute, $override_dir) {
			if($auth_reroute && str_starts_with($file, "/private/views/") && !SESSION) {
				redirect("/");
			}

			redirect($file);
		});
	}

	// todo: add auth checks
	// todo: remove this
	function route_api($method, $path) {
		global $router, $override_dir;

		$file = "/private/api/$path.php";

		$router->map($method, "/api/$path", function(...$params) use ($path, $file, $override_dir) {
			foreach ($params as $key => $value) {
				$$key = $value;
			}
			if(!file_exists($override_dir.$file)) {
				header($_SERVER["SERVER_PROTOCOL"] . ' 404 Not Found');
				if(ARL_ROUTER_TYPE == "base")
					require $override_dir.'/private/views/errors/404.php';
				exit();
			}

			require $override_dir.$file;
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
		// TODO: make custom callback to load own routers?
		load(ARL_ROUTER_TYPE);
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
