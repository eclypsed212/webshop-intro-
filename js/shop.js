
// load the shopping cart from localStorage
let cart = JSON.parse(localStorage.getItem('cart')) || [];


//save the shopping cart to localStorage
function saveCart(){
    localStorage.setItem('cart', JSON.stringify(cart));
}



//add a product to the shopping cart
function addToCart(id, name, price){

    //check if the product is already in the cart
    const item = cart.find(p => p.id === id);
    if(item){

         //increase the quantity of an existing product
        item.qty +=1;

    }else {
        //add a new product to the cart
        cart.push({id, name, price, qty:1});
    }

     //save and update the shopping cart
    saveCart();
    renderCart();

}
//change the product quantity
function cnangeQty(id, delta){
    const item = cart.dinf(p => p.id === id);
     //stop the function if the product does not exist
    if (!item) return;
    item.qty += delta;
     //remove the product if its quantity reaches zero or less
    if(item.qty <= 0) cart = cart.filter(p=> p.id !== id);
    saveCart();
    renderCart();
} 
//remove a product from the shopping cart
function removeFromCart(id){
    cart = cart.filter(p => p.id !== id);
    saveCart();
    renderCart();
}
//function for displaying the shopping cart (not implemented yet)
function renderCart(){
    
}