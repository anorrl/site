<?php

	namespace anorrl;

	use anorrl\Database;
	use anorrl\User;
	use anorrl\utilities\Utilities;
	use anorrl\enums\AssetStatus;

	class Application {
		public string $id;
		public string $about;
		public string $profile_url;
		public string $secret_words;
		public AssetStatus $status;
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

		public static function GetRidOfApplication(bool $force = false) {
			if(!$force) {
				if(self::HasApplicationPending() && self::GetPendingApplication()->status == AssetStatus::PENDING)
					return;
			}

			Utilities::RemoveCookie("ANORRLAPPLICATION");
		}

		public static function GetPendingApplication(): Application|null {
			if(!self::HasApplicationPending())
				return null;

			return self::FromID($_COOKIE['ANORRLAPPLICATION']);
		}

		public static function GetPendingApplications(int $page = -1, int $limit = -1): array {
			$sql = "SELECT `id` FROM `applications` WHERE `accepted` = 0 ORDER BY `date` DESC";
			$params = null;

			if($page > 0 && $limit > 0) {
				$sql = "$sql LIMIT :page, :limit";
				$params = [
					":page" => (($page-1)*$limit),
					":limit" => $limit
				];
			}

			$result = [];
			$rows = Database::singleton()->run($sql, $params)->fetchAll(\PDO::FETCH_OBJ);

			foreach($rows as $row)
				$result[] = self::FromID($row->id);

			return $result;
		}

		public static function GetPendingApplicationsCount(): int {
			return Database::singleton()->run("SELECT `id` FROM `applications` WHERE `accepted` = 0")->rowCount();
		}

		private function __construct(object $rowdata) {
			$this->id			= $rowdata->id;
			$this->about		= $rowdata->about;
			$this->profile_url  = $rowdata->profile_url;
			$this->secret_words = $rowdata->secret_words;
			$this->status		= AssetStatus::index(intval($rowdata->accepted));
			$this->date			= \DateTime::createFromFormat("Y-m-d H:i:s", $rowdata->date);
		}

		public function accept(User|null $user = null, string $internal_note = "") {
			if(!$user || !$user->admin)
				return;

			Database::singleton()->run("UPDATE `applications` SET `accepted`=:status, `reviewer`=:reviewer, `notes`=:note WHERE `id` = :id",
			[
				":id" => $this->id,
				":status" => AssetStatus::ACCEPTED,
				":reviewer" => $user->id,
				":note" => $internal_note
			]);
		}

		public function reject(User|null $user = null, string $internal_note = "") {
			if(!$user || !$user->admin)
				return;

			Database::singleton()->run("UPDATE `applications` SET `accepted`=:status, `reviewer`=:reviewer, `rejection_notice`=:note WHERE `id` = :id",
			[
				":id" => $this->id,
				":status" => AssetStatus::REJECTED,
				":reviewer" => $user->id,
				":note" => $internal_note
			]);
		}

		public function getUser(): User|null {
			return User::FromAppID($this->id);
		}

		public function getJSON() {
			return [
				"id" => $this->id,
				"info" => $this->about,
				"profile_url" => $this->profile_url,
				"words" => $this->secret_words,
				//"status" => $this->accepted,
				"date" => $this->date->format("d/m/Y H:i:s A") . " (" . Utilities::GetTimeAgo($this->date).")",
				"url" => "/admin/applications/view/{$this->id}"
			];
		}
	}