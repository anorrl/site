<?php

	namespace anorrl;

	use anorrl\Asset;
	use anorrl\Database;
	use anorrl\User;

	class Badge extends Asset {

		public bool $secret;
		
		public static function FromID(?int $id): Badge|null {
			if(!is_int($id))
				return null;
			
			$row = Database::singleton()->run(
				"SELECT * FROM `assets` WHERE `id` = :id AND `type` = 21 LIMIT 1",
				[ ":id" => $id ]
			)->fetchObject();

			return $row ? new self($row) : null;
		}

		function __construct(int|object $rowdata) {
			parent::__construct($rowdata);
			$this->secret = !$this->public;
		}

		function awardTo(User $user) {
			if($user->isBanned() || $user->owns($this)) {
				return false;
			}

			return $user->purchase($this)["success"];
		}

		function toggleSecret() {
			$toggled_secret = !$this->public;

			Database::singleton()->run(
				"UPDATE `assets` SET `public` = :public WHERE `id` = :id",
				[
					":id" => $this->id,
					":public" => $toggled_secret
				]
			);
		}

		// Stubs \\

		/*
		Freebie			100% to 90%
		Cake Walk		89.9% to 80%
		Easy			79.9% to 50%
		
		Moderate 		49.9% to 30%
		Challenging 	29.9% to 20%
		Hard			19.9% to 10%
		Extreme			9.9% to 5%
		Insane			4.9% to 1%
		Impossible		0.9% to 0% 
		*/

		function getRarityLabel() {
			$rarity = $this->getRarity() * 100; // 100%
			$rarity_percent = number_format($rarity, 1);
			$rarity_label = "NULL";

			if($rarity <= 100.0 && $rarity >= 90.0)
				$rarity_label = "Freebie";
			elseif($rarity <= 89.9 && $rarity >= 80.0)
				$rarity_label = "Cake Walk";
			elseif($rarity <= 80.0 && $rarity >= 50.0)
				$rarity_label = "Easy";
			elseif($rarity <= 50.0 && $rarity >= 30.0)
				$rarity_label = "Moderate";
			elseif($rarity <= 30.0 && $rarity >= 20.0)
				$rarity_label = "Challenging";
			elseif($rarity <= 20.0 && $rarity >= 10.0)
				$rarity_label = "Hard";
			elseif($rarity <= 10.0 && $rarity >= 5.0)
				$rarity_label = "Extreme";
			elseif($rarity <= 5.0 && $rarity >= 1.0)
				$rarity_label = "Insane";
			elseif($rarity <= 1.0 && $rarity >= 0.0)
				$rarity_label = "Impossible";
			

			return "$rarity_percent% ($rarity_label)";

		}

		function getRarity(): float {
			$unique_count = Universe::FromID($this->universe)->getAllUniqueVisits();
			try {
				return $this->sales_count / $unique_count;
			} catch(\DivisionByZeroError) {
				return 0.0;
			}
		}

		function getWonYesterdayTimes() {
			return $this->getSalesCount(1, "DAY");
		}

		function getWonEverTimes() {
			return $this->sales_count;
		}

	}

?>
