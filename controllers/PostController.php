<?php
declare(strict_types=1);

/**
 * Hiển thị bài viết chia sẻ kiến thức chăm sóc thú cưng phía khách hàng (KH-09).
 * Bảng sử dụng: posts, post_categories, users.
 */
final class PostController
{
    public function index(): void
    {
        $q   = trim(input('q'));
        $cat = trim(input('category_id'));
        $page = max(1, (int) input('page', '1'));
        $perPage = 9;

        $where = ["p.status = 'published'"];
        $params = [];

        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $where[] = '(p.title LIKE :q1 OR p.excerpt LIKE :q2)';
            $params['q1'] = $params['q2'] = $like;
        }
        if ($cat !== '') {
            $where[] = 'p.category_id = :cat';
            $params['cat'] = $cat;
        }

        $whereSql = 'WHERE ' . implode(' AND ', $where);
        $fromSql  = 'FROM posts p JOIN post_categories c ON c.id = p.category_id JOIN users u ON u.id = p.author_id';

        $pdo = Database::pdo();
        $st = $pdo->prepare("SELECT COUNT(*) $fromSql $whereSql");
        $st->execute($params);
        $total = (int) $st->fetchColumn();

        $pages  = max(1, (int) ceil($total / $perPage));
        $page   = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $st = $pdo->prepare(
            "SELECT p.id, p.category_id, p.title, p.slug, p.excerpt, p.image, p.published_at,
                    c.name AS category_name, u.full_name AS author_name
             $fromSql $whereSql
             ORDER BY p.published_at DESC, p.id DESC
             LIMIT $perPage OFFSET $offset"
        );
        $st->execute($params);
        $result = [
            'items' => $st->fetchAll(),
            'total' => $total,
            'page'  => $page,
            'pages' => $pages,
        ];

        $categories = $pdo->query('SELECT * FROM post_categories ORDER BY name')->fetchAll();
        $filters = ['q' => $q, 'category_id' => $cat];
        $title = 'Góc chia sẻ kiến thức chăm sóc thú cưng';
        view('posts/index', compact('result', 'categories', 'filters', 'title'));
    }

    public function show(): void
    {
        $id   = input('id');
        $slug = input('slug');
        $pdo  = Database::pdo();

        if ($slug !== '') {
            $st = $pdo->prepare(
                "SELECT p.*, c.name AS category_name, u.full_name AS author_name
                 FROM posts p
                 JOIN post_categories c ON c.id = p.category_id
                 JOIN users u ON u.id = p.author_id
                 WHERE p.slug = :s AND p.status = 'published'"
            );
            $st->execute(['s' => $slug]);
        } else {
            $st = $pdo->prepare(
                "SELECT p.*, c.name AS category_name, u.full_name AS author_name
                 FROM posts p
                 JOIN post_categories c ON c.id = p.category_id
                 JOIN users u ON u.id = p.author_id
                 WHERE p.id = :id AND p.status = 'published'"
            );
            $st->execute(['id' => $id]);
        }

        $post = $st->fetch();
        if (!$post) {
            abort(404, 'Bài viết không tồn tại hoặc đã bị ẩn.');
        }

        // Lấy bài viết cùng chuyên mục
        $stRel = $pdo->prepare(
            "SELECT p.id, p.title, p.slug, p.excerpt, p.image, p.published_at, c.name AS category_name
             FROM posts p JOIN post_categories c ON c.id = p.category_id
             WHERE p.category_id = :cat AND p.id <> :id AND p.status = 'published'
             ORDER BY p.published_at DESC LIMIT 3"
        );
        $stRel->execute(['cat' => $post['category_id'], 'id' => $post['id']]);
        $relatedPosts = $stRel->fetchAll();

        $title = $post['title'];
        view('posts/show', compact('post', 'relatedPosts', 'title'));
    }
}
