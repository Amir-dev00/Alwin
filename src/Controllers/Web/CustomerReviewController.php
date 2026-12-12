<?php

namespace App\Controllers\Web;

use App\Controllers\Controller;
use App\Models\Project;
use App\Support\CustomerReviews;
use App\Support\PublicLanguage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

final class CustomerReviewController extends Controller
{
    public function store(Request $request, CustomerReviews $reviews): RedirectResponse
    {
        $target = route('home').'#customer-reviews';
        if ($request->filled('website')) {
            return redirect()->to($target);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => ['required', 'string', 'max:60'],
            'last_name' => ['required', 'string', 'max:60'],
            'project' => ['required', 'string', 'max:20'],
            'project_name' => ['required_if:project,other', 'nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['required', 'string', 'min:10', 'max:1000'],
            'permission' => ['accepted'],
        ], PublicLanguage::english() ? [
            'required' => 'Enter :attribute.',
            'project_name.required_if' => 'Enter the name or location of your project.',
            'rating.between' => 'Choose a rating from 1 to 5 stars.',
            'permission.accepted' => 'Confirm that we may publish your name and review.',
            'review.min' => 'Write at least 10 characters.',
        ] : [
            'required' => ':attribute را وارد کنید.',
            'project_name.required_if' => 'نام یا محل پروژه را وارد کنید.',
            'rating.between' => 'از ۱ تا ۵ ستاره انتخاب کنید.',
            'permission.accepted' => 'برای ثبت نظر، اجازه نمایش نام و نظر خود را تایید کنید.',
            'review.min' => 'متن نظر باید دست‌کم ۱۰ نویسه باشد.',
        ], [
            'first_name' => PublicLanguage::text('نام', 'your first name'),
            'last_name' => PublicLanguage::text('نام خانوادگی', 'your last name'),
            'project' => PublicLanguage::text('پروژه', 'your project'),
            'project_name' => PublicLanguage::text('نام پروژه', 'your project name'),
            'rating' => PublicLanguage::text('امتیاز', 'a star rating'),
            'review' => PublicLanguage::text('متن نظر', 'your review'),
        ]);

        if ($validator->fails()) {
            throw (new ValidationException($validator))->errorBag('customerReview')->redirectTo($target);
        }

        $data = $validator->validated();
        if ($data['project'] === 'other') {
            $projectTitle = $data['project_name'];
        } else {
            $project = ctype_digit($data['project'])
                ? Project::query()->where('status', 'published')->listed()->find($data['project'], ['id', 'title'])
                : null;
            if (! $project) {
                throw ValidationException::withMessages([
                    'project' => PublicLanguage::text('یک پروژه از فهرست انتخاب کنید.', 'Choose a project from the list.'),
                ])->errorBag('customerReview')->redirectTo($target);
            }
            $projectTitle = $project->title;
        }

        $reviews->add([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'project' => $projectTitle,
            'rating' => (int) $data['rating'],
            'review' => $data['review'],
        ]);

        return redirect()->to($target)->with('customerReviewSaved', true);
    }
}
