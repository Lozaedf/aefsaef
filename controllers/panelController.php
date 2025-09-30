<?php 



	$user_name = "XXXXX";

	/* IMPRIMO LA VISTA */
	$tpl = new Palta("panel");

	$tpl->assign(["USER_NAME" => $user_name]);

	$tpl->printToScreen();
 ?>