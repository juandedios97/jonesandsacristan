
function eliminarEmpleado(usuarioID){

  swal.fire({
    title: "CONFIRMAR?",
    text: "ESTA SEGURO QUE DESEA ELIMINAR EL ARTICULOS?",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: "aceptar",
    cancelButtonText: "Cancelar"
}).then(resultado => {

    if(resultado.value) {

    if (window.XMLHttpRequest) {
      xmlhttp = new XMLHttpRequest ();
    }else{
      xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function(){
      if (this.readyState === 4 && this.status === 200) {
        let data = xmlhttp.response;
        Toast.fire({
                        
          icon: 'success',
          title: data
        })
      }
    }
    xmlhttp.open("GET", "ajax/eliminar.php?eliminarUsuario="+ usuarioID)
        xmlhttp.send();
  
}else{

}
})

}

