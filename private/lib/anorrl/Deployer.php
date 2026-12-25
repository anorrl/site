<?php
	namespace anorrl;

	use anorrl\enums\DeployerType;
	use anorrl\DeployVersion;

	class Deployer {
		private DeployerType $type;
		private Database $db;
		private string $hash;
		private string $full_hash;
		private string $version;

		private static function getLatestHash(DeployerType $type, bool $full) {
			$prm = $full ? "full_hash" : "hash";
			$row = Database::singleton()->run(
				"SELECT `$prm` FROM `deployhistory` WHERE `type` = :index AND `complete` = 1 ORDER BY `date` DESC LIMIT 1 ",
				[":index" => $type->index()]
			)->fetchObject();
			return $full ? $row->full_hash ?? null : $row->hash ?? null;
		}

		private static function getLatestVersions(): array {
			$rows = Database::singleton()->run(
				"SELECT UNIQUE `version` FROM `deployhistory` WHERE `version` LIKE '%, 0' AND `complete` = 1 ORDER BY `date` DESC"
			)->fetchAll(\PDO::FETCH_OBJ);

			$result = [];
			foreach($rows as $row) {
				$result[] = $row->version;
			}

			return $result;
		}

		public static function getSecurityVersions(): array {
			$versions = [];
			$platforms = [
				"pcplayer",
				"macplayer",
				"linuxplayer",
				"iosapp"
			];

			foreach(self::getLatestVersions() as $v) {
				$fv = str_replace(", ", ".", $v);
				$version = substr($fv, 0, strlen($fv)-2);
				foreach($platforms as $p) {
					$versions[] = $version.$p;
				}
			}

			return $versions;
		}

		public static function getLatestPlayerHash(bool $full = false) {
			return self::getLatestHash(DeployerType::PLAYER, $full);
		}

		public static function getLatestStudioHash(bool $full = false) {
			return self::getLatestHash(DeployerType::STUDIO, $full);
		}

		public static function getLatestACCHash(bool $full = false) {
			return self::getLatestHash(DeployerType::WEBSERVICE, $full);
		}

		public static function getAllVersions() {
			$rows = Database::singleton()->run(
				"SELECT * FROM `deployhistory` WHERE`complete` = 1 ORDER BY `date` DESC ",
			)->fetchAll(\PDO::FETCH_OBJ);

			$result = [];

			foreach($rows as $row) {
				$result[] = new DeployVersion($row);
			}

			return $result;
		}

		function __construct(string $type, string $hash, string $version) {
			$this->type = DeployerType::getFromString($type);
			$this->db = Database::singleton();
			$this->full_hash = $hash;
			$this->hash = substr($this->full_hash, 0, 16);
			$this->version = $version;
		}

		function deploy(string $data, string $package_type, string $launcher_version, string $uploader) {
			$row = $this->db->run(
				"SELECT `complete` FROM `deployhistory` WHERE `full_hash` = :hash",
				[":hash" => $this->full_hash]
			)->fetchObject();

			// its already uploaded so why do it again dipshit!
			if($row && $row->complete == 1)
				return false;

			if(!$row) {
				$this->db->run(
					"INSERT INTO `deployhistory`(`hash`, `full_hash`, `version`, `type`, `uploader`) VALUES (:hash, :full_hash, :version, :type, :uploader)",
					[
						":hash" => $this->hash,
						":full_hash" => $this->full_hash,
						":version" => $this->version,
						":type" => $this->type->index(),
						":uploader" => $uploader
					]
				);
			}

			$heading = "version-{$this->hash}";
			$folder = get_setup_versions("temp{$heading}");
			
			if(!file_exists($folder))
				mkdir($folder);

			if(!file_exists("{$folder}/{$heading}-{$this->type->getVersionTxtName()}")) {
				file_put_contents("{$folder}/{$heading}-{$this->type->getVersionTxtName()}", $launcher_version);
			}
			

			$file = "{$folder}/{$heading}-{$package_type}";
			if(file_exists($file) && filesize($file) == strlen($data))
				return false;

			file_put_contents($file, $data);

			$scanned_directory = scandir($folder);
			$files = [];
			foreach($scanned_directory as $file) {
				if($file == '..' || $file == '.')
					continue;
				array_push($files, substr($file, strlen("{$heading}-")));
			}

			$result = count($this->getFiles()) == count($files);
			error_log(strval(count($this->getFiles())) . " ". count($files));

			if($result) {
				$this->db->run(
					"UPDATE `deployhistory` SET `complete` = 1 WHERE `full_hash` = :hash",
					[":hash" => $this->full_hash]
				);
				$files = scandir($folder);
				$oldfolder = "{$folder}/";
				$newfolder = get_setup_versions();
				foreach($files as $fname) {
					if($fname != '.' && $fname != '..') {
						rename($oldfolder.$fname, $newfolder.$fname);
					}
				}
				rmdir($oldfolder);
			}

			
			
			return true;
		}

		private function getFiles(): array {
			$extra = [
				$this->type->getZipName(),
				$this->type->getVersionTxtName()
			];

			if($this->type != DeployerType::PLAYER)
				array_push($extra, "content-scripts.zip");
			
			if($this->type == DeployerType::STUDIO) {
				array_push($extra, "BuiltInPlugins.zip");
				array_push($extra, "imageformats.zip");
				array_push($extra, "ANORRLStudioLauncher.exe");
			}
			else if($this->type == DeployerType::PLAYER) {
				array_push($extra, "ANORRLProxy.zip");
				array_push($extra, "NPANORRLProxy.zip");
				array_push($extra, "ANORRLPlayerLauncher.exe");
			}

			return array_merge($this->getBaseFiles(), $extra);
		}

		private function getBaseFiles(): array {
			return [
				"Libraries.zip",
				"content-avatar.zip",
				"content-configs.zip",
				"content-fonts.zip",
				"content-particles.zip",
				"content-retros.zip",
				"content-sky.zip",
				"content-sounds.zip",
				"content-textures.zip",
				"platformcontent-textures.zip",
				"platformcontent-terrain.zip",
				"shaders.zip",
				"arlManifest.txt",
			];
		}
	}

?>