
const checkoutButton = document.getElementById("checkout-button");
const checkoutPanel = document.getElementById("checkout-panel");

if(checkoutButton && checkoutPanel){
checkoutButton.addEventListener("click", function(){
    const isOpen = checkoutPanel.classList.toggle("active");
    checkoutPanel.inert = !isOpen;
    checkoutButton.setAttribute("aria-expanded", isOpen);

    checkoutButton.textContent = isOpen
        ? "Close Checkout"
        : "Checkout";


});
}

    
