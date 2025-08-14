with(document.registro){
	onsubmit = function(e){
		e.preventDefault();
		ok = true;
		if(ok && nombre_completo.value==""){
			ok=false;
			alert("Ingresa tu nombre");
			nombre_completo.focus();
		}
		if(ok &&email.value==""){
			ok=false;
			alert("Ingresa tu correo electrónico");
			email.focus();
		}
		if(ok && departamento.value==""){
			ok=false;
			alert("Selecciona el departamento al cual perteneces");
			departamento.focus();
		}
		if(ok && contrasena.value==""){
			ok=false;
			alert("Ingresa tu contraseña");
			contrasena.focus();
		}
		if(ok && confirm_contrasena.value==""){
			ok=false;
			alert("Confirma tu contraseña");
			confirm_contrasena.focus();
		}

		if(ok && contrasena.value!= confirm_contrasena.value){
			ok=false;
			alert("Las contraseñas no coinciden");
			confirm_contrasena.focus();
		}


		if(ok){ submit(); }
	}
}
