
document.addEventListener("DOMContentLoaded", function() {

    const form = document.querySelector("form");
    const title = form.querySelector("input[name='title']");
    const description = form.querySelector("input[name='description']");
    const price = form.querySelector("input[name='price']");
    const image = form.querySelector("input[name='img']");

    const titleError = form.querySelector(".titleError");
    const descriptionError = form.querySelector(".descriptionError");
    const priceError = form.querySelector(".priceError");
    const imageError = form.querySelector(".imageError");

    function removeError(input, errorMessage) {
        input.addEventListener("input", () => {
            input.classList.remove("Error");
            errorMessage.classList.remove("Error");
            errorMessage.innerHTML = '';
        });
    }

    removeError(title, titleError);
    removeError(description, descriptionError);
    removeError(price, priceError);
    removeError(image, imageError);

    form.addEventListener("submit", function(e) {
        let hasError = false;

        // Title: at least 5 chars
        if(title.value.trim() === '') {
            title.classList.add("Error");
            titleError.classList.add("Error");
            titleError.innerHTML = 'Please fill in the title';
            hasError = true;
        } else if(title.value.trim().length < 5) {
            title.classList.add("Error");
            titleError.classList.add("Error");
            titleError.innerHTML = 'Title must be at least 5 characters';
            hasError = true;
        }

        // Description: at least 10 chars
        if(description.value.trim() === '') {
            description.classList.add("Error");
            descriptionError.classList.add("Error");
            descriptionError.innerHTML = 'Please fill in the description';
            hasError = true;
        } else if(description.value.trim().length < 10) {
            description.classList.add("Error");
            descriptionError.classList.add("Error");
            descriptionError.innerHTML = 'Description must be at least 10 characters';
            hasError = true;
        }

        // Price: decimal numbers allowed
        const priceRegex = /^\d+(\.\d{1,2})?$/;
        if(price.value.trim() === '') {
            price.classList.add("Error");
            priceError.classList.add("Error");
            priceError.innerHTML = 'Please fill in the price';
            hasError = true;
        } else if(!priceRegex.test(price.value.trim())) {
            price.classList.add("Error");
            priceError.classList.add("Error");
            priceError.innerHTML = 'Price must be a number (e.g., 10 or 10.99)';
            hasError = true;
        }

        // Image: jpg, jpeg, png, gif
        const imageRegex = /\.(jpg|jpeg|png|gif)$/i;
        if(image.value.trim() === '') {
            image.classList.add("Error");
            imageError.classList.add("Error");
            imageError.innerHTML = 'Please select an image';
            hasError = true;
        } else if(!imageRegex.test(image.value.trim())) {
            image.classList.add("Error");
            imageError.classList.add("Error");
            imageError.innerHTML = 'Only JPG, JPEG, PNG, GIF allowed';
            hasError = true;
        }

        if(hasError) e.preventDefault();
    });

});
