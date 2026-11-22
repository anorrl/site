<?php

	namespace anorrl\enums;

	enum Access {
		case EVERYONE;
		case FRIENDS;
		case NOBODY;

		public static function index(int $ordinal): Access {
			return match($ordinal) {
				0 => Access::EVERYONE,
				1 => Access::FRIENDS,
				2 => Access::NOBODY,
				default => Access::EVERYONE
			};
		}

		public function ordinal(): int {
			return match($this) {
				Access::EVERYONE => 0,
				Access::FRIENDS  => 1,
				Access::NOBODY   => 2,
			};
		}

		public function label(): string {
			return match($this) {
				Access::EVERYONE=> "Everyone",
				Access::FRIENDS => "Friends-Only",
				Access::NOBODY  => "No one!",
			};
		}

		public static function values(): array {
			return [
				Access::EVERYONE,
				Access::FRIENDS,
				Access::NOBODY,
			];
		}
	}
?>