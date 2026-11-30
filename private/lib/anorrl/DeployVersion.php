<?php
	namespace anorrl;

	use anorrl\enums\DeployerType;

	class DeployVersion {
		public int $id;
		public string $hash;
		public string $full_hash;
		public string $version;
		public DeployerType $type;
		public string $uploader;
		public \DateTime $date;

		function __construct(object $rowdata) {
			$this->id = $rowdata->id;
			$this->hash = $rowdata->hash;
			$this->full_hash = $rowdata->full_hash;
			$this->version = $rowdata->version;
			$this->type = DeployerType::ordinal($rowdata->type);
			$this->uploader = $rowdata->uploader;
			$this->date = \DateTime::createFromFormat("Y-m-d H:i:s", $rowdata->date);
		}
	}
?>