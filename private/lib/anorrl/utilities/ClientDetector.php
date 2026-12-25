<?php

	namespace anorrl\utilities;

	class ClientDetector {
		
		public static function IsAClient(): bool {
			return strcmp($_SERVER['HTTP_USER_AGENT'], "ANORRLStudio") == 0 || 
				str_contains($_SERVER['HTTP_USER_AGENT'], "ANORRLStudio") ||
				str_contains(strtolower($_SERVER['HTTP_USER_AGENT']), "anorrl/wininet")  ||
				str_contains(strtolower($_SERVER['HTTP_USER_AGENT']), "anorrl/winhttp");
		}

		public static function IsStudio(): bool {
			return strcmp($_SERVER['HTTP_USER_AGENT'], "ANORRLStudio") == 0 || 
				str_contains($_SERVER['HTTP_USER_AGENT'], "ANORRLStudio");
		}

		public static function HasAccess(): bool {
			$REQaccessKey = $_SERVER["HTTP_ACCESSKEY"] ?? null;
			return !($REQaccessKey !== \CONFIG->arbiter->key);
		}

	}
?>