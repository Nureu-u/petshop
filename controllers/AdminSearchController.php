<?php
declare(strict_types=1);

require_once BASE_PATH . '/core/AdminView.php';

/* Controller: Tim kiem chung */
final class AdminSearchController
{
    public function index(): void
    {
        AdminAuthController::guard();
        $q = trim(input('q'));
        $res = mb_strlen($q) >= 2 ? AdminSearch::run($q) : null;
        AdminView::render('search/index', compact('q', 'res'), 'search', t('search.title'));
    }
}
