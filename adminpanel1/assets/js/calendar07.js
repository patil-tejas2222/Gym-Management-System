document.addEventListener("DOMContentLoaded", function () {

    /* ===============================
       MONTH NAMES
    ================================ */
    const monthNames = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
    ];

    /* ===============================
       GLOBALS
    ================================ */
    const today = new Date();
    let selectedDate = new Date(today);
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();

    let holidays = {}; // yyyy-mm-dd : reason

    /* ===============================
       ELEMENTS
    ================================ */
    const leftMonthEl = document.querySelector(".left-month");
    const centerMonthEl = document.querySelector(".center-month");
    const dayEl = document.querySelector(".head-day");
    const tbody = document.querySelector("#calendar-body tbody");
    const noteEl = document.querySelector(".calendar-note");
    const editBtn = document.getElementById("editHoliday");

    if (!editBtn) {
        console.error("❌ Edit button not found");
        return;
    }

    /* ===============================
       INIT
    ================================ */
    loadHolidays().then(() => {
        drawCalendar(currentYear, currentMonth);
        updateAll(selectedDate);
    });

    /* ===============================
       NAVIGATION
    ================================ */
    document.getElementById("prev").onclick = () => changeMonth(-1);
    document.getElementById("next").onclick = () => changeMonth(1);

    document.getElementById("reset").onclick = () => {
        selectedDate = new Date(today);
        currentMonth = today.getMonth();
        currentYear = today.getFullYear();
        drawCalendar(currentYear, currentMonth);
        updateAll(selectedDate);
    };

    function changeMonth(step) {
        currentMonth += step;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        drawCalendar(currentYear, currentMonth);
    }

    /* ===============================
       DRAW CALENDAR
    ================================ */
    function drawCalendar(year, month) {

        tbody.innerHTML = "";
        centerMonthEl.innerText = `${monthNames[month]} - ${year}`;

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        let date = 1;

        for (let i = 0; i < 6; i++) {
            const row = document.createElement("tr");

            for (let j = 0; j < 7; j++) {
                const cell = document.createElement("td");

                if ((i === 0 && j < firstDay) || date > daysInMonth) {
                    cell.classList.add("disabled");
                } else {

                    const d = date;
                    const key = formatKey(year, month, d);
                    cell.innerText = d;

                    /* SUNDAY */
                    if (j === 0) cell.classList.add("sunday");

                    /* TODAY / SELECTED */
                    if (
                        d === selectedDate.getDate() &&
                        month === selectedDate.getMonth() &&
                        year === selectedDate.getFullYear()
                    ) {
                        cell.classList.add("today");
                    }

                    /* HOLIDAY (PRIORITY) */
                    if (holidays[key]) {
                        cell.classList.add("holiday");
                    }

                    /* CLICK DATE */
                    cell.onclick = () => {
                        selectedDate = new Date(year, month, d);
                        updateAll(selectedDate);
                        drawCalendar(year, month);
                    };

                    date++;
                }

                row.appendChild(cell);
            }
            tbody.appendChild(row);
        }
    }

    /* ===============================
       UPDATE LEFT PANEL
    ================================ */
    function updateAll(dateObj) {

        const y = dateObj.getFullYear();
        const m = dateObj.getMonth();
        const d = dateObj.getDate();
        const dayIndex = dateObj.getDay();
        const key = formatKey(y, m, d);

        leftMonthEl.innerText = `${monthNames[m]} - ${y}`;
        dayEl.innerText = d;

        if (holidays[key]) {
            noteEl.innerText = `Note : Holiday – ${holidays[key]}`;
            noteEl.style.color = "red";
        } else if (dayIndex === 0) {
            noteEl.innerText = "Note : Sunday Holiday";
            noteEl.style.color = "red";
        } else {
            noteEl.innerText = "Note : Working Day";
            noteEl.style.color = "green";
        }
    }

    /* ===============================
       EDIT HOLIDAY
    ================================ */
    editBtn.addEventListener("click", function () {

        const y = selectedDate.getFullYear();
        const m = selectedDate.getMonth() + 1;
        const d = selectedDate.getDate();

        const dateStr = `${y}-${String(m).padStart(2, "0")}-${String(d).padStart(2, "0")}`;

        const isHoliday = confirm("Mark this date as holiday?");

        if (isHoliday) {
            const reason = prompt("Holiday reason:", "Holiday");
            if (reason === null) return;
            saveHoliday(dateStr, reason);
        } else {
            saveHoliday(dateStr, "");
        }
    });

    /* ===============================
       SAVE HOLIDAY (AJAX)
    ================================ */
    function saveHoliday(date, reason) {

        fetch("save_holiday.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `date=${encodeURIComponent(date)}&reason=${encodeURIComponent(reason)}`
        })
            .then(res => res.text())
            .then(() => {
                if (reason) {
                    holidays[date] = reason;
                } else {
                    delete holidays[date];
                }
                updateAll(selectedDate);
                drawCalendar(currentYear, currentMonth);
            })
            .catch(() => alert("❌ Database save failed"));
    }

    /* ===============================
       LOAD HOLIDAYS
    ================================ */
    function loadHolidays() {
        return fetch("1h_getholidays.php")
            .then(res => res.json())
            .then(data => holidays = data || {})
            .catch(() => console.warn("⚠ Holiday load failed"));
    }

    /* ===============================
       HELPER
    ================================ */
    function formatKey(y, m, d) {
        return `${y}-${String(m + 1).padStart(2, "0")}-${String(d).padStart(2, "0")}`;
    }

});
