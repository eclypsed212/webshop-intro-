
//get the login and registration sections
const loginSection = document.querySelector("#login-section");
const registerSection = document.querySelector("#register-section");

//get the links for switching between forms
const showRegister = document.querySelector("#show-register");
const showLogin = document.querySelector("#show-login");

//switch from the login form to the registration form
showRegister.addEventListener("click", function(event){

    //prevent the default link behavior
    event.preventDefault();
    //hide the login form and show the registration form
    loginSection.hidden = true;
    registerSection.hidden = false; 
});
//switch from the registration form to the login form
showLogin.addEventListener("click", function(event){

    //prevent the default link behavior
    event.preventDefault();

     //Hide the registration form and show the login form
    registerSection.hidden = true;
    loginSection.hidden = false;

});
