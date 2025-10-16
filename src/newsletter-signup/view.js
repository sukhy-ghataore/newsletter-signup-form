import { newsletterApi } from "../api";

document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector(".newsletter-signup-form");

    if (form) {
        form.addEventListener("submit", (e) => {
            e.preventDefault();

            const submitBtn = form.querySelector(".newsletter-signup-button");

            const clearErrors = () => {
                form.querySelectorAll("span.error").forEach((el) =>
                    el.remove()
                );
            };

            clearErrors();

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
                email: form.querySelector("input[name='email']").value,
                firstname: form.querySelector("input[name='firstname']").value,
                surname: form.querySelector("input[name='surname']").value
            };

            newsletterApi.signup(model).then(
                (res) => {
                    if (!res.data.error) {
                        alert("Thank you for subscribing!");

                        form.reset();
                    } else {
                        alert("There was an error, please try again later.");
                    }

                    setSubmitBtn();
                },
                (error) => {
                    setSubmitBtn();

                    if (error.response.data.errors) {
                        Object.entries(error.response.data.errors).forEach(
                            ([field, message]) => {
                                const formField = form.querySelector(
                                    `[data-field='${field}']`
                                );

                                if (formField) {
                                    const errorField =
                                        document.createElement("span");

                                    errorField.className = "error";
                                    errorField.innerText = message;

                                    formField.appendChild(errorField);
                                }
                            }
                        );
                    } else {
                        alert(
                            error.response && error.response.data.error
                                ? error.response.data.message
                                : "Something went wrong. Please try again later."
                        );
                    }

                    console.log(error);
                }
            );
        });
    }
});
