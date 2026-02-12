const form = document.querySelector(".signup form"),
continueBtn = form.querySelector(".button input"),
errorText = form.querySelector(".error-txt");
var Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 9000
  });
form.onsubmit = (e)=>{
    e.preventDefault();
}



continueBtn.onclick = ()=>{
    swal.fire({
        title: "CONFIRMAR?",
        text: "ESTA SEGURO QUE DESEA REALIZAR EL REGISTRO?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: "aceptar",
        cancelButtonText: "Cancelar"
    }).then(resultado => {

        if(resultado.value) {

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/agregar_foto.php", true);
            xhr.onload = ()=>{
              if(xhr.readyState===XMLHttpRequest.DONE){
                  if (xhr.status===200) {
                      let data = xhr.response;
                      Toast.fire({
                        
                        icon: 'success',
                        title: data
                      })
                      if (data == "success") {
                        location.href = "index.php";
                      }
                  }else{
                    Toast.fire({
                        icon: 'error',
                        title: data
                      })

                  }
              }
           
            }
            let formData = new FormData(form);
            xhr.send(formData);
        }else{

        }
    })
 
   
}