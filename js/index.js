document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("contact-form");
    const button = document.getElementById("form-button");

    if (!form || !button) return;

    button.addEventListener("click", async (e) => {
        e.preventDefault();

        const formData = {
            name: form.name.value,
            email: form.email.value,
            phone: form.phone.value,
            body: form.body.value
        };

        try {
            const response = await fetch("create-message", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();
            console.log("Response from PHP:", data);
        } catch (error) {
            console.error("Error sending data:", error);
        }
    });
});