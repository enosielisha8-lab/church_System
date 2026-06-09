document.addEventListener("DOMContentLoaded", function () {

    fetch("dashboard_data.php")
    .then(res => res.json())
    .then(data => {
        document.getElementById("membersCount").innerText = data.members;
        document.getElementById("donationsCount").innerText = data.donations + " TZS";
        document.getElementById("servicesCount").innerText = data.services;
        document.getElementById("attendanceCount").innerText = data.attendance;
    });

    fetch("fetch_events.php")
    .then(res => res.json())
    .then(events => {
        let html = "";
        events.forEach(e => {
            html += `<li>${e.event_name} - ${e.event_date}</li>`;
        });
        document.getElementById("eventsList").innerHTML = html;
    });

});