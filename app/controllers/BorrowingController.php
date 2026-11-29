<?php
class BorrowingController extends Controller
{
    public function __construct()
    {
        Auth::requireRole('peminjam');
    }

    public function create($facilityId = null)
    {
        // TODO
    }


    public function store()
    {
        // TODO
    }


    public function history()
    {
        // TODO
    }


    public function detail($id)
    {
        // TODO
    }


    public function cancel($id)
    {
        // TODO
    }
}
