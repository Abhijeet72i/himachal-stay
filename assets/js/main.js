document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('.site-header');
    const updateHeader = () => {
        header?.classList.toggle('is-sticky', window.scrollY > 40);
        document.body.classList.toggle('button-blue-mode', window.scrollY > 80);
    };
    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    document.querySelectorAll('.login-btn, .customize-box a, .custom-box > a:not(.guider-contact-pill)').forEach((button) => {
        button.addEventListener('click', () => {
            document.body.classList.add('button-blue-mode');
            button.classList.add('is-clicked');
        });
    });
    document.querySelectorAll('.guider-contact-pill').forEach((button) => {
        button.addEventListener('click', () => {
            button.classList.add('is-clicked');
        });
    });

    document.querySelectorAll('[data-simple-location-select]').forEach((select) => {
        const button = select.querySelector('button');
        const label = select.querySelector('button span');
        const options = select.querySelectorAll('li');

        button?.addEventListener('click', () => {
            select.classList.toggle('open');
        });

        options.forEach((option) => {
            option.addEventListener('click', () => {
                options.forEach((item) => item.classList.remove('active'));
                if (!option.dataset.placeholder) {
                    option.classList.add('active');
                }
                if (label) label.textContent = option.textContent.trim();
                select.classList.remove('open');
            });
        });
    });

    document.addEventListener('click', (event) => {
        document.querySelectorAll('[data-simple-location-select].open').forEach((select) => {
            if (!select.contains(event.target)) select.classList.remove('open');
        });
    });


    if (window.AOS) {
        AOS.init({ duration: 750, easing: 'ease-out-cubic', once: true, offset: 70 });
    }

    const revealSelectors = [
        '.hero-copy',
        '.booking-card',
        '.section-title',
        '.offers-row img',
        '.clean-destination-card',
        '.service-three article',
        '.exact-package',
        '.quote-banner .container',
        '.custom-box',
        '.trusted',
        '.inspiration-grid article',
        '.testimonial-row article',
        '.stats-strip div'
    ];

    document.querySelectorAll(revealSelectors.join(',')).forEach((element, index) => {
        element.classList.add('reveal-ready');
        element.style.setProperty('--reveal-delay', `${Math.min((index % 4) * 80, 240)}ms`);
        if (!element.hasAttribute('data-aos')) {
            element.setAttribute('data-aos', 'fade-up');
            element.setAttribute('data-aos-delay', String(Math.min((index % 4) * 80, 240)));
        }
    });

    if (window.AOS) {
        AOS.refreshHard();
    }

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.14 });

    document.querySelectorAll('.reveal-ready').forEach((element) => revealObserver.observe(element));

    const bookingTabs = document.querySelectorAll('.booking-tabs li');
    const bookingForms = document.querySelectorAll('[data-booking-form]');
    bookingTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            bookingTabs.forEach((item) => item.classList.remove('active'));
            tab.classList.add('active');
            const key = tab.dataset.bookingTab || 'tours';
            const activeFormKey = ['hotels', 'experience', 'taxi'].includes(key) ? key : 'tours';
            bookingForms.forEach((form) => {
                const active = form.dataset.bookingForm === activeFormKey;
                form.hidden = !active;
                form.classList.toggle('active', active);
            });
            closeBookingSelects();
            dateField?.classList.remove('open');
            document.querySelectorAll('[data-hotel-date-open]').forEach((field) => field.classList.remove('open'));
            document.querySelector('[data-experience-date-open]')?.classList.remove('open');
            document.querySelector('[data-taxi-date-open]')?.classList.remove('open');
            document.querySelector('[data-guest-room]')?.classList.remove('open');
        });
    });

    const closeBookingSelects = (except = null) => {
        document.querySelectorAll('[data-booking-select].open').forEach((select) => {
            if (select !== except) {
                select.classList.remove('open');
                select.querySelector('.booking-field-trigger')?.setAttribute('aria-expanded', 'false');
            }
        });
    };

    document.querySelectorAll('[data-booking-select]').forEach((select) => {
        const trigger = select.querySelector('.booking-field-trigger');
        const label = select.querySelector('[data-booking-label]');
        const search = select.querySelector('[data-booking-search]');
        const options = select.querySelectorAll('[data-booking-option]');

        trigger?.addEventListener('click', (event) => {
            event.preventDefault();
            const willOpen = !select.classList.contains('open');
            closeBookingSelects(select);
            select.classList.toggle('open', willOpen);
            trigger.setAttribute('aria-expanded', String(willOpen));
            if (willOpen) search?.focus();
        });

        search?.addEventListener('input', () => {
            const value = search.value.trim().toLowerCase();
            options.forEach((option) => {
                option.hidden = !option.dataset.bookingOption.toLowerCase().includes(value);
            });
        });

        options.forEach((option) => {
            option.addEventListener('click', () => {
                options.forEach((item) => item.classList.remove('active'));
                option.classList.add('active');
                if (label) label.textContent = option.dataset.bookingOption;
                select.classList.remove('open');
                trigger?.setAttribute('aria-expanded', 'false');
            });
        });
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-booking-select]')) closeBookingSelects();
    });

    const experienceActivities = {
        Shimla: ['Reverse Bungee Jumping', 'Ziplining', 'Jungle Safari', 'Trekking & Camping', 'Zorbing', 'Skiing & Snowboarding', 'Ice Skating', 'ATV Rides'],
        Manali: ['River Rafting', 'Paragliding', 'Ziplining', 'Trekking & Camping', 'Zorbing', 'Skiing & Snowboarding', 'Aerial Thrills', 'ATV Rides', 'Motorcycling', 'Watersports & Angling'],
        Spiti: ['Trekking & Camping', 'Motorcycling', 'ATV Rides', 'Aerial Thrills'],
        Kinnaur: ['River Rafting', 'Trekking & Camping', 'Watersports & Angling', 'Motorcycling'],
        Dharamshala: ['Paragliding', 'Ziplining', 'Trekking & Camping', 'Jungle Safari', 'Aerial Thrills', 'ATV Rides', 'Motorcycling']
    };
    const experienceCategoryField = document.querySelector('.experience-category-field');
    const experienceCategoryLabel = experienceCategoryField?.querySelector('[data-booking-label]');
    const experienceCategoryList = document.querySelector('[data-experience-category-list]');
    const updateExperienceActivities = (destination) => {
        if (!experienceCategoryList || !experienceActivities[destination]) return;
        experienceCategoryList.innerHTML = '';
        if (experienceCategoryLabel) experienceCategoryLabel.textContent = 'Select';
        experienceActivities[destination].forEach((activity) => {
            const option = document.createElement('li');
            option.dataset.bookingOption = activity;
            option.textContent = activity;
            option.addEventListener('click', () => {
                experienceCategoryList.querySelectorAll('[data-booking-option]').forEach((item) => item.classList.remove('active'));
                option.classList.add('active');
                if (experienceCategoryLabel) experienceCategoryLabel.textContent = option.dataset.bookingOption;
                experienceCategoryField?.classList.remove('open');
                experienceCategoryField?.querySelector('.booking-field-trigger')?.setAttribute('aria-expanded', 'false');
            });
            experienceCategoryList.appendChild(option);
        });
    };

    document.querySelectorAll('[data-experience-destination-select] [data-booking-option]').forEach((option) => {
        option.addEventListener('click', () => updateExperienceActivities(option.dataset.bookingOption));
    });

    const dateInput = document.querySelector('[data-booking-date]');
    const dateLabel = document.querySelector('[data-booking-date-label]');
    const dayLabel = document.querySelector('[data-booking-day-label]');
    const dateField = document.querySelector('.booking-date-field');
    const calendar = document.querySelector('[data-booking-calendar]');
    const calendarTitle = document.querySelector('[data-calendar-title]');
    const calendarDays = document.querySelector('[data-calendar-days]');
    let selectedDate = dateInput?.value ? new Date(`${dateInput.value}T00:00:00`) : new Date(2026, 5, 17);
    let pendingDate = new Date(selectedDate);
    let visibleMonth = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), 1);

    const formatInputDate = (date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };

    const updateBookingDate = () => {
        if (!dateInput || !dateLabel || !dayLabel) return;
        dateInput.value = formatInputDate(selectedDate);
        dateLabel.textContent = selectedDate.toLocaleDateString('en-GB', { day: 'numeric', month: 'long' });
        dayLabel.textContent = `${selectedDate.toLocaleDateString('en-GB', { weekday: 'long' })} ${selectedDate.getFullYear()}`;
    };

    const renderCalendar = () => {
        if (!calendarTitle || !calendarDays) return;
        calendarTitle.textContent = visibleMonth.toLocaleDateString('en-GB', { month: 'short', year: 'numeric' });
        calendarDays.innerHTML = '';
        const year = visibleMonth.getFullYear();
        const month = visibleMonth.getMonth();
        const firstDay = new Date(year, month, 1);
        const startOffset = (firstDay.getDay() + 6) % 7;
        const startDate = new Date(year, month, 1 - startOffset);

        for (let index = 0; index < 42; index += 1) {
            const current = new Date(startDate);
            current.setDate(startDate.getDate() + index);
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = current.getDate();
            if (current.getMonth() !== month) button.classList.add('is-muted');
            if (formatInputDate(current) === formatInputDate(pendingDate)) button.classList.add('is-selected');
            button.addEventListener('click', (event) => {
                event.stopPropagation();
                pendingDate = current;
                visibleMonth = new Date(pendingDate.getFullYear(), pendingDate.getMonth(), 1);
                renderCalendar();
            });
            calendarDays.appendChild(button);
        }
    };

    dateField?.addEventListener('click', (event) => {
        if (event.target.closest('[data-booking-calendar]')) return;
        closeBookingSelects();
        pendingDate = new Date(selectedDate);
        visibleMonth = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), 1);
        dateField.classList.add('open');
        renderCalendar();
    });

    document.querySelector('[data-calendar-prev]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        visibleMonth.setMonth(visibleMonth.getMonth() - 1);
        renderCalendar();
    });

    document.querySelector('[data-calendar-next]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        visibleMonth.setMonth(visibleMonth.getMonth() + 1);
        renderCalendar();
    });

    document.querySelector('[data-calendar-cancel]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        pendingDate = new Date(selectedDate);
        dateField?.classList.remove('open');
    });

    document.querySelector('[data-calendar-apply]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        selectedDate = new Date(pendingDate);
        updateBookingDate();
        dateField?.classList.remove('open');
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('.booking-date-field')) dateField?.classList.remove('open');
    });

    updateBookingDate();
    renderCalendar();

    const experienceDateField = document.querySelector('[data-experience-date-open]');
    const experienceCalendar = document.querySelector('[data-experience-calendar]');
    const experienceCalendarTitle = document.querySelector('[data-experience-calendar-title]');
    const experienceCalendarDays = document.querySelector('[data-experience-calendar-days]');
    const experienceDateLabel = document.querySelector('[data-experience-date-label]');
    const experienceDayLabel = document.querySelector('[data-experience-day-label]');
    let experienceDate = new Date(2026, 5, 17);
    let experiencePendingDate = new Date(experienceDate);
    let experienceVisibleMonth = new Date(2026, 5, 1);

    const updateExperienceDate = () => {
        if (experienceDateLabel) experienceDateLabel.textContent = experienceDate.toLocaleDateString('en-GB', { day: 'numeric', month: 'long' });
        if (experienceDayLabel) experienceDayLabel.textContent = `${experienceDate.toLocaleDateString('en-GB', { weekday: 'long' })} ${experienceDate.getFullYear()}`;
    };

    const renderExperienceCalendar = () => {
        if (!experienceCalendarDays || !experienceCalendarTitle) return;
        experienceCalendarDays.innerHTML = '';
        experienceCalendarTitle.textContent = experienceVisibleMonth.toLocaleDateString('en-GB', { month: 'short', year: 'numeric' });
        const first = new Date(experienceVisibleMonth.getFullYear(), experienceVisibleMonth.getMonth(), 1);
        const startOffset = (first.getDay() + 6) % 7;
        const start = new Date(first.getFullYear(), first.getMonth(), 1 - startOffset);
        for (let index = 0; index < 42; index += 1) {
            const current = new Date(start);
            current.setDate(start.getDate() + index);
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = current.getDate();
            if (current.getMonth() !== experienceVisibleMonth.getMonth()) button.classList.add('is-muted');
            if (formatInputDate(current) === formatInputDate(experiencePendingDate)) button.classList.add('is-selected');
            button.addEventListener('click', (event) => {
                event.stopPropagation();
                experiencePendingDate = current;
                renderExperienceCalendar();
            });
            experienceCalendarDays.appendChild(button);
        }
    };

    experienceDateField?.addEventListener('click', (event) => {
        if (event.target.closest('[data-experience-calendar]')) return;
        closeBookingSelects();
        dateField?.classList.remove('open');
        document.querySelectorAll('[data-hotel-date-open]').forEach((field) => field.classList.remove('open'));
        document.querySelector('[data-guest-room]')?.classList.remove('open');
        experiencePendingDate = new Date(experienceDate);
        experienceVisibleMonth = new Date(experienceDate.getFullYear(), experienceDate.getMonth(), 1);
        experienceDateField.classList.add('open');
        renderExperienceCalendar();
    });

    document.querySelector('[data-experience-calendar-prev]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        experienceVisibleMonth.setMonth(experienceVisibleMonth.getMonth() - 1);
        renderExperienceCalendar();
    });

    document.querySelector('[data-experience-calendar-next]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        experienceVisibleMonth.setMonth(experienceVisibleMonth.getMonth() + 1);
        renderExperienceCalendar();
    });

    document.querySelector('[data-experience-calendar-cancel]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        experiencePendingDate = new Date(experienceDate);
        experienceDateField?.classList.remove('open');
    });

    document.querySelector('[data-experience-calendar-apply]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        experienceDate = new Date(experiencePendingDate);
        updateExperienceDate();
        experienceDateField?.classList.remove('open');
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-experience-date-open]')) experienceDateField?.classList.remove('open');
    });

    updateExperienceDate();
    renderExperienceCalendar();

    const taxiDateField = document.querySelector('[data-taxi-date-open]');
    const taxiCalendarTitle = document.querySelector('[data-taxi-calendar-title]');
    const taxiCalendarDays = document.querySelector('[data-taxi-calendar-days]');
    const taxiDateLabel = document.querySelector('[data-taxi-date-label]');
    const taxiDayLabel = document.querySelector('[data-taxi-day-label]');
    let taxiDate = new Date(2026, 5, 17);
    let taxiPendingDate = new Date(taxiDate);
    let taxiVisibleMonth = new Date(2026, 5, 1);

    const updateTaxiDate = () => {
        if (taxiDateLabel) taxiDateLabel.textContent = taxiDate.toLocaleDateString('en-GB', { day: 'numeric', month: 'long' });
        if (taxiDayLabel) taxiDayLabel.textContent = `${taxiDate.toLocaleDateString('en-GB', { weekday: 'long' })} ${taxiDate.getFullYear()}`;
    };

    const renderTaxiCalendar = () => {
        if (!taxiCalendarDays || !taxiCalendarTitle) return;
        taxiCalendarDays.innerHTML = '';
        taxiCalendarTitle.textContent = taxiVisibleMonth.toLocaleDateString('en-GB', { month: 'short', year: 'numeric' });
        const first = new Date(taxiVisibleMonth.getFullYear(), taxiVisibleMonth.getMonth(), 1);
        const startOffset = (first.getDay() + 6) % 7;
        const start = new Date(first.getFullYear(), first.getMonth(), 1 - startOffset);
        for (let index = 0; index < 42; index += 1) {
            const current = new Date(start);
            current.setDate(start.getDate() + index);
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = current.getDate();
            if (current.getMonth() !== taxiVisibleMonth.getMonth()) button.classList.add('is-muted');
            if (formatInputDate(current) === formatInputDate(taxiPendingDate)) button.classList.add('is-selected');
            button.addEventListener('click', (event) => {
                event.stopPropagation();
                taxiPendingDate = current;
                renderTaxiCalendar();
            });
            taxiCalendarDays.appendChild(button);
        }
    };

    taxiDateField?.addEventListener('click', (event) => {
        if (event.target.closest('[data-taxi-calendar]')) return;
        closeBookingSelects();
        dateField?.classList.remove('open');
        experienceDateField?.classList.remove('open');
        document.querySelectorAll('[data-hotel-date-open]').forEach((field) => field.classList.remove('open'));
        document.querySelector('[data-guest-room]')?.classList.remove('open');
        taxiPendingDate = new Date(taxiDate);
        taxiVisibleMonth = new Date(taxiDate.getFullYear(), taxiDate.getMonth(), 1);
        taxiDateField.classList.add('open');
        renderTaxiCalendar();
    });

    document.querySelector('[data-taxi-calendar-prev]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        taxiVisibleMonth.setMonth(taxiVisibleMonth.getMonth() - 1);
        renderTaxiCalendar();
    });

    document.querySelector('[data-taxi-calendar-next]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        taxiVisibleMonth.setMonth(taxiVisibleMonth.getMonth() + 1);
        renderTaxiCalendar();
    });

    document.querySelector('[data-taxi-calendar-cancel]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        taxiPendingDate = new Date(taxiDate);
        taxiDateField?.classList.remove('open');
    });

    document.querySelector('[data-taxi-calendar-apply]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        taxiDate = new Date(taxiPendingDate);
        updateTaxiDate();
        taxiDateField?.classList.remove('open');
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-taxi-date-open]')) taxiDateField?.classList.remove('open');
    });

    updateTaxiDate();
    renderTaxiCalendar();

    const hotelCalendar = document.querySelector('[data-hotel-calendar]');
    const hotelMonths = document.querySelector('[data-hotel-calendar-months]');
    const hotelRangeLabel = document.querySelector('[data-hotel-range-label]');
    const hotelCheckinLabel = document.querySelector('[data-hotel-checkin-label]');
    const hotelCheckoutLabel = document.querySelector('[data-hotel-checkout-label]');
    const hotelDateFields = document.querySelectorAll('[data-hotel-date-open]');
    const hotelCalendarField = hotelCalendar?.closest('[data-hotel-date-open]');
    let hotelStart = new Date(2026, 5, 18);
    let hotelEnd = new Date(2026, 5, 20);
    let hotelPendingStart = new Date(hotelStart);
    let hotelPendingEnd = new Date(hotelEnd);
    let hotelVisibleMonth = new Date(2026, 5, 1);
    let hotelSelectingStart = true;

    const shortHotelDate = (date) => `${String(date.getDate()).padStart(2, '0')}-${date.toLocaleDateString('en-GB', { month: 'short' })}-${date.getFullYear()}`;
    const setHotelLabels = () => {
        if (hotelCheckinLabel) hotelCheckinLabel.textContent = hotelStart.toLocaleDateString('en-GB', { day: 'numeric', month: 'long' });
        if (hotelCheckoutLabel) hotelCheckoutLabel.textContent = hotelEnd.toLocaleDateString('en-GB', { day: 'numeric', month: 'long' });
        if (hotelRangeLabel) hotelRangeLabel.textContent = `${shortHotelDate(hotelPendingStart)} - ${shortHotelDate(hotelPendingEnd)}`;
    };
    const renderHotelMonth = (monthDate) => {
        const wrap = document.createElement('div');
        wrap.className = 'hotel-calendar-month';
        const title = document.createElement('h5');
        title.textContent = monthDate.toLocaleDateString('en-GB', { month: 'short', year: 'numeric' });
        wrap.appendChild(title);
        const week = document.createElement('div');
        week.className = 'booking-calendar-week';
        ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'].forEach((day) => {
            const span = document.createElement('span');
            span.textContent = day;
            week.appendChild(span);
        });
        wrap.appendChild(week);
        const days = document.createElement('div');
        days.className = 'booking-calendar-days hotel-calendar-days';
        const first = new Date(monthDate.getFullYear(), monthDate.getMonth(), 1);
        const startOffset = (first.getDay() + 6) % 7;
        const start = new Date(first.getFullYear(), first.getMonth(), 1 - startOffset);
        for (let index = 0; index < 42; index += 1) {
            const current = new Date(start);
            current.setDate(start.getDate() + index);
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = current.getDate();
            if (current.getMonth() !== monthDate.getMonth()) button.classList.add('is-muted');
            const key = formatInputDate(current);
            if (key === formatInputDate(hotelPendingStart) || key === formatInputDate(hotelPendingEnd)) button.classList.add('is-selected');
            if (current > hotelPendingStart && current < hotelPendingEnd) button.classList.add('is-range');
            button.addEventListener('click', (event) => {
                event.stopPropagation();
                if (hotelSelectingStart) {
                    hotelPendingStart = current;
                    hotelPendingEnd = current;
                    hotelSelectingStart = false;
                } else {
                    if (current < hotelPendingStart) {
                        hotelPendingEnd = hotelPendingStart;
                        hotelPendingStart = current;
                    } else {
                        hotelPendingEnd = current;
                    }
                    hotelSelectingStart = true;
                }
                setHotelLabels();
                renderHotelCalendar();
            });
            days.appendChild(button);
        }
        wrap.appendChild(days);
        return wrap;
    };
    function renderHotelCalendar() {
        if (!hotelMonths) return;
        hotelMonths.innerHTML = '';
        hotelMonths.appendChild(renderHotelMonth(hotelVisibleMonth));
        hotelMonths.appendChild(renderHotelMonth(new Date(hotelVisibleMonth.getFullYear(), hotelVisibleMonth.getMonth() + 1, 1)));
    }
    hotelDateFields.forEach((field) => {
        field.addEventListener('click', (event) => {
            if (event.target.closest('[data-hotel-calendar]')) return;
            closeBookingSelects();
            dateField?.classList.remove('open');
            document.querySelector('.guest-room-field')?.classList.remove('open');
            hotelPendingStart = new Date(hotelStart);
            hotelPendingEnd = new Date(hotelEnd);
            hotelVisibleMonth = new Date(hotelStart.getFullYear(), hotelStart.getMonth(), 1);
            hotelSelectingStart = true;
            hotelDateFields.forEach((item) => {
                if (item !== hotelCalendarField) item.classList.remove('open');
            });
            hotelCalendarField?.classList.add('open');
            renderHotelCalendar();
            setHotelLabels();
        });
    });
    document.querySelector('[data-hotel-calendar-cancel]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        document.querySelectorAll('[data-hotel-date-open]').forEach((field) => field.classList.remove('open'));
    });
    document.querySelector('[data-hotel-calendar-apply]')?.addEventListener('click', (event) => {
        event.stopPropagation();
        hotelStart = new Date(hotelPendingStart);
        hotelEnd = new Date(hotelPendingEnd);
        setHotelLabels();
        document.querySelectorAll('[data-hotel-date-open]').forEach((field) => field.classList.remove('open'));
    });
    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-hotel-date-open]')) {
            document.querySelectorAll('[data-hotel-date-open]').forEach((field) => field.classList.remove('open'));
        }
    });
    setHotelLabels();
    renderHotelCalendar();

    const guestRoom = document.querySelector('[data-guest-room]');
    const guestTrigger = guestRoom?.querySelector('.booking-field-trigger');
    let adults = 1;
    let children = 0;
    const updateGuests = () => {
        const adultCount = document.querySelector('[data-adult-count]');
        const childCount = document.querySelector('[data-child-count]');
        const summary = document.querySelector('[data-guest-summary]');
        if (adultCount) adultCount.textContent = adults;
        if (childCount) childCount.textContent = children;
        if (summary) summary.textContent = `${adults} Adults, ${children} Child`;
    };
    guestTrigger?.addEventListener('click', (event) => {
        event.preventDefault();
        closeBookingSelects();
        dateField?.classList.remove('open');
        document.querySelectorAll('[data-hotel-date-open]').forEach((field) => field.classList.remove('open'));
        guestRoom.classList.toggle('open');
        guestTrigger.setAttribute('aria-expanded', String(guestRoom.classList.contains('open')));
    });
    document.querySelectorAll('[data-step]').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.stopPropagation();
            const dir = Number(button.dataset.dir || 1);
            if (button.dataset.step === 'adult') adults = Math.max(1, adults + dir);
            if (button.dataset.step === 'child') children = Math.max(0, children + dir);
            updateGuests();
        });
    });
    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-guest-room]')) guestRoom?.classList.remove('open');
    });
    updateGuests();

    const destinationTabs = document.querySelectorAll('[data-destination-tab]');
    const destinationPanels = document.querySelectorAll('[data-destination-panel]');
    destinationTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const key = tab.dataset.destinationTab;
            destinationTabs.forEach((item) => item.classList.remove('active'));
            destinationPanels.forEach((panel) => panel.classList.remove('active'));
            tab.classList.add('active');
            const activePanel = document.querySelector(`[data-destination-panel="${key}"]`);
            activePanel?.classList.add('active');
            setTimeout(() => {
                activePanel?.swiper?.update();
                activePanel?.swiper?.slideTo(0, 0);
            }, 0);
            if (window.AOS) AOS.refresh();
        });
    });

    const scrollToTarget = (selector) => {
        const target = document.querySelector(selector);
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    document.querySelector('.booking-form > button')?.addEventListener('click', () => scrollToTarget('#top-picks'));
    document.querySelectorAll('[data-scroll-target]').forEach((button) => {
        button.addEventListener('click', () => scrollToTarget(button.dataset.scrollTarget));
    });

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const href = link.getAttribute('href');
            if (!href || href === '#') {
                event.preventDefault();
                if (link.classList.contains('back-to-top')) {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
                return;
            }
            const target = document.querySelector(href);
            if (target) {
                event.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    document.querySelector('[data-dropdown-button]')?.addEventListener('click', (event) => {
        event.currentTarget.classList.toggle('is-open');
    });

    document.querySelector('[data-expand-itinerary]')?.addEventListener('click', (event) => {
        const details = document.querySelectorAll('.tour-itinerary details');
        const shouldOpen = Array.from(details).some((item) => !item.open);
        details.forEach((item) => {
            item.open = shouldOpen;
        });
        event.currentTarget.textContent = shouldOpen ? 'Collapse All -' : 'Expand All +';
    });

    if (document.querySelector('.hero-slider')) {
        new Swiper('.hero-slider', {
            loop: true,
            speed: 900,
            effect: 'fade',
            autoplay: { delay: 5200, disableOnInteraction: false },
            navigation: { nextEl: '.hero-next', prevEl: '.hero-prev' }
        });
    }

    if (document.querySelector('.offer-slider')) {
        new Swiper('.offer-slider', {
            loop: true,
            speed: 700,
            spaceBetween: 24,
            autoplay: { delay: 2400, disableOnInteraction: false },
            breakpoints: { 0: { slidesPerView: 1.15 }, 576: { slidesPerView: 2 }, 992: { slidesPerView: 3 }, 1200: { slidesPerView: 5 } }
        });
    }

    if (document.querySelector('.testimonial-slider')) {
        new Swiper('.testimonial-slider', {
            loop: true,
            speed: 700,
            spaceBetween: 24,
            autoplay: { delay: 3600, disableOnInteraction: false },
            breakpoints: { 0: { slidesPerView: 1 }, 768: { slidesPerView: 2 }, 1200: { slidesPerView: 3 } }
        });
    }

    if (document.querySelector('.weekend-trip-slider')) {
        new Swiper('.weekend-trip-slider', {
            loop: true,
            speed: 700,
            spaceBetween: 28,
            autoplay: { delay: 3200, disableOnInteraction: false },
            pagination: {
                el: '.weekend-trip-pagination',
                clickable: true
            },
            breakpoints: {
                0: { slidesPerView: 1 },
                768: { slidesPerView: 2 },
                1200: { slidesPerView: 3 }
            }
        });
    }

    document.querySelectorAll('.clean-destination-slider').forEach((slider) => {
        new Swiper(slider, {
            speed: 700,
            spaceBetween: 25,
            rewind: true,
            observer: true,
            observeParents: true,
            pagination: {
                el: slider.querySelector('.destination-pagination'),
                clickable: true
            },
            breakpoints: {
                0: { slidesPerView: 1.1, spaceBetween: 18 },
                576: { slidesPerView: 2, spaceBetween: 20 },
                992: { slidesPerView: 3, spaceBetween: 24 },
                1200: { slidesPerView: 4, spaceBetween: 25 }
            }
        });
    });

    const popup = document.getElementById('searchPopup');
    if (popup) {
        document.querySelectorAll('[data-search-open]').forEach((button) => button.addEventListener('click', () => popup.classList.add('active')));
        document.querySelectorAll('[data-search-close]').forEach((button) => button.addEventListener('click', () => popup.classList.remove('active')));
        popup.addEventListener('click', (event) => {
            if (event.target === popup) popup.classList.remove('active');
        });
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const contactMapElement = document.getElementById('contactMap');
    if (contactMapElement && window.L && contactMapElement.dataset.ready !== 'true') {
        contactMapElement.dataset.ready = 'true';
        const contactMap = L.map(contactMapElement, {
            scrollWheelZoom: false,
            zoomControl: true
        }).setView([31.1048, 77.1734], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(contactMap);

        L.marker([31.1048, 77.1734]).addTo(contactMap).bindPopup('<strong>Himachal Stay</strong><br>Shimla, Himachal Pradesh').openPopup();
        setTimeout(() => contactMap.invalidateSize(), 250);
    }

    document.querySelectorAll('.tour-route-map').forEach((mapElement) => {
        if (!window.L || mapElement.dataset.ready === 'true') return;

        let route = [];
        try {
            route = JSON.parse(mapElement.dataset.route || '[]');
        } catch (error) {
            route = [];
        }
        if (!route.length) return;

        mapElement.dataset.ready = 'true';
        const map = L.map(mapElement, {
            scrollWheelZoom: false,
            zoomControl: true
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const latLngs = route.map((point) => [point[1], point[2]]);
        const line = L.polyline(latLngs, {
            color: '#1f83f8',
            weight: 4,
            opacity: 0.9
        }).addTo(map);

        route.forEach((point, index) => {
            const marker = L.divIcon({
                className: '',
                html: `<span class="route-marker ${index === 0 ? 'start-marker' : ''}">${index + 1}</span>`,
                iconSize: [26, 26],
                iconAnchor: [13, 13]
            });
            L.marker([point[1], point[2]], { icon: marker }).addTo(map).bindPopup(`<strong>${point[0]}</strong>`);
        });

        map.fitBounds(line.getBounds(), { padding: [28, 28] });
        setTimeout(() => map.invalidateSize(), 250);
    });
});
document.addEventListener('DOMContentLoaded', () => {
  const storyFilterButtons = document.querySelectorAll('[data-story-filter]');
  const storyCards = document.querySelectorAll('[data-story-category]');

  if (!storyFilterButtons.length || !storyCards.length) {
    return;
  }

  storyFilterButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const selectedFilter = button.getAttribute('data-story-filter');

      storyFilterButtons.forEach((item) => {
        item.classList.toggle('active', item === button);
      });

      storyCards.forEach((card) => {
        const matchesFilter = selectedFilter === 'All' || card.getAttribute('data-story-category') === selectedFilter;
        card.classList.toggle('is-hidden', !matchesFilter);
      });
    });
  });
});
