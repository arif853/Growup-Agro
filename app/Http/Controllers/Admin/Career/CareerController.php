<?php

namespace App\Http\Controllers\Admin\Career;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function jobCategoryIndex() {
        return view('admin.career.job-category.index');
    }
    public function allJobsIndex() {
        return view('admin.career.all-jobs.index');
    }
    public function allApplicantsIndex() {
        return view('admin.career.all-applicant.index');
    }
}
