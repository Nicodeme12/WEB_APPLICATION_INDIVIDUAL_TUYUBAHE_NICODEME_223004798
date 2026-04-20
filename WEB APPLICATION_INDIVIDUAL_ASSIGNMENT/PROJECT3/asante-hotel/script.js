function showMessage() {
    alert("Welcome to Asante Hotel! Booking feature coming soon.");
}
function submitOrder() {
    let name = document.getElementById("name").value;
    let food = document.getElementById("food").value;
    let quantity = document.getElementById("quantity").value;

    alert("Thank you " + name + "! You ordered " + quantity + " " + food + "(s).");

    return false; // prevent page refresh
}
function sendMessage() {
    let name = document.getElementById("cname").value;

    alert("Thank you " + name + "! Your message has been sent successfully.");

    return false; // stop page refresh
}
function showMessage() {
    alert("Welcome to Asante Hotel 🏨 — Book your luxury stay now!");
}
