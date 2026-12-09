
// get the checkout button and checkout panel
const checkoutButton = document.getElementById("checkout-button");
const checkoutPanel = document.getElementById("checkout-panel");
//check if both elements exist on the page
if(checkoutButton && checkoutPanel){
     //run the function when the checkout button is clicked
checkoutButton.addEventListener("click", function(){

    //add or remove the active class and check if the panel is open
    const isOpen = checkoutPanel.classList.toggle("active");

    //disable interaction with the panel when it is closed
    checkoutPanel.inert = !isOpen;

     //update the accessibility attribute
    checkoutButton.setAttribute("aria-expanded", isOpen);
    //change the button text depending on the panel state
    checkoutButton.textContent = isOpen
        ? "Close Checkout"
        : "Checkout";


});
}

    
