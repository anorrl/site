<?php
	
	/**
	 * Macro for header()
	 * @param string $name
	 * @param string $value
	 * @param bool $replace
	 * @return void
	 */
	function set_header(string $name, string $value, bool $replace = true) {
		header("$name: $value", $replace);
	}

	/**
	 * Macro for header("Content-Type: {$type}")
	 * @param string $type
	 * @return void
	 */
	function set_content_type(string $type) {
		set_header("Content-Type", $type);
	}

	/**
	 * Macro for setting no caching via headers.
	 * @return void
	 */
	function disable_cache() {
		set_header("Cache-Control", "no-store, no-cache, must-revalidate, max-age=0");
		set_header("Cache-Control", "post-check=0, pre-check=0", false);
		set_header("Pragma", "no-cache");
	}

	/**
	 * Macro for exiting with a Location header
	 * @param string $path
	 * @return never
	 */
	function redirect(string $path) {
		die(set_header("Location", $path));
	}

	function set_encoding(string $type) {
		set_header("Content-Encoding", $type);
	}

	function set_attachment(string $filename) {
		set_header("Content-Disposition", "attachment; filename=\"$filename\"");
	}

	function get_header(string $name) {
		$headers = getallheaders();
		return $headers[$name] ?? null;
	}

	function exit_http(int $http_response_code, string $message = "") {
		http_response_code($http_response_code);
		error_log($message);
		die($message);
	}

	function create_folder(string $path) {
		if(file_exists(__DIR__."/{$path}"))
			return;

		if(!mkdir(__DIR__."/{$path}", 0777, true))
			throw new Exception("Can't create folders!");
	}

	function get_path_sitefile(string $path) {
		return $_SERVER['DOCUMENT_ROOT']."/{$path}";
	}

	function get_path_file(string $path) {
		return get_path_sitefile("../{$path}");
	}

	function get_user_profile_path(string $hash) {
		return get_path_file("users/profiles/{$hash}.png");
	}

	function get_user_banner_path(string $hash) {
		return get_path_file("users/banners/{$hash}");
	}

	function get_user_render_base_path(string $md5) {
		return get_path_file("users/renders/{$md5}/");
	}

	function get_user_render_path(string $md5, int $type) {
		$path = get_path_file("users/renders/{$md5}");
		switch($type) {
			case ARLRENDER:
				return "$path/image.png";
			case ARLRENDER3D:
				return "$path/scene.json";
			case ARLRENDERHEADSHOT:
				return "$path/headshot.png";
		}

		throw new Exception("Something went wrong.");
	}

	function get_asset(string $path = "") {
		return get_path_file("assets/{$path}");
	}

	function get_asset_thumbs($id) {
		return get_asset("thumbs/{$id}");
	}

	function get_setup_site(string $path = "") {
		return get_path_file("setup/{$path}");
	}

	function get_setup_versions(string $path = "") {
		return get_setup_site("private/versions/{$path}");
	}

	function str_contains_any(string $haystack, array $needles): bool {
		return array_reduce($needles, fn($a, $n) => $a || str_contains($haystack, $n), false);
	}

	function str_starts_with_any(string $haystack, array $needles): bool {
		return array_reduce($needles, fn($a, $n) => $a || str_starts_with($haystack, $n), false);
	}

	function die_json(array $result) {
		die(json_encode($result));
	}

	function die_json_http(array $result, int $http_response_code) {
		exit_http($http_response_code, json_encode($result));
	}

?>