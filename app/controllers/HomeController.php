<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $latest = (new Product())->latest(8);

        // Slider mein sirf wahi products jin ki image hai
        $withImage = array_values(array_filter($latest, fn($p) => !empty($p['image'])));

        $this->view('home', [
            'title'      => 'Home',
            'products'   => $latest,
            'slides'     => array_slice($withImage, 0, 2),
            'categories' => (new Category())->allWithCounts(),
        ]);
    }
}
