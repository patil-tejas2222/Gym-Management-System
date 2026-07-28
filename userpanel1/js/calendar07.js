document.addEventListener("DOMContentLoaded", function () {

    const monthNames = [
        "January","February","March","April","May","June",
        "July","August","September","October","November","December"
    ];

    let today = new Date();
    let selectedDate = new Date(today);
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();
    let holidays = {};

    const leftMonthEl = document.querySelector(".left-month");
    const dayEl = document.querySelector(".head-day");
    const noteEl = document.querySelector(".calendar-note");
    const centerMonthEl = document.querySelector(".center-month");
    const tbody = document.querySelector("#calendar-body tbody");

    /* LOAD HOLIDAYS */
    fetch("get_holidays.php")
        .then(res => res.json())
        .then(data => {
            holidays = data || {};
            render();
        });

    document.getElementById("prev").addEventListener("click", () => {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        render();
    });

    document.getElementById("next").addEventListener("click", () => {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        render();
    });

    document.getElementById("reset").addEventListener("click", () => {
        selectedDate = new Date();
        currentMonth = selectedDate.getMonth();
        currentYear = selectedDate.getFullYear();
        render();
    });

    function render(){
        drawCalendar(currentYear, currentMonth);
        updateLeft(selectedDate);
    }

    function drawCalendar(year, month){
        tbody.innerHTML = "";
        centerMonthEl.innerText = `${monthNames[month]} - ${year}`;

        let firstDay = new Date(year, month, 1).getDay();
        let daysInMonth = new Date(year, month + 1, 0).getDate();
        let date = 1;

        for(let i=0;i<6;i++){
            let row = document.createElement("tr");

            for(let j=0;j<7;j++){
                let cell = document.createElement("td");

                if(i===0 && j<firstDay || date>daysInMonth){
                    cell.classList.add("disabled");
                }else{
                    let d = date;
                    let key = formatKey(year, month, d);
                    cell.innerText = d;

                    if(j===0) cell.classList.add("sunday");
                    if(holidays[key]) cell.classList.add("holiday");

                    if(
                        d===selectedDate.getDate() &&
                        month===selectedDate.getMonth() &&
                        year===selectedDate.getFullYear()
                    ){
                        cell.classList.add("today");
                    }

                    cell.addEventListener("click", () => {
                        selectedDate = new Date(year, month, d);
                        render();
                    });

                    date++;
                }

                row.appendChild(cell);
            }
            tbody.appendChild(row);
        }
    }

    function updateLeft(d){
        let key = formatKey(d.getFullYear(), d.getMonth(), d.getDate());

        leftMonthEl.innerText = `${monthNames[d.getMonth()]} - ${d.getFullYear()}`;
        dayEl.innerText = d.getDate();

        if(holidays[key]){
            noteEl.innerText = `Note: Holiday – ${holidays[key]}`;
            noteEl.style.color = "red";
        }else if(d.getDay()===0){
            noteEl.innerText = "Note: Sunday Holiday";
            noteEl.style.color = "red";
        }else{
            noteEl.innerText = "Note: Working Day";
            noteEl.style.color = "green";
        }
    }

    function formatKey(y,m,d){
        return `${y}-${String(m+1).padStart(2,"0")}-${String(d).padStart(2,"0")}`;
    }

});
