<?php
/* View: Tab chuyen giua thu cung va san pham */
?>
<?php /** Thanh chuyen giua Thu cung va San pham (chung mot muc "Thu cung & San pham" tren menu). */ ?>
<?php /* ----- KHOI 1: Tab loc nhanh ----- */ ?>
<div class="vt" style="margin-bottom:14px">
    <a href="<?= e(url('admin/manage/pets')) ?>"<?= $adminActive === 'pets' ? ' class="on"' : '' ?>><?= AdminView::icon('pets', 16) ?> <?= e(t('tabs.pets')) ?></a>
    <a href="<?= e(url('admin/manage/products')) ?>"<?= $adminActive === 'products' ? ' class="on"' : '' ?>><?= AdminView::icon('products', 16) ?> <?= e(t('tabs.products')) ?></a>
</div>
