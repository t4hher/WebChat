const form= document.querySelector(".login form");
const signUpBtn=form.querySelector(".button input");
const errortext=form.querySelector(".error-txt");

// stop sign in form from submiting
form.onsubmit=(e)=>{
    e.preventDefault();
}


signUpBtn.onclick=()=>{

    // send formdata to login.php to complete the log in operation
    let xhr=new XMLHttpRequest();
    xhr.open("POST","php/login.php",true);
    let formData=new FormData(form);
    xhr.send(formData);

    // deal with the reponse after the request is done & loaded
    xhr.onload=()=>{
        if(xhr.readyState===XMLHttpRequest.DONE){
            if(xhr.status===200){
                let data=xhr.response;
                if(data=="Success!"){
                    location.href="users.php"
                }else{
                    errortext.textContent=data;
                    errortext.style.display="block";
                }
            }
        }
    }
}