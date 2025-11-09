<?php 

require_once 'model/phone.php';

class phoneController{
	public $page_title;
	public $view;

	public function __construct() {
		$this->view = 'list_phone';
		$this->page_title = '';
		$this->phoneObj = new Phone();
	}

	
	public function list(){
		$this->page_title = 'Catálogo de Celulares';
		return $this->phoneObj->getPhones();
	}

	
	public function edit($id = null){
		$this->page_title = 'Editar Celular';
		$this->view = 'edit_phone';
		
		if(isset($_GET["id"])) $id = $_GET["id"];
		return $this->phoneObj->getPhoneById($id);
	}

	
	public function save(){
		$this->view = 'edit_phone';
		$this->page_title = 'Editar Celular';
		$id = $this->phoneObj->save($_POST);
		$result = $this->phoneObj->getPhoneById($id);
		$_GET["response"] = true;
		return $result;
	}

	
	public function confirmDelete(){
		$this->page_title = 'Eliminar Celular';
		$this->view = 'confirm_delete_phone';
		return $this->phoneObj->getPhoneById($_GET["id"]);
	}

	
	public function delete(){
		$this->page_title = 'Catálogo de Celulares';
		$this->view = 'delete_phone';
		return $this->phoneObj->deletePhoneById($_POST["id"]);
	}

	
	public function confirmSell(){
		$this->page_title = 'Vender Celular';
		$this->view = 'confirm_sell_phone';
		return $this->phoneObj->getPhoneById($_GET["id"]);
	}

	
	public function sell(){
		$this->page_title = 'Catálogo de Celulares';
		$this->view = 'sell_phone';
		$cantidad = isset($_POST["cantidad"]) ? $_POST["cantidad"] : 1;
		return $this->phoneObj->sellPhone($_POST["id"], $cantidad);
	}

}

?>