<?php
/**
 * T&C Banking - Loans page.
 * Frontend only: loan options, calculator and demo application form.
 * Pattern: set page vars, include shared data, include shared header,
 * output content, include shared footer.
 * Behaviour lives in assets/js/loans.js, styling in assets/css/loans.css.
 */
$pageTitle  = 'Loans';
$activePage = 'loans';

$loanProducts = [
    [
        'key'            => 'personal',
        'name'           => 'Personal loan',
        'min'            => 100000,
        'max'            => 5000000,
        'rate'           => 24,
        'terms'          => [3, 6, 9, 12, 18, 24, 36],
        'default_amount' => 1000000,
        'default_term'   => 12,
        'blurb'          => 'Flexible funding for personal needs, repaid in equal monthly instalments.',
    ],
    [
        'key'            => 'salary',
        'name'           => 'Salary advance',
        'min'            => 50000,
        'max'            => 1000000,
        'rate'           => 18,
        'terms'          => [1, 2, 3, 6],
        'default_amount' => 200000,
        'default_term'   => 3,
        'blurb'          => 'A short-term advance against your next salary cheque.',
    ],
    [
        'key'            => 'business',
        'name'           => 'Business loan',
        'min'            => 500000,
        'max'            => 20000000,
        'rate'           => 26,
        'terms'          => [6, 12, 24, 36, 48, 60],
        'default_amount' => 5000000,
        'default_term'   => 24,
        'blurb'          => 'Capital to help your business grow and manage cash flow.',
    ],
    [
        'key'            => 'auto',
        'name'           => 'Auto loan',
        'min'            => 1000000,
        'max'            => 30000000,
        'rate'           => 21,
        'terms'          => [12, 24, 36, 48, 60],
        'default_amount' => 8000000,
        'default_term'   => 36,
        'blurb'          => 'Finance a new or used vehicle with fixed monthly repayments.',
    ],
];

require_once __DIR__ . '/includes/data.php';

// Small escaping helper for this page.
$esc = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/loans.css">

<div class="container loans-page">

    <!-- ============ Intro ============ -->
    <section class="loans-intro" aria-labelledby="loans-heading">
        <p class="loans-label">Loans</p>
        <h1 class="loans-title" id="loans-heading">Borrow with clarity</h1>
        <p class="loans-lede">Choose a loan type, see the numbers and apply online in minutes.</p>
    </section>

    <!-- ============ Loan options ============ -->
    <section id="loans-options" class="loans-section" aria-labelledby="loans-options-heading">
        <header class="loans-head">
            <p class="loans-label">Loan options</p>
            <h2 class="loans-h2" id="loans-options-heading">Loan options</h2>
        </header>

        <div class="loans-options__grid">
            <?php foreach ($loanProducts as $product): ?>
                <article class="loans-option">
                    <p class="loans-option__name"><?= $esc($product['name']) ?></p>
                    <p class="loans-option__blurb"><?= $esc($product['blurb']) ?></p>
                    <p class="loans-option__limit">Up to <?= $esc('₦' . number_format((int) $product['max'], 0, '.', ',')) ?></p>
                    <p class="loans-option__rate">From <?= $esc((int) $product['rate']) ?>% p.a.</p>
                    <a href="#loans-calc" class="loans-option__use" data-loan="<?= $esc($product['key']) ?>">Use in calculator</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>


    <!-- ============ Loan calculator ============ -->
    <section id="loans-calc" class="loans-section" aria-labelledby="loans-calc-heading">
        <header class="loans-head">
            <p class="loans-label">Calculator</p>
            <h2 class="loans-h2" id="loans-calc-heading">Loan calculator</h2>
        </header>

        <div class="loans-chips" role="group" aria-label="Loan type">
            <?php foreach ($loanProducts as $product): ?>
                <?php $pressed = ($product['key'] === 'personal') ? 'true' : 'false'; ?>
                <button type="button" class="loans-chip" aria-pressed="<?= $esc($pressed) ?>"
                    data-loan="<?= $esc($product['key']) ?>"
                    data-min="<?= $esc((int) $product['min']) ?>"
                    data-max="<?= $esc((int) $product['max']) ?>"
                    data-rate="<?= $esc((int) $product['rate']) ?>"
                    data-terms="<?= $esc(implode(',', $product['terms'])) ?>"
                    data-default-amount="<?= $esc((int) $product['default_amount']) ?>"
                    data-default-term="<?= $esc((int) $product['default_term']) ?>">
                    <?= $esc($product['name']) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="loans-field">
            <label for="loans-amount" class="loans-field__label">Loan amount (₦)</label>
            <div class="loans-input-wrap">
                <input type="text" inputmode="numeric" id="loans-amount" autocomplete="off" aria-describedby="loans-amount-hint">
                <input type="range" id="loans-slider" aria-label="Loan amount slider"
                    min="<?= $esc((int) $loanProducts[0]['min']) ?>"
                    max="<?= $esc((int) $loanProducts[0]['max']) ?>"
                    value="<?= $esc((int) $loanProducts[0]['default_amount']) ?>">
            </div>
            <p class="loans-note" id="loans-amount-hint">Type an amount or use the slider.</p>
            <p class="loans-error" id="loans-calc-error" role="alert" hidden></p>
        </div>

        <div class="loans-field">
            <label for="loans-term" class="loans-field__label">Repayment period</label>
            <select id="loans-term">
                <?php foreach ($loanProducts[0]['terms'] as $term): ?>
                    <option value="<?= $esc((int) $term) ?>"<?= ((int) $term === (int) $loanProducts[0]['default_term']) ? ' selected' : '' ?>><?= $esc((int) $term) ?> months</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="loans-field">
            <p class="loans-label">Sample rate</p>
            <p class="loans-rate"><span id="loans-rate"><?= $esc((int) $loanProducts[0]['rate']) ?>% p.a.</span> (fixed, illustrative)</p>
        </div>

        <div class="loans-results" aria-live="polite">
            <p class="loans-result"><span class="loans-result__label">Monthly repayment</span> <span id="loans-monthly">—</span></p>
            <p class="loans-result"><span class="loans-result__label">Total interest</span> <span id="loans-interest">—</span></p>
            <p class="loans-result"><span class="loans-result__label">Total to repay</span> <span id="loans-total">—</span></p>
        </div>

        <details id="loans-schedule" class="loans-schedule">
            <summary>Repayment schedule</summary>
            <div class="loans-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Repayment</th>
                            <th>Principal</th>
                            <th>Interest</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody id="loans-schedule-body"></tbody>
                </table>
            </div>
        </details>

        <button type="button" id="loans-apply-btn" class="loans-btn">Apply for this loan</button>
        <p class="loans-note">Interest is calculated on a reducing balance with equal monthly repayments. No fees are included.</p>
    </section>


    <!-- ============ Apply (demo) ============ -->
    <section id="loans-apply" class="loans-section" aria-labelledby="loans-apply-heading">
        <header class="loans-head">
            <p class="loans-label">Apply</p>
            <h2 class="loans-h2" id="loans-apply-heading">Apply (demo)</h2>
        </header>

        <form id="loans-form" novalidate>
            <div class="loans-field">
                <label for="loans-name" class="loans-field__label">Full name</label>
                <input type="text" id="loans-name" name="name" autocomplete="name" class="loans-input">
                <p class="loans-error" id="loans-name-error" role="alert" hidden></p>
            </div>

            <div class="loans-field">
                <label for="loans-email" class="loans-field__label">Email</label>
                <input type="email" id="loans-email" name="email" autocomplete="email" class="loans-input">
                <p class="loans-error" id="loans-email-error" role="alert" hidden></p>
            </div>

            <div class="loans-field">
                <label for="loans-type" class="loans-field__label">Loan type</label>
                <select id="loans-type" name="loan_type" class="loans-input">
                    <?php foreach ($loanProducts as $product): ?>
                        <option value="<?= $esc($product['key']) ?>"><?= $esc($product['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="loans-error" id="loans-type-error" role="alert" hidden></p>
            </div>

            <div class="loans-field">
                <label for="loans-form-amount" class="loans-field__label">Amount (₦)</label>
                <input type="text" inputmode="numeric" id="loans-form-amount" name="amount" autocomplete="off" class="loans-input">
                <p class="loans-error" id="loans-form-amount-error" role="alert" hidden></p>
            </div>

            <div class="loans-field">
                <label for="loans-income" class="loans-field__label">Monthly income (₦)</label>
                <input type="text" inputmode="numeric" id="loans-income" name="income" autocomplete="off" class="loans-input">
                <p class="loans-error" id="loans-income-error" role="alert" hidden></p>
            </div>

            <button type="submit" class="loans-btn">Submit application</button>
        </form>

        <div id="loans-success" class="loans-success" role="status" hidden>
            <p class="loans-success__title">Application received (demo)</p>
            <p class="loans-success__ref">Reference: <strong id="loans-ref"></strong></p>
            <p class="loans-success__note">Nothing was sent — this is a demo.</p>
            <button type="button" class="loans-btn loans-btn--ghost" id="loans-reset">Start another</button>
        </div>
    </section>

    <p class="loans-illustrative">Rates and limits are illustrative samples.</p>

</div>

<script src="<?= BASE_URL ?>assets/js/loans.js" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>

