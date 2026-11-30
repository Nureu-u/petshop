<?php
/**
 * Giao diện Danh sách bài viết chia sẻ kiến thức chăm sóc thú cưng (KH-09).
 * Biến nhận từ PostController::index(): $result, $categories, $filters.
 */
$q   = $filters['q'] ?? '';
$cat = $filters['category_id'] ?? '';
?>
<nav class="breadcrumb" aria-label="Đường dẫn">
    <a href="<?= e(url('home')) ?>">Trang chủ</a><span>/</span>
    <span>Góc kiến thức chăm sóc thú cưng</span>
</nav>

<div class="section-head" style="flex-wrap:wrap;">
    <div>
        <h1>Góc chia sẻ kiến thức chăm sóc thú cưng</h1>
        <p class="muted">Tổng hợp kinh nghiệm dinh dưỡng, huấn luyện và lịch tiêm phòng y tế cho chó mèo.</p>
    </div>
    <form method="get" action="<?= e(config('base_url')) ?>/index.php" style="display:flex; gap:8px;">
        <input type="hidden" name="r" value="posts">
        <?php if ($cat !== ''): ?><input type="hidden" name="category_id" value="<?= e($cat) ?>"><?php endif; ?>
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm bài viết..." style="margin:0; width:220px;">
        <button class="btn sm" type="submit">Tìm kiếm</button>
    </form>
</div>

<!-- Bộ lọc chuyên mục bài viết (bảng post_categories) -->
<div class="pills" aria-label="Chuyên mục bài viết">
    <a class="pill<?= $cat === '' ? ' on' : '' ?>" href="<?= e(url('posts', $q !== '' ? ['q' => $q] : [])) ?>">Tất cả chuyên mục</a>
    <?php foreach ($categories as $c): ?>
        <a class="pill<?= $cat === $c['id'] ? ' on' : '' ?>" href="<?= e(url('posts', array_filter(['category_id' => $c['id'], 'q' => $q]))) ?>">
            <?= e($c['name']) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if (empty($result['items'])): ?>
    <div class="card empty">
        <?= ui_icon('box', 52, '1.4') ?>
        <h3>Chưa có bài viết phù hợp</h3>
        <p class="muted">Thử tìm kiếm với từ khóa khác hoặc xem toàn bộ chuyên mục.</p>
        <a class="btn sm" href="<?= e(url('posts')) ?>">Xem tất cả bài viết</a>
    </div>
<?php else: ?>
    <div class="grid grid-3">
        <?php foreach ($result['items'] as $post): ?>
            <a class="item-card" href="<?= e(url('posts/show', ['id' => $post['id']])) ?>">
                <div class="item-thumb">
                    <?= item_image($post['image'] ?? null, $post['title'], 'paw') ?>
                    <span class="badge"><?= e($post['category_name']) ?></span>
                </div>
                <div class="item-body">
                    <h3 class="item-title"><?= e($post['title']) ?></h3>
                    <?php if (!empty($post['excerpt'])): ?>
                        <p class="item-meta" style="margin:6px 0 10px;"><?= e($post['excerpt']) ?></p>
                    <?php endif; ?>
                    <div class="item-foot">
                        <span class="item-meta">
                            <?= e($post['author_name']) ?>
                            <?= !empty($post['published_at']) ? ' · ' . e(date('d/m/Y', strtotime((string)$post['published_at']))) : '' ?>
                        </span>
                        <span style="color:var(--c-primary-dark); font-weight:600; font-size:.86rem;">Đọc bài &rarr;</span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
    <?php require BASE_PATH . '/views/partials/pagination.php'; ?>
<?php endif; ?>
