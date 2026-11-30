<?php
declare(strict_types=1);

/**
 * Xử lý gửi đánh giá và xếp hạng thú cưng / sản phẩm sau khi mua hàng (KH-08).
 * Bảng sử dụng: reviews, review_images, orders, order_items.
 */
final class ReviewController
{
    public function store(): void
    {
        Auth::requireLogin();
        require_post();

        $userId   = (string) Auth::id();
        $itemType = input('item_type');
        $itemId   = input('item_id');
        $rating   = (int) input('rating', '5');
        $comment  = trim(input('comment'));
        $imageUrl = trim(input('image_url'));

        if (!in_array($itemType, ['pet', 'product'], true) || $itemId === '') {
            flash('error', 'Mặt hàng đánh giá không hợp lệ.');
            redirect('orders');
        }
        if ($rating < 1 || $rating > 5) {
            flash('error', 'Điểm xếp hạng phải từ 1 đến 5 sao.');
            redirect('orders');
        }
        if ($comment === '' || mb_strlen($comment) > 1000) {
            flash('error', 'Vui lòng nhập nhận xét chi tiết (tối đa 1000 ký tự).');
            redirect('orders');
        }

        $pdo = Database::pdo();
        $col = $itemType === 'pet' ? 'pet_id' : 'product_id';

        // Kiểm tra khách đã mua mặt hàng này trong đơn DELIVERED hay chưa
        $stCheck = $pdo->prepare(
            "SELECT COUNT(*) FROM order_items oi
             JOIN orders o ON o.id = oi.order_id
             WHERE o.user_id = :u AND o.status = 'DELIVERED' AND oi.$col = :i"
        );
        $stCheck->execute(['u' => $userId, 'i' => $itemId]);
        if ((int) $stCheck->fetchColumn() === 0) {
            flash('error', 'Bạn chỉ có thể đánh giá mặt hàng thuộc đơn hàng đã hoàn thành.');
            redirect('orders');
        }

        // Kiểm tra đã đánh giá trước đó chưa (EF1 - Bảng 3.9: cho phép cập nhật lại đánh giá cũ)
        $stExist = $pdo->prepare("SELECT id FROM reviews WHERE user_id = :u AND $col = :i");
        $stExist->execute(['u' => $userId, 'i' => $itemId]);
        $existingId = $stExist->fetchColumn();

        // Hỗ trợ cả tải tệp ảnh thật lên hoặc nhập URL ảnh
        [$uploadedPath, $uploadErr] = Uploader::image($_FILES['review_image'] ?? null, 'reviews');
        if ($uploadErr !== null) {
            flash('error', $uploadErr);
            redirect('orders');
        }
        $finalImg = $uploadedPath ?: ($imageUrl !== '' ? mb_substr($imageUrl, 0, 500) : null);

        $pdo->beginTransaction();
        try {
            if ($existingId) {
                $revId = (string) $existingId;
                $pdo->prepare(
                    "UPDATE reviews SET rating = :r, comment = :c, status = 'visible' WHERE id = :id"
                )->execute(['r' => $rating, 'c' => $comment, 'id' => $revId]);
            } else {
                $revId = IdGenerator::next(IdGenerator::REVIEW);
                $pdo->prepare(
                    "INSERT INTO reviews (id, user_id, pet_id, product_id, rating, comment, status)
                     VALUES (:id, :u, :pet, :prd, :r, :c, 'visible')"
                )->execute([
                    'id'  => $revId,
                    'u'   => $userId,
                    'pet' => $itemType === 'pet' ? $itemId : null,
                    'prd' => $itemType === 'product' ? $itemId : null,
                    'r'   => $rating,
                    'c'   => $comment,
                ]);
            }

            if ($finalImg !== null) {
                $imgId = IdGenerator::next(IdGenerator::REVIEW_IMAGE);
                $pdo->prepare(
                    'INSERT INTO review_images (id, review_id, image) VALUES (:id, :r, :img)'
                )->execute(['id' => $imgId, 'r' => $revId, 'img' => $finalImg]);
            }

            $pdo->commit();
            flash('success', $existingId ? 'Đã cập nhật đánh giá của bạn.' : 'Cảm ơn bạn đã gửi đánh giá sản phẩm!');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            flash('error', 'Không thể lưu đánh giá lúc này. Vui lòng thử lại.');
        }

        redirect($itemType === 'pet' ? 'pets/show' : 'products/show', ['id' => $itemId]);
    }
}
