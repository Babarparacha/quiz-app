<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Mcq;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    // login page and dhow details  
    public function login(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'password' => 'required'
        ]);
        $admin = Admin::where([
            ['name', '=', $request->name],
            ['password', '=', $request->password]
        ])->first();
        if (!$admin) {
            $validate = $request->validate([
                'user' => 'required',

            ], ['user.required' => 'user does not exist']);
        }
        Session::put('admin', $admin);

        return redirect('dashboard');
    }
    // admin dashboard 
    public function dashboard()
    {
        $admin = Session::get('admin');
        if ($admin) {
            $users=User::paginate(2);
            // return view('admin', compact('admin'));
            return view('admin', ['name' => $admin->name,'users'=>$users]);
        } else {
            return redirect('admin-login');
        }
    }
    // get categoriesa page view 
    public function categories()
    {
        $categories = Category::get();
        $admin = Session::get('admin');
        if ($admin) {
            return view('categories', ['name' => $admin->name, 'categories' => $categories]);
        } else {
            return redirect('admin-login');
        }
    }
    public function logout()
    {
        Session::forget('admin');
        return redirect('admin-login');
    }
    // add and retreive categories 
    public function addCategory(Request $request)
    {
        $admin = Session::get('admin');
        $validate = $request->validate([
            'category' => 'required|min:3|unique:categories,name'
        ]);

        $category = new Category();
        $category->name = $request->category;
        $category->creator = $admin->name;
        if ($category->save()) {
            Session::flash('category', 'category ' . $request->category . ' added');
            return redirect('admin-categories');
        }
    }
    // delete categories 
    public function deleteCateory($id)
    {
        $isDelete = Category::find($id)->delete();
        if ($isDelete) {
            Session::flash('category', 'category delete');
            return redirect('admin-categories');
        }
    }
    // add quiz 
    public function addQuiz()
    {
        $admin = Session::get('admin');
        $categories = Category::get();
        // mcq count for each quiz
        $totalMcqs = 0;
        if ($admin) {
            $quizName = request('quiz');
            $category_id = request('category_id');
            if ($quizName && $category_id && !Session::has('quizDetail')) {
                $quiz = new Quiz();
                $quiz->name = $quizName;
                $quiz->category_id = $category_id;
                if ($quiz->save()) {
                    Session::put('quizDetail', $quiz);
                }
            } 
            // else {
                $quiz = Session::get('quizDetail');
                if ($quiz) {
                    $totalMcqs = Mcq::where('quiz_id', $quiz->id)
                        ->count();
                // }
            }
            return view('add-quiz', ['name' => $admin->name, 'categories' => $categories, 'totalMcqs' => $totalMcqs]);
        } else {
            return redirect('admin-login');
        }
    }

    // add mcqs 
    public function addMCQS(Request $request)
    {
        $quiz = Session::get('quizDetail');
        $admin = Session::get('admin');
        // Check if session values exist
        if (!$quiz || !$admin) {
            return redirect()->back()->with('error', 'Quiz or admin session data not found.');
        }
        // validate data 
        $request->validate([
            'question' => 'required|string|min:5',
            'a' => 'required|string',
            'b' => 'required|string',
            'c' => 'required|string',
            'd' => 'required|string',
            'right_ans' => 'required|in:a,b,c,d',
        ]);

        // save in db 
        $mcq = new Mcq();
        $mcq->question = $request->question;
        $mcq->quiz_id = $quiz->id;
        $mcq->category_id = $quiz->category_id;
        $mcq->admin_id = $admin->id;
        $mcq->a = $request->a;
        $mcq->b = $request->b;
        $mcq->c = $request->c;
        $mcq->d = $request->d;
        $mcq->correct_ans = $request->right_ans;
        if ($mcq->save()) {
            if ($request->submit == "add_more") {
                return redirect(url()->previous());
            } else {
                Session::forget('quizDetail');
                return redirect('/admin-categories');
            }
        }
    }

    // end quiz and save value for future use so that user can create quiz later 
    public function endQuiz()
    {
        Session::forget('quizDetail');
        return redirect('/admin-categories');
    }

    // show all quiz 
    public function showQuiz($id,$quizName)
    {
        $mcqs = Mcq::where('quiz_id',$id)->get();
        $admin = Session::get('admin');
        if ($admin) {
            return view('show-quiz', ['mcqs' => $mcqs,'quizName'=>$quizName, 'name' => $admin->name]);
        } else {
            return redirect('admin-login');
        }
    }

    // quiz list 
   public function quizList($id, $category)
{
    $admin = Session::get('admin');
    $quizData = Quiz::where('category_id', $id)->get();
    if ($admin) {
        return view('quiz-list', ['quizData' => $quizData,'name'=>$admin->name, 'category' => $category]);
    } else {
        return redirect('admin-login');
    }
}

}
