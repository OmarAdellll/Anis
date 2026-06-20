let currentDisplayDate = new Date();
let currentPetId = null;
let petEvents = [];

function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview-image');
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
}

function openProfile(name, img, age, breed, petId) {
    currentPetId = petId;
    document.getElementById('dynamic-name').innerText = name + " — Profile & Schedule";
    document.getElementById('dynamic-img').src = img;
    document.getElementById('dynamic-age').innerText = age;
    document.getElementById('dynamic-breed').innerText = breed;
    document.getElementById('current-pet-id').value = petId;
    document.getElementById('addEventForm').action = `/mypets/${petId}/events`;

    currentDisplayDate = new Date();
    petEvents = [];
    renderCalendar();

    document.getElementById('main-pets-view').style.display = 'none';
    document.getElementById('pet-profile-view').style.display = 'block';
    window.scrollTo(0, 0);
}

function closeProfile() {
    document.getElementById('pet-profile-view').style.display = 'none';
    document.getElementById('main-pets-view').style.display = 'block';
    window.scrollTo(0, 0);
}

function changeMonth(direction) {
    currentDisplayDate.setMonth(currentDisplayDate.getMonth() + direction);
    renderCalendar();
}

function renderCalendar() {
    const monthNames = ["January","February","March","April","May","June","July","August","September","October","November","December"];
    const month = currentDisplayDate.getMonth();
    const year = currentDisplayDate.getFullYear();

    document.getElementById('cal-month-year').innerText = `${monthNames[month]} ${year}`;

    const tbody = document.getElementById('calendar-body');
    tbody.innerHTML = "";

    const today = new Date();
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    let startDay = (firstDay === 0) ? 6 : firstDay - 1;

    let date = 1;
    for (let i = 0; i < 6; i++) {
        let row = document.createElement("tr");
        for (let j = 0; j < 7; j++) {
            let cell = document.createElement("td");
            if (i === 0 && j < startDay) {
                cell.innerText = "";
            } else if (date > daysInMonth) {
                cell.innerText = "";
            } else {
                cell.innerText = date;

                if (date === today.getDate() &&
                    month === today.getMonth() &&
                    year === today.getFullYear()) {
                    cell.style.cssText = "background:#FF7F50; color:white; border-radius:50%; font-weight:bold;";
                }

                if (petEvents.includes(date + '-' + (month+1) + '-' + year)) {
                    const dot = document.createElement('span');
                    dot.style.cssText = "position:absolute; bottom:2px; left:50%; transform:translateX(-50%); width:5px; height:5px; background:#FF7F50; border-radius:50%; display:block;";
                    cell.style.position = "relative";
                    cell.appendChild(dot);
                }
                date++;
            }
            cell.style.textAlign = "center";
            cell.style.padding = "8px";
            cell.style.fontSize = "0.9rem";
            row.appendChild(cell);
        }
        tbody.appendChild(row);
        if (date > daysInMonth) break;
    }
}