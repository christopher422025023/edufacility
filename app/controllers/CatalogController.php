<?php
class CatalogController extends Controller
{
    public function __construct()
    {
        Auth::requireRole('peminjam');
    }

    public function index()
    {
        // TODO
    }


    public function detail($id)
    {
        // TODO
    }
}
