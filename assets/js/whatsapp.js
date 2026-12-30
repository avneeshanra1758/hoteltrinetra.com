/**
 * Hotel Trinetra — WhatsApp enquiry helpers
 */
(function () {
  "use strict";

  var cfg = window.HOTEL_TRINETRA || {};
  var WA_NUMBER = String(cfg.whatsapp || "919816825803").replace(/\D/g, "");
  var HOTEL = cfg.hotelName || "Hotel Trinetra";

  function openWhatsApp(message) {
    var url =
      "https://wa.me/" +
      WA_NUMBER +
      (message ? "?text=" + encodeURIComponent(message) : "");
    window.open(url, "_blank", "noopener,noreferrer");
    return url;
  }

  function defaultEnquiryMessage(extra) {
    var lines = [
      "Hello " + HOTEL + ",",
      "",
      "I would like to enquire about a room booking.",
    ];
    if (extra) {
      lines.push("", extra);
    }
    lines.push(
      "",
      "Please share the available room options and booking details.",
      "",
      "Thank you."
    );
    return lines.join("\n");
  }

  function roomEnquiryMessage(roomTitle) {
    return defaultEnquiryMessage(
      roomTitle ? "Room Preference: " + roomTitle : ""
    );
  }

  function formatFormMessage(data) {
    return [
      "Hello " + HOTEL + ",",
      "",
      "I would like to enquire about a room booking.",
      "",
      "Name: " + (data.name || ""),
      "Phone: " + (data.phone || ""),
      "Check-in: " + (data.checkin || ""),
      "Check-out: " + (data.checkout || ""),
      "Guests: " + (data.guests || ""),
      "Room Preference: " + (data.room || "No preference"),
      "Message: " + (data.message || "—"),
      "",
      "Please share the available room options and booking details.",
      "",
      "Thank you.",
    ].join("\n");
  }

  function digitsOnly(value) {
    return String(value || "").replace(/\D/g, "");
  }

  function validateEnquiryForm(form) {
    var errors = {};
    var name = (form.name.value || "").trim();
    var phone = (form.phone.value || "").trim();
    var checkin = form.checkin.value;
    var checkout = form.checkout.value;
    var guests = parseInt(form.guests.value, 10);

    if (!name || name.length < 2) {
      errors.name = "Please enter your full name.";
    }

    var phoneDigits = digitsOnly(phone);
    if (phoneDigits.length < 10) {
      errors.phone = "Please enter a valid phone number (at least 10 digits).";
    }

    if (!checkin) {
      errors.checkin = "Please select a check-in date.";
    }

    if (!checkout) {
      errors.checkout = "Please select a check-out date.";
    }

    if (checkin && checkout) {
      var inDate = new Date(checkin + "T00:00:00");
      var outDate = new Date(checkout + "T00:00:00");
      if (!(outDate > inDate)) {
        errors.checkout = "Check-out must be later than check-in.";
      }
    }

    if (!guests || guests < 1 || guests > 20) {
      errors.guests = "Please enter number of guests between 1 and 20.";
    }

    return errors;
  }

  function clearErrors(form) {
    form.querySelectorAll(".field-error").forEach(function (el) {
      el.hidden = true;
      el.textContent = "";
    });
    form.querySelectorAll(".is-invalid").forEach(function (el) {
      el.classList.remove("is-invalid");
    });
  }

  function showErrors(form, errors) {
    Object.keys(errors).forEach(function (key) {
      var input = form.elements[key];
      var err = form.querySelector('[data-error-for="' + key + '"]');
      if (input) input.classList.add("is-invalid");
      if (err) {
        err.textContent = errors[key];
        err.hidden = false;
      }
    });
  }

  function setMinDates(form) {
    var today = new Date();
    var yyyy = today.getFullYear();
    var mm = String(today.getMonth() + 1).padStart(2, "0");
    var dd = String(today.getDate()).padStart(2, "0");
    var min = yyyy + "-" + mm + "-" + dd;
    if (form.checkin) form.checkin.min = min;
    if (form.checkout) form.checkout.min = min;

    if (form.checkin && form.checkout) {
      form.checkin.addEventListener("change", function () {
        if (form.checkin.value) {
          var d = new Date(form.checkin.value + "T00:00:00");
          d.setDate(d.getDate() + 1);
          var next =
            d.getFullYear() +
            "-" +
            String(d.getMonth() + 1).padStart(2, "0") +
            "-" +
            String(d.getDate()).padStart(2, "0");
          form.checkout.min = next;
          if (form.checkout.value && form.checkout.value <= form.checkin.value) {
            form.checkout.value = next;
          }
        }
      });
    }
  }

  function bindForms() {
    document.querySelectorAll("[data-whatsapp-form]").forEach(function (form) {
      setMinDates(form);
      form.addEventListener("submit", function (e) {
        e.preventDefault();
        clearErrors(form);
        var status = form.querySelector("[data-form-status]");
        if (status) {
          status.hidden = true;
          status.classList.remove("is-error");
        }

        var errors = validateEnquiryForm(form);
        if (Object.keys(errors).length) {
          showErrors(form, errors);
          if (status) {
            status.textContent = "Please fix the highlighted fields and try again.";
            status.classList.add("is-error");
            status.hidden = false;
          }
          return;
        }

        var data = {
          name: form.name.value.trim(),
          phone: form.phone.value.trim(),
          checkin: form.checkin.value,
          checkout: form.checkout.value,
          guests: form.guests.value,
          room: form.room ? form.room.value : "",
          message: form.message ? form.message.value.trim() : "",
        };

        openWhatsApp(formatFormMessage(data));

        if (status) {
          status.textContent =
            "WhatsApp is opening with your enquiry. Please tap Send in WhatsApp to contact the hotel. This does not confirm a booking.";
          status.hidden = false;
        }
      });
    });
  }

  function bindRoomButtons() {
    document.querySelectorAll("[data-wa-room]").forEach(function (btn) {
      btn.addEventListener("click", function (e) {
        e.preventDefault();
        openWhatsApp(roomEnquiryMessage(btn.getAttribute("data-wa-room") || ""));
      });
    });
  }

  window.TrinetraWhatsApp = {
    open: openWhatsApp,
    defaultMessage: defaultEnquiryMessage,
    roomMessage: roomEnquiryMessage,
    formatFormMessage: formatFormMessage,
  };

  document.addEventListener("DOMContentLoaded", function () {
    bindForms();
    bindRoomButtons();
  });
})();
