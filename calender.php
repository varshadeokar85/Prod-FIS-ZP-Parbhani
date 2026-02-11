<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calendar-container {
            width: 350px;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        .calendar-header {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 1.5em;
        }
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            background: #f1f1f1;
            text-align: center;
        }
        .day-name {
            padding: 10px 0;
            background-color: #f4f4f4;
            font-weight: bold;
            color: #333;
        }
        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            background-color: white;
        }
        .day {
            padding: 15px 0;
            border: 1px solid #e5e5e5;
            cursor: pointer;
        }
        .day:hover {
            background-color: #007bff;
            color: white;
        }
        .empty-day {
            border: 1px solid #e5e5e5;
            background: #f9f9f9;
        }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const calendar = document.getElementById("calendar");
            const today = new Date();
            const year = today.getFullYear();
            const month = today.getMonth();

            const firstDay = new Date(year, month, 1).getDay(); // Day of week (0-6)
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            // Add blank spaces for days before the 1st of the month
            for (let i = 0; i < firstDay; i++) {
                const emptyDiv = document.createElement("div");
                emptyDiv.classList.add("empty-day");
                calendar.appendChild(emptyDiv);
            }

            // Add actual days of the month
            for (let i = 1; i <= daysInMonth; i++) {
                const dayDiv = document.createElement("div");
                dayDiv.classList.add("day");
                dayDiv.textContent = i;

                // Set click event to navigate with the date
                dayDiv.onclick = function () {
                    const selectedDate = `${year}-${(month + 1).toString().padStart(2, '0')}-${i.toString().padStart(2, '0')}`;
                    window.location.href = `details.html?date=${selectedDate}`;
                };

                calendar.appendChild(dayDiv);
            }
        });
    </script>
</head>
<body>
    <div class="calendar-container">
        <div class="calendar-header">
            <!-- Display current month and year -->
            <span id="monthName"></span> <span id="year"></span>
        </div>
        <div class="calendar-days">
            <div class="day-name">Sun</div>
            <div class="day-name">Mon</div>
            <div class="day-name">Tue</div>
            <div class="day-name">Wed</div>
            <div class="day-name">Thu</div>
            <div class="day-name">Fri</div>
            <div class="day-name">Sat</div>
        </div>
        <div class="calendar" id="calendar"></div>
    </div>

    <script>
        // Set current month and year in header
        const today = new Date();
        const monthNames = [
            "January", "February", "March", "April", "May",
            "June", "July", "August", "September", "October", "November", "December"
        ];
        document.getElementById("monthName").textContent = monthNames[today.getMonth()];
        document.getElementById("year").textContent = today.getFullYear();
    </script>
</body>
</html>
