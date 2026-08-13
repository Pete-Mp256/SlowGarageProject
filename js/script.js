/* ==========================================================
   TORQUE Garage — Client-side interactivity & validation
   ========================================================== */

document.addEventListener("DOMContentLoaded", () => {
    initPasswordToggles();
    initPasswordStrength();
    initNotesCounter();
    initRegisterValidation();
    initLoginValidation();
    initBookingValidation();
    flashSessionToast();
});

/* ---------- Helpers ---------- */

function showToast(message, isError = false) {
    const toast = document.getElementById("toast");
    if (!toast) return;
    toast.textContent = message;
    toast.style.borderLeftColor = isError ? "var(--danger)" : "var(--amber)";
    toast.classList.add("show");
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => toast.classList.remove("show"), 3500);
}

function setFieldState(fieldId, valid, message = "") {
    const field = document.getElementById(fieldId);
    if (!field) return;
    const msg = field.querySelector(".error-msg");
    field.classList.remove("valid", "invalid");
    if (message === "") {
        field.classList.add("valid");
        if (msg) msg.textContent = "";
    } else if (valid === false) {
        field.classList.add("invalid");
        if (msg) msg.textContent = message;
    }
}

function clearFieldState(fieldId) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    field.classList.remove("valid", "invalid");
    const msg = field.querySelector(".error-msg");
    if (msg) msg.textContent = "";
}

/* If PHP put a booking success/error message on the page (dashboard),
   pop it as a toast too, for a nicer confirmation moment. */
function flashSessionToast() {
    const successAlert = document.querySelector(".alert-success");
    const errorAlert = document.querySelector(".alert-error");
    if (successAlert) showToast(successAlert.textContent.replace("✓", "").trim());
    else if (errorAlert) showToast(errorAlert.textContent.replace("⚠", "").trim(), true);
}

/* ---------- Show / Hide password ---------- */
function initPasswordToggles() {
    document.querySelectorAll(".password-toggle").forEach(btn => {
        btn.addEventListener("click", () => {
            const input = document.getElementById(btn.dataset.target);
            if (!input) return;
            const isHidden = input.type === "password";
            input.type = isHidden ? "text" : "password";
            btn.textContent = isHidden ? "Hide" : "Show";
        });
    });
}

/* ---------- Password strength meter ---------- */
function initPasswordStrength() {
    const pw = document.getElementById("password");
    const meter = document.querySelector(".strength-meter");
    if (!pw || !meter) return;

    const bars = meter.querySelectorAll("span");
    pw.addEventListener("input", () => {
        const score = passwordScore(pw.value);
        const colors = ["#D65A4A", "#E8862B", "#F5A855", "#4C9A6A"];
        bars.forEach((bar, i) => {
            bar.style.background = i < score ? colors[score - 1] : "var(--border)";
        });
    });
}

function passwordScore(value) {
    let score = 0;
    if (value.length >= 6) score++;
    if (/[A-Z]/.test(value) && /[a-z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;
    return Math.min(score, 4);
}

/* ---------- Notes character counter ---------- */
function initNotesCounter() {
    const notes = document.getElementById("notes");
    const counter = document.getElementById("notes-counter");
    if (!notes || !counter) return;
    notes.addEventListener("input", () => {
        counter.textContent = `${notes.value.length} / 255`;
    });
}

/* ---------- Shared validators ---------- */
const isEmail = v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
const isPhone = v => /^[0-9+ ]{7,15}$/.test(v);

/* ==========================================================
   REGISTER FORM VALIDATION
   ========================================================== */
function initRegisterValidation() {
    const form = document.getElementById("registerForm");
    if (!form) return;

    const fullName = document.getElementById("full_name");
    const email    = document.getElementById("email");
    const phone    = document.getElementById("phone");
    const password = document.getElementById("password");
    const confirm  = document.getElementById("confirm_password");

    fullName.addEventListener("input", () => validateFullName(fullName));
    email.addEventListener("input", () => validateEmailField(email));
    phone.addEventListener("input", () => validatePhoneField(phone));
    password.addEventListener("input", () => {
        validatePasswordField(password);
        if (confirm.value) validateConfirmField(password, confirm);
    });
    confirm.addEventListener("input", () => validateConfirmField(password, confirm));

    form.addEventListener("submit", (e) => {
        const validName    = validateFullName(fullName);
        const validEmail   = validateEmailField(email);
        const validPhone   = validatePhoneField(phone);
        const validPass    = validatePasswordField(password);
        const validConfirm = validateConfirmField(password, confirm);

        if (!(validName && validEmail && validPhone && validPass && validConfirm)) {
            e.preventDefault();
            showToast("Please fix the highlighted fields.", true);
        }
    });
}

function validateFullName(field) {
    const ok = field.value.trim().length >= 3;
    setFieldState("field-full_name", ok, ok ? "" : "Enter your full name (min 3 characters).");
    return ok;
}
function validateEmailField(field) {
    const ok = isEmail(field.value.trim());
    setFieldState("field-email", ok, ok ? "" : "Enter a valid email address.");
    return ok;
}
function validatePhoneField(field) {
    const ok = isPhone(field.value.trim());
    setFieldState("field-phone", ok, ok ? "" : "Enter a valid phone number.");
    return ok;
}
function validatePasswordField(field) {
    const ok = field.value.length >= 6;
    setFieldState("field-password", ok, ok ? "" : "Password must be at least 6 characters.");
    return ok;
}
function validateConfirmField(password, confirm) {
    const ok = confirm.value.length > 0 && confirm.value === password.value;
    setFieldState("field-confirm_password", ok, ok ? "" : "Passwords do not match.");
    return ok;
}

/* ==========================================================
   LOGIN FORM VALIDATION
   ========================================================== */
function initLoginValidation() {
    const form = document.getElementById("loginForm");
    if (!form) return;

    const email    = document.getElementById("email");
    const password = document.getElementById("password");

    email.addEventListener("input", () => validateEmailField(email));
    password.addEventListener("input", () => {
        const ok = password.value.length > 0;
        setFieldState("field-password", ok, ok ? "" : "Password is required.");
    });

    form.addEventListener("submit", (e) => {
        const validEmail = validateEmailField(email);
        const validPass  = password.value.length > 0;
        setFieldState("field-password", validPass, validPass ? "" : "Password is required.");

        if (!(validEmail && validPass)) {
            e.preventDefault();
            showToast("Please fix the highlighted fields.", true);
        }
    });
}

/* ==========================================================
   BOOKING FORM VALIDATION
   ========================================================== */
function initBookingValidation() {
    const form = document.getElementById("bookingForm");
    if (!form) return;

    const carMake  = document.getElementById("car_make");
    const carModel = document.getElementById("car_model");
    const plate    = document.getElementById("plate_number");
    const service  = document.getElementById("service_type");
    const date     = document.getElementById("preferred_date");
    const time     = document.getElementById("preferred_time");

    // restrict date picker to today and beyond (interactive functionality)
    const today = new Date().toISOString().split("T")[0];
    date.setAttribute("min", today);

    [carMake, carModel, plate].forEach(field => {
        field.addEventListener("input", () => validateRequiredText(field));
    });
    service.addEventListener("change", () => validateSelect(service));
    date.addEventListener("change", () => validateDateField(date));
    time.addEventListener("change", () => validateRequiredText(time, "preferred_time", "Choose a preferred time."));

    form.addEventListener("submit", (e) => {
        const checks = [
            validateRequiredText(carMake),
            validateRequiredText(carModel),
            validateRequiredText(plate),
            validateSelect(service),
            validateDateField(date),
            validateRequiredText(time, "preferred_time", "Choose a preferred time."),
        ];

        if (checks.includes(false)) {
            e.preventDefault();
            showToast("Please complete all required booking fields.", true);
        } else {
            showToast("Booking submitted — redirecting…");
        }
    });
}

function validateRequiredText(field, fieldIdOverride = null, message = null) {
    const fieldId = fieldIdOverride ? "field-" + fieldIdOverride : "field-" + field.id;
    const ok = field.value.trim().length > 0;
    setFieldState(fieldId, ok, ok ? "" : (message || "This field is required."));
    return ok;
}

function validateSelect(field) {
    const ok = field.value !== "";
    setFieldState("field-service_type", ok, ok ? "" : "Please select a service.");
    return ok;
}

function validateDateField(field) {
    const today = new Date().toISOString().split("T")[0];
    const ok = field.value !== "" && field.value >= today;
    setFieldState("field-preferred_date", ok, ok ? "" : "Choose today or a future date.");
    return ok;
}
