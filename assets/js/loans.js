// ============================================================================
// T&C Banking - loans.js
// Loan calculator behaviour
// ============================================================================

(function () {
    'use strict';

    // ------------------------------------------------------
    // Helpers
    // ------------------------------------------------------
    function parseAmount(text) {
        var digits = text.replace(/\D/g, '');
        return digits ? Number(digits) : NaN;
    }

    function formatInt(n) {
        return n.toLocaleString('en-US', { maximumFractionDigits: 0 });
    }

    function money(n) {
        return '₦' + n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function monthsLabel(n) {
        return n + ' month' + (n === 1 ? '' : 's');
    }
// State
// ------------------------------------------------------
var current = {
    min: 0,
    max: 0,
    rate: 0,
    terms: [],
    key: '',
    touched: false
};

// ------------------------------------------------------
// Elements
// ------------------------------------------------------
var calc = document.getElementById('loans-calc');
if (!calc) return;

var amountInput = document.getElementById('loans-amount');
var slider = document.getElementById('loans-slider');
var termSelect = document.getElementById('loans-term');
var rateDisplay = document.getElementById('loans-rate');
var calcError = document.getElementById('loans-calc-error');
var monthlyDisplay = document.getElementById('loans-monthly');
var interestDisplay = document.getElementById('loans-interest');
var totalDisplay = document.getElementById('loans-total');
var scheduleBody = document.getElementById('loans-schedule-body');

var chips = document.querySelectorAll('.loans-chip');
var resultsBox = document.querySelector('.loans-results');
var optionLinks = document.querySelectorAll('.loans-option__use');
// selectProduct
// ------------------------------------------------------
function selectProduct(chip, resetValues) {
    // 1. Toggle aria-pressed
    for (var i = 0; i < chips.length; i++) {
        chips[i].setAttribute('aria-pressed', chips[i] === chip ? 'true' : 'false');
    }

    // 2. Fill "current" from the chip
    current.min = Number(chip.dataset.min);
    current.max = Number(chip.dataset.max);
    current.rate = Number(chip.dataset.rate);
    current.terms = chip.dataset.terms.split(',').map(function (t) { return Number(t); });
    current.key = chip.dataset.loan;
    current.defaultAmount = Number(chip.dataset.defaultAmount);
    current.defaultTerm = Number(chip.dataset.defaultTerm);

    // 3. Slider: set min, max, step and value
    slider.min = current.min;
    slider.max = current.max;
    if (current.max <= 1000000) {
        slider.step = 10000;
    } else if (current.max <= 5000000) {
        slider.step = 50000;
    } else {
        slider.step = 100000;
    }
    slider.value = current.defaultAmount;

    // 4. Amount field: set its value to formatInt(default amount)
    amountInput.value = formatInt(current.defaultAmount);

    // 5. Term select: remove all options, add one per term
    while (termSelect.firstChild) {
        termSelect.removeChild(termSelect.firstChild);
    }
    for (var i = 0; i < current.terms.length; i++) {
        var term = current.terms[i];
        var opt = document.createElement('option');
        opt.value = term;
        opt.textContent = monthsLabel(term);
        if (term === current.defaultTerm) {
            opt.selected = true;
        }
        termSelect.appendChild(opt);
    }

    // 6. Rate
    rateDisplay.textContent = current.rate + '% p.a.';

    // 7. Reset touched and calculate
    current.touched = false;
    calculate();
}
// ------------------------------------------------------
// calculate
// ------------------------------------------------------
function calculate() {
    var amount = parseAmount(amountInput.value);
    var term = Number(termSelect.value);

    // Validate
    if (isNaN(amount)) {
        var msg = 'Enter a loan amount.';
        if (current.touched) {
            calcError.hidden = false;
            calcError.textContent = msg;
        }
        amountInput.setAttribute('aria-invalid', 'true');
        resultsBox.classList.add('is-empty');
        monthlyDisplay.textContent = '—';
        interestDisplay.textContent = '—';
        totalDisplay.textContent = '—';
        scheduleBody.innerHTML = '';
        return;
    }

    if (amount < current.min) {
        var msg = 'The minimum for this loan is ₦' + formatInt(current.min) + '.';
        if (current.touched) {
            calcError.hidden = false;
            calcError.textContent = msg;
        }
        amountInput.setAttribute('aria-invalid', 'true');
        resultsBox.classList.add('is-empty');
        monthlyDisplay.textContent = '—';
        interestDisplay.textContent = '—';
        totalDisplay.textContent = '—';
        scheduleBody.innerHTML = '';
        return;
    }

    if (amount > current.max) {
        var msg = 'The maximum for this loan is ₦' + formatInt(current.max) + '.';
        if (current.touched) {
            calcError.hidden = false;
            calcError.textContent = msg;
        }
        amountInput.setAttribute('aria-invalid', 'true');
        resultsBox.classList.add('is-empty');
        monthlyDisplay.textContent = '—';
        interestDisplay.textContent = '—';
        totalDisplay.textContent = '—';
        scheduleBody.innerHTML = '';
        return;
    }

    // Valid: hide error, remove aria-invalid, remove is-empty
    calcError.hidden = true;
    calcError.textContent = '';
    amountInput.removeAttribute('aria-invalid');
    resultsBox.classList.remove('is-empty');

    // Maths
    var r = current.rate / 100 / 12;
    var n = term;
    var payment = amount * r / (1 - Math.pow(1 + r, -n));
    var total = payment * n;
    var interest = total - amount;

    monthlyDisplay.textContent = money(payment);
    interestDisplay.textContent = money(interest);
    totalDisplay.textContent = money(total);

    // Schedule
    scheduleBody.innerHTML = '';
    var fragment = document.createDocumentFragment();
    var balance = amount;

    for (var m = 1; m <= n; m++) {
        var interestPart = balance * r;
        var principalPart = payment - interestPart;
        balance = balance - principalPart;

        // On the last month set balance to 0 if Math.abs(balance) < 0.005
        if (m === n && Math.abs(balance) < 0.005) {
            balance = 0;
        }

        var row = document.createElement('tr');
        var td1 = document.createElement('td');
        td1.textContent = m;
        var td2 = document.createElement('td');
        td2.textContent = money(payment);
        var td3 = document.createElement('td');
        td3.textContent = money(principalPart);
        var td4 = document.createElement('td');
        td4.textContent = money(interestPart);
        var td5 = document.createElement('td');
        td5.textContent = money(balance);

        row.appendChild(td1);
        row.appendChild(td2);
        row.appendChild(td3);
        row.appendChild(td4);
        row.appendChild(td5);
        fragment.appendChild(row);
    }
    scheduleBody.appendChild(fragment);
}
// Events
// ------------------------------------------------------
amountInput.addEventListener('input', function () {
    current.touched = true;

    // Count the digits to the left of the caret BEFORE reformatting
    var rawBefore = this.value;
    var caretBefore = this.selectionStart;
    var digitsBefore = rawBefore.slice(0, caretBefore).replace(/\D/g, '').length;

    // Reformat with thousands separators from the digits only
    var parsed = parseAmount(rawBefore);
    this.value = isNaN(parsed) ? '' : formatInt(parsed);

    // Put the caret after the same number of digits as before
    var caretPos = 0;
    if (digitsBefore > 0) {
        var seen = 0;
        caretPos = this.value.length;
        for (var k = 0; k < this.value.length; k++) {
            if (/\d/.test(this.value.charAt(k))) {
                seen++;
            }
            if (seen === digitsBefore) {
                caretPos = k + 1;
                break;
            }
        }
    }
    this.setSelectionRange(caretPos, caretPos);

    // If the parsed amount is within min..max set the slider value to it
    var parsedAmount = parseAmount(this.value);
    if (!isNaN(parsedAmount)) {
        slider.value = Math.min(Math.max(parsedAmount, current.min), current.max);
    }
    calculate();
});

amountInput.addEventListener('blur', function () {
    var amount = parseAmount(this.value);
    if (!isNaN(amount) && amount >= current.min && amount <= current.max) {
        this.value = formatInt(amount);
    }
});

slider.addEventListener('input', function () {
    current.touched = true;
    amountInput.value = formatInt(Number(this.value));
    calculate();
});

termSelect.addEventListener('change', function () {
    calculate();
});

// Chip click
for (var i = 0; i < chips.length; i++) {
    chips[i].addEventListener('click', function () {
        selectProduct(this);
    });
}

// Option link click - do NOT call preventDefault
for (var i = 0; i < optionLinks.length; i++) {
    optionLinks[i].addEventListener('click', function () {
        var loanKey = this.dataset.loan;
        for (var j = 0; j < chips.length; j++) {
            if (chips[j].dataset.loan === loanKey) {
                selectProduct(chips[j]);
                break;
            }
        }
        // Do NOT call preventDefault - page must still jump to #loans-calc
    });
}
// INIT: find the chip with aria-pressed="true" (fall back to first chip)
// ------------------------------------------------------
var activeChip = null;
for (var i = 0; i < chips.length; i++) {
    if (chips[i].getAttribute('aria-pressed') === 'true') {
        activeChip = chips[i];
        break;
    }
}
if (!activeChip) {
    activeChip = chips[0];
}
selectProduct(activeChip);

// ------------------------------------------------------
// Application form (demo)
// ------------------------------------------------------
var form = document.getElementById('loans-form');
if (!form) return;

var nameField = document.getElementById('loans-name');
var emailField = document.getElementById('loans-email');
var typeField = document.getElementById('loans-type');
var formAmountField = document.getElementById('loans-form-amount');
var incomeField = document.getElementById('loans-income');
var successBox = document.getElementById('loans-success');
var refDisplay = document.getElementById('loans-ref');
var resetBtn = document.getElementById('loans-reset');
var formFields = [nameField, emailField, typeField, formAmountField, incomeField];
var submitted = false;

// Find the calculator chip for a loan key (it holds min and max)
function chipByKey(key) {
	for (var c = 0; c < chips.length; c++) {
		if (chips[c].dataset.loan === key) {
			return chips[c];
		}
	}
	return null;
}

// Show or clear the error under one field
function setFieldError(field, message) {
	var errorEl = document.getElementById(field.id + '-error');
	if (message) {
		errorEl.textContent = message;
		errorEl.hidden = false;
		field.setAttribute('aria-invalid', 'true');
		field.setAttribute('aria-describedby', errorEl.id);
	} else {
		errorEl.textContent = '';
		errorEl.hidden = true;
		field.removeAttribute('aria-invalid');
		field.removeAttribute('aria-describedby');
	}
}

// Return an error message for a field, or '' when it is valid
function messageFor(field) {
	var value = field.value.trim();
	if (field === nameField) {
		return value.length < 2 ? 'Enter your full name.' : '';
	}
	if (field === emailField) {
		return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value) ? '' : 'Enter a valid email address.';
	}
	if (field === typeField) {
		return chipByKey(value) ? '' : 'Choose a loan type.';
	}
	if (field === formAmountField) {
		var amount = parseAmount(value);
		if (isNaN(amount)) {
			return 'Enter a loan amount.';
		}
		var chip = chipByKey(typeField.value);
		if (chip) {
			var min = Number(chip.dataset.min);
			var max = Number(chip.dataset.max);
			if (amount < min) {
				return 'The minimum for this loan is ₦' + formatInt(min) + '.';
			}
			if (amount > max) {
				return 'The maximum for this loan is ₦' + formatInt(max) + '.';
			}
		}
		return '';
	}
	if (field === incomeField) {
		var income = parseAmount(value);
		return (isNaN(income) || income < 1) ? 'Enter your monthly income.' : '';
	}
	return '';
}

function validateField(field) {
	var message = messageFor(field);
	setFieldError(field, message);
	return message === '';
}

// Validate every field; return the first invalid field, or null
function validateAll() {
	var firstBad = null;
	for (var f = 0; f < formFields.length; f++) {
		if (!validateField(formFields[f]) && !firstBad) {
			firstBad = formFields[f];
		}
	}
	return firstBad;
}

// Thousands separators while typing (max 10 digits), caret kept in place
function formatMoneyField(field) {
	var raw = field.value;
	var digitsBefore = raw.slice(0, field.selectionStart).replace(/\D/g, '').length;
	var digits = raw.replace(/\D/g, '').slice(0, 10);
	field.value = digits ? formatInt(Number(digits)) : '';
	var caretPos = 0;
	if (digitsBefore > 0) {
		var seen = 0;
		caretPos = field.value.length;
		for (var k = 0; k < field.value.length; k++) {
			if (/\d/.test(field.value.charAt(k))) {
				seen++;
			}
			if (seen === digitsBefore) {
				caretPos = k + 1;
				break;
			}
		}
	}
	field.setSelectionRange(caretPos, caretPos);
}

// Messages only appear after the first submit, then update live
[formAmountField, incomeField].forEach(function (field) {
	field.addEventListener('input', function () {
		formatMoneyField(field);
		if (submitted) {
			validateField(field);
		}
	});
});

[nameField, emailField].forEach(function (field) {
	field.addEventListener('input', function () {
		if (submitted) {
			validateField(field);
		}
	});
});

typeField.addEventListener('change', function () {
	if (submitted) {
		validateField(typeField);
		validateField(formAmountField);
	}
});

// Submit: no page reload, demo reference only, nothing is sent
form.addEventListener('submit', function (event) {
	event.preventDefault();
	submitted = true;
	var firstBad = validateAll();
	if (firstBad) {
		firstBad.focus();
		return;
	}
	refDisplay.textContent = 'LN' + String(Date.now()).slice(-6) + String(Math.floor(Math.random() * 900) + 100);
	form.hidden = true;
	successBox.hidden = false;
	successBox.setAttribute('tabindex', '-1');
	successBox.focus();
});

// "Apply for this loan" copies the calculator values into the form
var applyBtn = document.getElementById('loans-apply-btn');
if (applyBtn) {
    applyBtn.addEventListener('click', function () {
        // If an earlier application was received, bring the form back first
        if (!successBox.hidden) {
            resetForm();
        }

        // Copy the loan type and amount from the calculator
        typeField.value = current.key;
        var calcAmount = parseAmount(amountInput.value);
        formAmountField.value = isNaN(calcAmount) ? '' : formatInt(calcAmount);
        setFieldError(typeField, '');
        setFieldError(formAmountField, '');

        // Scroll to the form (no smooth scrolling if the user prefers reduced motion)
        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        document.getElementById('loans-apply').scrollIntoView({
            behavior: reduceMotion ? 'auto' : 'smooth',
            block: 'start'
        });

        // Focus the first field the person still has to fill in
        var toFill = [nameField, emailField, incomeField];
        for (var t = 0; t < toFill.length; t++) {
            if (!toFill[t].value.trim()) {
                toFill[t].focus({ preventScroll: true });
                break;
            }
        }
    });
}

// Reset the form back to its starting state
function resetForm() {
	form.reset();
	for (var f = 0; f < formFields.length; f++) {
		setFieldError(formFields[f], '');
	}
	submitted = false;
	successBox.hidden = true;
	form.hidden = false;
}

resetBtn.addEventListener('click', function () {
	resetForm();
	nameField.focus();
});
})();
