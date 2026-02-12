const form2 = document.querySelector(".signup2 form"),
continueBtn2 = form2.querySelector(".button2 input"),
errorText2 = form2.querySelector(".error-txt");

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
            if (data == "success") {
                location.href = "index.php";
            }else{
                errorText2.textContent = data;
                errorText2.style.display = "block";
                
            }
        }
    }

  }
  let formData = new FormData(form2);
  xhr.send(formData);
}