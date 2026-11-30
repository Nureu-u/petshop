<?php
/**
 * Giao diện Chi tiết bài viết chia sẻ kiến thức chăm sóc thú cưng (KH-09).
 * Biến nhận từ PostController::show(): $post, $relatedPosts.
 */
?>
<nav class="breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('home')) ?>">Trang chủ</a><span>/</span>
    <a href="<?= e(url('posts')) ?>">Góc kiến thức</a><span>/</span>
    <a href="<?= e(url('posts', ['category_id' => $post['category_id']])) ?>"><?= e($post['category_name']) ?></a><span>/</span>
    <span><?= e($post['title']) ?></span>
</nav>

<article class="card" style="max-width:860px; margin:0 auto;">
    <span class="badge"><?= e($post['category_name']) ?></span>
    <h1 style="margin-top:10px;"><?= e($post['title']) ?></h1>
    <p class="muted" style="font-size:.88rem; border-bottom:1px solid var(--c-line); padding-bottom:14px;">
        Tác giả: <strong><?= e($post['author_name']) ?></strong>
        <?php if (!empty($post['published_at'])): ?>
            · Ngày đăng: <?= e(date('d/m/Y H:i', strtotime((string)$post['published_at']))) ?>
        <?php endif; ?>
    </p>

    <?php if (!empty($post['image'])): ?>
        <div style="margin:18px 0; border-radius:var(--radius); overflow:hidden; max-height:420px;">
            <img src="<?= e(str_starts_with((string)$post['image'], 'http') ? $post['image'] : asset($post['image'])) ?>" alt="<?= e($post['title']) ?>" style="width:100%; object-fit:cover;">
        </div>
    <?php endif; ?>

    <?php if (!empty($post['excerpt'])): ?>
        <p style="font-weight:600; font-size:1.05rem; color:var(--c-ink); background:var(--c-bg); padding:14px 16px; border-radius:var(--radius-sm); border-left:4px solid var(--c-primary);">
            <?= e($post['excerpt']) ?>
        </p>
    <?php endif; ?>

    <div style="line-height:1.8; font-size:1rem; white-space:pre-line; margin-top:16px;">
        <?= e($post['content']) ?>
    </div>

    <div style="margin-top:28px; padding-top:16px; border-top:1px solid var(--c-line); display:flex; justify-content:space-between; align-items:center;">
        <a class="btn outline sm" href="<?= e(url('posts')) ?>">&larr; Quay lại danh sách bài viết</a>
        <a class="btn sm" href="<?= e(url('pets')) ?>">Xem thú cưng tại cửa hàng &rarr;</a>
    </div>
</article>

<?php if (!empty($relatedPosts)): ?>
<section class="section" style="max-width:860px; margin:36px auto 0;">
    <div class="section-head">
        <h2>Bài viết cùng chuyên mục</h2>
    </div>
    <div class="grid grid-3">
        <?php foreach ($relatedPosts as $rel): ?>
            <a class="item-card" href="<?= e(url('posts/show', ['id' => $rel['id']])) ?>">
                <div class="item-thumb">
                    <?= item_image($rel['image'] ?? null, $rel['title'], 'paw') ?>
                </div>
                <div class="item-body">
                    <h3 class="item-title"><?= e($rel['title']) ?></h3>
                    <span class="item-meta"><?= !empty($rel['published_at']) ? e(date('d/m/Y', strtotime((string)$rel['published_at']))) : '' ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
