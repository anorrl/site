<?php
	namespace anorrl\enums;
	
	enum DeployerType {
		case WEBSERVICE;
		case PLAYER;
		case STUDIO;

		public static function ordinal(int $index): self {
			return match($index) {
				0 => self::WEBSERVICE,
				1 => self::PLAYER,
				2 => self::STUDIO,
			};
		}

		public static function getFromString(string $in): self {
			return match(strtolower($in)) {
				"accservice" => self::WEBSERVICE,
				"player" => self::PLAYER,
				"studio" => self::STUDIO,
			};
		}

		public function getZipName(): string {
			return match($this) {
				self::WEBSERVICE => "ACCService.zip",
				self::PLAYER     => "ANORRLPlayer.zip",
				self::STUDIO     => "ANORRLStudio.zip",
			};
		}

		public function getVersionTxtName(): string {
			return match($this) {
				self::WEBSERVICE => "ACCServiceVersion.txt",
				self::PLAYER     => "ANORRLClientVersion.txt",
				self::STUDIO     => "ANORRLStudioVersion.txt",
			};
		}

		public function label(): string {
			return match($this) {
				self::WEBSERVICE => "ACCService",
				self::PLAYER     => "Player",
				self::STUDIO     => "Studio",
			};
		}

		public function index(): int {
			return match($this) {
				self::WEBSERVICE => 0,
				self::PLAYER     => 1,
				self::STUDIO     => 2,
			};
		}
	}
?>