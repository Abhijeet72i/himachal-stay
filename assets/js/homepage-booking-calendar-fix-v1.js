(function(){
  'use strict';
  function pad(value){ return String(value).padStart(2, '0'); }
  function iso(date){ return date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate()); }
  function startOfDay(date){ return new Date(date.getFullYear(), date.getMonth(), date.getDate()); }
  function addDays(date, days){ var next = new Date(date); next.setDate(next.getDate() + days); return next; }
  function parseISO(value){ var parsed = new Date((value || '') + 'T00:00:00'); return Number.isNaN(parsed.getTime()) ? null : parsed; }
  function prettyDate(date){ return date.toLocaleDateString('en-GB', {day:'numeric', month:'long'}); }
  function prettyDay(date){ return date.toLocaleDateString('en-GB', {weekday:'long'}) + ' ' + date.getFullYear(); }
  function today(){ return startOfDay(new Date()); }
  function openNativePicker(input){ if (!input) return; try { input.focus({preventScroll:true}); } catch (_) { input.focus(); } if (typeof input.showPicker === 'function') { try { input.showPicker(); } catch (_) {} } }
  function closeOldCalendars(){ document.querySelectorAll('.booking-date-field.open,.taxi-date-field.open,.experience-date-field.open,.hotel-date-field.open').forEach(function(field){ field.classList.remove('open'); }); }
  function makeInput(field, name, fallbackDate, role){
    if (!field) return null;
    var input = field.querySelector('input.hs-home-live-date') || field.querySelector('input[type= date]');
    if (!input) { input = document.createElement('input'); input.type = 'date'; field.appendChild(input); }
    input.type = 'date';
    input.classList.add('hs-home-live-date', 'live-date-input', 'hs-calendar-ready');
    input.name = name;
    input.dataset.hsLiveCalendar = role || 'primary';
    input.min = iso(today());
    input.max = iso(addDays(today(), 730));
    input.autocomplete = 'off';
    input.disabled = false;
    input.readOnly = false;
    var current = parseISO(input.value);
    input.value = current && current >= today() ? iso(current) : iso(fallbackDate);
    return input;
  }
  function bindOpen(field, input){
    if (!field || !input || field.dataset.hsLiveBound === 'yes') return;
    field.dataset.hsLiveBound = 'yes';
    ['pointerdown','mousedown','click'].forEach(function(type){
      field.addEventListener(type, function(event){
        if (event.target.closest('.booking-dropdown,.guest-room-dropdown')) return;
        closeOldCalendars();
        if (event.target === input) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        openNativePicker(input);
      }, true);
    });
    input.addEventListener('click', function(event){ event.stopPropagation(); closeOldCalendars(); }, true);
  }
  function bindSingle(fieldSelector, labelSelector, daySelector, name, offsetDays){
    var field = document.querySelector(fieldSelector);
    if (!field) return;
    var input = makeInput(field, name, addDays(today(), offsetDays), 'single');
    var label = document.querySelector(labelSelector);
    var day = document.querySelector(daySelector);
    if (!input) return;
    function update(){
      var date = parseISO(input.value) || addDays(today(), offsetDays);
      if (label) label.textContent = prettyDate(date);
      if (day) day.textContent = prettyDay(date);
      closeOldCalendars();
    }
    input.addEventListener('input', update);
    input.addEventListener('change', update);
    bindOpen(field, input);
    update();
  }
  function bindHotel(){
    var fields = Array.prototype.slice.call(document.querySelectorAll('[data-hotel-date-open]'));
    if (fields.length < 2) return;
    var checkin = makeInput(fields[0], 'check_in', addDays(today(), 1), 'checkin');
    var checkout = makeInput(fields[1], 'check_out', addDays(today(), 3), 'checkout');
    var checkinLabel = document.querySelector('[data-hotel-checkin-label]');
    var checkoutLabel = document.querySelector('[data-hotel-checkout-label]');
    var rangeLabel = document.querySelector('[data-hotel-range-label]');
    if (!checkin || !checkout) return;
    function update(){
      var start = parseISO(checkin.value) || addDays(today(), 1);
      var end = parseISO(checkout.value) || addDays(start, 2);
      checkout.min = iso(addDays(start, 1));
      if (end <= start) { end = addDays(start, 1); checkout.value = iso(end); }
      if (checkinLabel) checkinLabel.textContent = prettyDate(start);
      if (checkoutLabel) checkoutLabel.textContent = prettyDate(end);
      if (rangeLabel) rangeLabel.textContent = prettyDate(start) + ' - ' + prettyDate(end);
      closeOldCalendars();
    }
    checkin.addEventListener('input', update);
    checkin.addEventListener('change', update);
    checkout.addEventListener('input', update);
    checkout.addEventListener('change', update);
    bindOpen(fields[0], checkin);
    bindOpen(fields[1], checkout);
    update();
  }
  function boot(){
    var shell = document.querySelector('.booking-shell');
    if (!shell) return;
    document.documentElement.classList.add('hs-home-live-calendar-ready');
    shell.classList.add('hs-home-live-calendar-ready');
    bindSingle('.booking-date-field', '[data-booking-date-label]', '[data-booking-day-label]', 'travel_date', 1);
    bindSingle('[data-taxi-date-open]', '[data-taxi-date-label]', '[data-taxi-day-label]', 'travel_date', 1);
    bindSingle('[data-experience-date-open]', '[data-experience-date-label]', '[data-experience-day-label]', 'travel_date', 1);
    bindHotel();
    closeOldCalendars();
    document.addEventListener('click', function(event){ if (!event.target.closest('.booking-shell .booking-field')) closeOldCalendars(); }, true);
  }
  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', boot, {once:true}); } else { boot(); }
})();
