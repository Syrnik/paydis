<?php
/**
 * @author Serge Rodovnichenko <serge@syrnik.com>
 * @copyright Serge Rodovnichenko, 2022-2024
 * @license http://www.webasyst.com/terms/#eula Webasyst
 */

declare(strict_types=1);

/**
 * Main plugin class
 */
class shopPaydisPlugin extends shopPlugin
{
    /**
     * @EventHandler backend_settings_discount
     *
     * @return array
     * @throws waException
     */
    public function handlerBackendSettingsDiscounts(): array
    {
        return [
            'name' => _wp('By payment method'),
            'id' => 'paydis_discount',
            'url' => '?plugin=paydis',
            'status' => shopDiscounts::isEnabled('paydis_discount')
        ];
    }

    /**
     * @EventHandler order_calculate_discount
     *
     * @param array $params
     * @return array
     */
    public function handlerOrderCalculateDiscount(array $params): array
    {
        try {
            if (!shopDiscounts::isEnabled('paydis_discount')) {
                return [];
            }
            if ($payment_id = intval(
                $params['order']['params']['payment_id'] ?? 0
            ) ?: $this->getPaymentIdFromStorage()) {
                $discounts = array_column((array)$this->getSettings('discounts'), null, 'payment_id');
                $discount = $discounts[$payment_id] ?? null;
                if (!is_array($discount) || $discount === []) {
                    return [];
                }
                if (!($discount = trim((string)($discount['discount'] ?? '')))) {
                    return [];
                }
                $items = $params['order']['items'] ?? null;
                if (!is_array($items) || $items === []) {
                    return [];
                }
                $message = _wp('Discount for payment method');
                $discount = floatval($discount) / 100.0;
                return [
                    'items' => array_map(function ($item) use ($discount, $message) {
                        $total = $item['price'] * $item['quantity'];
                        return [
                            'discount' => min($total, $total * $discount),
                            'description' => $message
                        ];
                    }, $items)
                ];
            }
        } catch (waException $exception) {
            try {
                $message = _wp('Payment Method Discount plugin: an exception occurred while calculating the discount: %s');
            } catch (waException $e) {
                $message = 'Payment Method Discount plugin: an exception occurred while calculating the discount: %s';
            }
            waLog::log(sprintf($message, $exception->getMessage()));
        }

        return [];
    }

    /**
     * @return int
     * @throws waException
     */
    protected function getPaymentIdFromStorage(): int
    {
        $payment_id = 0;

        $request_uri = trim((string)waRequest::server('REQUEST_URI', '', waRequest::TYPE_STRING_TRIM), '/');
        $checkout = $request_uri == trim(wa()->getRouteUrl('shop/frontend/checkout', ['step' => 'confirmation']), '/') ||
            $request_uri == trim(wa()->getRouteUrl('shop/frontend/checkout'), '/') ||
            false !== strpos($request_uri, 'buy1step');
        $session = wa()->getStorage()->get('shop/checkout');

        if ($checkout && !empty($session['payment'])) {
            $payment_id = intval($session['payment']);
        } elseif (!empty($session['order']['payment']['id'])) {
            $payment_id = intval($session['order']['payment']['id']);
        }

        return $payment_id;
    }
}
