let d = new Date();
let currMonth = d.getMonth();
let currYear = d.getFullYear();

/**
 * Calendar Render Function
 */
function renderCalendar(month, year, attendanceData, holidayDates) {
    const firstDay = new Date(year, month, 1).getDay();
    // Monday start adjustment (Monday=0, Sunday=6)
    const startDay = (firstDay === 0) ? 6 : firstDay - 1;
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

    // Header Update
    const monthHeader = document.getElementById("calMonthYear");
    if (monthHeader) monthHeader.innerHTML = months[month].toUpperCase() + " " + year;

    const tbody = document.getElementById("miniCalBody");
    if (!tbody) return;

    tbody.innerHTML = "";

    let date = 1;
    let todayObj = new Date();

    for (let i = 0; i < 6; i++) {
        let row = document.createElement("tr");
        let hasDate = false;

        for (let j = 0; j < 7; j++) {
            let cell = document.createElement("td");

            if (i === 0 && j < startDay) {
                cell.innerHTML = "";
            } else if (date > daysInMonth) {
                cell.innerHTML = "";
            } else {
                cell.innerHTML = date;
                hasDate = true;

                // Format date as YYYY-MM-DD
                let fullDate = year + "-" + String(month + 1).padStart(2, '0') + "-" + String(date).padStart(2, '0');

                // 1. Check Attendance (Green)
                if (attendanceData.hasOwnProperty(fullDate)) {
                    cell.classList.add("present");
                }
                // 2. Check Holiday (Red)
                else if (holidayDates.hasOwnProperty(fullDate)) {
                    cell.classList.add("holiday");
                    cell.title = holidayDates[fullDate];
                }

                // 3. Today Highlight + AUTO SELECT
                if (date === todayObj.getDate() && month === todayObj.getMonth() && year === todayObj.getFullYear()) {
                    cell.classList.add("today");
                    // Refresh par purple border dikhane ke liye auto-select class
                    cell.classList.add("selected-date"); 
                    // Refresh par aaj ki details niche dikhane ke liye
                    showDateDetails(fullDate, attendanceData, holidayDates);
                }

                // Click Event Logic
                cell.onclick = (function (fDate, currentCell) {
                    return function () {
                        // Purana purple border hatao
                        const allCells = document.querySelectorAll('.cal-table td');
                        allCells.forEach(c => c.classList.remove('selected-date'));

                        // Naya purple border lagao
                        currentCell.classList.add('selected-date');

                        // Details niche show karo
                        showDateDetails(fDate, attendanceData, holidayDates);
                    };
                })(fullDate, cell);

                date++;
            }
            row.appendChild(cell);
        }
        if (hasDate) tbody.appendChild(row);
        if (date > daysInMonth) break;
    }
}

/**
 * Details dikhane ka function
 */
function showDateDetails(dateStr, attendanceData, holidayDates) {
    const infoBox = document.getElementById("dateInfoBox");
    if (!infoBox) return;

    let dateOptions = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' };
    let displayDate = new Date(dateStr).toLocaleDateString('en-GB', dateOptions);
    
    // Header: Compact size
    let statusHTML = `<div style="font-weight:700; color:#ffffff; margin-bottom:10px; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:8px; font-size:14px;">${displayDate}</div>`;

    if (attendanceData.hasOwnProperty(dateStr)) {
        let entry = attendanceData[dateStr];
        
        // Dynamic Icon Logic
        let isNight = entry.slot.toLowerCase() === 'night';
        let slotIcon = isNight ? 'fa-moon' : 'fa-sun';
        let slotIconColor = isNight ? '#F1C40F' : '#FFA33C';

        statusHTML += `
            <div style="color: #2DCE89; font-weight:800; font-size:15px; margin-bottom:8px;">PRESENT</div>
            <div style="font-size: 13px; color: #ffffff; line-height: 1.6;">
                <div style="margin-bottom: 4px;">
                    <i class="fas fa-clock" style="color: #A3AED0; margin-right: 5px; width: 15px;"></i> 
                    Time: <b>${entry.time}</b>
                </div>
                <div>
                    <i class="fas ${slotIcon}" style="color: ${slotIconColor}; margin-right: 5px; width: 15px;"></i> 
                    Slot: <b>${entry.slot}</b>
                </div>
            </div>`;
    } else if (holidayDates.hasOwnProperty(dateStr)) {
        statusHTML += `
            <div style="color: #F5365C; font-weight:800; font-size:15px; margin-bottom:5px;">GYM HOLIDAY</div>
            <div style="font-size: 13px; color: #ffffff;">
                <i class="fas fa-umbrella-beach" style="color: #A3AED0; margin-right: 5px;"></i>
                Reason: <b>${holidayDates[dateStr]}</b>
            </div>`;
    } else {
        statusHTML += `<div style="color: #A3AED0; font-size:12px; padding: 10px;">No records found.</div>`;
    }

    infoBox.innerHTML = statusHTML;
    infoBox.style.display = "block";
}

/**
 * Next/Prev Month Navigation
 */
window.changeMonth = function (dir, attendanceData, holidayDates) {
    currMonth += dir;
    if (currMonth < 0) {
        currMonth = 11;
        currYear--;
    } else if (currMonth > 11) {
        currMonth = 0;
        currYear++;
    }
    renderCalendar(currMonth, currYear, attendanceData, holidayDates);

    // Month badalne par purana info box chupa do
    const infoBox = document.getElementById("dateInfoBox");
    if (infoBox) infoBox.style.display = "none";
}