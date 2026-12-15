<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;
//controller lay du lieu tu repo-> lấy du lieu đó cho view dùng-> view sẽ hien thi ra giao diện
final class HomeController extends Controller
{
    public function index(): void
    {
        $items      = new ItemRepository();
        $categories = new CategoryRepository();

        $activeCategory = isset($_GET['loai']) ? (int) $_GET['loai'] : 0; //truy van vao category repo (15)
        $keyword        = trim((string) ($_GET['q'] ?? '')); //truy van vao item repo (14)

        // Trang chủ mặc định: 5 thẻ mới cập nhật + 5 thẻ nổi bật (không trùng).
        $featured = ($activeCategory > 0 || $keyword !== '')
            ? $items->paginate([
                'category' => $activeCategory,
                'keyword'  => $keyword,
                'order'    => 'featured',
            ], 1, 10)['rows'] //1: $page 10:perPage
            : $items->featured(5, 5);

        $this->render('home/index', [
            'title'          => 'Trang chủ',
            'featured'       => $featured,
            'categories'     => $categories->all(),
            'activeCategory' => $activeCategory,
            'keyword'        => $keyword,
            'totalVisible'   => $items->countVisible(),
        ]);
    }
}
