document.addEventListener("DOMContentLoaded",function(){

const form=document.querySelector(".form");
const username=form.querySelector(".userName");
const password=form.querySelector(".userPassword");

const userError=form.querySelector(".userError");
const passError=form.querySelector(".PasswordError");

const btn=form.querySelector(".submit");

const userRegex = /^(?=.{8,30}$)[A-Za-z0-9!._-]+@[a-z-_.]+\.[a-z]{3}$/;
const passwordRegex = /^(?=.{8,25}$)[A-Z](?=.*[a-z])(?=.*[0-9])(?=.*[!@\-_\&\./\[\]])[A-Za-z0-9!@\-_\&\./\[\]]*$/;

function removeError(input,errorMessage){
input.addEventListener("input", () => {
      input.classList.remove("Error");
      errorMessage.classList.remove("Error");
      errorMessage.innerHTML='';
    });
}

  removeError(username, userError);
  removeError(password, passError);


form.addEventListener("submit",function(e){
    let hasError=false;

    if(username.value.trim()===''){
        username.classList.add("Error");
        userError.classList.add("Error");
        userError.innerHTML='please fill in your username';
        hasError=true;
    }
    if(password.value.trim()===''){
        password.classList.add("Error");
        passError.classList.add("Error");
        passError.innerHTML='please fill in your password';
        hasError=true;
    }
    if(username.value.trim()!=='' && !userRegex.test(username.value.trim())){
        username.classList.add("Error");
        userError.classList.add("Error");
        userError.innerHTML='please enter a valid email';
        hasError=true;
    }
     if(password.value.trim()!=='' && !passwordRegex.test(password.value.trim())){
        password.classList.add("Error");
        passError.classList.add("Error");
        passError.innerHTML='please enter a valid password';
        hasError=true;
    }
    if(hasError)e.preventDefault();
});

});