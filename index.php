<?php
	// lifted from pixie - by parakeet
	if(session_status() != PHP_SESSION_ACTIVE)
		session_start();

	if(!defined("ARL_ROUTER_TYPE"))
		define("ARL_ROUTER_TYPE", "base");
	else
		$special_route_dir = $_SERVER['DOCUMENT_ROOT'];

	require __DIR__ . "/utils.php";

	define('CONFIG', json_decode(file_get_contents(__DIR__."/../settings.json")));

	define("ARLTYPEJSON", "application/json");
	define("ARLTYPEXML", "application/xml");

	define("ARLTYPEPLAIN", "text/plain");
	define("ARLTYPECSS", "text/css");
	define("ARLTYPEJS", "text/javascript");

	define("ARLTYPEPNG", "image/png");
	define("ARLTYPEWEBP", "image/webp");

	define("ARLRENDER", 0);
	define("ARLRENDER3D", 1);
	define("ARLRENDERHEADSHOT", 2);

	// probably should just put this in php.ini ...
	date_default_timezone_set('Europe/London');
	error_reporting(E_ALL ^ E_DEPRECATED);

	$scheme = CONFIG->prefer_https ? "https" : "http";
	$domain = CONFIG->baseurl;

	define("BLOCKED_MD", ["base64", "http", "://", "data"]);
	define("ALLOWED_URLS", [
		"$scheme://$domain/",
		"$scheme://www.$domain/",
		"$scheme://cdn.$domain/",
		"$scheme://thumbs.$domain/",
	]);

	require __DIR__ . "/vendor/autoload.php";

	use anorrl\Session;
	use anorrl\Database;

	if(Database::singleton()->run("SELECT `id` FROM `users`")->rowCount() == 0)
		Session::registerAdmin("ANORRL", md5(rand()));

	$session_user = Session::retrieveUser();

	if($session_user)
		define('SESSION', new Session($session_user));
	else
		define('SESSION', false);

	/**
	 * ARLAUTH = false/true
	 * false = logged out
	 * true  = logged in
	 */
	define('ARLAUTH', SESSION != false);

	if(!file_exists(get_path_file("PrivateKey.pem")))
		throw new Exception("Please provide a PrivateKey.pem file! You cannot sign scripts without this!");

	create_folder("../assets/thumbs");
	create_folder("../assets/3d");
	create_folder("../users/profiles");
	create_folder("../users/banners");
	create_folder("../users/renders");
	create_folder("../setup/private/versions");

	require_once __DIR__ . "/router.php";

	exit();
?>
