function validatePayment() {

    let name = document.getElementById("name").value;
    let card = document.getElementById("card").value;

    if (name == "") {
        alert("Enter name");
        return false;
    }

    if (card.length != 16) {
        alert("Invalid card");
        return false;
    }

    alert("Payment Successful (Demo)");

    return true;

}