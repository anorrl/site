<?php
	namespace anorrl;

	class GSMJob {
		public string $id;
		public int $port;
		public int $place;
		public int $pid;

		function __construct(
			string $id,
			int $port,
			int $placeid,
			int $pid//,
			//bool $alive
		) {
			$this->id = $id;
			$this->port = $port;
			$this->place =$placeid;
			$this->pid = $pid;
		}
	}
?>