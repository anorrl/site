<?php

	namespace anorrl\utilities;
	
	class Utilities {
		public static function GetTimeAgo(\DateTime $time, bool $full = false) {
			$now = new \DateTime;
			$ago = $time;
			$diff = (array)$now->diff($ago);

			$diff['w'] = floor($diff['d'] / 7);
			$diff['d'] -= $diff['w'] * 7;

			$string = array(
				'y' => 'year',
				'm' => 'month',
				'w' => 'week',
				'd' => 'day',
				'h' => 'hour',
				'i' => 'minute',
				's' => 'second',
			);
			foreach ($string as $k => &$v) {
				if ($diff[$k]) {
					$v = $diff[$k] . ' ' . $v . ($diff[$k] > 1 ? 's' : '');
				} else {
					unset($string[$k]);
				}
			}

			if (!$full) $string = array_slice($string, 0, 1);
			return $string ? implode(', ', $string) . ' ago' : 'just now';
		}

		public static function RecurseRemove($input, $find, $replace) {
			
			$result = str_replace($find, $replace, $input);

			if(str_contains($result, $find)) {
				return self::RecurseRemove($result, $find, $replace);
			}

			return $result;
		}

		public static function StripUnicode(string $input) {
			$blockedchars = ['𒐫', '‮', '﷽', '𒈙', '⸻', '꧅'];
			return trim(str_replace($blockedchars, '', $input));
		}

		public static function GetFilesArray(string $folder_location) {
			return array_diff(scandir(get_path_sitefile($folder_location), SCANDIR_SORT_NONE), ["..", "."]);
		}

		/**
		 * Summary of GetTimeDifference
		 * @param \DateTime $time
		 * @param string $format %a by default (days)
		 * @return int
		 */
		public static function GetTimeDifference(\DateTime $time, string $format = "%a"): int {
			return intval(new \DateTime()->diff($time)->format($format));
		}

		/**
		 * This is kind of ass.
		 * @param \DateTime $time
		 * @return void
		 */
		public static function GetSecondsElapsedFrom(\DateTime $time): int {
			$offset = -3600; //prod

			return (time()-($time->getTimestamp()+$time->getOffset()+$offset));
		}

		public static function IsValidCSS(string $data) {
			$blockedcssids = [
				/*"@font",
				"ProfileSign",
				"#background",
				"UsernameRow",
				"CreditsRow",
				"LogoutSign",
				"Logo",
				"Links",
				"UserLinks",
				"DisplayMobileWarning",
				"MobileWarningText",
				"Footer",
				"FooterContainer",
				"Legalese",
				/*"line-height",
				"display:",
				"opacity",
				"url(",
				"base64",
				"BodyContainer",
				"#Container",
				"WrapperBody",*/
				"\\",
				"::",
				/*"filter",
				"@keyframes",
				"transform",
				"deg",
				"\"",
				"'",
				"none",
				"hidden"*/
				/*"filter",
				"em",
				"\\",
				"transform",
				"border",
				"@keyframes",
				"width",
				"height",
				"margin",
				"%",
				"padding",
				"spacing",
				"top",
				"left",
				"right",
				"bottom",
				"position",
				"break",
				"!important",
				"direction",
				"writing-mode",
				"circle(",
				"clip",
				"shape",
				"columns",
				"clear",
				"vertical",
				"blend",
				"space",
				"white-space",
				"mode",
				"unicode",
				"indent",
				"transparent",
				"::",
				"visibility",
				"hidden",
				"none",
				"shadow",
				"*",
				"quotes",
				"\"",
				"align",
				"deg;",
				"deg",
				"img",
				"00;",
				"div",
				*/
			];

			foreach($blockedcssids as $blockedterm) {
				if(str_contains($data, $blockedterm)) {
					return false;
				}

				if(str_contains($data, "\t$blockedterm")) {
					return false;
				}

				if(str_contains($data, " $blockedterm")) {
					return false;
				}

				if(str_contains($data, "\r$blockedterm")) {
					return false;
				}

				if(str_contains($data, "\n$blockedterm")) {
					return false;
				}

				if(str_contains($data, "\r\n$blockedterm")) {
					return false;
				}
			}

			return true;
		}

		// https://stackoverflow.com/a/58329980
		public static function TurnUrlIntoHyperlink(string $string){

			//The Regular Expression filter
			$reg_exUrl = "/(?i)\b((?:https?:\/\/|www\d{0,3}[.]|[a-z0-9.\-]+[.][a-z]{2,4}\/)(?:[^\s()<>]+|\(([^\s()<>]+|(\([^\s()<>]+\)))*\))+(?:\(([^\s()<>]+|(\([^\s()<>]+\)))*\)|[^\s`!()\[\]{};:'\".,<>?«»“”‘’]))/";
			$replace = "";
			// Check if there is a url in the text
			if(preg_match_all($reg_exUrl, $string, $url)) {

				// Loop through all matches
				foreach($url[0] as $key => $newLinks){

					if(strstr( $newLinks, ":" ) === false){
						$url = 'https://'.$newLinks;
					}else{
						$url = $newLinks;
					}

					// Create Search and Replace strings
					$replace .= '<a href="'.$url.'" title="'.$url.'" target="_blank" class="external">'.$url.'</a>,';
					$newLinks = '/'.preg_quote($newLinks, '/').'/';
					$string = preg_replace($newLinks, '{'.$key.'}', $string, 1);

				}
				$arr_replace = explode(',', $replace);
				foreach ($arr_replace as $key => $link) {
					$string = str_replace('{'.$key.'}', $link, $string);
				}
			}

			//Return result
			return $string;
		}

		public static function ParseParameters(array $stats, string $name, $value, bool $special = false) {
			if(!isset($stats[$name]))
				return false;

			switch($stats[$name]) {
				case "string":
					return is_string($value);
				case "bool":
					return is_bool($value);
				case "int":
					return is_int($value);
			}

			if($special) {
				switch($stats[$name]) {
					case "ChatOption":
						return is_a($value, "anorrl\\enums\\ChatOption");
					case "Genre":
						return is_a($value, "anorrl\\enums\\Genre");
					case "GearType":
						return is_a($value, "anorrl\\enums\\GearType");
					case "Access":
						return is_a($value, "anorrl\\enums\\Access");
				}
			}
			
		}

		public static function GetRandomString(int $length = 11): string {
			$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
			$randomString = '';
			
			for ($i = 0; $i < $length; $i++) {
				$index = rand(0, strlen($characters) - 1);
				$randomString .= $characters[$index];
			}

			return $randomString;
		}

		public static function SetCookie(string $name, mixed $data): void {
			unset($_COOKIE[$name]);
			setcookie($name, $data, time() + (460800* 30), "/", ".".\CONFIG->baseurl);
		}

		public static function RemoveCookie(string $name): void {
			unset($_COOKIE[$name]);
			setcookie($name, "", -1, "/", ".".\CONFIG->baseurl);
		}

	}
?>