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

        $status = $_GET['status'] ?? '';
        if (!in_array($status, ['tersedia', 'tidak_tersedia'], true)) {
            $status = '';
        }

        $facilities = $this->facilities->all(
            $keyword !== '' ? $keyword : null,
            $categoryId > 0 ? $categoryId : null
        );
        if ($status !== '') {
            $facilities = array_values(array_filter($facilities, fn($f) => $f['status'] === $status));
        }

        $this->view('catalog/index', [
            'facilities' => $facilities,
            'status'     => $status,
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