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


		public static function RenderClothing(int $id = 0, bool $is3D = false) {
			return self::DoRender(
				"avatar",
				[
					$is3D ? "OBJ" : "PNG",
					"https://www.anorrl.com/Asset/CharacterFetch.ashx?assetId=$id",
					false,
					420,
					420
				]
			);
		}

		public static function RenderUser(int $id, bool $headshot = false, bool $is3D = false) {
			return User::Exists($id) ? self::DoRender(
				"avatar",
				[
					$is3D ? "OBJ" : "PNG",
					"https://www.anorrl.com/Asset/CharacterFetch.ashx?userId=$id",
					$headshot,
					420, 420
				]
			) : null;
		}

		// url, ext, h, v, scriptIcon, toolIcon = ...
		public static function RenderModel(int $id = 0, bool $is3D = false) {
			return self::DoRender(
				"model", [
					"https://".\CONFIG->domain."/asset/?id={$id}&insert",
					$is3D ? "OBJ" : "PNG",
					420, 420,
					// todo: add script/todo icon
					"arlasset://17",
					"arlasset://17",
				]
			);
		}
	}
?>