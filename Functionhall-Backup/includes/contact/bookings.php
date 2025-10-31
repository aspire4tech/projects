<section class="bookings-section padding second-bg">
    <div class="container">
        <div class="heading-container">
            <h2 class="heading">Booking Calendar</h2>
        </div>

        <div class="calendar-container">
            <div id="calendar"></div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            contentHeight: "auto",
            width: 500,
            expandRows: true,
            fixedWeekCount: false,
            events: [
                {
                    title: "सुबह बुक",
                    start: "2025-08-24",
                    color: "red",       // event background
                    textColor: "white"  // event text color
                },
                {
                    title: "शाम बुक",
                    start: "2025-08-11",
                    color: "green",
                    textColor: "white"
                },
                {
                    title: "शाम बुक",
                    start: "2025-08-24",
                    color: "green",
                    textColor: "white"
                }
            ]
        });
        calendar.render();
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>