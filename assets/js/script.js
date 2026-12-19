document.addEventListener("DOMContentLoaded", function () {

    const quantityInputs = document.querySelectorAll(".quantity-input");

    quantityInputs.forEach(function (input) {
        input.addEventListener("change", updateCartTotal);
    });

    const removeButtons = document.querySelectorAll(".remove-item");

    removeButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            const item = button.closest(".cart-item");

            if (item) {
                item.remove();
                updateCartTotal();
            }
        });
    });

    function updateCartTotal() {
        let subtotal = 0;

        document.querySelectorAll(".cart-item").forEach(function (item) {
            const price = parseFloat(item.dataset.price) || 0;
            const quantityInput = item.querySelector(".quantity-input");
            const quantity = quantityInput ? Math.max(1, parseInt(quantityInput.value) || 1) : 1;

            subtotal += price * quantity;
        });

        const subtotalElement = document.querySelector(".cart-subtotal");
        const deliveryElement = document.querySelector(".cart-delivery");
        const totalElement = document.querySelector(".cart-total");

        if (subtotalElement) {
            subtotalElement.textContent = subtotal.toFixed(2) + " EGP";
        }

        if (deliveryElement && totalElement) {
            const delivery = subtotal > 0 ? 30 : 0;
            deliveryElement.textContent = delivery.toFixed(2) + " EGP";
            totalElement.textContent = (subtotal + delivery).toFixed(2) + " EGP";
        }
    }

    const registerForm = document.querySelector("#register-form");

    if (registerForm) {
        registerForm.addEventListener("submit", function (event) {
            const password = document.querySelector("#password");
            const confirmPassword = document.querySelector("#confirm-password");

            if (password && confirmPassword && password.value !== confirmPassword.value) {
                event.preventDefault();
                alert("Passwords do not match.");
            }
        });
    }

    const confirmButtons = document.querySelectorAll(".confirm-action");

    confirmButtons.forEach(function (button) {
        button.addEventListener("click", function (event) {
            const confirmed = confirm("Are you sure you want to continue?");

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

});