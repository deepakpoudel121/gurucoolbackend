<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tutors;
use App\Models\Categories;
// use App\Models\TeachingClass;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\TutorResource;
use App\Http\Resources\CategoryResource;

class HomePageController extends Controller
{
   public function homepagetutors()
{
    $tutors = Tutors::with('user')->paginate(15);
    return TutorResource::collection($tutors);
}


 public function homepageindividualtutors($id)
{
    $tutors = Tutors::with('user')->where('id',$id)->paginate(15);
    return TutorResource::collection($tutors);
}


 public function homepagecategory()
    {
    $category = Categories::all();
    return CategoryResource::collection($category);
}
}