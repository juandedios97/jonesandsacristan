const form2 = document.querySelector(".signup2 form"),
continueBtn2 = form2.querySelector(".button2 input");


form2.onsubmit = (e)=>{
    e.preventDefault();
}

continueBtn2.onclick = ()=>{
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/editar_negocio.php", true);
  xhr.onload = ()=>{
    if(xhr.readyState===XMLHttpRequest.DONE){
        if (xhr.status===200) {
            let data = xhr.response;
            Toast.fire({
                        
                icon: 'success',
                title: data
              })
        }
    }

  }
  let formData = new FormData(form2);
  xhr.send(formData);
}