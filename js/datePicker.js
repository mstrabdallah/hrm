flatpickr(".datePickerBasic", {
  dateFormat: "d/m/Y",
});

flatpickr(".time-pickable", {
  enableTime: true,
  noCalendar: true,
  dateFormat: "H:i",
  time_24hr: false,
});

flatpickr(".datePickerMonth", {
  plugins: [
    new monthSelectPlugin({
      shorthand: true, //defaults to false
      dateFormat: "M Y", //defaults to "F Y"
    }),
  ],
});
