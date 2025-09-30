<?php 

	$error_login = "";

	/* se presiono el boton de ingresar */
	if(isset($_POST['btn_ingresar'])){
	
		/* se instancia la clase usuario */
		$usuario = new Usuarios();

		/* se prueba si se puede loguear */
		$response = $usuario->login($_POST);

		// en el caso que el logueo sea valido
		if($response["errno"]==202){
			header("Location: ?slug=panel");
		}

		$error_login = $response["error"];
	}

	/* IMPRIMO LA VISTA */
	$tpl = new Palta("login");

	$tpl->assign(["ERROR_LOGIN" => $error_login]);

	$tpl->printToScreen();
	
 ?>