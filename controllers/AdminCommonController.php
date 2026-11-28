<?php
declare(strict_types=1);

require_once BASE_PATH . '/core/AdminView.php';

/* Controller: Doi ngon ngu vi / en */
/** Viec chung cua khu quan tri: doi ngon ngu. */
final class AdminCommonController
{
    public function lang(): void
    {
        AdminAuthController::guard();
        $_SESSION['admin_lang'] = input('l') === 'en' ? 'en' : 'vi';

        // Chi cho quay lai duong dan noi bo cua site
        $back = input('back');
        if ($back !== '' && $back[0] === '/' && !str_starts_with($back, '//')) {
            header('Location: ' . $back);
            exit;
        }
        redirect('admin/dashboard');
    }
}
