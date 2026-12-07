<?php 
	namespace anorrl\utilities;

	use Exception;

	class OBJConverter {
		public static function isValidOBJ(string $file_contents) {
			try {
				$obj = OBJFile::parse($file_contents);
			} catch(Exception $e) {
				return false;
			}

			if(count($obj->result["models"]) == 0)
				return false;

			return true;
		}
		public static function convertToRBXMeshV1(string $file_contents) {
			$obj = OBJFile::parse($file_contents);

			if(count($obj->result["models"]) == 0) {
				throw new Exception("Invalid obj file.");
			}

			$model = $obj->result["models"][0];
			$face_count = count($model->faces);
			$vertices = [];
			$rbx_scale = 2;

			foreach($model->faces as $face) {
				foreach($face["vertices"] as $vertex) {
					$vertex_index = $vertex["vertex_index"] - 1;
					$vertex_normal_index = $vertex["vertex_normal_index"] - 1;
					$texture_coords_index = $vertex["texture_coords_index"] - 1;

					$vertices[] = [
						"vx" => $model->vertices[$vertex_index]["x"] ?? 0,
						"vy" => $model->vertices[$vertex_index]["y"] ?? 0,
						"vz" => $model->vertices[$vertex_index]["z"] ?? 0,

						"nx" => $model->vertex_normals[$vertex_normal_index]["x"] ?? 0,
						"ny" => $model->vertex_normals[$vertex_normal_index]["y"] ?? 0,
						"nz" => $model->vertex_normals[$vertex_normal_index]["z"] ?? 0,

						"tu" => $model->texture_coords[$texture_coords_index]["u"] ?? 0,
						"tv" => $model->texture_coords[$texture_coords_index]["v"] ?? 0,
						"tw" => $model->texture_coords[$texture_coords_index]["w"] ?? 0,
					];
				}
			}

			$result = "";
			$result .= "version 1.00\n";
			$result .= "{$face_count}\n";
			foreach($vertices as $vertex) {
				$vert_x = $vertex["vx"] * $rbx_scale;
				$vert_y = $vertex["vy"] * $rbx_scale;
				$vert_z = $vertex["vz"] * $rbx_scale;
				
				$norm_x = $vertex["nx"];
				$norm_y = $vertex["ny"];
				$norm_z = $vertex["nz"];

				$text_u = $vertex["tu"];
				$text_v = $vertex["tv"];
				$text_w = $vertex["tw"];

				$result .= "[{$vert_x},{$vert_y},{$vert_z}]";
				$result .= "[{$norm_x},{$norm_y},{$norm_z}]";
				$result .= "[{$text_u},{$text_v},{$text_w}]";
			}

			return $result;
		}
	}

	class OBJFile {
		public array $result = [
			"models" => [],
			"material_libraries" => []
		];
		private string $current_material = "";
		private string $current_group = "";
		private int $smoothing_group = 0;

		private static function stripComments(string $line):string {
			$comment_index = strpos("#", $line);
			if ($comment_index != false) {
				return substr($line, 0, $comment_index);
			}
			return $line;
		}

		public static function parse(string $file_contents): OBJFile {
			$obj = new OBJFile();

			$lines = explode("\n", $file_contents);
			foreach($lines as $_line) {
				$line = self::stripComments($_line);
				$line_items = explode(" ", trim(preg_replace("/\s+/", " ", $line)));

				switch (strtolower($line_items[0])) {
				case 'o':
					// Start A New Model
					$obj->parseObject($line_items);
					break;
				case 'g':
					// Start a new polygon group
					$obj->parseGroup($line_items);
					break;
				case 'v':
					// Define a vertex for the current model
					$obj->parseVertexCoords($line_items);
					break;
				case 'vt':
					// Texture Coords
					$obj->parseTextureCoords($line_items);
					break;
				case 'vn':
					// Define a vertex normal for the current model
					$obj->parseVertexNormal($line_items);
					break;
				case 'l':
					// Define a line for the current model
					$obj->parseLine($line_items);
					break;
				case 's':
					// Smooth shading statement
					$obj->parseSmoothShadingStatement($line_items);
					break;
				case 'f':
					// Define a Face/Polygon
					$obj->parsePolygon($line_items);
					break;
				case 'mtllib':
					// Reference to a material library file (.mtl)
					$obj->parseMtlLib($line_items);
					break;
				case 'usemtl':
					// Sets the current material to be applied to polygons defined from this point forward
					$obj->parseUseMtl($line_items);
					break;
				}
			}
			return $obj;
		}

		function createNewModel(string $name  = "untitled"): OBJModel {
			return new OBJModel($name);
		}

		function currentModel(): OBJModel {
			if (count($this->result["models"]) == 0) {
				$this->result["models"][] = $this->createNewModel();
				$this->current_group = '';
				$this->smoothing_group = 0;
			}
			return $this->result["models"][count($this->result["models"]) - 1];
		}

		function parseObject(array $line_items) {
			$this->result["models"][] = $this->createNewModel($line_items[1]);
			$this->current_group = '';
			$this->smoothing_group = 0;
		}

		function parseGroup(array $line_items) {
			if (count($line_items) != 2)
				throw new Exception('Group statements must have exactly 1 argument (eg. g group_1)');

			$this->current_group = $line_items[1];
		}

		function parseVertexCoords(array $line_items) {
			$length = count($line_items);
			$this->currentModel()->vertices[] = [
				"x" => $length >= 2 ? floatval($line_items[1]) : 0.0,
				"y" => $length >= 3 ? floatval($line_items[2]) : 0.0,
				"z" => $length >= 4 ? floatval($line_items[3]) : 0.0
			];
		}

		function parseTextureCoords(array $line_items) {
			$length = count($line_items);
			$this->currentModel()->texture_coords[] = [
				"u" => $length >= 2 ? floatval($line_items[1]) : 0.0,
				"v" => $length >= 3 ? floatval($line_items[2]) : 0.0,
				"w" => $length >= 4 ? floatval($line_items[3]) : 0.0
			];
    	}

		function parseVertexNormal(array $line_items) {
			$length = count($line_items);
			$this->currentModel()->vertex_normals[] = [
				"x" => $length >= 2 ? floatval($line_items[1]) : 0.0,
				"y" => $length >= 3 ? floatval($line_items[2]) : 0.0,
				"z" => $length >= 4 ? floatval($line_items[3]) : 0.0
			];
    	}

		function parseLine(array $line_items) {
			$total_vertices = count($line_items) - 1;
			if ($total_vertices < 2) {
				throw new Exception('A Line statement has less than 2 vertices');
			}

			$line = [];

			foreach($line_items as $vertex_string) {
				$vertex_values = explode("/", $vertex_string);
				$vertex_count = count($vertex_values);

				if ($vertex_count < 1 || $vertex_count > 2)
					throw new Exception('Too many values (separated by /) for a single vertex');

				$vertex_index = 0;
				$texture_coords_index = 0;
				$vertex_index = intval($vertex_values[0]);
				if (count($vertex_values) > 1 && $vertex_values[1] != '')
					$texture_coords_index = intval($vertex_values[1]);

				$line[] = [
					"vertex_index" => $vertex_index,
					"texture_coords_index" => $texture_coords_index
				];
			}

			$this->currentModel()->lines[] = $line;
		}
     
		function parseSmoothShadingStatement(array $line_items) {
			if (count($line_items) != 2)
				throw new Exception('Smoothing group statements must have exactly 1 argument (eg. s <number|off>)');

			$this->smoothing_group = strtolower($line_items[1]) == 'off' ? 0 : intval($line_items[1]);
		}

		function parsePolygon(array $line_items) {
			$total_vertices = count($line_items) - 1;

			if ($total_vertices < 3)
				throw new Exception('Face statement has less than 3 vertices');

			$face = [
				"material" => $this->current_material,
				"group" => $this->current_group,
				"smoothing_group" => $this->smoothing_group,
				"vertices" => []
			];

			for ($i = 0; $i < $total_vertices; $i++) {
				$vertex_values = explode("/", $line_items[$i + 1]);
				$values_count = count($vertex_values);

				if ($values_count < 1 || $values_count > 3)
					throw new Exception('Too many values (separated by /) for a single vertex');

				$vertex_index = 0;
				$texture_coords_index = 0;
				$vertex_normal_index = 0;
				$vertex_index = intval($vertex_values[0]);
				if ($values_count > 1 && $vertex_values[1] != '')
					$texture_coords_index = intval($vertex_values[1]);

				if ($values_count > 2)
					$vertex_normal_index = intval($vertex_values[2]);

				if ($vertex_index == 0)
					throw new Exception('Faces uses invalid vertex index of 0');

				// Negative vertex indices refer to the nth last defined vertex
				// convert these to postive indices for simplicity
				if ($vertex_index < 0)
					$vertex_index = count($this->currentModel()->vertices) + 1 + $vertex_index;

				$face["vertices"][] = [
					"vertex_index" => $vertex_index,
					"texture_coords_index" => $texture_coords_index,
					"vertex_normal_index" => $vertex_normal_index
				];
			}
			$this->currentModel()->faces[] = $face;
		}

		function parseMtlLib(array $line_items) {
			if (count($line_items) >= 2)
				$this->result["material_libraries"][] = $line_items[1];
		}

		function parseUseMtl(array $line_items) {
			if (count($line_items) >= 2)
				$this->current_material = $line_items[1];
		}

	}

	class OBJModel {
		public string $name;
		public array $vertices = []; 
		public array $texture_coords = []; 
		public array $vertex_normals = []; 
		public array $faces = []; 
		public array $lines = []; 

		function __construct(string $name) {
			$this->name = $name;
		}
	}
?>