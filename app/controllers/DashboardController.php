<?php
class DashboardController extends Controller
{
    public function __construct()
    {
        Auth::requireLogin();
    }

    public function index()
    {
        // TODO
    }
}
