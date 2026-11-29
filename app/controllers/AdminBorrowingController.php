<?php
class AdminBorrowingController extends Controller
{
    public function __construct()
    {
        Auth::requireRole('admin');
    }

    public function index()
    {
        // TODO
    }


    public function detail($id)
    {
        // TODO
    }


    public function approve($id)
    {
        // TODO
    }


    public function reject($id)
    {
        // TODO
    }
}
