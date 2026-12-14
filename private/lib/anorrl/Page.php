<?php

	namespace anorrl;

	use anorrl\utilities\ClientDetector;
	use anorrl\User;

	class Page {

		private array $scripts = [];
		private array $stylesheets = [];
		private array $metas = [];
		private array $data_values = [];

		private string $icon = "/favicon.ico";
		private string $title;
		private string $internal_name;

		private bool $ignore_anorrl = false;
		private bool $winter = false;
		private string|null $event = null;
		private User|null $profile_user = null;

		function __construct(string $title, string|null $internal_name = null, bool $ignore_anorrl = true) {
//			if(ClientDetector::IsAClient() && $title != "Login" && !str_starts_with($internal_name, "ide")) // assume studio
//				redirect("/develop/projects");

			$this->title = $title;
			if(!$internal_name)
				$this->internal_name = $title;
			else
				$this->internal_name = $internal_name;

			$this->ignore_anorrl = $ignore_anorrl;

			$this->addStylesheet("/css/base.css");
			if(ClientDetector::IsStudio())
				$this->addStylesheet("/css/webkit.css");
			$this->addScript("/js/core/jquery.js");
			$this->addScript("/js/core/jquery-modal.js");
			$this->addScript("/js/messagebox.js");
			$this->addStylesheet("https://unpkg.com/7.css/dist/7.scoped.css", false);
			$this->addScript("/wimpy/wimpy.js");

			if(ARLAUTH)
				$this->addScript("/js/launcher.js");
			
			$month = intval(date("n"));
			
			if($month == 11|12|1) {
				if(!ClientDetector::IsStudio()) {
					$this->winter = true;
					$this->addStylesheet("/js/core/events/snow.css");
				}
				if($month == 12)
					$this->event = "christmas";
				
			}

			if(ARLAUTH && $this->internal_name != "anorrl_profile")
				$this->addStylesheet(SESSION->user->getTypedURL("css?t=".time()), false);
		}

		function setTitle(string $title) {
			$this->title = $title;
		}

		function setInternalName(string $name) {
			$this->internal_name = $name;
		}

		function setIgnoreANORRL(bool $value) {
			$this->ignore_anorrl = $value;
		}

		function load3DScripts() {
			$this->addStylesheet("/css/thumbnail.css");
			$this->addScript("/js/3D/ThreeDeeThumbnails.js");
			$this->addScript("/js/3D/three.min.js");
			$this->addScript("/js/3D/MTLLoader.js");
			$this->addScript("/js/3D/OBJMTLLoader.js");
			$this->addScript("/js/3D/tween.js");
			$this->addScript("/js/3D/PolygonOrbitControls.js");
			$this->addScript("/js/thumbnails.js");
		}

		function clearAll() {
			$this->clearStylesheets();
			$this->clearScripts();
			$this->clearMetas();
		}

		function clearMetas() {
			$this->metas = [];
		}
		
		function clearScripts() {
			$this->scripts = [];
		}

		function clearStylesheets() {
			$this->stylesheets = [];
		}

		function addStylesheet(string $path, bool $public = true) {
			$this->addResource('stylesheet', $path, $public);
		}

		function addScript(string $path, bool $public = true) {
			$this->addResource('script', $path, $public);
		}

		function addMeta(string $type, string $path) {
			$this->metas[] = [
				"type" => "$type",
				"contents" => $path
			];
		}

		function addResource(string $type, string $path, bool $public = true) {
			$add_path = ($public ? "/public":"").$path;
			if(str_starts_with($add_path, "/") && !file_exists(get_path_sitefile($add_path)) && $public) {
				error_log("Page of {$this->title} failed to load {$add_path}");
				return;
			}

			// if item is a resource on server, calculate hash and allow client to cache it
			// any new changes can immediately be pushed out without having to risk getting the same resource everytime
			if(str_starts_with($add_path, "/") && (str_ends_with($add_path, ".css") || str_ends_with($add_path, ".js")))
				$add_path .= "?hash=".md5(file_get_contents(get_path_sitefile($add_path)));

			if($type == "script") {
				$this->scripts[] = $add_path;
			}
			if($type == "stylesheet") {
				$this->stylesheets[] = $add_path;
			}
		}

		function addValue(string $name, $value) {
			$this->data_values[] = [
				"name" => $name,
				"value" => $value
			];
		}

		function loadTemplate(string $template) {
			include get_path_sitefile("private/templates/{$template}.php");
		}

		function loadHeader() {
			$this->loadTemplate("layouts/header");
		}

		function loadFooter() {
			$this->loadTemplate("layouts/footer");
		}

		// THIS FUCKING SUCKS THIS FUCKING SUCKS
		function loadHeaderV2(User|null $user = null) {
			$this->addStylesheet("/css/new_base.css");
			$this->profile_user = $user;
			$this->loadTemplate("layouts/header_v2");
		}

		function loadFooterV2() {
			$this->loadTemplate("layouts/footer_v2");
		}


		function setIcon(string $icon) {
			$this->icon = $icon;
		}
	}
?>
