// Create a formatter for Manila time
const formatter = new Intl.DateTimeFormat('en-PH', {
    timeZone: 'Asia/Manila',
    year: 'numeric',
    month: 'long',
    day: '2-digit'
});

// Get today's date in Manila
const parts = formatter.formatToParts(new Date());

// Get elements
const monthEl = document.getElementById("calendar-month");
const dateEl = document.getElementById("calendar-date");
const yearEl = document.getElementById("calendar-year");

// Fill elements with Manila date
monthEl.textContent = parts.find(p => p.type === 'month').value;
dateEl.textContent = parts.find(p => p.type === 'day').value;
yearEl.textContent = parts.find(p => p.type === 'year').value;
