<?php
/**
 * T&C Banking - Cards page.
 * Frontend only: bank card, card controls and gift cards, with demo data.
 * Pattern: set page vars, include shared data, include shared header,
 * output content, include shared footer.
 * Behaviour lives in assets/js/cards.js, styling in assets/css/cards.css.
 */
$pageTitle  = 'Cards';
$activePage = 'cards';

require_once __DIR__ . '/includes/data.php';

// Small escaping helper for this page.
$esc = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$account     = get_accounts()[0];
$card        = $account['card'];
$allAccounts = get_all_accounts();
$linked      = $allAccounts[0];
$giftCards   = get_gift_cards();

// Gift cards shown in the "Receive" tab (placeholder data).
$receivedGiftCards = [
    ['from' => 'Chidi E.',   'brand' => 'Apple', 'value' => '$25', 'date' => '02 Nov 2026'],
    ['from' => 'Fatima N.',  'brand' => 'Steam', 'value' => '$20', 'date' => '28 Oct 2026'],
];

// Monthly spending limit choices (value => label). The first match below is the default.
$limits       = ['500000' => '500,000', '1000000' => '1,000,000', '2000000' => '2,000,000', '5000000' => '5,000,000'];
$defaultLimit = '1000000';

// Quick amounts for "Buy a gift card" (USD).
$buyAmounts = [25, 50, 75, 100];

// "Pay from": dollar accounts only; fall back to every account if there are none.
$payFrom = array_values(array_filter($allAccounts, static function ($acc) {
    return (string) ($acc['currency'] ?? '') === '$';
}));
if ($payFrom === []) {
    $payFrom = $allAccounts;
}

// Two-letter badge for a gift card tile (Am, Ap, St), so brands that share a first letter stay distinct.
$giftLogo = static function (array $gc): string {
    return ucfirst(strtolower(substr((string) $gc['brand'], 0, 2)));
};

require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/cards.css">

<div class="container cards-page">

    <!-- ============ Intro ============ -->
    <section class="cards-intro" aria-labelledby="cards-heading">
        <p class="cards-label">Your cards</p>
        <h1 class="cards-title" id="cards-heading">Cards</h1>
        <p class="cards-lede">Manage your T&amp;C Black card and gift cards in one place.</p>
        <nav class="cards-jump" aria-label="On this page">
            <a href="#your-card">Your card</a>
            <a href="#card-controls">Card controls</a>
            <a href="#gift-cards">Gift cards</a>
            <a href="#buy-gift-card">Buy a gift card</a>
        </nav>
    </section>

    <!-- ============ 1. Your card ============ -->
    <section class="cards-section" id="your-card" aria-labelledby="card-heading">
        <header class="cards-head">
            <p class="cards-label">Card</p>
            <h2 class="cards-h2" id="card-heading">Your card</h2>
        </header>

        <div class="cards-two">
            <div class="cards-card-wrap" id="card-wrap">
                <div class="bank-card">
                    <div class="bank-card__top">
                        <span class="bank-card__tier"><?= $esc($card['tier']) ?></span>
                        <span class="bank-card__brand"><?= $esc($card['brand']) ?></span>
                    </div>
                    <div class="bank-card__mid">
                        <div class="bank-card__chip" aria-hidden="true"><span></span><span></span><span></span></div>
                        <p class="bank-card__number"><?= $esc($card['number_masked']) ?></p>
                    </div>
                    <div class="bank-card__bottom">
                        <div class="bank-card__field">
                            <span class="bank-card__label">Card holder</span>
                            <span class="bank-card__value"><?= $esc($card['holder']) ?></span>
                        </div>
                        <div class="bank-card__field bank-card__field--right">
                            <span class="bank-card__label">Expires</span>
                            <span class="bank-card__value"><?= $esc($card['expiry']) ?></span>
                        </div>
                    </div>
                </div>
                <span class="cards-frozen-tag" id="frozen-tag" hidden>Frozen</span>
                <p class="cards-statusline">Status: <span class="cards-pill" data-card-status>Active</span></p>
            </div>

            <dl class="cards-details">
                <div class="cards-details__row">
                    <dt>Card</dt>
                    <dd><?= $esc($card['tier']) ?> <?= $esc($card['brand']) ?></dd>
                </div>
                <div class="cards-details__row">
                    <dt>Network</dt>
                    <dd><?= $esc($card['brand']) ?></dd>
                </div>
                <div class="cards-details__row">
                    <dt>Linked account</dt>
                    <dd><?= $esc($linked['name']) ?><span class="cards-details__sub"><?= $esc($linked['number_masked']) ?></span></dd>
                </div>
                <div class="cards-details__row">
                    <dt>Card holder</dt>
                    <dd><?= $esc($card['holder']) ?></dd>
                </div>
                <div class="cards-details__row">
                    <dt>Expires</dt>
                    <dd><?= $esc($card['expiry']) ?></dd>
                </div>
                <div class="cards-details__row">
                    <dt>Status</dt>
                    <dd data-card-status>Active</dd>
                </div>
            </dl>
        </div>
    </section>

    <!-- ============ 2. Card controls ============ -->
    <section class="cards-section" id="card-controls" aria-labelledby="controls-heading">
        <header class="cards-head">
            <p class="cards-label">Security</p>
            <h2 class="cards-h2" id="controls-heading">Card controls</h2>
        </header>
        <p class="cards-note">Changes are saved in this browser only. This is a demo and nothing is sent to a server.</p>

        <div class="cards-two">
            <div class="cards-box" role="group" aria-label="Card switches">
                <div class="cards-switch">
                    <button type="button" class="cards-switch__btn" id="switch-freeze" role="switch" aria-checked="false" aria-describedby="help-freeze">
                        <span class="cards-switch__track" aria-hidden="true"><span class="cards-switch__knob"></span></span>
                    </button>
                    <div class="cards-switch__text">
                        <label class="cards-switch__label" for="switch-freeze">Freeze card</label>
                        <p class="cards-switch__help" id="help-freeze">Stops all payments on this card until you unfreeze it.</p>
                    </div>
                    <span class="cards-switch__state" data-state-for="freeze">Off</span>
                </div>

                <div class="cards-switch">
                    <button type="button" class="cards-switch__btn" id="switch-online" role="switch" aria-checked="true" aria-describedby="help-online">
                        <span class="cards-switch__track" aria-hidden="true"><span class="cards-switch__knob"></span></span>
                    </button>
                    <div class="cards-switch__text">
                        <label class="cards-switch__label" for="switch-online">Online payments</label>
                        <p class="cards-switch__help" id="help-online" data-help="Allow purchases on websites and apps.">Allow purchases on websites and apps.</p>
                    </div>
                    <span class="cards-switch__state" data-state-for="online">On</span>
                </div>

                <div class="cards-switch">
                    <button type="button" class="cards-switch__btn" id="switch-international" role="switch" aria-checked="false" aria-describedby="help-international">
                        <span class="cards-switch__track" aria-hidden="true"><span class="cards-switch__knob"></span></span>
                    </button>
                    <div class="cards-switch__text">
                        <label class="cards-switch__label" for="switch-international">International payments</label>
                        <p class="cards-switch__help" id="help-international" data-help="Allow purchases abroad and in foreign currencies.">Allow purchases abroad and in foreign currencies.</p>
                    </div>
                    <span class="cards-switch__state" data-state-for="international">Off</span>
                </div>
            </div>

            <form class="cards-box" id="limit-form" novalidate>
                <fieldset class="cards-fieldset">
                    <legend class="cards-legend">Monthly spending limit</legend>
                    <div class="cards-chips">
                        <?php foreach ($limits as $value => $label): ?>
                            <label class="cards-chip<?= (string) $value === $defaultLimit ? ' is-selected' : '' ?>">
                                <input type="radio" name="monthly_limit" value="<?= $esc($value) ?>"<?= (string) $value === $defaultLimit ? ' checked' : '' ?>>
                                <span>&#8358;<?= $esc($label) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
            </form>
        </div>

        <p class="cards-live" id="controls-status" role="status" aria-live="polite"></p>
    </section>

    <!-- ============ 3. Gift cards ============ -->
    <section class="cards-section" id="gift-cards" aria-labelledby="gift-heading">
        <header class="cards-head">
            <p class="cards-label">Gifts</p>
            <h2 class="cards-h2" id="gift-heading">Gift cards</h2>
        </header>

        <ul class="cards-tiles">
            <?php foreach ($giftCards as $gc): ?>
                <li class="cards-tile">
                    <span class="cards-tile__logo" aria-hidden="true"><?= $esc($giftLogo($gc)) ?></span>
                    <span class="cards-tile__brand"><?= $esc($gc['brand']) ?></span>
                    <span class="cards-tile__value">$<?= number_format((float) ($gc['value'] ?? 0)) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="cards-tabs" role="tablist" aria-label="Gift card actions">
            <button class="cards-tab" type="button" role="tab" id="gift-tab-send" aria-selected="true" aria-controls="gift-panel-send" tabindex="0">Send</button>
            <button class="cards-tab" type="button" role="tab" id="gift-tab-receive" aria-selected="false" aria-controls="gift-panel-receive" tabindex="-1">Receive</button>
            <button class="cards-tab" type="button" role="tab" id="gift-tab-redeem" aria-selected="false" aria-controls="gift-panel-redeem" tabindex="-1">Redeem</button>
        </div>

        <!-- Send -->
        <div class="cards-panel" id="gift-panel-send" role="tabpanel" aria-labelledby="gift-tab-send">
            <form id="gift-send-form" novalidate>
                <div class="cards-field">
                    <label class="cards-field__label" for="send-card">Gift card</label>
                    <div class="cards-line">
                        <select class="cards-input" id="send-card" name="gift_card">
                            <option value="">Choose a gift card</option>
                            <?php foreach ($giftCards as $gc): ?>
                                <option value="<?= $esc($gc['brand']) ?>"><?= $esc($gc['brand']) ?> &mdash; $<?= number_format((float) ($gc['value'] ?? 0)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <p class="cards-error" id="error-send-card" hidden>Choose a gift card.</p>
                </div>
                <div class="cards-field">
                    <label class="cards-field__label" for="send-email">Recipient email</label>
                    <div class="cards-line">
                        <input class="cards-input" type="email" id="send-email" name="recipient" autocomplete="off" placeholder="recipient@example.com">
                    </div>
                    <p class="cards-error" id="error-send-email" hidden>Enter a valid email address.</p>
                </div>
                <div class="cards-field">
                    <label class="cards-field__label" for="send-message">Message (optional)</label>
                    <div class="cards-line">
                        <textarea class="cards-input" id="send-message" name="message" rows="3" maxlength="120" placeholder="A personal message"></textarea>
                    </div>
                    <p class="cards-counter" id="send-counter" aria-live="off">0 / 120</p>
                </div>
                <button class="cards-btn" type="submit">Send gift card</button>
            </form>
            <div class="cards-success" id="send-success" hidden>
                <p class="cards-success__title">Gift card sent (demo)</p>
                <p class="cards-success__ref">Reference: <span id="send-ref"></span></p>
                <button class="cards-btn cards-btn--ghost" type="button" id="send-another">Send another</button>
            </div>
        </div>

        <!-- Receive -->
        <div class="cards-panel" id="gift-panel-receive" role="tabpanel" aria-labelledby="gift-tab-receive" hidden>
            <?php if ($receivedGiftCards === []): ?>
                <p class="cards-empty">No gift cards received yet. When someone sends you one, it will appear here.</p>
            <?php else: ?>
                <ul class="cards-received">
                    <?php foreach ($receivedGiftCards as $r): ?>
                        <li class="cards-received__row">
                            <span class="cards-received__main">
                                <strong><?= $esc($r['brand']) ?> <?= $esc($r['value']) ?></strong>
                                <span>From <?= $esc($r['from']) ?> &middot; <?= $esc($r['date']) ?></span>
                            </span>
                            <button class="cards-btn cards-btn--ghost cards-redeem-from" type="button">Redeem</button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Redeem -->
        <div class="cards-panel" id="gift-panel-redeem" role="tabpanel" aria-labelledby="gift-tab-redeem" hidden>
            <form id="gift-redeem-form" novalidate>
                <div class="cards-field">
                    <label class="cards-field__label" for="redeem-code">Gift card code</label>
                    <div class="cards-line">
                        <input class="cards-input" type="text" id="redeem-code" name="code" placeholder="XXXX-XXXX-XXXX" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="14" inputmode="text">
                    </div>
                    <p class="cards-error" id="error-redeem" hidden>Enter the 12-character code.</p>
                </div>
                <button class="cards-btn" type="submit">Redeem</button>
            </form>
            <div class="cards-success" id="redeem-success" hidden>
                <p class="cards-success__title">Code accepted (demo)</p>
                <p class="cards-success__ref">No value is added because this is a demo.</p>
                <button class="cards-btn cards-btn--ghost" type="button" id="redeem-another">Redeem another</button>
            </div>
        </div>
    </section>

    <!-- ============ 4. Buy a gift card ============ -->
    <section class="cards-section" id="buy-gift-card" aria-labelledby="buy-heading">
        <header class="cards-head">
            <p class="cards-label">Purchase</p>
            <h2 class="cards-h2" id="buy-heading">Buy a gift card</h2>
        </header>

        <div class="cards-panel cards-panel--wide">
            <form id="buy-form" novalidate>
                <div class="cards-field">
                    <label class="cards-field__label" for="buy-brand">Brand</label>
                    <div class="cards-line">
                        <select class="cards-input" id="buy-brand" name="brand">
                            <option value="">Choose a brand</option>
                            <?php foreach ($giftCards as $gc): ?>
                                <option value="<?= $esc($gc['brand']) ?>"><?= $esc($gc['brand']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <p class="cards-error" id="error-buy-brand" hidden>Choose a brand.</p>
                </div>

                <fieldset class="cards-fieldset cards-field">
                    <legend class="cards-field__label">Amount (USD)</legend>
                    <div class="cards-chips">
                        <?php foreach ($buyAmounts as $amt): ?>
                            <label class="cards-chip">
                                <input type="radio" name="buy_amount" value="<?= (int) $amt ?>">
                                <span>$<?= (int) $amt ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="cards-error" id="error-buy-amount" hidden>Choose an amount.</p>
                </fieldset>

                <div class="cards-field">
                    <label class="cards-field__label" for="buy-from">Pay from</label>
                    <div class="cards-line">
                        <select class="cards-input" id="buy-from" name="from_account">
                            <?php foreach ($payFrom as $acc): ?>
                                <option value="<?= $esc($acc['id']) ?>"
                                        data-available="<?= $esc(number_format((float) ($acc['available'] ?? 0), 2, '.', '')) ?>"
                                        data-currency="<?= $esc($acc['currency']) ?>">
                                    <?= $esc($acc['name']) ?> &middot; <?= $esc($acc['number_masked']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <p class="cards-balance">Available balance: <strong id="buy-balance">&mdash;</strong></p>
                    <p class="cards-error" id="error-buy-balance" hidden></p>
                </div>

                <button class="cards-btn" type="submit">Buy gift card</button>
            </form>
            <div class="cards-success" id="buy-success" hidden>
                <p class="cards-success__title">Purchase complete (demo)</p>
                <p class="cards-success__ref">Reference: <span id="buy-ref"></span></p>
                <p class="cards-success__ref">No money was moved.</p>
                <button class="cards-btn cards-btn--ghost" type="button" id="buy-another">Buy another</button>
            </div>
        </div>
    </section>

</div>

<script src="<?= BASE_URL ?>assets/js/cards.js" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>