<?php 

class Phone {

	private $table = 'phone';
	private $conection;

	public function __construct() {
		
	}

	
	public function getConection(){
		$dbObj = new Db();
		$this->conection = $dbObj->conection;
	}

	
	public function getPhones(){
		$this->getConection();
		$sql = "SELECT * FROM ".$this->table." ORDER BY destacado DESC, id DESC";
		$stmt = $this->conection->prepare($sql);
		$stmt->execute();

		return $stmt->fetchAll();
	}

	
	public function getPhoneById($id){
		if(is_null($id)) return false;
		$this->getConection();
		$sql = "SELECT * FROM ".$this->table. " WHERE id = ?";
		$stmt = $this->conection->prepare($sql);
		$stmt->execute([$id]);

		return $stmt->fetch();
	}

	
	public function save($param){
		$this->getConection();

		
		$modelo = $marca = $precio = $stock = $pantalla = $procesador = $ram = $almacenamiento = $camara = $bateria = $sistema_operativo = $descripcion = "";
		$destacado = 0;
		$imagen = null;

		
		$exists = false;
		if(isset($param["id"]) and $param["id"] !=''){
			$actualPhone = $this->getPhoneById($param["id"]);
			if(isset($actualPhone["id"])){
				$exists = true;	
				
				$id = $param["id"];
				$modelo = $actualPhone["modelo"];
				$marca = $actualPhone["marca"];
				$precio = $actualPhone["precio"];
				$stock = $actualPhone["stock"];
				$pantalla = $actualPhone["pantalla"];
				$procesador = $actualPhone["procesador"];
				$ram = $actualPhone["ram"];
				$almacenamiento = $actualPhone["almacenamiento"];
				$camara = $actualPhone["camara"];
				$bateria = $actualPhone["bateria"];
				$sistema_operativo = $actualPhone["sistema_operativo"];
				$descripcion = $actualPhone["descripcion"];
				$destacado = $actualPhone["destacado"];
				$imagen = $actualPhone["imagen"];
			}
		}

		
		if(isset($param["modelo"])) $modelo = $param["modelo"];
		if(isset($param["marca"])) $marca = $param["marca"];
		if(isset($param["precio"])) $precio = $param["precio"];
		if(isset($param["stock"])) $stock = $param["stock"];
		if(isset($param["pantalla"])) $pantalla = $param["pantalla"];
		if(isset($param["procesador"])) $procesador = $param["procesador"];
		if(isset($param["ram"])) $ram = $param["ram"];
		if(isset($param["almacenamiento"])) $almacenamiento = $param["almacenamiento"];
		if(isset($param["camara"])) $camara = $param["camara"];
		if(isset($param["bateria"])) $bateria = $param["bateria"];
		if(isset($param["sistema_operativo"])) $sistema_operativo = $param["sistema_operativo"];
		if(isset($param["descripcion"])) $descripcion = $param["descripcion"];
		if(isset($param["destacado"])) $destacado = 1;

		
		if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0){
			$allowed = ['jpg', 'jpeg', 'png', 'gif', 'jfif'];
			$filename = $_FILES['imagen']['name'];
			$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
			
			if(in_array($ext, $allowed)){
				$newname = 'phone_'.uniqid().'.'.$ext;
				$upload_path = 'uploads/'.$newname;
				
				if(!file_exists('uploads')){
					mkdir('uploads', 0777, true);
				}
				
				if(move_uploaded_file($_FILES['imagen']['tmp_name'], $upload_path)){
					$imagen = $newname;
				}
			}
		}

		
		if($exists){
			$sql = "UPDATE ".$this->table. " SET modelo=?, marca=?, precio=?, imagen=?, stock=?, pantalla=?, procesador=?, ram=?, almacenamiento=?, camara=?, bateria=?, sistema_operativo=?, descripcion=?, destacado=? WHERE id=?";
			$stmt = $this->conection->prepare($sql);
			$res = $stmt->execute([$modelo, $marca, $precio, $imagen, $stock, $pantalla, $procesador, $ram, $almacenamiento, $camara, $bateria, $sistema_operativo, $descripcion, $destacado, $id]);
		}else{
			$sql = "INSERT INTO ".$this->table. " (modelo, marca, precio, imagen, stock, pantalla, procesador, ram, almacenamiento, camara, bateria, sistema_operativo, descripcion, destacado) values(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
			$stmt = $this->conection->prepare($sql);
			$stmt->execute([$modelo, $marca, $precio, $imagen, $stock, $pantalla, $procesador, $ram, $almacenamiento, $camara, $bateria, $sistema_operativo, $descripcion, $destacado]);
			$id = $this->conection->lastInsertId();
		}	

		return $id;	

	}

	
	public function deletePhoneById($id){
		$this->getConection();
		$sql = "DELETE FROM ".$this->table. " WHERE id = ?";
		$stmt = $this->conection->prepare($sql);
		return $stmt->execute([$id]);
	}

	
	public function sellPhone($id, $cantidad = 1){
		$this->getConection();
		
		
		$phone = $this->getPhoneById($id);
		
		if(!$phone){
			return ['success' => false, 'message' => 'Celular no encontrado'];
		}
		
		
		if($phone['stock'] < $cantidad){
			return ['success' => false, 'message' => 'Stock insuficiente', 'phone' => $phone];
		}
		
		
		$newStock = $phone['stock'] - $cantidad;
		$sql = "UPDATE ".$this->table. " SET stock=? WHERE id=?";
		$stmt = $this->conection->prepare($sql);
		$result = $stmt->execute([$newStock, $id]);
		
		if($result){
			$phone['stock'] = $newStock;
			return ['success' => true, 'message' => 'Venta realizada correctamente', 'phone' => $phone, 'cantidad' => $cantidad];
		}else{
			return ['success' => false, 'message' => 'Error al realizar la venta'];
		}
	}

}

?>