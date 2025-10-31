document.addEventListener('DOMContentLoaded', function () {
  const calendarEl = document.getElementById('calendar');
  let bookings = {};

  fetch('api/get-bookings.php')
    .then(res => res.json())
    .then(data => {
      bookings = data;

      const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: ''
        },
        dateClick: function (info) {
          const date = info.dateStr;
          const booking = bookings[date] || { morning: 'available', evening: 'available' };
          const modalBody = document.getElementById('modalBody');
          modalBody.innerHTML = `
            <p><strong>Date:</strong> ${date}</p>
            <p><strong>Morning:</strong> ${booking.morning === 'booked' ? '❌ Booked' : '✅ Available'}</p>
            <p><strong>Evening:</strong> ${booking.evening === 'booked' ? '❌ Booked' : '✅ Available'}</p>
          `;
          const bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
          bookingModal.show();
        },
        dayCellDidMount: function (info) {
          const dateStr = info.date.toISOString().split('T')[0];
          const booking = bookings[dateStr];
          if (booking) {
            let summary = '';
            summary += `<div class="booking-info ${booking.morning === 'booked' ? 'text-danger' : 'text-success'}">Morning: ${booking.morning}</div>`;
            summary += `<div class="booking-info ${booking.evening === 'booked' ? 'text-danger' : 'text-success'}">Evening: ${booking.evening}</div>`;
            info.el.innerHTML += summary;
          }
        }
      });

      calendar.render();
    });
});
