<?php
class AdminReturnController extends Controller
{
    public function __construct()
    {
        Auth::requireRole('admin');
    }

    public function index()
    {
        // TODO
    }


    public function markReturned($id)
    {
        // TODO
    }
}
