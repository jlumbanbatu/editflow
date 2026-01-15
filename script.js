// Script sederhana untuk validasi atau efek UI
document.addEventListener("DOMContentLoaded", function() {
    console.log("EditFlow App Ready!");

    const inputs = document.querySelectorAll('input, select, textarea');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.style.borderColor = '#bb86fc';
        });
        
        input.addEventListener('blur', function() {
            this.style.borderColor = '#555';
        });
    });
});