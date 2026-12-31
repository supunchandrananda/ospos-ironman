<?php
/**
 * @var string $transaction_time
 * @var int $sale_id
 * @var string $invoice_number
 * @var string $employee
 * @var array $cart
 * @var float $discount
 * @var float $prediscount_subtotal
 * @var float $subtotal
 * @var array $taxes
 * @var float $total
 * @var array $payments
 * @var float $amount_change
 * @var string $barcode
 * @var array $config
 */
?>

<div id="receipt_wrapper" style="font-size: <?= $config['receipt_font_size'] ?>px;">
    <div id="receipt_header" style="font-family: Arial, sans-serif; color: #202820; margin-bottom: 4mm;">
        <div style="display: flex; align-items: center; justify-content: center; gap: 8mm; margin: 0 auto 4mm; max-width: 180mm; text-align: left;">
            <img id="image" src="<?= esc(base_url('images/receipt-logo-black.jpg'), 'attr') ?>" alt="IRONMAN 4x4" style="width: 50mm; max-width: 40%; height: auto; flex-shrink: 0;">
            <div style="flex: 1; min-width: 0;">
                <?php if ($config['receipt_show_company_name']) { ?>
                    <div id="company_name" style="font-size: 18px; font-weight: 700; margin-bottom: 2mm;"><?= nl2br(esc($config['company'])) ?></div>
                <?php } ?>

                <div id="company_address" style="font-size: 12px; line-height: 1.5;"><?= nl2br(esc($config['address'])) ?></div>
                <div id="company_phone" style="font-size: 12px; margin: 1mm 0 0;"><?= esc($config['phone']) ?></div>

                <!-- <?php if ($config['company_logo'] != '') { ?>
                    <div style="margin-top: 2mm;">
                        <img src="<?= base_url('uploads/' . esc($config['company_logo'], 'url')) ?>" alt="company_logo" style="max-width: 28mm; max-height: 12mm; height: auto;">
                    </div>
                <?php } ?> -->
            </div>
        </div>

        <div style="border-top: 2px solid #78be20; padding-top: 3mm;">
            <div id="sale_receipt" style="font-size: 22px; font-weight: 700; letter-spacing: 0.04em; margin-bottom: 1mm;"><?= lang('Sales.receipt') ?></div>
            <div id="sale_time" style="font-size: 11px; color: #4b5563;"><?= esc($transaction_time) ?></div>
        </div>
    </div>

    <div id="receipt_general_info" style="display: flex; flex-wrap: wrap; gap: 2mm 8mm; margin: 0 0 4mm; padding: 3mm 4mm; background: #f6f8f5; border-left: 2px solid #78be20; font-size: 11px;">
        <?php if (isset($customer)) { ?>
            <div id="customer"><strong><?= lang('Customers.customer') ?>:</strong> <span style="font-weight: 400;"><?= esc($customer) ?></span></div>
        <?php } ?>

        <div id="sale_id"><strong><?= lang('Sales.id') ?>:</strong> <span style="font-weight: 400;"><?= esc($sale_id) ?></span></div>

        <?php if (!empty($invoice_number)) { ?>
            <div id="invoice_number"><strong><?= lang('Sales.invoice_number') ?>:</strong> <span style="font-weight: 400;"><?= esc($invoice_number) ?></span></div>
        <?php } ?>

        <div id="employee"><strong><?= lang('Employees.employee') ?>:</strong> <span style="font-weight: 400;"><?= esc($employee) ?></span></div>
    </div>

    <table id="receipt_items" style="width: 100%; table-layout: fixed; border-collapse: collapse; margin-top: 3mm; margin-bottom: 4mm; font-size: 11px;">
        <tr>
            <th style="width: <?= $config['receipt_show_tax_ind'] ? '40%' : '42%' ?>; text-align: left; padding: 2mm; border-bottom: 1px solid #aeb8aa;"><?= lang('Items.item') ?> / <?= lang('Sales.description_abbrv') ?></th>
            <th style="width: 18%; text-align: right; padding: 2mm; border-bottom: 1px solid #aeb8aa;">Unit <?= lang('Sales.price') ?></th>
            <th style="width: 15%; text-align: right; padding: 2mm; border-bottom: 1px solid #aeb8aa;"><?= lang('Sales.quantity') ?></th>
            <th style="width: <?= $config['receipt_show_tax_ind'] ? '19%' : '25%' ?>; text-align: right; padding: 2mm; border-bottom: 1px solid #aeb8aa;"><?= lang('Sales.total') ?></th>
            <?php if ($config['receipt_show_tax_ind']) { ?>
                <th style="width: 8%; text-align: center; padding: 2mm; border-bottom: 1px solid #aeb8aa;"><?= lang('Sales.tax') ?></th>
            <?php } ?>
        </tr>
        <?php
        foreach ($cart as $item) {
            if ($item['print_option'] == PRINT_YES) {
        ?>
                <tr style="page-break-inside: avoid;">
                    <td style="padding: 2mm; vertical-align: top; overflow-wrap: anywhere; border-bottom: 1px solid #e2e8df;">
                        <?php if (!empty($item['is_kit_component'])) { ?>
                            <div><strong><?= lang('Sales.item_number') ?>:</strong> <?= esc($item['item_number']) ?></div>
                            <strong style="font-size: 12px;"><?= esc(ucfirst($item['name'] . ' ' . $item['attribute_values'])) ?></strong>
                            <div style="margin-top: 1mm; font-size: 10px; font-weight: 400;"><?= esc($item['description']) ?></div>
                        <?php } else { ?>
                            <strong style="font-size: 12px;"><?= esc(ucfirst($item['name'] . ' ' . $item['attribute_values'])) ?></strong>
                            <?php if ($config['receipt_show_description']) { ?>
                                <div style="margin-top: 1mm; font-size: 10px; font-weight: 400;"><?= esc($item['description']) ?></div>
                            <?php } ?>
                            <?php if ($config['receipt_show_serialnumber']) { ?>
                                <div style="margin-top: 1mm; font-size: 9px; color: #4b5563; overflow-wrap: anywhere;"><?= esc($item['serialnumber']) ?></div>
                            <?php } ?>
                        <?php } ?>
                    </td>
                    <?php if (!empty($item['is_kit_component'])) { ?>
                        <td colspan="3" style="border-bottom: 1px solid #e2e8df;"></td>
                    <?php } else { ?>
                        <td style="padding: 2mm; text-align: right; vertical-align: top; white-space: nowrap; border-bottom: 1px solid #e2e8df;"><?= to_currency($item['price']) ?></td>
                        <td style="padding: 2mm; text-align: right; vertical-align: top; white-space: nowrap; border-bottom: 1px solid #e2e8df;"><?= to_quantity_decimals($item['quantity']) ?></td>
                        <td style="padding: 2mm; text-align: right; vertical-align: top; white-space: nowrap; border-bottom: 1px solid #e2e8df; font-weight: 600;"><?= to_currency($item[($config['receipt_show_total_discount'] ? 'total' : 'discounted_total')]) ?></td>
                    <?php } ?>
                    <?php if ($config['receipt_show_tax_ind']) { ?>
                        <td style="padding: 2mm; text-align: center; vertical-align: top; border-bottom: 1px solid #e2e8df;"><?= empty($item['is_kit_component']) ? esc($item['taxed_flag']) : '' ?></td>
                    <?php } ?>
                </tr>
                <?php if (empty($item['is_kit_component']) && $item['discount'] > 0) { ?>
                    <tr style="background: #fafbf9;">
                        <?php if ($item['discount_type'] == FIXED) { ?>
                            <td colspan="3" class="discount" style="padding: 1.5mm 2mm; text-align: right; font-size: 10px;"><?= to_currency($item['discount']) . " " . lang('Sales.discount') ?></td>
                        <?php } elseif ($item['discount_type'] == PERCENT) { ?>
                            <td colspan="3" class="discount" style="padding: 1.5mm 2mm; text-align: right; font-size: 10px;"><?= to_decimals($item['discount']) . " " . lang('Sales.discount_included') ?></td>
                        <?php } ?>
                        <td style="padding: 1.5mm 2mm; text-align: right; white-space: nowrap;"><?= to_currency($item['discounted_total']) ?></td>
                        <?php if ($config['receipt_show_tax_ind']) { ?><td></td><?php } ?>
                    </tr>
        <?php
                }
            }
        }
        ?>

        <?php if ($config['receipt_show_total_discount'] && $discount > 0) { ?>
            <tr>
                <td colspan="3" style="padding: 1.5mm 2mm; text-align: right; border-top: 1px solid #aeb8aa;"><?= lang('Sales.sub_total') ?></td>
                <td style="padding: 1.5mm 2mm; text-align: right; border-top: 1px solid #aeb8aa; white-space: nowrap;"><?= to_currency($prediscount_subtotal) ?></td>
                <?php if ($config['receipt_show_tax_ind']) { ?><td></td><?php } ?>
            </tr>
            <tr>
                <td colspan="3" style="padding: 1.5mm 2mm; text-align: right;"><?= lang('Sales.customer_discount') ?>:</td>
                <td style="padding: 1.5mm 2mm; text-align: right; white-space: nowrap;"><?= to_currency($discount * -1) ?></td>
                <?php if ($config['receipt_show_tax_ind']) { ?><td></td><?php } ?>
            </tr>
        <?php } ?>

        <?php if ($config['receipt_show_taxes']) { ?>
            <tr>
                <td colspan="3" style="padding: 1.5mm 2mm; text-align: right; border-top: 1px solid #aeb8aa;"><?= lang('Sales.sub_total') ?></td>
                <td style="padding: 1.5mm 2mm; text-align: right; border-top: 1px solid #aeb8aa; white-space: nowrap;"><?= to_currency($subtotal) ?></td>
                <?php if ($config['receipt_show_tax_ind']) { ?><td></td><?php } ?>
            </tr>
            <?php foreach ($taxes as $tax) { ?>
                <tr>
                    <td colspan="3" style="padding: 1.5mm 2mm; text-align: right;"><?= (float)$tax['tax_rate'] . '% ' . esc($tax['tax_group']) ?>:</td>
                    <td style="padding: 1.5mm 2mm; text-align: right; white-space: nowrap;"><?= to_currency_tax($tax['sale_tax_amount']) ?></td>
                    <?php if ($config['receipt_show_tax_ind']) { ?><td></td><?php } ?>
                </tr>
        <?php
            }
        }
        ?>

        <tr>
            <td colspan="3" style="padding: 2mm; text-align: right; background: #edf7e8; border-top: 3px solid #78be20; font-size: 12px; font-weight: 700;"><?= lang('Sales.total') ?></td>
            <td style="padding: 2mm; text-align: right; background: #edf7e8; border-top: 3px solid #78be20; font-size: 16px; font-weight: 700; white-space: nowrap;"><?= to_currency($total) ?></td>
            <?php if ($config['receipt_show_tax_ind']) { ?><td style="background: #edf7e8; border-top: 3px solid #78be20;"></td><?php } ?>
        </tr>

        <tr>
            <td colspan="<?= $config['receipt_show_tax_ind'] ? 5 : 4 ?>" style="height: 1mm; border-bottom: 1px solid #aeb8aa;">&nbsp;</td>
        </tr>

        <?php
        $only_sale_check = false;
        $show_giftcard_remainder = false;
        foreach ($payments as $payment) {
            $only_sale_check |= $payment['payment_type'] == lang('Sales.check');
            $splitpayment = explode(':', $payment['payment_type']);
            $show_giftcard_remainder |= $splitpayment[0] == lang('Sales.giftcard');
        ?>
            <tr>
                <td colspan="3" style="padding: 1mm 2mm; text-align: right;"><?= esc($splitpayment[0]) ?></td>
                <td style="padding: 1mm 2mm; text-align: right; white-space: nowrap;"><?= to_currency($payment['payment_amount'] * -1) ?></td>
                <?php if ($config['receipt_show_tax_ind']) { ?><td></td><?php } ?>
            </tr>
        <?php } ?>

        <tr>
            <td colspan="<?= $config['receipt_show_tax_ind'] ? 5 : 4 ?>" style="height: 1mm;">&nbsp;</td>
        </tr>

        <?php if (isset($cur_giftcard_value) && $show_giftcard_remainder) { ?>
            <tr>
                <td colspan="3" style="padding: 1mm 2mm; text-align: right;"><?= lang('Sales.giftcard_balance') ?></td>
                <td style="padding: 1mm 2mm; text-align: right; white-space: nowrap;"><?= to_currency($cur_giftcard_value) ?></td>
                <?php if ($config['receipt_show_tax_ind']) { ?><td></td><?php } ?>
            </tr>
        <?php } ?>
        <tr>
            <td colspan="3" style="padding: 1mm 2mm; text-align: right; background: #f6f8f5; font-weight: 700;"> <?= lang($amount_change >= 0 ? ($only_sale_check ? 'Sales.check_balance' : 'Sales.change_due') : 'Sales.amount_due') ?> </td>
            <td style="padding: 1mm 2mm; text-align: right; background: #f6f8f5; font-weight: 700; white-space: nowrap;"><?= to_currency($amount_change) ?></td>
            <?php if ($config['receipt_show_tax_ind']) { ?><td style="background: #f6f8f5;"></td><?php } ?>
        </tr>
    </table>

    <section id="warranty_information" style="margin: 5mm 0 3mm; font-family: Arial, sans-serif; color: #202820;">
        <h2 style="margin: 0 0 1.5mm; padding: 1.5mm 3mm; border-left: 3px solid #78be20; background: #edf7e8; font-size: 12px; letter-spacing: 0.02em;">Warranty Information</h2>
        <table style="width: 100%; table-layout: fixed; border-collapse: collapse; font-size: 9px; line-height: 1.35;">
            <tr>
                <td style="width: 50%; padding: 2mm 3mm; vertical-align: top; border-bottom: 1px solid #d6ddd2; border-right: 1px solid #d6ddd2;"><strong>Bullbars, SideSteps/Rails, Underbody Protection, and Rated Recovery Points</strong><br>3-year warranty. Applies only to directly Ironman imported products, excluding third-party colour coding.</td>
                <td style="width: 50%; padding: 2mm 3mm; vertical-align: top; border-bottom: 1px solid #d6ddd2;"><strong>Monster Winches</strong><br>5 years mechanical, 1 year electrical coverage.</td>
            </tr>
            <tr>
                <td style="padding: 2mm 3mm; vertical-align: top; border-bottom: 1px solid #d6ddd2; border-right: 1px solid #d6ddd2;"><strong>Towbars</strong><br>3-year warranty. Applies only to directly Ironman imported products.</td>
                <td style="padding: 2mm 3mm; vertical-align: top; border-bottom: 1px solid #d6ddd2;"><strong>Vehicle Lighting and Vehicle Power</strong><br>3-year warranty.</td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 2mm 3mm; vertical-align: top; border-bottom: 1px solid #d6ddd2;"><strong>Alu-Cab Products</strong><br><strong>Purchased before 18 November 2023:</strong> 1 year moving parts, 3 years structural coverage.<br><strong>Purchased after 18 November 2023:</strong> 1 year moving parts, 2 years structural coverage.</td>
            </tr>
            <tr>
                <td style="padding: 2mm 3mm; vertical-align: top; border-bottom: 1px solid #d6ddd2; border-right: 1px solid #d6ddd2;"><strong>Roof Racks</strong><br>Steel &amp; Alloy Mesh – 3 years; Atlas – 5 years. Applies only to directly Ironman imported products.</td>
                <td style="padding: 2mm 3mm; vertical-align: top; border-bottom: 1px solid #d6ddd2;"><strong>Ute Tub Slide-Away and Canopies</strong><br>3 years. Glass excluded. Applies only to directly Ironman imported products.</td>
            </tr>
            <tr>
                <td style="padding: 2mm 3mm; vertical-align: top; border-bottom: 1px solid #d6ddd2; border-right: 1px solid #d6ddd2;"><strong>Drawer Systems</strong><br>2 years.</td>
                <td style="padding: 2mm 3mm; vertical-align: top; border-bottom: 1px solid #d6ddd2;"><strong>Camping Furniture and Fender Flares</strong><br>1 year.</td>
            </tr>
            <tr>
                <td style="padding: 2mm 3mm; vertical-align: top; border-right: 1px solid #d6ddd2;"><strong>Ice-Cube Fridges</strong><br>3 years on components, 5 years on compressors.</td>
                <td style="padding: 2mm 3mm; vertical-align: top;"><strong>Other products</strong><br>Apply as per manufacturer terms.</td>
            </tr>
        </table>
    </section>

    <div style="page-break-inside: avoid; break-inside: avoid;">
    <div id="sale_return_policy" style="margin: 1.5mm auto 1mm; padding: 1.5mm 2mm; border-top: 1px solid #d6ddd2; border-bottom: 1px solid #d6ddd2; text-align: center; font-size: 9px; line-height: 1.3;">
        <strong style="display: block; margin-bottom: 1mm; color: #202820; font-size: 11px;">RETURN POLICY</strong>
        <?= nl2br(esc(trim($config['return_policy'], " \t\n\r\0\x0B\"'“”‘’"))) ?>
    </div>

    <div id="barcode" style="margin: 1mm auto 0; padding-top: 1mm; text-align: center; page-break-inside: avoid; break-inside: avoid;">
        <?= $barcode ?><br>
        <?= $sale_id ?>
    </div>
    </div>
</div>
