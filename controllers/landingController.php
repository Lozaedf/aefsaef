<?php 


	/* dentro de los controladores solo hay codigo php*/


	/* LIBRERIAS */
	/* CLASES */


	/* LÓGICA DE NEGOCIO */

	$usuarios = new Usuarios();

	$cant_users = $usuarios->getCant();


	/* IMPRIMO LA VISTA */
	$tpl = new Palta("landing");

	$tpl->assign(["CANT_USERS" => $cant_users]);

	$tpl->printToScreen();

	

 ?>