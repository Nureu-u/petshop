<?php
declare(strict_types=1);

require_once BASE_PATH . '/core/AdminView.php';

/* Controller: Nguoi dung */
final class AdminUserController
{
    public function index(): void
    {
        AdminAuthController::guard();
        $flt = ['q' => input('q'), 'role' => input('role'), 'status' => input('status')];
        $result = AdminUser::search($flt, (int) input('page', '1'), 10);
        AdminView::render('users/index', compact('result', 'flt'), 'users', t('nav.users'));
    }

    public function show(): void
    {
        AdminAuthController::guard();
        $account = AdminUser::find(input('id'));
        if (!$account) {
            abort(404, t('user.msg.notfound'));
        }
        $orders = AdminUser::orders($account['id']);
        AdminView::render('users/show', compact('account', 'orders'), 'users', $account['full_name']);
    }

    public function status(): void
    {
        AdminAuthController::guard();
        require_post();
        $id = input('id');
        $res = AdminUser::setStatus($id, input('status'), Auth::id());
        flash($res['ok'] ? 'success' : 'error', t($res['msg']));
        $back = input('back');
        redirect($back === 'show' ? 'admin/users/show' : 'admin/users', $back === 'show' ? ['id' => $id] : []);
    }
}
