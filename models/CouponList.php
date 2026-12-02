<?php
declare(strict_types=1);

/**
 * Danh sách mã giảm giá hiển thị ở trang thanh toán ("Mã dành cho bạn").
 * Chỉ ĐỌC bảng coupons; việc kiểm tra điều kiện dùng lại CouponService::evaluate().
 */
final class CouponList
{
    /**
     * @return array<int, array{code:string, title:string, min:int, expires:string, ok:bool, note:string, discount:int}>
     */
    public static function forCheckout(string $userId, int $subtotal): array
    {
        $st = Database::pdo()->prepare(
            "SELECT c.code, c.discount_type, c.discount_value, c.min_order_amount, c.max_discount_amount, c.end_at
             FROM coupons c
             WHERE c.status = 'active'
               AND c.start_at <= :now1 AND c.end_at >= :now2
               AND (c.usage_limit IS NULL OR c.used_count < c.usage_limit)
               AND NOT EXISTS (SELECT 1 FROM coupon_usages u WHERE u.coupon_id = c.id AND u.user_id = :uid)
             ORDER BY c.end_at ASC, c.code ASC
             LIMIT 20"
        );
        $now = date('Y-m-d H:i:s');
        $st->execute(['now1' => $now, 'now2' => $now, 'uid' => $userId]);

        $list = [];
        foreach ($st->fetchAll() as $c) {
            [$coupon, $err, $discount] = CouponService::evaluate((string) $c['code'], $userId, $subtotal);

            if ($c['discount_type'] === 'percent') {
                $title = 'Giảm ' . (int) $c['discount_value'] . '%';
                if ($c['max_discount_amount'] !== null) {
                    $title .= ' (tối đa ' . format_price($c['max_discount_amount']) . ')';
                }
            } else {
                $title = 'Giảm ' . format_price($c['discount_value']);
            }

            $list[] = [
                'code'     => (string) $c['code'],
                'title'    => $title,
                'min'      => (int) $c['min_order_amount'],
                'expires'  => date('H:i d/m/Y', strtotime((string) $c['end_at'])),
                'ok'       => $err === null && $coupon !== null,
                'note'     => (string) $err,
                'discount' => $discount,
            ];
        }
        return $list;
    }
}
