<?php
declare(strict_types=1);

/**
 * Trang chủ khách hàng.
 * Truy xuất danh sách thú cưng, sản phẩm, danh mục và bài viết chia sẻ kiến thức mới nhất.
 */
final class HomeController
{
    public function index(): void
    {
        $pets = Pet::search([], 1, 8)['items'];
        $products = Product::search([], 1, 8)['items'];
        $petCategories = PetCategory::all(true);
        $productCategories = ProductCategory::all(true);

        $latestPosts = [];
        try {
            $latestPosts = Database::pdo()->query(
                "SELECT p.id, p.title, p.slug, p.excerpt, p.image, p.published_at, c.name AS category_name
                 FROM posts p
                 JOIN post_categories c ON c.id = p.category_id
                 WHERE p.status = 'published'
                 ORDER BY p.published_at DESC, p.id DESC
                 LIMIT 3"
            )->fetchAll();
        } catch (Throwable $e) {
            $latestPosts = [];
        }

        $title = 'Trang chủ';
        view('home', compact('pets', 'products', 'petCategories', 'productCategories', 'latestPosts', 'title'));
    }
}
