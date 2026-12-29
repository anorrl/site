<?php
	namespace anorrl\utilities;

	use anorrl\enums\AssetType;

	class AssetTypeUtils {

		public static function IsRBX(AssetType $type) {
			$type = self::HandleType($type);
			return match($type) {
				AssetType::GEAR => true,
				AssetType::HAT => true,
				AssetType::MODEL => true,
				AssetType::PLACE => true,
				AssetType::ANIMATION => true,
				AssetType::EMOTE => true,
				default => false,
			};
		}

		public static function IsRenderable(AssetType $type) {
			$type = self::HandleType($type);
			return match($type) {
				/** Accessories */
				AssetType::GEAR => true,
				AssetType::HAT => true,
				AssetType::SHIRT => true,
				AssetType::PANTS => true,
				/** Development */
				AssetType::MODEL => true,
				AssetType::PLACE => true,
				AssetType::MESH => true,
				/** Avatar */
				AssetType::HEAD => true,
				AssetType::TORSO => true,
				AssetType::LEFTARM => true,
				AssetType::RIGHTARM => true,
				AssetType::LEFTLEG => true,
				AssetType::RIGHTLEG => true,
				default => false,
			};
		}

		public static function IsHidden(AssetType $type) {
			return match($type) {
				AssetType::IMAGE => true,
				AssetType::LUA => true,
				AssetType::BADGE => true,
				default => false,
			};
		}

		public static function IsImage(AssetType $type) {
			return match($type) {
				AssetType::IMAGE => true,
				AssetType::DECAL => true,
				AssetType::TSHIRT => true,
				AssetType::SHIRT => true,
				AssetType::PANTS => true,
				AssetType::FACE => true,
				AssetType::BADGE => true,
				default => false,
			};
		}

		public static function IsActualImage(AssetType $type) {
			return match($type) {
				AssetType::IMAGE => true,
				AssetType::DECAL => true,
				AssetType::TSHIRT => true,
				AssetType::FACE => true,
				AssetType::BADGE => true,
				default => false,
			};
		}

		public static function IsSellable(AssetType $type) {
			return match($type) {
				AssetType::PLACE => false,
				AssetType::IMAGE => false,
				AssetType::LUA => false,
				AssetType::BADGE => false,
				default => true,
			};
		}

		public static function IsUpdateable(AssetType $type) {
			$type = self::HandleType($type);
			return match($type) {
				AssetType::PLACE => true,
				AssetType::MESH => true,
				AssetType::MODEL => true,
				AssetType::LUA => true,
				AssetType::HAT => true,
				AssetType::GEAR => true,
				AssetType::ANIMATION => true,
				AssetType::EMOTE => true,
				default => false,
			};
		}

		public static function WearableLimit(AssetType $type): int {
			return match($type) {
				AssetType::EMOTE => 8,
				default => -1
			};
		}

		public static function HandleType(AssetType $type, bool $parse_model = false): AssetType {
			$handled =  match($type) {
				AssetType::HAIRACCESSORY 	 => AssetType::HAT,
				AssetType::FACEACCESSORY	 => AssetType::HAT,
				AssetType::NECKACCESSORY 	 => AssetType::HAT,
				AssetType::SHOULDERACCESSORY => AssetType::HAT,
				AssetType::FRONTACCESSORY 	 => AssetType::HAT,
				AssetType::BACKACCESSORY 	 => AssetType::HAT,
				AssetType::WAISTACCESSORY 	 => AssetType::HAT,
				default => $type // just return self
			};

			return $parse_model ? match($handled) {
				AssetType::HAT => AssetType::MODEL,
				default => $type // just return self
			} : $handled;
		}

		public static function IsWrappable(AssetType $type): bool {
			return match($type) {
				AssetType::MESH 	 => true,
				AssetType::AUDIO	 => true,
				default => false // just return self
			};
		}

		private static function GetTemplate(string $filename): string {
			$file = file_get_contents(get_path_sitefile("private/templates/assets/$filename.arlm"));
			$file = self::Replace("domain", \CONFIG->domain, $file);
			$file = self::Replace("scheme", \CONFIG->prefer_https ? "https" : "http", $file);

			return $file;
		}

		public static function Replace(string $var, mixed $val, string $data) {
			return str_replace("{".$var."}", $val, $data);
		}

		public static function GenerateDecalRBXM(int $id, bool $face = false): string {
			$data = self::GetTemplate("decal");
			if($face) {
				$data = str_replace("{name}", "face", $data);
			}

			return self::Replace("assetid", $id, $data);
		}

		public static function GenerateFaceRBXM(int $id): string {
			return self::GenerateDecalRBXM($id, true);
		}

		public static function GenerateTShirtRBXM(int $id): string {
			return self::Replace("assetid", $id, self::GetTemplate("tshirt"));
		}
		
		public static function GenerateShirtRBXM(int $id): string {
			return self::Replace("assetid", $id, self::GetTemplate("shirt"));
		}

		public static function GeneratePantsRBXM(int $id): string {
			return self::Replace("assetid", $id, self::GetTemplate("pants"));
		}

		public static function GenerateMeshRBXM(int $id): string {
			return self::Replace("assetid", $id, self::GetTemplate("mesh"));
		}

		public static function GenerateCharacterMeshRBXM(int $id, AssetType $type): string {
			$meshfile = self::Replace("assetid", $id, self::GetTemplate("charactermesh"));
			return self::Replace("bodypart", $type->tocharactermesh()->ordinal(), $meshfile);
		}

		public static function GenerateSoundRBXM(int $id, string $name = "Sound"): string {
			$file = self::Replace("assetid", $id, self::GetTemplate("sound"));
			return self::Replace("name", $name, $file);
		}
	}
?>