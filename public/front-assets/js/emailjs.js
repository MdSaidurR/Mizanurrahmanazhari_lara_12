
function sendMail() {
    // Get form values
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let subject = document.getElementById("subject").value.trim();
    let message = document.getElementById("message").value.trim();

    // Validate required fields
    if (!name) {
        alert("Name is required.");
        return;
    }
    if (!email) {
        alert("Email is required.");
        return;
    }
    if (!validateEmail(email)) {
        alert("Please enter a valid email address.");
        return;
    }
    if (!phone) {
        alert("Phone number is required.");
        return;
    }
    if (!subject) {
        alert("Subject is required.");
        return;
    }
    if (!message) {
        alert("Message is required.");
        return;
    }

    // Prepare parameters for email
    let parms = {
        name: name,
        email: email,
        phone: phone,
        subject: subject,
        message: message,
    };

    // Send email using EmailJS
    emailjs
        .send("service_apjr53o", "template_6ixaola", parms)
        .then(() => {
            // Show success alert
            alert("Email Sent Successfully!");
        })
        .catch((error) => {
            alert("Failed to send email. Please try again.");
            console.error("Error:", error);
        });
}

// Helper function to validate email format
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}
