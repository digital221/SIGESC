// Flatpickr JS - Minimal Implementation
(function(global, factory) {
    if (typeof exports === 'object' && typeof module !== 'undefined') {
        module.exports = factory();
    } else if (typeof define === 'function' && define.amd) {
        define(factory);
    } else {
        global.flatpickr = factory();
    }
}(this, function() {
    'use strict';

    function Flatpickr(element, config) {
        this.element = element;
        this.config = Object.assign({
            dateFormat: 'Y-m-d',
            altInput: false,
            altFormat: 'F j, Y',
            allowInput: false,
            clickOpens: true,
            time_24hr: false,
            enableTime: false,
            noCalendar: false,
            mode: 'single',
            locale: 'default',
            onChange: [],
            onClose: [],
            onOpen: []
        }, config || {});

        this.isOpen = false;
        this.selectedDates = [];
        this.currentMonth = new Date().getMonth();
        this.currentYear = new Date().getFullYear();

        this.init();
    }

    Flatpickr.prototype.init = function() {
        // Create calendar container
        this.calendarContainer = document.createElement('div');
        this.calendarContainer.className = 'flatpickr-calendar';
        this.calendarContainer.style.display = 'none';

        // Add to body
        document.body.appendChild(this.calendarContainer);

        // Bind events
        this.bindEvents();

        // Set initial value if element has value
        if (this.element.value) {
            this.setDate(this.element.value, false);
        }
    };

    Flatpickr.prototype.bindEvents = function() {
        var self = this;

        if (this.config.clickOpens) {
            this.element.addEventListener('click', function() {
                self.open();
            });
        }

        this.element.addEventListener('focus', function() {
            if (self.config.clickOpens) {
                self.open();
            }
        });

        // Close on outside click
        document.addEventListener('click', function(e) {
            if (!self.calendarContainer.contains(e.target) && e.target !== self.element) {
                self.close();
            }
        });
    };

    Flatpickr.prototype.open = function() {
        if (this.isOpen) return;

        this.isOpen = true;
        this.calendarContainer.style.display = 'block';
        this.calendarContainer.classList.add('open');
        this.buildCalendar();
        this.positionCalendar();

        // Trigger onOpen callbacks
        this.config.onOpen.forEach(function(callback) {
            callback(this.selectedDates, this.element.value, this);
        }, this);
    };

    Flatpickr.prototype.close = function() {
        if (!this.isOpen) return;

        this.isOpen = false;
        this.calendarContainer.style.display = 'none';
        this.calendarContainer.classList.remove('open');

        // Trigger onClose callbacks
        this.config.onClose.forEach(function(callback) {
            callback(this.selectedDates, this.element.value, this);
        }, this);
    };

    Flatpickr.prototype.buildCalendar = function() {
        var html = '';

        // Month navigation
        html += '<div class="flatpickr-months">';
        html += '<button type="button" class="flatpickr-prev-month">‹</button>';
        html += '<div class="flatpickr-current-month">';
        html += this.getMonthName(this.currentMonth) + ' ' + this.currentYear;
        html += '</div>';
        html += '<button type="button" class="flatpickr-next-month">›</button>';
        html += '</div>';

        // Weekdays
        html += '<div class="flatpickr-weekdays">';
        var weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        weekdays.forEach(function(day) {
            html += '<div class="flatpickr-weekday">' + day + '</div>';
        });
        html += '</div>';

        // Days
        html += '<div class="flatpickr-days">';
        var daysInMonth = new Date(this.currentYear, this.currentMonth + 1, 0).getDate();
        var firstDay = new Date(this.currentYear, this.currentMonth, 1).getDay();

        // Empty cells for days before month starts
        for (var i = 0; i < firstDay; i++) {
            html += '<button type="button" class="flatpickr-day disabled"></button>';
        }

        // Days of the month
        for (var day = 1; day <= daysInMonth; day++) {
            var classes = 'flatpickr-day';
            var today = new Date();

            if (day === today.getDate() &&
                this.currentMonth === today.getMonth() &&
                this.currentYear === today.getFullYear()) {
                classes += ' today';
            }

            html += '<button type="button" class="' + classes + '" data-date="' + day + '">' + day + '</button>';
        }

        html += '</div>';

        this.calendarContainer.innerHTML = html;
        this.bindCalendarEvents();
    };

    Flatpickr.prototype.bindCalendarEvents = function() {
        var self = this;

        // Previous month
        this.calendarContainer.querySelector('.flatpickr-prev-month').addEventListener('click', function() {
            self.currentMonth--;
            if (self.currentMonth < 0) {
                self.currentMonth = 11;
                self.currentYear--;
            }
            self.buildCalendar();
        });

        // Next month
        this.calendarContainer.querySelector('.flatpickr-next-month').addEventListener('click', function() {
            self.currentMonth++;
            if (self.currentMonth > 11) {
                self.currentMonth = 0;
                self.currentYear++;
            }
            self.buildCalendar();
        });

        // Day selection
        var days = this.calendarContainer.querySelectorAll('.flatpickr-day:not(.disabled)');
        days.forEach(function(day) {
            day.addEventListener('click', function() {
                var date = parseInt(this.getAttribute('data-date'));
                self.selectDate(new Date(self.currentYear, self.currentMonth, date));
            });
        });
    };

    Flatpickr.prototype.selectDate = function(date) {
        this.selectedDates = [date];
        this.element.value = this.formatDate(date);

        // Update visual selection
        var days = this.calendarContainer.querySelectorAll('.flatpickr-day');
        days.forEach(function(day) {
            day.classList.remove('selected');
        });

        var selectedDay = this.calendarContainer.querySelector('[data-date="' + date.getDate() + '"]');
        if (selectedDay) {
            selectedDay.classList.add('selected');
        }

        // Trigger onChange callbacks
        this.config.onChange.forEach(function(callback) {
            callback(this.selectedDates, this.element.value, this);
        }, this);

        this.close();
    };

    Flatpickr.prototype.setDate = function(date, triggerChange) {
        if (typeof date === 'string') {
            date = new Date(date);
        }

        if (date instanceof Date && !isNaN(date)) {
            this.selectedDates = [date];
            this.element.value = this.formatDate(date);
            this.currentMonth = date.getMonth();
            this.currentYear = date.getFullYear();

            if (triggerChange !== false) {
                this.config.onChange.forEach(function(callback) {
                    callback(this.selectedDates, this.element.value, this);
                }, this);
            }
        }
    };

    Flatpickr.prototype.formatDate = function(date) {
        var year = date.getFullYear();
        var month = String(date.getMonth() + 1).padStart(2, '0');
        var day = String(date.getDate()).padStart(2, '0');

        return this.config.dateFormat
            .replace('Y', year)
            .replace('m', month)
            .replace('d', day);
    };

    Flatpickr.prototype.getMonthName = function(month) {
        var months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        return months[month];
    };

    Flatpickr.prototype.positionCalendar = function() {
        var rect = this.element.getBoundingClientRect();
        this.calendarContainer.style.position = 'absolute';
        this.calendarContainer.style.left = rect.left + 'px';
        this.calendarContainer.style.top = (rect.bottom + window.scrollY) + 'px';
    };

    Flatpickr.prototype.destroy = function() {
        if (this.calendarContainer && this.calendarContainer.parentNode) {
            this.calendarContainer.parentNode.removeChild(this.calendarContainer);
        }
    };

    // Main function
    function flatpickr(selector, config) {
        var elements = typeof selector === 'string' ?
            document.querySelectorAll(selector) :
            [selector];

        var instances = [];

        for (var i = 0; i < elements.length; i++) {
            if (elements[i]._flatpickr) {
                elements[i]._flatpickr.destroy();
            }

            var instance = new Flatpickr(elements[i], config);
            elements[i]._flatpickr = instance;
            instances.push(instance);
        }

        return instances.length === 1 ? instances[0] : instances;
    }

    // Expose Flatpickr constructor
    flatpickr.Flatpickr = Flatpickr;

    return flatpickr;
}));
