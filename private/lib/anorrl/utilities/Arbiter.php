<?php
	namespace anorrl\utilities;

	use anorrl\GSMJob;
	use anorrl\Place;

	class Arbiter {

		private string $location;
		private int $port;
		private string $token;
		private int $timeout = 60;

		private static self|null $instance = null;

		public static function singleton(): self {
			if (!self::$instance)
				self::$instance = new Arbiter();

			return self::$instance;
		}

		private function __construct() {
			$config_location = explode(":", \CONFIG->arbiter->location->private);

			$this->location = $config_location[0];
			$this->port = intval($config_location[1]);
			$this->token = \CONFIG->arbiter->token; //strtoupper(hash("sha256", \CONFIG->arbiter->token));
		}

		public function request(string $endpoint, array $data = [], bool $post = true): mixed {
			if(str_starts_with($endpoint, "/"))
				$endpoint = substr($endpoint, 1);

			if(\CONFIG->arbiter->disabled)
				return null;
				
			$ch = curl_init("http://{$this->location}:{$this->port}/{$endpoint}");

			curl_setopt_array($ch, [
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_POST => $post,
				CURLOPT_POSTFIELDS => json_encode($data),
				CURLOPT_HTTPHEADER => [
					"Authorization: Bearer {$this->token}",
					"Content-Type: application/json",
					"User-Agent: ANORRL/1.0"
				],
				CURLOPT_TIMEOUT => $this->timeout
			]);

			$response = curl_exec($ch);

			if ($response === false)
				return null;

			$json = json_decode($response);

			if ($json && (isset($json->message) || isset($json->jobId))) {
				if(isset($json->message) && $json->message == "Service Unavailable")
					return null;
				
				return $json;
			}

			return $response;
		}

		public function getGSMJob(string $jobid): GSMJob|null {

			$job = $this->request("GetJob?jobId=$jobid");
			if(!$job)
				return null;

			if(!isset($job->placeId))
				return null;

			$place = Place::FromID(intval($job->placeId));

			if(!$place || ($place && ($place->creator instanceof User && $place->creator->isBanned())))
				return null;
			
			/*
			jobId
            placeId
            port
            soap = job.SOAP,
            pid = job.Pid
			*/
			
			return new GSMJob(
				$job->jobId,
				$job->port,
				$job->placeId,
				$job->pid,
			);
		}

	}
?>
