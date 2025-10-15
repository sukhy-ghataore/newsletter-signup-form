import { newsletterApi } from "../api";

document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector(".newsletter-signup-form");

    if (form) {
        form.addEventListener("submit", (e) => {
            e.preventDefault();

            const emailInput = form.querySelector("input[name='email']");
            const email = emailInput.value;
            const submitBtn = form.querySelector(".newsletter-signup-button");

            const setSubmitBtn = (text = "Subscribe", disable = false) => {
                if (disable === true) {
                    submitBtn.setAttribute("disabled", true);
                } else {
                    submitBtn.removeAttribute("disabled");
                }

                submitBtn.innerText = text;
            };

            setSubmitBtn("Subscribing...", true);

            const model = {
                email: email
            };

            newsletterApi.signup(model).then(
                (res) => {
                    if (!res.data.error) {
                        alert("Thank you for subscribing!");

                        emailInput.value = "";
                    } else {
                        alert("There was an error, please try again later.");
                    }

                    setSubmitBtn();
                },
                (error) => {
                    setSubmitBtn();

                    alert(
                        error.response && error.response.data.error
                            ? error.response.data.message
                            : "Something went wrong. Please try again later."
                    );
                    console.log(error);
                }
            );
        });
    }
});
