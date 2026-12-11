document.addEventListener('DOMContentLoaded', () => {

    // ==========================================
    // 1. Dynamic Price Calculation (Member Page)
    // ==========================================
    const trainerSelect = document.getElementById('trainerSelect');
    const durationInput = document.getElementById('durationInput');
    const totalCostDisplay = document.getElementById('totalCostDisplay');

    function calculateTotal() {
        if (!trainerSelect || !durationInput || !totalCostDisplay) return;

        // Get the rate from the selected option's data attribute
        const selectedOption = trainerSelect.options[trainerSelect.selectedIndex];
        
        // If the default "-- Choose a Trainer --" is selected, rate is 0
        const rateStr = selectedOption.getAttribute('data-rate');
        const rate = rateStr ? parseFloat(rateStr) : 0;
        
        const duration = parseFloat(durationInput.value) || 0;

        // Calculate: Duration (in hours) * Hourly Rate
        const total = duration * rate;
        
        // Format as RWF (No decimals, with commas for thousands)
        totalCostDisplay.textContent = `RWF ${total.toLocaleString('en-US', { maximumFractionDigits: 0 })}`;
    }

    if (trainerSelect) {
        trainerSelect.addEventListener('change', calculateTotal);
        durationInput.addEventListener('input', calculateTotal);
        calculateTotal(); // Run once on page load to set initial state
    }

    // ==========================================
    // 2. Password Matching Validation (Register Page)
    // ==========================================
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const errorMsg = document.getElementById('passwordError');

            if (password !== confirmPassword) {
                e.preventDefault(); // Stop form submission
                errorMsg.style.display = 'block';
            } else {
                errorMsg.style.display = 'none';
            }
        });
    }

    // ==========================================
    // 3. AJAX Approval/Rejection (Admin Page)
    // ==========================================
    const actionButtons = document.querySelectorAll('.ajax-action-btn');
    actionButtons.forEach(button => {
        button.addEventListener('click', async function(e) {
            e.preventDefault();
            
            const bookingId = this.getAttribute('data-id');
            const newStatus = this.getAttribute('data-status');
            const row = document.getElementById(`booking-row-${bookingId}`);
            const statusCell = document.getElementById(`status-cell-${bookingId}`);
            
            // Prepare Form Data
            const formData = new FormData();
            formData.append('booking_id', bookingId);
            formData.append('status', newStatus);

            try {
                // Send request to Controller
                const response = await fetch('index.php?action=update_booking_ajax', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();

                if (result.success) {
                    // Update the UI without reloading!
                    statusCell.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                    statusCell.className = `status-${newStatus}`;
                    
                    // Remove the action buttons
                    row.querySelector('.action-buttons').innerHTML = '<span style="color:#999; font-size:12px;">Processed</span>';
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('A network error occurred.');
            }
        });
    });
});