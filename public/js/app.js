document.addEventListener('DOMContentLoaded', function() {
    const doctorSelect = document.getElementById('doctor_id');
    const dateInput = document.getElementById('appointment_date');
    const timeSelect = document.getElementById('appointment_time');
    const loadingDiv = document.getElementById('loadingSlots');
    const noSlotsDiv = document.getElementById('noSlots');

    if (doctorSelect && dateInput && timeSelect) {
        function checkAvailability() {
            const doctorId = doctorSelect.value;
            const date = dateInput.value;

            if (!doctorId || !date) {
                timeSelect.innerHTML = '<option value="">Select date and doctor first</option>';
                return;
            }

            loadingDiv.style.display = 'block';
            noSlotsDiv.style.display = 'none';
            timeSelect.disabled = true;

            // AJAX request using query string
            fetch(`index.php?action=appointments_check&doctor_id=${doctorId}&date=${date}`)
                .then(response => response.json())
                .then(data => {
                    loadingDiv.style.display = 'none';
                    timeSelect.disabled = false;

                    if (data.slots && data.slots.length > 0) {
                        timeSelect.innerHTML = '<option value="">Select time slot</option>';
                        data.slots.forEach(slot => {
                            const option = document.createElement('option');
                            option.value = slot;
                            option.textContent = formatTime(slot);
                            timeSelect.appendChild(option);
                        });
                        noSlotsDiv.style.display = 'none';
                    } else {
                        timeSelect.innerHTML = '<option value="">No available slots</option>';
                        noSlotsDiv.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    loadingDiv.style.display = 'none';
                    timeSelect.disabled = false;
                    timeSelect.innerHTML = '<option value="">Error loading slots</option>';
                });
        }

        doctorSelect.addEventListener('change', checkAvailability);
        dateInput.addEventListener('change', checkAvailability);
    }

    function formatTime(time) {
        const [hours, minutes] = time.split(':');
        const hour = parseInt(hours);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const hour12 = hour % 12 || 12;
        return `${hour12}:${minutes} ${ampm}`;
    }

    // Delete confirmations
    const deleteLinks = document.querySelectorAll('a[href*="delete"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this record?')) {
                e.preventDefault();
            }
        });
    });
});