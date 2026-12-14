<?php
	use anorrl\Alias;
	use anorrl\Asset;
	use anorrl\Gear;
	use anorrl\Place;
	use anorrl\Universe;
	use anorrl\enums\AssetType;
	use anorrl\enums\GearType;
	use anorrl\utilities\AssetTypeUtils;
	use anorrl\utilities\AssetUploader;
	use anorrl\utilities\MeshConverter;
	use anorrl\utilities\ClientDetector;
	use anorrl\utilities\ImageUtils;

	$raw_id = $_GET['id'] ?? $_GET['ID'] ?? $_GET['Id'] ?? null;
	$raw_assetname = $_GET['assetName'] ?? null;
	$raw_universeid = $_GET['universeId'] ?? null;
	$enable_wrapper = isset($_GET['insert']);

	if(is_null($raw_id) && is_null($raw_assetname) && is_null($raw_universeid)) {
		exit_http(500);
	}
	
	$id = !is_null($raw_id) ? intval($raw_id) : null;

	$domain = CONFIG->domain;
	
	$user = SESSION ? SESSION->user : null;

	if(!is_null($id))
		$asset = Asset::FromID($id);
	else {
		$universe = Universe::FromID(intval($_GET['universeId']));
		$name = urldecode($_GET['assetName']);

		if($universe && $name) {
			$alias = Alias::FromName($universe, $name);

			if($alias)
				$asset = $alias->asset;
		}
	}

	if($asset != null) {
		$version = isset($_GET['version']) ? intval($_GET['version']) : -1;
		if(!AssetTypeUtils::IsWrappable($asset->type)|| !$enable_wrapper) {
			$contents = $asset->getFileContents($version);
		} else {
			if($asset->type == AssetType::AUDIO)
				$contents = AssetTypeUtils::GenerateSoundRBXM($asset->id, $asset->name);
			if($asset->type == AssetType::MESH)
				$contents = AssetTypeUtils::GenerateMeshRBXM($asset->id);
		}

		if($contents != null) {
			$md5hash = md5($contents);
			if($asset->type == AssetType::PLACE) {
				$place = Place::FromID($asset->id);
				
				if($place && $place->copylocked) {
					$error = false;

					if($user == null || (!ClientDetector::HasAccess() && $user != null && !$place->isOwner($user))) {
						$error = true;
					}

					if($error) {
						if(!ClientDetector::HasAccess())
							exit_http(403);
					}
				}
			} else{
				// might break who knows
				if (isset($_GET['serverplaceid']) && isset($_GET['clientinsert'])) {
					$serverplace = Place::FromID(intval($_GET['serverplaceid']));
					$studio_place = intval($_GET['serverplaceid']) == 0;
					
					if ($serverplace == null && !$studio_place) {
						exit_http(400, "Bad Request");
					}

					if(!$studio_place) {
						if($asset->type == AssetType::GEAR) {
							$gear = Gear::FromID($asset->id);
							// im stupid
							if($gear && ($serverplace->gears_allowed != GearType::ALL && $serverplace->gears_allowed != $gear->type)) {
								die(file_get_contents(get_path_sitefile("private/templates/assets/nothing.arlm")));
							}

						}
					}
					
					/*$blacklist = ["MeshId", "Script", "Remote", "Service", "Model"];
					$whitelist = ["Keyframe", "Animation"];
					
					foreach($whitelist as $white) {
						if(strpos($contents, $white) !== false) {
							foreach($blacklist as $black) {
								if(strpos($contents, $black) !== false && (intval($_GET['serverplaceid']) != 0 && $asset->type != AssetType::HAT && $asset->type != AssetType::MODEL && !(intval($_GET['serverplaceid']) == 0 && $asset->type == AssetType::GEAR))) { // hope that model whitelist aint gonna bite my ass
									http_response_code(405);
									die("Method Not Allowed");
								}
							}
						}
					}*/
				}
			}

			// quick hack workaround, not gonna be in release. (FOR ANIMATIONS)
			if(str_contains($contents, "<roblox")) {
				$contents = str_replace("<roblox", "<anorrl", $contents);
				$contents = str_replace("roblox>", "anorrl>", $contents);
				$contents = str_replace("rbxasset", "arlasset", $contents);
			}

			// until the new source is sorted this will be here
			// todo: update source to use <anorrl format
			if(str_contains($contents, "<anorrl")) {
				$contents = str_replace("<anorrl", "<roblox", $contents);
				$contents = str_replace("anorrl>", "roblox>", $contents);
				$contents = str_replace("arlasset", "rbxasset", $contents);
			}


			set_content_type("application/octet-stream");
			set_attachment($md5hash);
			die($contents);
			
		} else {
			exit_http(404, "Asset not found!");
		}
	} else {
		$roblosec = CONFIG->asset->roblosec;
		if(CONFIG->asset->canforward && strlen(trim($roblosec)) != 0) {
			

			if(isset($_GET['version']))
				$version = intval($_GET['version']);

			$path = get_asset("rbx_$id".(isset($_GET['version']) ? "_$version" : ""));

			if(!file_exists($path)) {
				$url = "https://assetdelivery.roblox.com/v1/asset/?id=".$id.(isset($_GET['version']) ? '&version='.$version : "");
				$ch = curl_init ($url);
				curl_setopt($ch, CURLOPT_HTTPHEADER, [
					"Cookie: .ROBLOSECURITY=$roblosec",
					"Accept-Encoding: application/gzip"
				]);
				curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
				curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
				$output = curl_exec($ch);
				
				$mimetype = ImageUtils::checkMimeType($output);
				
				if($mimetype == "application/gzip") {
					$output = gzdecode($output);
					$mimetype = ImageUtils::checkMimeType($output);
				}
				
				if(str_contains($mimetype, "json")) {
					$contents = "";

					file_put_contents($path, $contents);

					exit_http(500, "Unauthorised access to this roblox asset!");
				} else {
					set_content_type($mimetype);

					if(strlen(\CONFIG->domain) == strlen("www.roblox.com")) {
						$contents = str_replace("www.roblox.com", $domain, $output);
						$contents = str_replace("api.roblox.com", $domain, $output);
						$contents = str_replace("roblox.com",     $domain, $output);
					}

					if(str_starts_with($contents, "version ")) {
						
						if(!AssetUploader::IsSupportedMesh($contents)) {
							$mesh_result = MeshConverter::Convert($contents);
							if($mesh_result) {
								if($mesh_result['success'])
									$contents = $mesh_result['mesh'];
							}
						}
					}
					
					file_put_contents($path, $contents);
				}
				
			} else {
				if($id > 10420) {
					$contents = file_get_contents($path);
					$mimetype = ImageUtils::checkMimeType($contents);
					
					if($mimetype == "application/gzip") {
						$contents = gzdecode($contents);
						$mimetype = ImageUtils::checkMimeType($contents);
					}
					set_content_type($mimetype);
					if(str_contains(ImageUtils::checkMimeType($contents), "json")) {
						file_put_contents($path, "");
						exit_http(500, "Unauthorised access to this roblox asset!");
					}
				} else {
					exit_http(404, "Asset not found!");
				}
				
			}

			set_attachment("rbx_{$id}");

			if(str_contains($contents, "<roblox")) {
				$contents = str_replace("<roblox", "<anorrl", $contents);
				$contents = str_replace("roblox>", "anorrl>", $contents);
				$contents = str_replace("rbxasset", "arlasset", $contents);
			}

			if (isset($_GET['serverplaceid']) && isset($_GET['clientinsert'])) {
				$serverplace = Place::FromID(intval($_GET['serverplaceid']));
				$studio_place = intval($_GET['serverplaceid']) == 0;
				
				if ($serverplace == null && !$studio_place) {
					exit_http(400, "Bad Request");
				}

				if(!$studio_place && str_contains($contents, "Gear") && $serverplace->gears_allowed != GearType::ALL) {
					die(file_get_contents(get_path_sitefile("private/templates/assets/nothing.arlm")));
				}
			}
			echo $contents;
		
		} else {
			$path = get_asset("rbx_$id".(isset($_GET['version']) ? "_$version" : ""));

			if(!file_exists($path)) {
				exit_http(404, "Asset not found!");
			} else {
				$contents = file_get_contents($path);
				$mimetype = ImageUtils::checkMimeType($contents);
				
				if($mimetype == "application/gzip") {
					$contents = gzdecode($contents);
					$mimetype = ImageUtils::checkMimeType($contents);
				}
				set_content_type($mimetype);
				if(str_contains(ImageUtils::checkMimeType($contents), "json")) {
					file_put_contents($path, "");
					exit_http(500, "Unauthorised access to this roblox asset!");
				}

				if(str_contains($contents, "<roblox")) {
					$contents = str_replace("<roblox", "<anorrl", $contents);
					$contents = str_replace("roblox>", "anorrl>", $contents);
					$contents = str_replace("rbxasset", "arlasset", $contents);
				}

				if (isset($_GET['serverplaceid']) && isset($_GET['clientinsert'])) {
					$serverplace = Place::FromID(intval($_GET['serverplaceid']));
					$studio_place = intval($_GET['serverplaceid']) == 0;
					
					if ($serverplace == null && !$studio_place) {
						exit_http(400, "Bad Request");
					}

					if(!$studio_place && str_contains($contents, "Gear") && $serverplace->gears_allowed != GearType::ALL) {
						die(file_get_contents(get_path_sitefile("private/templates/assets/nothing.arlm")));
					}
				}
				echo $contents;
			}
			
		}

		
	}
?>