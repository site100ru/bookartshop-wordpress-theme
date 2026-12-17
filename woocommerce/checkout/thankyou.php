<?php
defined('ABSPATH') || exit;
?>

<div class="woocommerce-order" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
    <div class="container" style="max-width: 900px; width: 100%; background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); padding: 50px;">
        <?php if ($order) : ?>

            <div style="text-align: center; margin-bottom: 40px;">
                <div style="width: 80px; height: 80px; background: #4CAF50; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 40px; color: #fff;">✓</div>
                <h1 style="font-size: 32px; margin: 0 0 10px 0; color: #333;">Спасибо за заказ!</h1>
                <p style="font-size: 18px; color: #666; margin: 0;">Ваш заказ успешно оформлен</p>
            </div>

            <ul class="woocommerce-order-overview" style="list-style: none; padding: 30px; margin: 0 0 40px 0; background: #f8f9fa; border-radius: 10px; display: flex; justify-content: space-around; flex-wrap: wrap;">
                <li style="text-align: center; padding: 10px;">
                    <div style="font-size: 14px; color: #999; margin-bottom: 5px;">Номер заказа</div>
                    <strong style="font-size: 20px; color: #333;">#<?php echo $order->get_order_number(); ?></strong>
                </li>
                <li style="text-align: center; padding: 10px;">
                    <div style="font-size: 14px; color: #999; margin-bottom: 5px;">Дата</div>
                    <strong style="font-size: 20px; color: #333;"><?php echo wc_format_datetime($order->get_date_created()); ?></strong>
                </li>
                <li style="text-align: center; padding: 10px;">
                    <div style="font-size: 14px; color: #999; margin-bottom: 5px;">Сумма</div>
                    <strong style="font-size: 24px; color: #4CAF50;"><?php echo $order->get_formatted_order_total(); ?></strong>
                </li>
            </ul>

            <section class="woocommerce-order-details">
                <h2 style="font-size: 24px; margin-bottom: 20px; color: #333;">Детали заказа</h2>

                <table class="woocommerce-table woocommerce-table--order-details shop_table order_details" style="width: 100%; border-collapse: separate; border-spacing: 0; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <thead>
                        <tr style="background: #000; color: #fff;">
                            <th style="padding: 15px; text-align: left; font-weight: 600;">Изображение</th>
                            <th style="padding: 15px; text-align: left; font-weight: 600;">Товар</th>
                            <th style="padding: 15px; text-align: right; font-weight: 600;">Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order->get_items() as $item_id => $item) :
                            $product = $item->get_product();
                        ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 20px; width: 100px;">
                                    <?php if ($product) : ?>
                                        <div style="width: 80px; height: 80px; border-radius: 8px; overflow: hidden; background: #f5f5f5;">
                                            <?php echo $product->get_image('thumbnail'); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 20px;">
                                    <div style="font-size: 18px; font-weight: 600; color: #333; margin-bottom: 5px;">
                                        <?php echo $item->get_name(); ?>
                                    </div>
                                    <div style="font-size: 14px; color: #999;">
                                        Количество: <strong><?php echo $item->get_quantity(); ?></strong>
                                    </div>
                                </td>
                                <td style="padding: 20px; text-align: right; font-size: 18px; font-weight: 600; color: #333;">
                                    <?php echo $order->get_formatted_line_subtotal($item); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background: #f8f9fa;">
                            <th colspan="2" style="padding: 20px; text-align: right; font-size: 18px; color: #333;">Итого:</th>
                            <td style="padding: 20px; text-align: right; font-size: 24px; font-weight: bold; color: #4CAF50;">
                                <?php echo $order->get_formatted_order_total(); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </section>

            <div style="text-align: center; margin-top: 40px;">
                <p style="font-size: 16px; color: #666; margin-bottom: 20px;">
                    Мы отправили подтверждение на вашу почту
                </p>
                <a href="<?php echo home_url(); ?>" style="display: inline-block; padding: 15px 40px; background: #000; color: #fff; text-decoration: none; border-radius: 30px; font-weight: 600; transition: all 0.3s;">
                    Вернуться на главную
                </a>
            </div>

        <?php else : ?>
            <p style="text-align: center; font-size: 18px; color: #666;">
                Заказ не найден.
            </p>
        <?php endif; ?>
    </div>
</div>

<style>
    img.attachment-thumbnail.size-thumbnail {
        width: 100%;
        height: 100%;
    }

    @media (max-width: 768px) {
        .woocommerce-order>.container {
            padding: 30px 20px !important;
        }

        .woocommerce-order-overview {
            flex-direction: column !important;
        }

        .woocommerce-table td,
        .woocommerce-table th {
            font-size: 14px !important;
            padding: 10px !important;
        }
    }
</style>