<?php
	// MAYBE move this to setupsite...
	use anorrl\Deployer;

	$key = get_header("Arl-Deployer-Key");
	$deployer_data = get_header("Arl-Deployer-Data");
	if($key && $deployer_data && strcmp($key, CONFIG->deployer_key) == 0) {
		$deployer_data = json_decode(base64_decode($deployer_data));
		if($deployer_data->action == "upload" &&  isset($_FILES['file'])) {
			$hash = $deployer_data->hash;
			$version = $deployer_data->version;
			$is_hotfix = $deployer_data->hotfix; // TBA
			$package_type = $deployer_data->package_type;
			$uploader = $deployer_data->uploader;
			$launcher_version = $deployer_data->launcher_version;

			$deployer = new Deployer($deployer_data->type, $hash, $version);
			$data = file_get_contents($_FILES['file']['tmp_name']);
			if(!$deployer->deploy($data, $package_type, $launcher_version, $uploader))
				exit_http(501);
		}
	}
?>