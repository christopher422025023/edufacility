<?php
class AdminCategoryController extends Controller
{
    public function __construct()
    {
        Auth::requireRole('admin');
    }

    public function index()
    {
        // TODO
    }


    public function store()
    {
        // TODO
    }


    public function update($id)
    {
        // TODO
    }


    public function delete($id)
    {
        // TODO
    }
}
