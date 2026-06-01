<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\Award;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\HeroSlider;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBlogs = Blog::count();

        $totalFaqs = Faq::count();


        return view(
            'admin.dashboard.index',
            compact(
                'totalBlogs',
                'totalFaqs',
            )
        );
    }
}