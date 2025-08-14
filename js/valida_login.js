with(document.login){
	onsubmit = function(e){
		e.preventDefault();
		ok = true;
		if(ok && email.value==""){
			ok=false;
			alert("Debes ingresar tu correo electrónico");
			email.focus();
		}
		if(ok && contrasena.value==""){
			ok=false;
			alert("Debes ingresar tu contraseña");
			contrasena.focus();
		}
		if(ok){ submit(); }
	}
}
