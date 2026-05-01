const form = document.querySelector(".form");

const nameInput = document.querySelector(".name");
const emailInput = document.querySelector(".userName");
const passInput = document.querySelector(".userPassword");
const confirmPassInput = document.querySelector(".confirmPasswword");

const nameError = document.querySelector(".nameError");
const emailError = document.querySelector(".userError");
const passError = document.querySelector(".PasswordError");
const confirmPassError = document.querySelector(".confirmError");

const nameRegex = /^[A-Za-z\s]{3,20}$/;
const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z.-]+\.[a-zA-Z]{2,}$/;
const passRegex =  /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,20}$/;

function removeError(input, errorMessage) {
    input.addEventListener("input", () => {
        input.classList.remove("Error");
        errorMessage.classList.remove("Error");
        errorMessage.innerHTML='';
    });
}

removeError(nameInput, nameError);
removeError(emailInput, emailError);
removeError(passInput, passError);
removeError(confirmPassInput, confirmPassError);

form.addEventListener("submit", (e) => {
    let hasError = false;

    if(nameInput.value.trim()===''){
        nameInput.classList.add("Error");
        nameError.classList.add("Error");
        nameError.innerHTML = "Please fill in your name";
        hasError = true;

    }

    if (nameInput.value.trim()!=='' && !nameRegex.test(nameInput.value.trim())) {
        nameInput.classList.add("Error");
        nameError.classList.add("Error");
        nameError.innerHTML = "Name must be 3-20 letters only";
        hasError = true;
    }

    if(emailInput.value.trim()===''){
          emailInput.classList.add("Error");
        emailError.classList.add("Error");
        emailError.innerHTML = "Please fill in  your email";
        hasError = true;
    }

    if (emailInput.value.trim()!=='' && !emailRegex.test(emailInput.value.trim())) {
        emailInput.classList.add("Error");
        emailError.classList.add("Error");
        emailError.innerHTML = "Please enter a valid email";
        hasError = true;
    }
    if(passInput.value.trim()===''){
        passInput.classList.add("Error");
        passError.classList.add("Error");
        passError.innerHTML = "Please fill in your password";
        hasError = true;

    }

    if (passInput.value.trim()!=='' && !passRegex.test(passInput.value.trim())) {
        passInput.classList.add("Error");
        passError.classList.add("Error");
        passError.innerHTML = "Password must have 8-20 characters";
        hasError = true;
    }

    if (confirmPassInput.value.trim() !== passInput.value.trim()) {
        confirmPassInput.classList.add("Error");
        confirmPassError.classList.add("Error");
        confirmPassError.innerHTML = "Passwords do not match";
        hasError = true;
    }

    if (hasError) e.preventDefault();
});
