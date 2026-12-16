<?php
	namespace anorrl;

	class Script {
		public string $script;

		public static function load(string $path): self {
			return new self(self::loadScript($path));
		}

		private static function loadScript($path) {
			return file_get_contents(get_path_sitefile("private/scripts/$path.lua"));
		}
		
		function __construct(string $script) {
			$this->script = $script;
		}

		function prepend(string $path) {
			$this->script = self::loadScript($path) . $this->script;
			return $this;
		}

		function replacePlaceholder(string $valname, mixed $val) {
			if(is_bool($val))
				$val = $val ? "true" : "false";
			$this->script = str_replace("{".$valname."}", strval($val), $this->script);
		}

		function sign(array $variables = [], string $header = "arlsig") {
			foreach($variables as $key => $value) {
				$this->replacePlaceholder($key, $value);
			}
			
			$this->replacePlaceholder("domain", \CONFIG->domain);
			$this->replacePlaceholder("gamedomain", "assetgame.".\CONFIG->baseurl);
			$this->replacePlaceholder("scheme", \CONFIG->prefer_https ? "https" : "http");

			$signed_script = "\r\n".$this->script;
			$signature = $this->getSignature($signed_script);
			
			return "--{$header}%{$signature}%{$signed_script}";
		}

		private function getSignature(mixed $data) {
			$signature = "";
			openssl_sign($data, $signature, file_get_contents(get_path_file("PrivateKey.pem")), OPENSSL_ALGO_SHA1);
			return base64_encode($signature);
		}

		private static function ReplacePlaceholderStatic(mixed $data, string $valname, mixed $val) {
			if(is_bool($val))
				$val = $val ? "true" : "false";
			return str_replace("{".$valname."}", strval($val), $data);
		}

		public static function SignNonScript($data, string|null $header = "arlsig") {
			if(!is_null($header)) {
				$data = self::ReplacePlaceholderStatic($data, "domain", \CONFIG->domain);
				$data = self::ReplacePlaceholderStatic($data, "gamedomain", "assetgame.".\CONFIG->baseurl);
				$data = self::ReplacePlaceholderStatic($data, "scheme", \CONFIG->prefer_https ? "https" : "http");
				
				$signed_data = "\r\n".$data;

				$signature = "";
				openssl_sign($signed_data, $signature, file_get_contents(get_path_file("PrivateKey.pem")), OPENSSL_ALGO_SHA1);
				$signature = base64_encode($signature);

				return "--{$header}%{$signature}%{$signed_data}";
			}
			else {
				$signature = "";
				$result = openssl_sign($data, $signature, file_get_contents(get_path_file("PrivateKey.pem")), OPENSSL_ALGO_SHA1);
				if(!$result)
					throw new \Exception("something went completely fucking wrong");
				
				return base64_encode($signature);
			}

		}
	}
?>
