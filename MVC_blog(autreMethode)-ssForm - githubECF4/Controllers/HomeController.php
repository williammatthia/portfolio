<?php

namespace App\Controllers;

use App\Models\CreationModel;

class HomeController extends Controller
{

    public function index()
    {
        // $creation = new Creation();
        $this->render('home/index');
    }
}
