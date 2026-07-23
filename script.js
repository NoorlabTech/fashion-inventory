// ===============================
// INVENTORY SYSTEM JAVASCRIPT
// ===============================


// ===============================
// DELETE CONFIRMATION
// ===============================

function confirmDelete() {
    return confirm("Are you sure you want to delete this item?");
}


// ===============================
// SEARCH INVENTORY
// ===============================

function searchInventory() {

    let input = document.getElementById("search");

    if (!input) return;

    let filter = input.value.toLowerCase();

    let rows = document.querySelectorAll("table tbody tr");

    rows.forEach(row => {

        let text = row.innerText.toLowerCase();

        if (text.includes(filter)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }

    });

}


// ===============================
// FORM VALIDATION
// ===============================

function validateProductForm() {

    let name = document.getElementById("name");
    let price = document.getElementById("price");
    let quantity = document.getElementById("quantity");


    if (name && name.value.trim() === "") {

        alert("Please enter product name");
        name.focus();
        return false;

    }


    if (price && price.value <= 0) {

        alert("Please enter a valid price");
        price.focus();
        return false;

    }


    if (quantity && quantity.value < 0) {

        alert("Quantity cannot be negative");
        quantity.focus();
        return false;

    }


    return true;

}


// ===============================
// IMAGE PREVIEW
// ===============================

function previewImage(event) {

    let image = document.getElementById("imagePreview");

    if (!image) return;


    image.src = URL.createObjectURL(event.target.files[0]);

    image.style.display = "block";

}


// ===============================
// PRICE FORMAT
// ===============================

function formatPrice(input) {

    let value = input.value;

    if (value) {

        input.value = Number(value).toLocaleString();

    }

}


// ===============================
// AUTO HIDE ALERT MESSAGES
// ===============================

setTimeout(() => {

    let alertBox = document.querySelector(".alert");

    if(alertBox){

        alertBox.style.display = "none";

    }

}, 4000);



// ===============================
// CONFIRM FORM SUBMISSION
// ===============================

function confirmSave() {

    return confirm("Save this product information?");

}



// ===============================
// DARK MODE (OPTIONAL)
// ===============================

function toggleDarkMode(){

    document.body.classList.toggle("dark-mode");

}



// ===============================
// TABLE ROW CLICK EFFECT
// ===============================

document.addEventListener("DOMContentLoaded", function(){


    let rows = document.querySelectorAll("table tbody tr");


    rows.forEach(row => {

        row.addEventListener("mouseover", function(){

            this.style.cursor = "pointer";

        });

    });


});