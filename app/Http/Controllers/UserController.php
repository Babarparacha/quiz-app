<?php

namespace App\Http\Controllers;

use App\Mail\UserForget;
use App\Mail\VerifyUser;
use App\Models\Category;
use App\Models\Mcq;
use App\Models\Quiz;
use App\Models\Record;
use App\Models\User;
use App\Models\Mcq_Record;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Spatie\Browsershot\Browsershot;

class UserController extends Controller
{

    public function userLogin(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Retrieve the user by email
        $user = User::where('email', $request->email)->first();
        // Check if user exists and password is correct
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'The provided credentials are incorrect.',
            ])->withInput();
        }
        if ($user) {
            Session::put('user', $user);
            if (Session::has('quiz-url')) {
                $quizUrl = Session::get('quiz-url');
                Session::forget('quiz-url');
                return redirect($quizUrl);
            }
            // Redirect to home
            return redirect('/')->with('message-success','Logged in');
        }
    }
    public function welcome()
    {
         $category = Category::withCount('quiz')->orderBy('quiz_count','desc')->take(5)->get();
         $quizData = Quiz::withCount('mcqs')->withCount('records')->orderBy('records_count','desc')->take(5)->get();
        return view('welcome', ['categories' => $category,'quizData'=>$quizData]);
    }
    public function categoryPage()
    {
         $category = Category::withCount('quiz')->orderBy('quiz_count','desc')->paginate(2);
        return view('category', ['categories' => $category]);
    }
    // get user-quiz list 
    public function userQuizList($id, $category)
    {
        $quizData = Quiz::where('category_id', $id)->withCount('mcqs')->get();
        if ($quizData) {
            return view('user-quiz-list', ['quizData' => $quizData, 'category' => $category]);
        } else {
            return redirect('welcome');
        }
    }
    // start a quiz 
    public function startQuiz($id, $name)
    {
        $quizCount = Mcq::where('quiz_id', $id)->count();
        $mcq = Mcq::where('quiz_id', $id)->get();
        Session::put('firstMCQ', $mcq[0]);
        return view('start-quiz', ['quizCount' => $quizCount, 'name' => $name]);
    }
    // user sugn up 
    public function userSignup(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:3 | confirmed',
        ]);
        // Create the user after validation
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        // send mail to user 
        $link = Crypt::encryptString($user->email);
        $link = url('/verify-user/' . $link);
        Mail::to($user->email)->send(new VerifyUser($link));
        // ends here 
        if ($user) {
            Session::put('user', $user);
            if (Session::has('quiz-url')) {
                $quizUrl = Session::get('quiz-url');
                Session::forget('quiz-url');
                return redirect($quizUrl)->with('message-success','User Register Successfully,Please check Email to verfiy');
            }
            return redirect('/')->with('message-success','User Register Successfully,Please check Email to verfiy');
        }
    }
    // if user comes from quiz start page 
    public function userSignupQuiz()
    {
        // Store URL in session
        Session::put('quiz-url', url()->previous());
        // Then return the view
        return view('user-signup');
    }
    public function userSigninQuiz()
    {
        // Store URL in session
        Session::put('quiz-url', url()->previous());
        // Then return the view
        return view('user-login');
    }

    // user logput 
    public function logout()
    {
        Session::forget('user');
        return redirect('/')->with('message-success','User Logged out');
    }

    // create mcq page and data 
    public function mcq($id, $name)
    {
        // ad data into recors table 
        $records = new Record();
        $records->user_id = Session::get('user')->id;
        $records->quiz_id = Session::get('firstMCQ')->quiz_id;
        $records->status = 1;
        if ($records->save()) {

            $currentQuiz = [];
            $currentQuiz['totalMcqs'] = Mcq::where('quiz_id', Session::get('firstMCQ')->quiz_id)->count();
            $currentQuiz['currentMcqs'] = 1;
            $currentQuiz['quizName'] = $name;
            $currentQuiz['recordId'] = $records->id;
            $currentQuiz['quizId'] = Session::get('firstMCQ')->quiz_id;
            Session::put('currentQuiz', $currentQuiz);
            $mcqData = Mcq::find($id);
            return view('mcq-page', ['quizName' => $name, 'mcqData' => $mcqData]);
        } else {
            return "Some thing Went wrong";
        }
    }

    public function submitandNext($id, Request $request)
    {
        $currentQuiz = Session::get('currentQuiz');
        $currentQuiz['currentMcqs'] += 1;
        $mcqData = Mcq::where([
            ['id', '>', $id],
            ['quiz_id', '=', $currentQuiz['quizId']]
        ])->first();
        //   check for duplicate entry 
        $isExist = Mcq_Record::where([
            ['record_id', $currentQuiz['recordId']],
            ['mcq_id', $request->id]
        ])->count();
        if ($isExist < 1) {
            //   save user answer in mcq record table 
            $mcq_table = new Mcq_Record();
            $mcq_table->record_id = $currentQuiz['recordId'];
            $mcq_table->user_id = Session::get('user')->id;
            $mcq_table->mcq_id = $request->id;
            $mcq_table->select_answer = $request->option;
            $mcq_table->is_correct = 1;
            if ($request->option == Mcq::find($request->id)->correct_ans) {
                $mcq_table->is_correct = 1;
            } else {
                $mcq_table->is_correct = 0;
            }
            if (!$mcq_table->save()) {
                return "somthing went wrong";
            }
        }

        Session::put('currentQuiz', $currentQuiz);
        if ($mcqData) {
            return view('mcq-page', ['quizName' => $currentQuiz['quizName'], 'mcqData' => $mcqData]);
        } else {
            $resultData = Mcq_Record::WithMcq()->where('record_id', $currentQuiz['recordId'])->get();
            $correctAns = Mcq_Record::where([
                ['record_id', $currentQuiz['recordId']],
                ['is_correct', '=', '1']
            ])
                ->count();
            // update status to 2 for complete quiz 
            $record = Record::find($currentQuiz['recordId']);
            if ($record) {
                $record->status = 2;
                $record->update();
            }

            return view('quiz-result', ['resultData' => $resultData, 'correctAns' => $correctAns]);
        }
    }

    public function userDetails()
    {
        $records = Record::WithQuiz()->where('user_id', Session::get('user')->id)->get();
        return view('user-details', ['records' => $records]);
    }

    // search quiz 
    public function searchQuiz(Request $request)
    {
        $quizData = Quiz::withCount('mcqs')->where('name', 'like', '%' . $request->search . '%')->get();
        return view('quiz-search', ['quizData' => $quizData, 'search' => $request->search]);
    }

    // verify user by email 
    public function verifyUser($email)
    {
        $originalMail = Crypt::decryptString($email);
        $user = User::where('email', $originalMail)->first();
        if ($user) {
            $user->active = 2;
            if ($user->save()) {
                return redirect('/')->with('message-success','Congratulation, You are Now Verify');
            }
        }
    }
    // user forget password 
    public function userForgetPassword(Request $req)
    {

        // send mail to user 
        $link = Crypt::encryptString($req->email);
        $link = url('/user-forget-password/' . $link);
        Mail::to($req->email)->send(new UserForget($link));
        return redirect('/')->with('message-success','Check Email to reset Password');
    }
    public function userResetForgetPassword($email)
    {
        $originalMail = Crypt::decryptString($email);
        return view('user-reset-forget-password',['email'=>$originalMail]);
    }
    public function userSetForgetPassword(Request $request)
    {
       // Validate input
        $validate = $request->validate([
           'email' => 'required|email|exists:users,email',
           'password' => 'required|min:3|confirmed',
        ]);

        // Retrieve the user by email
        $user = User::where('email', $request->email)->first();
        if($user){
          $user->password=Hash::make($request->password);
          if($user->save()){
            return redirect('user-login');
          }
        }
    }
//   generate certificate 
public function getCertificate(){
    $data=[];
    $data['quiz']= str_replace('-',' ',Session::get('currentQuiz')['quizName']);
    $data['name']= Session::get('user')['name'];
    return view('certificate',['data'=>$data]);
}
// downlaod certificate 
public function DownloadCertificate(){
    $data=[];
    $data['quiz']= str_replace('-',' ',Session::get('currentQuiz')['quizName']);
    $data['name']= Session::get('user')['name'];
    $html=view('download-certificate',['data'=>$data])->render();
    return response(
        Browsershot::html($html)->pdf())->withHeaders([
            'Content-Type'=>"application/pdf",
            'Content-disposition'=>"attachement;filname=certificate.pdf"
        ]);
}
}
