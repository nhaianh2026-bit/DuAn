<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Category;
use App\Models\Location;

class HomeController extends BaseController
{
    public function index(): void
    {
        $locations = (new Location())->all('', 0, 6);
        $categories = (new Category())->all();
        $this->render('home/index', [
            'pageTitle' => 'Khám phá Ninh Bình',
            'locations' => $locations,
            'categories' => $categories,
        ]);
    }
}
