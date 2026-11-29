<?php
class AdminFacilityController extends Controller
{
    public function __construct()
    {
        Auth::requireRole('admin');
    }

    public function index()
    {
        // TODO
    }


    public function create()
    {
        // TODO
    }


    public function store()
    {
        // TODO
    }


    public function edit($id)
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
