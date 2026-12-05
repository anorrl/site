<?php

	namespace anorrl;

	use anorrl\Database;
	use anorrl\User;
	use anorrl\utilities\Utilities;

	class Application {
		public string $id;
		public string $about;
		public string $profile_url;
		public string $secret_words;
		public bool $accepted; /// ApplicationStatus
		public \DateTime $date;


		private static function GetWordBank(): array {
			return [
				"anorrl",
				"awesome",
				"retrotastic",
				"backrooms",
				"fantastic",
				"depressing",
				"great",
				"burger",
				"pest",
				"grace",
				"dojo",
				"hit-piece",
				"2bdamned",
				"knight",
				"doctor",
				"regret",
				"peace",
				"clark",
				"animation",
				"another",
				"roblox",
				"pardon",
				"discordian",
				"vulture",
				"venturing",
				"jane",
				"c0ncernn"
			];
		}

		public static function GetRandomlyPairedWords() {
			$word_bank = self::GetWordBank();

			shuffle($word_bank);

			$result = "anorrl ";

			for($i = 0; $i < 7; $i++) {
				$result .= array_pop($word_bank) ." ";
			}

			return trim($result);
		}

		private static function GenerateID() {
			$id = Utilities::GetRandomString(20); 
			return self::FromID($id) ? self::GenerateID() : $id;
		}

		public static function FromID(string $id): self|null {
			$row = Database::singleton()->run(
				"SELECT * FROM `applications` WHERE `id` = :id",
				[ ":id" => $id]
			)->fetchObject();

			return $row ? new self($row) : null;
		}

		public static function Submit(string $info, string $profile_url, string $app_words): array {

			if(\ARLAUTH || self::HasApplicationPending())
				return ["success" => false, "error" => "You are not authorised to perform this action!"];

			if(!\CONFIG->applications_enabled)
				return ["success" => false, "error" => "Applications are currently disabled!"];

			$static_words = self::GetWordBank();
			$words = explode(" ", $app_words);

			$valid_word_bank = true;
			foreach($words as $word) {
				if(!in_array(trim($word),$static_words)) {
					$valid_word_bank = false;
					break;
				}
			}

			if($valid_word_bank) {

				if(strlen($info) < 100)
					return ["success" => false, "error" => "You have entered too little information (minimum 100 chars)"];

				if (filter_var($profile_url, FILTER_VALIDATE_URL) === false)
					return ["success" => false, "error" => "Profile URL is not valid!"];

				$id = self::GenerateID();
				Database::singleton()->run(
					"INSERT INTO `applications`(`id`, `about`, `profile_url`, `secret_words`) VALUES (:id, :info, :url, :words)",
					[
						":id" => $id,
						":info" => $info,
						":url" => $profile_url,
						":words" => $app_words
					]
				);

				Utilities::SetCookie("ANORRLAPPLICATION", $id);

				return ["success" => true];
			}


			return ["success" => false, "error" => "Something went wrong. Please try again later."];
		}

		public static function HasApplicationPending(): bool {
			if(\ARLAUTH)
				return false;

			if(isset($_COOKIE['ANORRLAPPLICATION']))
				return self::FromID($_COOKIE['ANORRLAPPLICATION']) != null;

			return false;
		}

		public static function GetRidOfApplication() {
			if(self::HasApplicationPending())
				return;

			Utilities::RemoveCookie("ANORRLAPPLICATION");
		}

		public static function GetPendingApplication(): Application|null {
			if(!self::HasApplicationPending())
				return null;

			return self::FromID($_COOKIE['ANORRLAPPLICATION']);
		}

		private function __construct(object $rowdata) {
			$this->id			= $rowdata->id;
			$this->about		= $rowdata->about;
			$this->profile_url  = $rowdata->profile_url;
			$this->secret_words = $rowdata->secret_words;
			$this->accepted     = $rowdata->accepted;
			$this->date			= \DateTime::createFromFormat("Y-m-d H:i:s", $rowdata->date);
		}

		public function getUser(): User|null {
			return User::FromAppID($this->id);
		}
	}