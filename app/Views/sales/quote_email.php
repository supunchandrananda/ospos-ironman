<?php
/**
 * @var string $customer_info
 * @var string $company_info
 * @var string $quote_number
 * @var string $transaction_date
 * @var float $amount_due
 * @var float $total
 * @var float $discount
 * @var array $cart
 * @var array $payments
 * @var string $prediscount_subtotal
 * @var float $subtotal
 * @var array $taxes
 * @var array $config
 */
?>

<!doctype html>
<html lang="<?= current_language_code() ?>">

<head>
    <meta charset="utf-8">
    <title><?= lang('Sales.send_quote') ?></title>
    <style><?= file_get_contents(ROOTPATH . 'public/css/invoice_email.css') ?></style>
    <style>
        @page { size: A4 portrait; margin: 13mm; }
        body { margin: 0; color: #303633; font: 9.5pt/1.4 Arial, Helvetica, sans-serif; }
        #page-wrap.ironman-quote-pdf { width: 100%; margin: 0; color: #333936; font-family: Arial, Helvetica, sans-serif; }
        #page-wrap.ironman-quote-pdf .quote-header,
        #page-wrap.ironman-quote-pdf .quote-panels { width: 100%; border-collapse: collapse; table-layout: fixed; }
        #page-wrap.ironman-quote-pdf .quote-header { margin: 0 0 13px; }
        #page-wrap.ironman-quote-pdf .quote-header td { padding: 0 9px 10px 0; border-bottom: 2px solid #23843B; vertical-align: middle; }
        #page-wrap.ironman-quote-pdf .quote-brand { width: 58%; }
        #page-wrap.ironman-quote-pdf #image { display: block; width: auto; height: auto; max-width: 190px; max-height: 68px; }
        #page-wrap.ironman-quote-pdf .quote-company-name { margin-top: 5px; color: #171A18; font-size: 11pt; font-weight: bold; }
        #page-wrap.ironman-quote-pdf .quote-company-details { margin-top: 2px; color: #59615b; font-size: 8pt; line-height: 1.35; }
        #page-wrap.ironman-quote-pdf .quote-title-cell { width: 42%; padding-right: 0; text-align: right; }
        #page-wrap.ironman-quote-pdf .quote-title { color: #171A18; font-size: 23pt; font-weight: bold; line-height: 1.1; }
        #page-wrap.ironman-quote-pdf .quote-panels { margin: 0 0 13px; }
        #page-wrap.ironman-quote-pdf .quote-panels td { width: 50%; padding: 8px 10px; background: #F2F4F2; vertical-align: top; }
        #page-wrap.ironman-quote-pdf .quote-panels td + td { border-left: 4px solid #fff; }
        #page-wrap.ironman-quote-pdf .quote-panels-single td { width: 100%; }
        #page-wrap.ironman-quote-pdf .quote-panel-label { margin-bottom: 4px; color: #23843B; font-size: 8pt; font-weight: bold; text-transform: uppercase; }
        #page-wrap.ironman-quote-pdf .quote-customer-info { margin: 0; color: #303633; font: 8.5pt/1.35 Arial, Helvetica, sans-serif; }
        #page-wrap.ironman-quote-pdf .quote-meta-row { padding: 1px 0; }
        #page-wrap.ironman-quote-pdf .quote-meta-row strong { color: #171A18; }
        #page-wrap.ironman-quote-pdf #items.quote-offer { width: 100%; margin: 0; border-collapse: collapse; table-layout: auto; }
        #page-wrap.ironman-quote-pdf #items.quote-offer thead { display: table-header-group; }
        #page-wrap.ironman-quote-pdf #items.quote-offer th { padding: 6px 5px; background: #171A18; border: 0; border-bottom: 3px solid #23843B; color: #fff; text-align: right; font-size: 8pt; }
        #page-wrap.ironman-quote-pdf #items.quote-offer th:first-child,
        #page-wrap.ironman-quote-pdf #items.quote-offer th:nth-child(2) { text-align: left; }
        #page-wrap.ironman-quote-pdf #items.quote-offer th:first-child { width: 14%; }
        #page-wrap.ironman-quote-pdf #items.quote-offer th:nth-child(2) { width: 32%; }
        #page-wrap.ironman-quote-pdf #items.quote-offer td { padding: 5px; border: 0; border-bottom: 1px solid #E1E5E2; vertical-align: top; font-size: 8.5pt; }
        #page-wrap.ironman-quote-pdf #items.quote-offer tr.item-row { page-break-inside: avoid; }
        #page-wrap.ironman-quote-pdf #items.quote-offer tr.item-row:nth-of-type(even) td { background: #F8F9F8; }
        #page-wrap.ironman-quote-pdf #items.quote-offer td.item-name { color: #171A18; font-weight: bold; }
        #page-wrap.ironman-quote-pdf #items.quote-offer tr.item-row td:nth-last-child(-n+4) { text-align: right; }
        #page-wrap.ironman-quote-pdf .quote-summary { width: 48%; margin: 9px 0 0 auto; border-collapse: collapse; }
        #page-wrap.ironman-quote-pdf .quote-summary th,
        #page-wrap.ironman-quote-pdf .quote-summary td { padding: 4px 7px; border: 0; border-bottom: 1px solid #E1E5E2; }
        #page-wrap.ironman-quote-pdf .quote-summary th { color: #59615b; text-align: left; font-weight: normal; }
        #page-wrap.ironman-quote-pdf .quote-summary td { text-align: right; white-space: nowrap; }
        #page-wrap.ironman-quote-pdf .quote-summary tr.quote-grand-total th,
        #page-wrap.ironman-quote-pdf .quote-summary tr.quote-grand-total td { padding: 7px; background: #EAF3E8; border-top: 2px solid #23843B; color: #23843B; font-size: 12pt; font-weight: bold; }
        #page-wrap.ironman-quote-pdf .quote-notes,
        #page-wrap.ironman-quote-pdf .quote-terms { margin: 13px 0 0; padding: 9px 11px; background: #F2F4F2; border-top: 2px solid #23843B; }
        #page-wrap.ironman-quote-pdf .quote-section-title { margin: 0 0 5px; color: #171A18; font-size: 9pt; font-weight: bold; text-transform: uppercase; }
        #page-wrap.ironman-quote-pdf .quote-note,
        #page-wrap.ironman-quote-pdf .quote-term { margin: 0 0 5px; line-height: 1.35; }
        #page-wrap.ironman-quote-pdf .quote-note:last-child,
        #page-wrap.ironman-quote-pdf .quote-term:last-child { margin-bottom: 0; }
        #page-wrap.ironman-quote-pdf .quote-term-label { color: #23843B; font-size: 7.5pt; font-weight: bold; text-transform: uppercase; }
        #page-wrap.ironman-quote-pdf #barcode { margin: 9px 0 0; padding-top: 5px; border-top: 1px solid #D8DED9; color: #59615b; text-align: center; font-size: 8pt; }
        #page-wrap.ironman-quote-pdf .quote-summary,
        #page-wrap.ironman-quote-pdf .quote-notes,
        #page-wrap.ironman-quote-pdf .quote-terms,
        #page-wrap.ironman-quote-pdf #barcode { page-break-inside: avoid; }
    </style>
</head>

<body>
    <?php
    if (isset($error_message)) {
        echo '<div class="alert alert-dismissible alert-danger">' . $error_message . '</div>';
        exit;
    }
    ?>

    <div id="page-wrap" class="ironman-quote-pdf">
        <table class="quote-header">
            <tr>
                <td class="quote-brand">
                    <?php if (!empty($config['company_logo'])) { ?>
                        <img id="image" src="data:<?= esc($mimetype, 'attr') ?>;base64,<?= base64_encode(file_get_contents('uploads/' . esc($config['company_logo']))) ?>" alt="company_logo">
                    <?php } ?>
                    <?php if (!empty($config['receipt_show_company_name'])) { ?><div class="quote-company-name"><?= esc($config['company']) ?></div><?php } ?>
                    <div class="quote-company-details"><?= nl2br(esc($company_info)) ?></div>
                </td>
                <td class="quote-title-cell">
                    <div class="quote-title">QUOTATION</div>
                </td>
            </tr>
        </table>
        <table class="quote-panels <?= isset($customer) ? '' : 'quote-panels-single' ?>">
            <tr>
                <?php if (isset($customer)) { ?>
                    <td>
                        <div class="quote-panel-label"><?= lang('Sales.customer') ?></div>
                        <div class="quote-customer-info"><?= nl2br(esc($customer_info)) ?></div>
                    </td>
                <?php } ?>
                <td>
                    <div class="quote-panel-label">QUOTE DETAILS</div>
                    <div class="quote-meta-row"><strong><?= lang('Sales.quote_number') ?>:</strong> <?= esc($quote_number) ?></div>
                    <div class="quote-meta-row"><strong><?= lang('Common.date') ?>:</strong> <?= esc($transaction_date) ?></div>
                    <?php if (!empty($employee)) { ?><div class="quote-meta-row"><strong><?= lang('Employees.employee') ?>:</strong> <?= esc($employee) ?></div><?php } ?>
                </td>
            </tr>
        </table>

        <table id="items" class="quote-offer">
            <thead>
            <tr>
                <th><?= lang('Sales.item_number') ?></th>
                <th><?= lang('Sales.item_name') ?></th>
                <th><?= lang('Sales.quantity') ?></th>
                <th><?= lang('Sales.price') ?></th>
                <th><?= lang('Sales.discount') ?></th>
                <?php
                $quote_columns = 6;
                if ($discount > 0) {
                    $quote_columns = $quote_columns + 1;
                ?>
                    <th><?= lang('Sales.customer_discount') ?></th>
                <?php } ?>
                <th><?= lang('Sales.total') ?></th>
            </tr>
            </thead>

            <tbody>
            <?php
            foreach ($cart as $item) {
                if ($item['print_option'] == PRINT_YES) {
            ?>
                    <tr class="item-row">
                        <td><?= esc($item['item_number']) ?></td>
                        <?php if (!empty($item['is_kit_component'])): ?>
                            <?php
                            $componentDescription = (string) $item['description'];
                            if (preg_match('/&(?:[a-z][a-z0-9]+|#[0-9]+|#x[0-9a-f]+);/i', $componentDescription)) {
                                $componentDescription = html_entity_decode($componentDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                            }
                            ?>
                            <td class="item-name"><?= esc($item['name']) ?><div style="margin-top: 3px; color: #59615b; font-size: 8pt; font-weight: normal;"><?= esc($componentDescription) ?></div></td>
                            <td colspan="<?= $quote_columns - 2 ?>"></td>
                        <?php else: ?>
                        <td class="item-name">
                            <?= esc($item['name']) ?>
                            <?php if (!empty($item['description'])) { ?>
                                <?php
                                $descriptionForDisplay = (string) $item['description'];
                                if (preg_match('/&(?:[a-z][a-z0-9]+|#[0-9]+|#x[0-9a-f]+);/i', $descriptionForDisplay)) {
                                    $descriptionForDisplay = html_entity_decode($descriptionForDisplay, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                }
                                ?>
                                <div style="margin-top: 3px; color: #59615b; font-size: 8pt; font-weight: normal;"><?= esc($descriptionForDisplay) ?></div>
                            <?php } ?>
                        </td>
                        <td><?= to_quantity_decimals($item['quantity']) ?></td>
                        <td><?= to_currency($item['price']) ?></td>
                        <td><?= ($item['discount_type'] == FIXED) ? to_currency($item['discount']) : to_decimals($item['discount']) . '%' ?></td>
                        <?php if ($discount > 0): ?>
                            <td><?= to_currency($item['discounted_total'] / $item['quantity']) ?></td>
                        <?php endif; ?>
                        <td class="total-line"><?= to_currency($item['discounted_total']) ?></td>
                        <?php endif; ?>
                    </tr>
            <?php
                }
            }
            ?>

            </tbody>
        </table>

        <table class="quote-summary">
            <tr>
                <th><?= lang('Sales.sub_total') ?></th>
                <td id="subtotal"><?= to_currency(isset($prediscount_subtotal) ? $prediscount_subtotal : $subtotal) ?></td>
            </tr>
            <?php if ($discount > 0) { ?>
                <tr>
                    <th><?= lang('Sales.discount') ?></th>
                    <td><?= to_currency(-$discount) ?></td>
                </tr>
            <?php } ?>
            <?php foreach ($taxes as $tax) { ?>
                <tr>
                    <th><?= (float)$tax['tax_rate'] . '% ' . esc($tax['tax_group']) ?></th>
                    <td id="taxes"><?= to_currency_tax($tax['sale_tax_amount']) ?></td>
                </tr>
            <?php } ?>
            <tr class="quote-grand-total">
                <th><?= lang('Sales.total') ?></th>
                <td id="total"><?= to_currency($total) ?></td>
            </tr>
            <?php foreach (($payments ?? []) as $payment) { ?>
                <?php $splitpayment = explode(':', $payment['payment_type']); ?>
                <tr>
                    <th><?= esc($splitpayment[0]) ?></th>
                    <td id="paid"><?= to_currency($payment['payment_amount']) ?></td>
                </tr>
            <?php } ?>
        </table>

        <?php
        $quoteComment = trim((string) ($comments ?? ''));
        $quoteDefaultComment = trim((string) ($config['quote_default_comments'] ?? ''));
        $paymentMessage = trim((string) ($config['payment_message'] ?? ''));
        $returnPolicy = trim((string) ($config['return_policy'] ?? ''));
        ?>
        <?php if ($quoteComment !== '' || ($quoteDefaultComment !== '' && $quoteDefaultComment !== $quoteComment)) { ?>
            <div class="quote-notes">
                <div class="quote-section-title">QUOTATION NOTES</div>
                <?php if ($quoteComment !== '') { ?><p class="quote-note"><span class="quote-term-label"><?= lang('Sales.comments') ?>:</span> <?= nl2br(esc($quoteComment)) ?></p><?php } ?>
                <?php if ($quoteDefaultComment !== '' && $quoteDefaultComment !== $quoteComment) { ?><p class="quote-note"><span class="quote-term-label">DEFAULT QUOTATION NOTE:</span> <?= nl2br(esc($quoteDefaultComment)) ?></p><?php } ?>
            </div>
        <?php } ?>
        <?php if ($paymentMessage !== '' || $returnPolicy !== '') { ?>
            <div class="quote-terms">
                <div class="quote-section-title">COMMERCIAL TERMS &amp; CONDITIONS</div>
                <?php if ($paymentMessage !== '') { ?><p class="quote-term"><span class="quote-term-label">PAYMENT CONDITIONS:</span> <?= nl2br(esc($paymentMessage)) ?></p><?php } ?>
                <?php if ($returnPolicy !== '') { ?><p class="quote-term"><span class="quote-term-label"><?= lang('Common.return_policy') ?>:</span> <?= nl2br(esc($returnPolicy)) ?></p><?php } ?>
            </div>
        <?php } ?>
            <div id="barcode">
                QUOTE REFERENCE: <?= esc($quote_number) ?>
            </div>
    </div>
</body>

</html>
