
<?php
/**
 * IRONMAN 4x4 SL - Sales Quotation
 *
 * Presentation-only quotation template.
 * Existing sales, payment, tax, email and print workflows are preserved.
 *
 * @var int $sale_id_num
 * @var bool $print_after_sale
 * @var string $customer_info
 * @var string $company_info
 * @var string $quote_number
 * @var string $transaction_date
 * @var float $total
 * @var float $discount
 * @var array $cart
 * @var float $subtotal
 * @var string $prediscount_subtotal
 * @var array $taxes
 * @var array $payments
 * @var array $config
 */
?>

<?= view('partial/header') ?>

<style>
    /* Simple IRONMAN quotation layout - presentation only */
    #page-wrap.ironman-quote {
        max-width: 960px;
        margin: 24px auto 40px;
        padding: 30px 34px;
        background: #fff;
        color: #303030;
        font: 12px/1.45 Arial, Helvetica, sans-serif;
    }

    #page-wrap.ironman-quote * { box-sizing: border-box; }

    #page-wrap.ironman-quote .quote-top {
        width: 100%;
        margin-bottom: 24px;
        border-collapse: collapse;
    }

    #page-wrap.ironman-quote .quote-top td {
        padding: 0;
        vertical-align: top;
        border: 0 !important;
    }

    #page-wrap.ironman-quote .quote-logo {
        display: block;
        width: auto;
        max-width: 150px;
        max-height: 52px;
        height: auto;
        margin-bottom: 12px;
    }

    #page-wrap.ironman-quote .quote-company {
        color: #555;
        font-size: 10px;
        line-height: 1.45;
    }

    #page-wrap.ironman-quote .quote-title {
        margin: 0 0 1px;
        color: #292929;
        font-size: 25px;
        font-weight: 700;
        line-height: 1.2;
    }

    #page-wrap.ironman-quote .quote-number {
        color: #23843B;
        font-size: 12px;
        font-weight: 700;
    }

    #page-wrap.ironman-quote .quote-info {
        width: 100%;
        margin: 0 0 24px;
        border-collapse: collapse;
    }

    #page-wrap.ironman-quote .quote-info td {
        width: 50%;
        padding: 0 18px 0 0;
        vertical-align: top;
        border: 0 !important;
    }

    #page-wrap.ironman-quote .quote-info td:last-child {
        padding-right: 0;
        padding-left: 18px;
    }

    #page-wrap.ironman-quote .section-label {
        margin: 0 0 7px;
        color: #333;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
    }

    #page-wrap.ironman-quote .customer-content,
    #page-wrap.ironman-quote .quote-meta {
        color: #555;
        font-size: 11px;
        line-height: 1.55;
    }

    #page-wrap.ironman-quote .meta-row { margin-bottom: 2px; }
    #page-wrap.ironman-quote .meta-row strong {
        display: inline-block;
        min-width: 75px;
        color: #333;
    }

    #page-wrap.ironman-quote .quote-items {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        table-layout: auto;
    }

    #page-wrap.ironman-quote .quote-items thead { display: table-header-group; }

    #page-wrap.ironman-quote .quote-items th {
        padding: 9px 7px;
        background: #303030;
        color: #fff;
        border: 1px solid #303030;
        font-size: 10px;
        font-weight: 700;
        text-align: right;
        text-transform: uppercase;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    #page-wrap.ironman-quote .quote-items th:first-child,
    #page-wrap.ironman-quote .quote-items th:nth-child(2) { text-align: left; }

    #page-wrap.ironman-quote .quote-items td {
        padding: 8px 7px;
        border: 1px solid #d8d8d8;
        vertical-align: top;
        font-size: 11px;
    }

    #page-wrap.ironman-quote .quote-items td.item-name {
        color: #303030;
        font-weight: 600;
    }

    #page-wrap.ironman-quote .item-description {
        margin-top: 2px;
        color: #666;
        font-size: 10px;
        font-weight: 400;
        line-height: 1.35;
    }

    #page-wrap.ironman-quote .quote-items td.numeric {
        text-align: right;
        white-space: nowrap;
    }

    #page-wrap.ironman-quote .quote-items td.quantity { text-align: center; }

    #page-wrap.ironman-quote .quote-items tr,
    #page-wrap.ironman-quote .quote-bottom,
    #page-wrap.ironman-quote .quote-terms {
        page-break-inside: avoid;
    }

    #page-wrap.ironman-quote .serial-row td {
        color: #666;
        font-size: 10px;
        padding-top: 3px;
    }

    #page-wrap.ironman-quote .quote-bottom {
        width: 100%;
        margin-top: 24px;
        border-collapse: collapse;
    }

    #page-wrap.ironman-quote .quote-bottom > tbody > tr > td {
        width: 50%;
        padding: 0;
        vertical-align: top;
        border: 0 !important;
    }

    #page-wrap.ironman-quote .terms-cell { padding-right: 22px !important; }
    #page-wrap.ironman-quote .summary-cell { padding-left: 8px !important; }

    #page-wrap.ironman-quote .terms-content {
        color: #555;
        font-size: 10px;
        line-height: 1.45;
    }

    #page-wrap.ironman-quote .terms-content p { margin: 0 0 5px; }
    #page-wrap.ironman-quote .terms-content ul {
        margin: 4px 0 0;
        padding-left: 15px;
    }
    #page-wrap.ironman-quote .terms-content li { margin-bottom: 3px; }

    #page-wrap.ironman-quote .quote-summary {
        width: 100%;
        border-collapse: collapse;
    }

    #page-wrap.ironman-quote .quote-summary th,
    #page-wrap.ironman-quote .quote-summary td {
        padding: 7px 8px;
        border: 1px solid #bdbdbd;
        font-size: 10px;
    }

    #page-wrap.ironman-quote .quote-summary th {
        width: 42%;
        color: #444;
        font-weight: 600;
        text-align: left;
        text-transform: uppercase;
    }

    #page-wrap.ironman-quote .quote-summary td {
        color: #333;
        text-align: right;
        white-space: nowrap;
    }

    #page-wrap.ironman-quote .quote-summary tr.grand-total th,
    #page-wrap.ironman-quote .quote-summary tr.grand-total td {
        border-top: 2px solid #23843B;
        font-size: 12px;
        font-weight: 700;
    }

    #page-wrap.ironman-quote .quote-return-policy {
        width: 100%;
        margin: 18px auto 0;
        padding-top: 10px;
        border-top: 1px solid #ddd;
        color: #555;
        font-size: 10px;
        line-height: 1.45;
        text-align: center;
    }

    #page-wrap.ironman-quote .quote-return-policy .section-label {
        margin-bottom: 5px;
        text-align: center;
    }

    #page-wrap.ironman-quote .quote-footer {
        margin-top: 24px;
        padding-top: 8px;
        border-top: 1px solid #ddd;
        color: #777;
        font-size: 9px;
        text-align: center;
    }

    @media screen and (max-width: 700px) {
        #page-wrap.ironman-quote { margin: 10px; padding: 18px 14px; }
        #page-wrap.ironman-quote .quote-top,
        #page-wrap.ironman-quote .quote-top tbody,
        #page-wrap.ironman-quote .quote-top tr,
        #page-wrap.ironman-quote .quote-top td,
        #page-wrap.ironman-quote .quote-info,
        #page-wrap.ironman-quote .quote-info tbody,
        #page-wrap.ironman-quote .quote-info tr,
        #page-wrap.ironman-quote .quote-info td,
        #page-wrap.ironman-quote .quote-bottom,
        #page-wrap.ironman-quote .quote-bottom tbody,
        #page-wrap.ironman-quote .quote-bottom tr,
        #page-wrap.ironman-quote .quote-bottom td {
            display: block;
            width: 100%;
        }
        #page-wrap.ironman-quote .quote-title-cell { padding-top: 18px; }
        #page-wrap.ironman-quote .quote-info td:last-child { padding: 14px 0 0; }
        #page-wrap.ironman-quote .terms-cell,
        #page-wrap.ironman-quote .summary-cell { padding: 0 !important; }
        #page-wrap.ironman-quote .summary-cell { margin-top: 18px; }
    }

    @media print {
        #page-wrap.ironman-quote {
            max-width: none;
            margin: 0;
            padding: 0;
        }
        #page-wrap.ironman-quote .quote-items th {
            background: #303030 !important;
            color: #fff !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<?php
if (isset($error_message)) {
    echo '<div class="alert alert-dismissible alert-danger">' . esc($error_message) . '</div>';
    exit;
}
?>

<?php if (!empty($customer_email)): ?>
    <script type="text/javascript">
        $(document).ready(function() {
            const send_email = function() {
                $.get('<?= site_url() . esc("/sales/sendPdf/$sale_id_num/quote") ?>',
                    function(response) {
                        $.notify({
                            message: response.message
                        }, {
                            type: response.success ? 'success' : 'danger'
                        });
                    },
                    'json'
                );
            };

            $("#show_email_button").click(send_email);

            <?php if (!empty($email_receipt)): ?>
                send_email();
            <?php endif; ?>
        });
    </script>
<?php endif; ?>

<?= view('partial/print_receipt', [
    'print_after_sale' => $print_after_sale,
    'selected_printer' => 'invoice_printer'
]) ?>

<div class="print_hide" id="control_buttons" style="text-align: right;">
    <?= pluginContent('sales_quote_buttons', ['saleId' => $sale_id_num]) ?>

    <a href="javascript:printdoc();">
        <div class="btn btn-info btn-sm" id="show_print_button">
            <span class="glyphicon glyphicon-print">&nbsp;</span><?= lang('Common.print') ?>
        </div>
    </a>

    <?php if (isset($customer_email) && !empty($customer_email)): ?>
        <a href="javascript:void(0);">
            <div class="btn btn-info btn-sm" id="show_email_button">
                <span class="glyphicon glyphicon-envelope">&nbsp;</span><?= lang('Sales.send_quote') ?>
            </div>
        </a>
    <?php endif; ?>

    <?= anchor(
        'sales',
        '<span class="glyphicon glyphicon-shopping-cart">&nbsp;</span>' . lang('Sales.register'),
        ['class' => 'btn btn-info btn-sm', 'id' => 'show_sales_button']
    ) ?>

    <?= form_open('sales/discardsuspendedsale', ['id' => 'discard_quote_form']) ?>
        <?= form_button(
            ['name' => 'discard_quote_button', 'type' => 'submit'],
            '<span class="glyphicon glyphicon-remove">&nbsp;</span>' . lang('Sales.discard'),
            ['class' => 'btn btn-danger btn-sm', 'id' => 'discard_quote_button']
        ) ?>
    <?= form_close() ?>
</div>

<div id="page-wrap" class="ironman-quote">

    <?php
    $quoteComment = trim((string) ($comments ?? ''));
    $quoteDefaultComment = trim((string) ($config['quote_default_comments'] ?? ''));
    $quoteDefaultComment = preg_replace(
        '/^terms\s*(?:&amp;|&)\s*conditions\s*[:\-]?\s*/i',
        '',
        $quoteDefaultComment
    );
    $paymentMessage = trim((string) ($config['payment_message'] ?? ''));
    $returnPolicy = trim((string) ($config['return_policy'] ?? ''));
    $quoteColumnCount = $discount > 0 ? 7 : 6;
    ?>

    <!-- Compact document heading -->
    <table class="quote-top">
        <tr>
            <td>
                <img
                    class="quote-logo"
                    src="<?= base_url('images/receipt-logo-black.jpg') ?>"
                    alt="IRONMAN 4x4"
                >

                <div class="quote-company">
                    <?php if (!empty($config['receipt_show_company_name'])): ?>
                        <strong><?= esc($config['company'] ?? '') ?></strong><br>
                    <?php endif; ?>
                    <?= nl2br(esc($company_info ?? '')) ?>
                </div>
            </td>
            <td class="quote-title-cell">
                <h1 class="quote-title">QUOTATION</h1>
            </td>
        </tr>
    </table>

    <!-- Customer and quotation details -->
    <table class="quote-info">
        <tr>
            <td>
                <div class="section-label">Quotation Details</div>
                <div class="quote-meta">
                    <div class="meta-row">
                        <strong><?= lang('Sales.quote_number') ?>:</strong>
                        <?= esc($quote_number) ?>
                    </div>
                    <div class="meta-row">
                        <strong><?= lang('Common.date') ?>:</strong>
                        <?= esc($transaction_date) ?>
                    </div>
                    <?php if (!empty($employee)): ?>
                        <div class="meta-row">
                            <strong><?= lang('Employees.employee') ?>:</strong>
                            <?= esc($employee) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </td>
            <td>
                <?php if (isset($customer)): ?>
                    <div class="section-label"><?= lang('Sales.customer') ?></div>
                    <div class="customer-content">
                        <?= nl2br(esc($customer_info ?? '')) ?>
                    </div>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <!-- Quoted products -->
    <table id="items" class="quote-items">
        <thead>
            <tr>
                <th><?= lang('Sales.item_number') ?></th>
                <th><?= lang('Sales.item_name') ?></th>
                <th><?= lang('Sales.quantity') ?></th>
                <th><?= lang('Sales.price') ?></th>
                <th><?= lang('Sales.discount') ?></th>
                <?php if ($discount > 0): ?>
                    <th><?= lang('Sales.customer_discount') ?></th>
                <?php endif; ?>
                <th><?= lang('Sales.total') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cart as $item): ?>
                <?php if ($item['print_option'] == PRINT_YES): ?>
                    <tr class="item-row">
                        <td><?= esc($item['item_number']) ?></td>
                        <?php if (!empty($item['is_kit_component'])): ?>
                            <td class="item-name">
                                <?= esc($item['name']) ?>
                                <?php
                                $componentDescription = (string) $item['description'];
                                if (preg_match('/&(?:[a-z][a-z0-9]+|#[0-9]+|#x[0-9a-f]+);/i', $componentDescription)) {
                                    $componentDescription = html_entity_decode($componentDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                }
                                ?>
                                <div class="item-description"><?= esc($componentDescription) ?></div>
                            </td>
                            <td colspan="<?= $quoteColumnCount - 2 ?>"></td>
                        <?php else: ?>
                        <td class="item-name">
                            <?= esc($item['name']) ?>
                            <?php if (!empty($item['description'])): ?>
                                <?php
                                $descriptionForDisplay = (string) $item['description'];
                                if (preg_match(
                                    '/&(?:[a-z][a-z0-9]+|#[0-9]+|#x[0-9a-f]+);/i',
                                    $descriptionForDisplay
                                )) {
                                    $descriptionForDisplay = html_entity_decode(
                                        $descriptionForDisplay,
                                        ENT_QUOTES | ENT_HTML5,
                                        'UTF-8'
                                    );
                                }
                                ?>
                                <div class="item-description">
                                    <?= esc($descriptionForDisplay) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="quantity">
                            <?= to_quantity_decimals($item['quantity']) ?>
                        </td>
                        <td class="numeric"><?= to_currency($item['price']) ?></td>
                        <td class="numeric">
                            <?= ($item['discount_type'] == FIXED)
                                ? to_currency($item['discount'])
                                : to_decimals($item['discount']) . '%' ?>
                        </td>
                        <?php if ($discount > 0): ?>
                            <td class="numeric">
                                <?= to_currency(
                                    $item['discounted_total'] / $item['quantity']
                                ) ?>
                            </td>
                        <?php endif; ?>
                        <td class="numeric">
                            <?= to_currency($item['discounted_total']) ?>
                        </td>
                        <?php endif; ?>
                    </tr>

                    <?php if (empty($item['is_kit_component']) && $item['is_serialized'] && trim((string) ($item['serialnumber'] ?? '')) !== ''): ?>
                        <tr class="serial-row">
                            <td colspan="<?= $quoteColumnCount - 1 ?>"></td>
                            <td class="numeric">
                                <?= esc($item['serialnumber']) ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Terms on the left, financial summary on the right -->
    <table class="quote-bottom">
        <tr>
            <td class="terms-cell">
                <?php if (
                    $quoteComment !== '' ||
                    $quoteDefaultComment !== '' ||
                    $paymentMessage !== '' ||
                    $returnPolicy !== ''
                ): ?>
                    <div class="section-label">Terms &amp; Conditions</div>
                    <div class="terms-content">
                        <?php if ($quoteComment !== ''): ?>
                            <p>
                                <strong><?= lang('Sales.comments') ?>:</strong>
                                <?= nl2br(esc($quoteComment)) ?>
                            </p>
                        <?php endif; ?>

                        <?php if (
                            $quoteDefaultComment !== '' &&
                            $quoteDefaultComment !== $quoteComment
                        ): ?>
                            <p><?= nl2br(esc($quoteDefaultComment)) ?></p>
                        <?php endif; ?>

                        <?php if ($paymentMessage !== ''): ?>
                            <p><?= nl2br(esc($paymentMessage)) ?></p>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>
            </td>

            <td class="summary-cell">
                <table class="quote-summary">
                    <?php if ($discount > 0): ?>
                        <tr>
                            <th><?= lang('Sales.discount') ?></th>
                            <td><?= to_currency(-$discount) ?></td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($taxes as $tax): ?>
                        <tr>
                            <th>
                                <?= (float) $tax['tax_rate'] ?>%
                                <?= esc($tax['tax_group']) ?>
                            </th>
                            <td><?= to_currency_tax($tax['sale_tax_amount']) ?></td>
                        </tr>
                    <?php endforeach; ?>

                    <tr class="grand-total">
                        <th><?= lang('Sales.total') ?></th>
                        <td><?= to_currency($total) ?></td>
                    </tr>

                    <?php foreach ($payments as $payment): ?>
                        <?php $splitpayment = explode(':', $payment['payment_type']); ?>
                        <tr>
                            <th><?= esc($splitpayment[0]) ?></th>
                            <td><?= to_currency($payment['payment_amount']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </td>
        </tr>
    </table>

    <?php if ($returnPolicy !== ''): ?>
        <div class="quote-return-policy">
            <div class="section-label"><?= lang('Common.return_policy') ?></div>
            <div><?= nl2br(esc($returnPolicy)) ?></div>
        </div>
    <?php endif; ?>

    <div class="quote-footer">
        <?= esc($config['company'] ?? '') ?>
        &nbsp;|&nbsp;
        <?= lang('Sales.quote_number') ?>: <?= esc($quote_number) ?>
    </div>

</div>

<script type="text/javascript">
    $(window).on("load", function() {
        if (window.jsPrintSetup) {

            <?php if (!$config['print_header']): ?>
                jsPrintSetup.setOption('headerStrLeft', '');
                jsPrintSetup.setOption('headerStrCenter', '');
                jsPrintSetup.setOption('headerStrRight', '');
            <?php endif; ?>

            <?php if (!$config['print_footer']): ?>
                jsPrintSetup.setOption('footerStrLeft', '');
                jsPrintSetup.setOption('footerStrCenter', '');
                jsPrintSetup.setOption('footerStrRight', '');
            <?php endif; ?>

        }
    });
</script>

<?= view('partial/footer') ?>
