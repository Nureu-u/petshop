<?php
declare(strict_types=1);

require_once BASE_PATH . '/core/AdminView.php';

/* Controller: Tong quan */
final class AdminDashboardController
{
    public function index(): void
    {
        AdminAuthController::guard();
        $r = AdminDashboard::range(input('p', '7d'));
        $kind = input('best') === 'pet' ? 'pet' : 'product';
        AdminView::render('dashboard/index', AdminDashboard::overview($r, $kind), 'dashboard');
    }
}
