<?php
/**
 * @var bool $print_after_sale
 * @var string $transaction_time
 * @var int $receiving_id
 * @var string $employee
 * @var array $cart
 * @var string $comment
 * @var bool $show_stock_locations
 * @var float $total
 * @var string $mode
 * @var string $payment_type
 * @var float $amount_tendered
 * @var float $amount_change
 * @var string $barcode
 * @var array $config
 */
?>

<?= view('partial/header') ?>

<?php
if (isset($error_message)) {
    echo '<div class="alert alert-dismissible alert-danger">' . esc($error_message) . '</div>';
    exit;
}

echo view('partial/print_receipt', ['print_after_sale', $print_after_sale, 'selected_printer' => 'receipt_printer']) ?>

<div class="print_hide" id="control_buttons" style="text-align: right;">
    <a href="javascript:printdoc();">
        <div class="btn btn-info btn-sm" id="show_print_button">
            <?= '<span class="glyphicon glyphicon-print">&nbsp;</span>' . lang('Common.print') ?>
        </div>
    </a>
    <?= anchor("receivings", '<span class="glyphicon glyphicon-save">&nbsp;</span>' . lang('Receivings.register'), ['class' => 'btn btn-info btn-sm', 'id' => 'show_sales_button']) ?>
</div>

<div id="receipt_wrapper">
    <div id="receipt_header" style="font-family: Arial, sans-serif; color: #202820;">
        <!-- <?php if ($config['company_logo'] != '') { ?>
            <div id="company_name">
                <img id="image" src="<?= base_url('uploads/' . esc($config['company_logo'], 'url')) ?>" alt="company_logo">
            </div>
        <?php } ?> -->

        <div
            style="display: flex; align-items: center; justify-content: center; gap: 8mm; margin: 0 auto 7mm; max-width: 180mm; text-align: left;">
            <img id="image" src="<?= esc(base_url('images/receipt-logo-black.jpg'), 'attr') ?>" alt="IRONMAN 4x4"
                style="width: 55mm; max-width: 40%; height: auto; flex-shrink: 0;">
            <div style="flex: 1; min-width: 0;">
                <div id="company_name" style="font-size: 18px; font-weight: 700; margin-bottom: 2mm;">
                    <?= esc($config['company']) ?>
                </div>
                <div id="company_address" style="font-size: 12px; line-height: 1.5; font-weight: 700;">
                    <?= nl2br(esc($config['address'])) ?>
                </div>
                <div id="company_phone" style="font-size: 12px; margin: 1mm 0 0; font-weight: 700;">
                    <?= esc($config['phone']) ?>
                </div>
            </div>
        </div>

        <div style="border-top: 2px solid #78be20; padding-top: 5mm;">
            <div id="sale_receipt"
                style="font-size: 22px; font-weight: 700; letter-spacing: 0.06em; margin-bottom: 2mm;">GOODS RECEIVED
                NOTE</div>
            <div id="sale_time" style="font-size: 12px; color: #4b5563; font-weight: 700;">Date:
                <?= esc($transaction_time) ?>
            </div>
        </div>
    </div>

    <div id="receipt_general_info">
        <?php if (isset($supplier)) { ?>
            <div id="customer">
                <!-- <?= lang('Suppliers.supplier') . esc(": $supplier") ?> -->
                 <strong><?= lang('Suppliers.supplier') ?>:</strong> <?= esc($supplier) ?>
            </div>
        <?php } ?>
        <div id="sale_id">
            <strong>GRN No:</strong> <?= esc($receiving_id) ?></div>
        <?php if (!empty($reference)) { ?>
            <div id="reference">
                <!-- <?= lang('Receivings.reference') . esc(": $reference") ?> -->
                 <strong><?= lang('Receivings.reference') ?>:</strong> <?= esc($reference) ?>
            </div>
        <?php } ?>
        <div id="employee">
            <!-- <?= lang('Employees.employee') . esc(": $employee") ?> -->
              <strong><?= lang('Employees.employee') ?>:</strong> <?= esc($employee) ?>
        </div>
    </div>

    <?php if (isset($comment) && trim($comment) !== '') { ?>
        <div id="receiving_remarks" style="margin-top: 8mm; padding: 4mm; border: 1px solid #d1d5db;">
            <strong>Receiving Remarks</strong>
            <div style="margin-top: 2mm;"><?= nl2br(esc($comment)) ?></div>
        </div>
    <?php } ?>

    <table id="receipt_items">
        <tr>
            <th style="width: 25%;"><?= lang('Items.item') ?></th>
            <th style="width: 30%;"><?= lang('Items.description') ?></th>
            <th style="width: 15%;"><?= lang('Common.price') ?></th>
            <th style="width: 15%;"><?= lang('Sales.quantity') ?></th>
            <th style="width: 15%; text-align: right;"><?= lang('Sales.total') ?></th>
        </tr>

        <?php foreach (array_reverse($cart, true) as $item) { ?>
            <tr>
                <td><?= esc($item['name'] . ' ' . $item['attribute_values']) ?></td>
                <td><?= esc($item['description']) ?></td>
                <td><?= to_currency($item['price']) ?></td>
                <td><?= to_quantity_decimals($item['quantity']) . ' ' . ($show_stock_locations ? ' [' . esc($item['stock_name']) . ']' : '') ?>&nbsp;&nbsp;&nbsp;x
                    <?= $item['receiving_quantity'] != 0 ? to_quantity_decimals($item['receiving_quantity']) : 1 ?>
                </td>
                <td>
                    <div class="total-value"><?= to_currency($item['total']) ?></div>
                </td>
            </tr>
            <tr>
                <td colspan="5"><?= esc($item['serialnumber']) ?></td>
            </tr>
            <?php if ($item['discount'] > 0) { ?>
                <tr>
                    <?php if ($item['discount_type'] == FIXED) { ?>
                        <td colspan="4" class="discount"><?= to_currency($item['discount']) . ' ' . lang('Sales.discount') ?></td>
                    <?php } elseif ($item['discount_type'] == PERCENT) { ?>
                        <td colspan="4" class="discount">
                            <?= to_decimals($item['discount']) . ' ' . lang('Sales.discount_included') ?>
                        </td>
                    <?php } ?>
                </tr>
            <?php } ?>
        <?php } ?>
        <tr>
            <td colspan="4" style="text-align: right; background: #edf7e8; border-top: 3px solid #78be20; padding: 10px 12px; font-size: 15px; font-weight: 700; letter-spacing: 0.04em;">
                GRAND TOTAL
            </td>
            <td style="text-align: right; background: #edf7e8; border-top: 3px solid #78be20; padding: 10px 12px; font-size: 18px; font-weight: 700; white-space: nowrap;">
                <?= to_currency($total) ?>
            </td>
        </tr>
        <?php if ($mode != 'requisition') { ?>
            <!-- <tr>
                <td colspan="4" style="text-align: right;"><?= lang('Sales.payment') ?></td>
                <td>
                    <div class="total-value"><?= esc($payment_type) ?></div>
                </td>
            </tr> -->

            <?php if (isset($amount_change)) { ?>
                <tr>
                    <td colspan="4" style="text-align: right;"><?= lang('Sales.amount_tendered') ?></td>
                    <td>
                        <div class="total-value"><?= to_currency($amount_tendered) ?></div>
                    </td>
                </tr>

                <tr>
                    <td colspan="4" style="text-align: right;"><?= lang('Sales.change_due') ?></td>
                    <td>
                        <div class="total-value"><?= $amount_change ?></div>
                    </td>
                </tr>
            <?php } ?>
        <?php } ?>
    </table>

    <!-- <div id="sale_return_policy">
        <?= nl2br(esc($config['return_policy'])) ?>
    </div> -->

    <div id="barcode">
        <?= $barcode ?><br>
        <?= $receiving_id ?>
    </div>
</div>

<?= view('partial/footer') ?>
