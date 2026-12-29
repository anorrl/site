<?php 
	namespace anorrl\utilities;

	use anorrl\Place;
	use anorrl\User;
	use anorrl\utilities\Arbiter;

	class Renderer {

		private static function DoRender(string $type, array $data) {
			if(\CONFIG->arbiter->disabled) {
				return null;
			}
			
			$data = Arbiter::singleton()->request("Render", [
				"Type" => "{$type}render",
				"Arguments" => $data
			]);

			return is_object($data) ? null : $data;
		}

		private static function DoAvatarRender(int $id, bool $is3D, bool $headshot = false, bool $asset = true) {
			$url= "https://assetgame.".\CONFIG->baseurl."/";
			$typa = $asset ? "assetId" : "userId";
			$render = self::DoRender(
				"avatar",
				[
					$is3D ? "OBJ" : "PNG",
					$url,
					"{$url}Asset/CharacterFetch.ashx?$typa=$id",
					!$asset,
					$headshot,
					420, 420
				]
			);

			if(!$is3D && !str_starts_with(ImageUtils::checkMimeType($render), "image/")) {
				return null;
			}

			return $render;
		}


		public static function RenderClothing(int $id = 0, bool $is3D = false) {
			return self::DoAvatarRender($id, $is3D);
		}

		public static function RenderUser(int $id, bool $headshot = false, bool $is3D = false) {
			return User::Exists($id) ? self::DoAvatarRender($id, $is3D, $headshot, false) : null;
		}

		// url, asseturl, ext, h, v, scriptIcon, toolIcon = ...
		public static function RenderModel(int $id = 0, bool $is3D = false) {
			$url= "https://assetgame.".\CONFIG->baseurl."/";
			return self::DoRender(
				"model", [
					$url,
					"{$url}asset/?id={$id}&insert",
					$is3D ? "OBJ" : "PNG",
					420, 420,
					// todo: add tool icon
					"arlassetid://142",
					"arlassetid://142",
				]
			);
		}
	}
?>