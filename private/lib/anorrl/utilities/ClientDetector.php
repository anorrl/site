<?php

	namespace anorrl\utilities;

	class ClientDetector {
		
		private static string $uaStudio = "ANORRLStudio";

		public static function IsAClient(): bool {

			return strcmp($_SERVER['HTTP_USER_AGENT'], self::$uaStudio) == 0 || 
				str_contains($_SERVER['HTTP_USER_AGENT'], self::$uaStudio) ||
				str_contains(strtolower($_SERVER['HTTP_USER_AGENT']), "anorrl/wininet")  ||
				str_contains(strtolower($_SERVER['HTTP_USER_AGENT']), "anorrl/winhttp");
		}

		public static function IsStudio(): bool {
			return strcmp($_SERVER['HTTP_USER_AGENT'], self::$uaStudio) == 0 || 
				str_contains($_SERVER['HTTP_USER_AGENT'], self::$uaStudio);
		}

		public static function HasAccess(): bool {
			$REQaccessKey = $_SERVER["HTTP_ACCESSKEY"] ?? null;
			return !($REQaccessKey !== \CONFIG->arbiter->key);
		}

	}
?>