document.addEventListener('DOMContentLoaded', function() {
    var departmentSelect = document.getElementById('department');
    departmentSelect.addEventListener('change', populateDoctors);
    const dateInput = document.getElementById("date");
    const timeInput = document.getElementById("time");

    // Disable weekends in date picker
    dateInput.addEventListener("input", function() {
        const selectedDate = new Date(this.value);
        const day = selectedDate.getUTCDay();
        if (day === 0 || day === 6) {
            alert("Appointments cannot be booked on weekends. Please select a weekday.");
            this.value = "";
        }
    });

    // Restrict time input to specific range and intervals
    timeInput.addEventListener("input", function() {
        const timeValue = this.value;
        const timeParts = timeValue.split(":");
        const hours = parseInt(timeParts[0], 10);
        const minutes = parseInt(timeParts[1], 10);

        if (hours < 8 || (hours > 16 || (hours === 16 && minutes > 0))) {
            alert("Appointments can only be booked between 8:00 AM and 5:00 PM.");
            this.value = "";
        } else if (minutes !== 0 && minutes !== 30) {
            alert("Appointments can only be booked on the hour or half-hour.");
            this.value = "";
        }
    });

    // Populate time input with 30-minute intervals
    function populateTimeOptions() {
        for (let i = 8; i < 17; i++) {
            const hour = i.toString().padStart(2, "0");
            const option1 = document.createElement("option");
            option1.value = `${hour}:00`;
            option1.textContent = `${hour}:00`;
            timeInput.appendChild(option1);

            const option2 = document.createElement("option");
            option2.value = `${hour}:30`;
            option2.textContent = `${hour}:30`;
            timeInput.appendChild(option2);
        }
    }

    populateTimeOptions();
});

const doctorsByDepartment = {
    pediatric: ["DR. IMMA ISNIZA BINTI ISMAIL"],
    gynecologist: ["DR. KHADIJAH MOHD NOR"],
    family_medicine: ["DR. NURAIDA BINTI BAHARUDDIN"],
    otolaryngologist: ["DR. ATIQAH FARAH BINTI ZAKARIA"],
    internal_specialist: ["DR. RAJA ABDUL WAFY RAJA MUHAMMAD ROOSHDI"],
    rehab: ["DR. IZWAN ZUHRIN BIN ABDUL MALEK"]
};

function populateDoctors() {
    const departmentSelect = document.getElementById("department");
    const selectedDepartment = departmentSelect.value;
    const doctorSelect = document.getElementById("doctor");
    
    // Clear existing options
    doctorSelect.innerHTML = '<option value="" disabled selected>Select Doctor</option>';

    if (selectedDepartment in doctorsByDepartment) {
        doctorsByDepartment[selectedDepartment].forEach(function(doctor) {
            const option = document.createElement("option");
            option.value = doctor;
            option.textContent = doctor;
            doctorSelect.appendChild(option);
        });
    }
}
