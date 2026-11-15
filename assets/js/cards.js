// ============================================================================
// T&C Banking - cards.js
// Cards page behaviour (demo only, nothing is sent to a server):
//   1. Card controls (freeze, online, international, monthly limit)
//   2. Gift card tabs: Send / Receive / Redeem
//   3. Buy a gift card
// ============================================================================

(function () {
    'use strict';

    var STORAGE_KEY = 'tc_card_controls';
    var REF_CHARS = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    function $(id) {
        return document.getElementById(id);
    }

    function makeRef() {
        var ref = 'GFT';
        for (var i = 0; i < 9; i++) {
            ref += REF_CHARS.charAt(Math.floor(Math.random() * REF_CHARS.length));
        }
        return ref;
    }

    function formatMoney(symbol, num) {
        return symbol + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function showError(el, msg) {
        if (!el) return;
        if (msg) el.textContent = msg;
        el.hidden = false;
    }

    function hideError(el) {
        if (el) el.hidden = true;
    }

    // Mark the chosen radio chip in a group
    function syncChips(scope) {
        var chips = scope.querySelectorAll('.cards-chip');
        for (var i = 0; i < chips.length; i++) {
            var input = chips[i].querySelector('input');
            chips[i].classList.toggle('is-selected', !!(input && input.checked));
        }
    }

    // ------------------------------------------------------------------
    // 1. Card controls
    // ------------------------------------------------------------------
    function initControls() {
        var wrap = $('card-wrap');
        var frozenTag = $('frozen-tag');
        var statusLive = $('controls-status');
        var limitForm = $('limit-form');
        var switches = {
            freeze: $('switch-freeze'),
            online: $('switch-online'),
            international: $('switch-international')
        };
        if (!switches.freeze || !switches.online || !switches.international) return;

        var state = { freeze: false, online: true, international: false, limit: '1000000' };

        // Load saved settings. Storage can be empty or blocked, so never rely on it.
        try {
            var saved = JSON.parse(window.localStorage.getItem(STORAGE_KEY) || 'null');
            if (saved && typeof saved === 'object') {
                if (typeof saved.freeze === 'boolean') state.freeze = saved.freeze;
                if (typeof saved.online === 'boolean') state.online = saved.online;
                if (typeof saved.international === 'boolean') state.international = saved.international;
                if (typeof saved.limit === 'string') state.limit = saved.limit;
            }
        } catch (e) { /* use defaults */ }

        function save() {
            try {
                window.localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
            } catch (e) { /* ignore */ }
        }

        function announce() {
            if (statusLive) statusLive.textContent = 'Saved (demo)';
        }

        function render() {
            ['freeze', 'online', 'international'].forEach(function (key) {
                var btn = switches[key];
                btn.setAttribute('aria-checked', state[key] ? 'true' : 'false');
                var label = document.querySelector('[data-state-for="' + key + '"]');
                if (label) label.textContent = state[key] ? 'On' : 'Off';
            });

            // Freezing locks the other two switches
            ['online', 'international'].forEach(function (key) {
                var btn = switches[key];
                var help = $('help-' + key);
                if (state.freeze) {
                    btn.setAttribute('aria-disabled', 'true');
                    if (help) help.textContent = 'Unfreeze to change';
                } else {
                    btn.removeAttribute('aria-disabled');
                    if (help) help.textContent = help.getAttribute('data-help') || '';
                }
            });

            if (wrap) wrap.classList.toggle('is-frozen', state.freeze);
            if (frozenTag) frozenTag.hidden = !state.freeze;

            var statusEls = document.querySelectorAll('[data-card-status]');
            for (var i = 0; i < statusEls.length; i++) {
                statusEls[i].textContent = state.freeze ? 'Frozen' : 'Active';
            }

            if (limitForm) {
                var radios = limitForm.querySelectorAll('input[name="monthly_limit"]');
                for (var j = 0; j < radios.length; j++) {
                    radios[j].checked = (radios[j].value === state.limit);
                }
                syncChips(limitForm);
            }
        }

        Object.keys(switches).forEach(function (key) {
            switches[key].addEventListener('click', function () {
                if (this.getAttribute('aria-disabled') === 'true') return;
                state[key] = !state[key];
                render();
                save();
                announce();
            });
        });

        if (limitForm) {
            limitForm.addEventListener('submit', function (e) { e.preventDefault(); });
            limitForm.addEventListener('change', function (e) {
                if (e.target && e.target.name === 'monthly_limit') {
                    state.limit = e.target.value;
                    syncChips(limitForm);
                    save();
                    announce();
                }
            });
        }

        render();
    }

    // ------------------------------------------------------------------
    // 2. Gift cards: tabs, send, receive, redeem
    // ------------------------------------------------------------------
    function initGiftTabs() {
        var names = ['send', 'receive', 'redeem'];
        var tabs = names.map(function (n) { return $('gift-tab-' + n); });
        var panels = names.map(function (n) { return $('gift-panel-' + n); });
        if (tabs.some(function (t) { return !t; }) || panels.some(function (p) { return !p; })) return null;

        function select(index, focusTab) {
            tabs.forEach(function (tab, i) {
                var on = i === index;
                tab.setAttribute('aria-selected', on ? 'true' : 'false');
                tab.tabIndex = on ? 0 : -1;
                panels[i].hidden = !on;
            });
            if (focusTab) tabs[index].focus();
        }

        tabs.forEach(function (tab, i) {
            tab.addEventListener('click', function () { select(i, false); });
            tab.addEventListener('keydown', function (e) {
                var next = null;
                if (e.key === 'ArrowRight') next = (i + 1) % tabs.length;
                else if (e.key === 'ArrowLeft') next = (i - 1 + tabs.length) % tabs.length;
                else if (e.key === 'Home') next = 0;
                else if (e.key === 'End') next = tabs.length - 1;
                if (next !== null) {
                    e.preventDefault();
                    select(next, true);
                }
            });
        });

        return select;
    }

    function initSend() {
        var form = $('gift-send-form');
        if (!form) return;
        var card = $('send-card');
        var email = $('send-email');
        var message = $('send-message');
        var counter = $('send-counter');
        var success = $('send-success');
        var again = $('send-another');

        function updateCounter() {
            if (counter && message) counter.textContent = message.value.length + ' / 120';
        }
        if (message) message.addEventListener('input', updateCounter);

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var firstBad = null;

            if (!card.value) {
                showError($('error-send-card'));
                firstBad = firstBad || card;
            } else {
                hideError($('error-send-card'));
            }

            var okEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email.value.trim());
            if (!okEmail) {
                showError($('error-send-email'));
                firstBad = firstBad || email;
            } else {
                hideError($('error-send-email'));
            }

            if (firstBad) {
                firstBad.focus();
                return;
            }

            $('send-ref').textContent = makeRef();
            form.hidden = true;
            success.hidden = false;
        });

        if (again) {
            again.addEventListener('click', function () {
                form.reset();
                updateCounter();
                hideError($('error-send-card'));
                hideError($('error-send-email'));
                success.hidden = true;
                form.hidden = false;
                card.focus();
            });
        }
    }

    function initRedeem(selectTab) {
        var form = $('gift-redeem-form');
        var code = $('redeem-code');
        if (!form || !code) return;
        var success = $('redeem-success');
        var again = $('redeem-another');

        // Letters and digits only, upper case, shown as XXXX-XXXX-XXXX
        code.addEventListener('input', function () {
            var raw = code.value.replace(/[^A-Za-z0-9]/g, '').toUpperCase().slice(0, 12);
            code.value = raw.replace(/(.{4})(?=.)/g, '$1-');
            if (raw.length === 12) hideError($('error-redeem'));
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var raw = code.value.replace(/[^A-Za-z0-9]/g, '');
            if (raw.length !== 12) {
                showError($('error-redeem'));
                code.focus();
                return;
            }
            hideError($('error-redeem'));
            form.hidden = true;
            success.hidden = false;
        });

        if (again) {
            again.addEventListener('click', function () {
                form.reset();
                success.hidden = true;
                form.hidden = false;
                code.focus();
            });
        }

        // "Redeem" buttons in the Receive tab jump to the Redeem tab
        var jumpers = document.querySelectorAll('.cards-redeem-from');
        for (var i = 0; i < jumpers.length; i++) {
            jumpers[i].addEventListener('click', function () {
                if (selectTab) selectTab(2, false);
                form.hidden = false;
                if (success) success.hidden = true;
                code.focus();
            });
        }
    }

    // ------------------------------------------------------------------
    // 3. Buy a gift card
    // ------------------------------------------------------------------
    function initBuy() {
        var form = $('buy-form');
        if (!form) return;
        var brand = $('buy-brand');
        var from = $('buy-from');
        var balanceEl = $('buy-balance');
        var errBalance = $('error-buy-balance');
        var success = $('buy-success');
        var again = $('buy-another');

        function account() {
            var opt = from && from.options[from.selectedIndex];
            if (!opt) return { symbol: '$', available: 0 };
            return {
                symbol: opt.getAttribute('data-currency') || '$',
                available: parseFloat(opt.getAttribute('data-available')) || 0
            };
        }

        function updateBalance() {
            var acc = account();
            if (balanceEl) balanceEl.textContent = formatMoney(acc.symbol, acc.available);
        }

        function chosenAmount() {
            var picked = form.querySelector('input[name="buy_amount"]:checked');
            return picked ? parseInt(picked.value, 10) : 0;
        }

        if (from) from.addEventListener('change', function () {
            updateBalance();
            hideError(errBalance);
        });

        form.addEventListener('change', function (e) {
            if (e.target && e.target.name === 'buy_amount') {
                syncChips(form);
                hideError($('error-buy-amount'));
                hideError(errBalance);
            }
            if (e.target === brand && brand.value) hideError($('error-buy-brand'));
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var firstBad = null;

            if (!brand.value) {
                showError($('error-buy-brand'));
                firstBad = firstBad || brand;
            } else {
                hideError($('error-buy-brand'));
            }

            var amount = chosenAmount();
            if (!amount) {
                showError($('error-buy-amount'));
                firstBad = firstBad || form.querySelector('input[name="buy_amount"]');
            } else {
                hideError($('error-buy-amount'));
            }

            if (amount) {
                var acc = account();
                if (amount > acc.available) {
                    showError(errBalance, 'Amount exceeds available balance (' + formatMoney(acc.symbol, acc.available) + ')');
                    firstBad = firstBad || from;
                } else {
                    hideError(errBalance);
                }
            }

            if (firstBad) {
                firstBad.focus();
                return;
            }

            $('buy-ref').textContent = makeRef();
            form.hidden = true;
            success.hidden = false;
        });

        if (again) {
            again.addEventListener('click', function () {
                form.reset();
                syncChips(form);
                updateBalance();
                hideError($('error-buy-brand'));
                hideError($('error-buy-amount'));
                hideError(errBalance);
                success.hidden = true;
                form.hidden = false;
                brand.focus();
            });
        }

        updateBalance();
    }

    // ------------------------------------------------------------------
    document.addEventListener('DOMContentLoaded', function () {
        initControls();
        var selectTab = initGiftTabs();
        initSend();
        initRedeem(selectTab);
        initBuy();
    });
})();