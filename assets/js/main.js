/**
 * main.js
 * 
 * Global Client-Side JavaScript for Student Success Hub
 * ------------------------------------------------------
 * University of Professional Studies, Accra (UPSA)
 * 
 * This file handles client-side interactive behaviors:
 * 1. Waits for DOMContentLoaded so the page structure is fully ready.
 * 2. Enhances smooth in-page scrolling for navigation anchor links (e.g., #about-section).
 * 3. Toggles password visibility (Show/Hide Password feature).
 * 4. Provides clean console feedback to verify JavaScript execution.
 */

// Step 1: Wait for the entire HTML document to load
document.addEventListener("DOMContentLoaded", function () {
    console.log("Student Success Hub: JavaScript initialized successfully.");

    // Step 2: Smooth scrolling for internal anchor links (e.g., #about-section)
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    
    anchorLinks.forEach(function (link) {
        link.addEventListener("click", function (event) {
            const targetId = this.getAttribute("href");
            
            // Only proceed if it's a valid ID selector
            if (targetId && targetId !== "#") {
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    event.preventDefault(); // Prevent instant jump
                    targetElement.scrollIntoView({
                        behavior: "smooth"
                    });
                    
                    // Accessibility: move keyboard focus to the target section
                    targetElement.setAttribute("tabindex", "-1");
                    targetElement.focus();
                }
            }
        });
    });
});

/**
 * Toggles password visibility between masked ('password') and readable ('text').
 * 
 * @param {string} inputId The ID of the password input element to toggle
 * @param {HTMLElement} toggleButton The button element that was clicked
 */
function togglePasswordVisibility(inputId, toggleButton) {
    const passwordInput = document.getElementById(inputId);
    if (!passwordInput) return;

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        toggleButton.textContent = "Hide";
        toggleButton.setAttribute("aria-label", "Hide password");
    } else {
        passwordInput.type = "password";
        toggleButton.textContent = "Show";
        toggleButton.setAttribute("aria-label", "Show password");
    }
}
