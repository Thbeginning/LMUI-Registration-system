// assets/js/main.js

document.addEventListener('DOMContentLoaded', function() {
    
    // Auto-Save Logic
    const formInputs = document.querySelectorAll('#appForm input, #appForm select');
    const saveStatus = document.getElementById('save-status');

    if (saveStatus) saveStatus.style.opacity = '0'; // Hide initially

    formInputs.forEach(input => {
        input.addEventListener('change', function() {
            autoSave(this);
        });
        // Also save on keyup for text fields, but with debounce (optional, sticking to change/blur for simplicity first)
        input.addEventListener('blur', function() {
            autoSave(this);
        });
    });

    function autoSave(element) {
        const phone = document.getElementById('phone').value;
        const field = element.name;
        const value = element.value;

        if (!phone || phone.length < 5) return; // Don't save if no phone number (key)

        // Show "Saving..."
        if (saveStatus) {
            saveStatus.innerText = "Saving...";
            saveStatus.style.color = "var(--lmui-blue)";
            saveStatus.style.opacity = '1';
        }

        fetch('api/save_progress.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                phone: phone,
                field: field,
                value: value
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Save result:', data);
            if (saveStatus) {
                saveStatus.innerText = "Saved";
                saveStatus.style.color = "green";
                setTimeout(() => { saveStatus.style.opacity = '0'; }, 2000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (saveStatus) {
                saveStatus.innerText = "Error Saving";
                saveStatus.style.color = "red";
            }
        });
    }

    // Smart Validator (Payment Page)
    const receiptInput = document.getElementById('receipt');
    const receiptFeedback = document.getElementById('receipt-feedback');
    const paymentForm = document.querySelector('form[action=""]'); // Improve selector specificity if needed

    if (receiptInput) {
        receiptInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Check Size (50KB = 50 * 1024 bytes)
                if (file.size < 50 * 1024) {
                    alert("This receipt looks too blurry (too small). Please upload a clearer photo.");
                    this.value = ''; // Clear input
                    return;
                }
                
                // Check Type
                const validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
                if (!validTypes.includes(file.type)) {
                    alert("Invalid file type. Only JPG, PNG, and PDF allowed.");
                    this.value = '';
                    return;
                }
            }
        });
    }
});
