<?php
/* View: Tab chuyen giua bai viet va danh gia */
?>
<?php /** Thanh chuyen giua Bai viet va Danh gia (chung mot muc "Blog & Danh gia" tren menu). */ ?>
<?php /* ----- KHOI 1: Tab loc nhanh ----- */ ?>
<div class="vt" style="margin-bottom:14px">
    <a href="<?= e(url('admin/posts')) ?>"<?= $adminActive === 'posts' ? ' class="on"' : '' ?>><?= AdminView::icon('posts', 16) ?> <?= e(t('post.tab.posts')) ?></a>
    <a href="<?= e(url('admin/reviews')) ?>"<?= $adminActive === 'reviews' ? ' class="on"' : '' ?>><?= AdminView::icon('reviews', 16) ?> <?= e(t('nav.reviews')) ?></a>
</div>
