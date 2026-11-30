<?php
// Peminjam: katalog fasilitas (pencarian, filter kategori, detail)
class CatalogController extends Controller
{
    private Facility $facilities;
    private Category $categories;

    public function __construct()
    {
        Auth::requireRole('peminjam');
        $this->facilities = new Facility();
        $this->categories = new Category();
    }

    // GET /catalog  (?q=kata kunci&category={id})
    public function index()
    {
        $keyword = mb_substr(trim($_GET['q'] ?? ''), 0, 100);
        $categoryId = (int)($_GET['category'] ?? 0);

        $this->view('catalog/index', [
            'facilities' => $this->facilities->all(
                $keyword !== '' ? $keyword : null,
                $categoryId > 0 ? $categoryId : null
            ),
            'categories' => $this->categories->all(),
            'keyword'    => $keyword,
            'categoryId' => $categoryId,
        ]);
    }

    // GET /catalog/detail/{id}
    public function detail($id = 0)
    {
        $facility = $this->facilities->find((int)$id);
        if (!$facility) {
            http_response_code(404);
            exit('Fasilitas tidak ditemukan');
        }

        $this->view('catalog/detail', [
            'facility' => $facility,
        ]);
    }
}