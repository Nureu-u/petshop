<?php
declare(strict_types=1);

require_once BASE_PATH . '/core/AdminView.php';

/* Controller: Danh gia */
final class AdminReviewController
{
    public function index(): void
    {
        AdminAuthController::guard();
        $flt = ['type' => input('type'), 'rating' => input('rating'), 'status' => input('status')];
        $result = AdminReview::search($flt, (int) input('page', '1'), 10);
        $stats = AdminReview::stats();
        $images = AdminReview::imagesFor(array_column($result['items'], 'id'));
        AdminView::render('reviews/index', compact('result', 'flt', 'stats', 'images'), 'reviews', t('nav.reviews'));
    }

    public function status(): void
    {
        AdminAuthController::guard();
        require_post();
        $res = AdminReview::setStatus(input('id'), input('status'));
        flash($res['ok'] ? 'success' : 'error', t($res['msg']));
        $back = input('back');
        if ($back !== '' && $back[0] === '/' && !str_starts_with($back, '//')) {
            header('Location: ' . $back);
            exit;
        }
        redirect('admin/reviews');
    }
}
