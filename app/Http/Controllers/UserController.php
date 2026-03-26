<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Services\Service\UserService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected UserService $userService;
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    public function getIndex()
    {
        return view('index');
    }

    public function getLogin(){
        return view('user_login');
    }
    public function getSignup(){
        return view('user_signup');
    }

    public function create()
    {
        return view('users.create-user');
    }
    public function home(){
        return view('home');
    }



    // public function getList(){
    //     return view('users.list-user');
    // }
      public function list()
    {
        try {
            $users = $this->userService->getAllUsers();
            return view('users.list-user', compact('users'));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
        
    }
  

    // Store user
    public function store(Request $request)
    {
        $request->validate([
            'firstName' => 'required|string|max:100',
            'lastName'  => 'required|string|max:100',
            'gender'    => 'required|in:male,female,other',
            'email'     => 'required|email|unique:user_table_Description,email',
            'userName'  => 'required|string|max:50|unique:user_table_Description,userName',
            'password'  => 'required|min:6|confirmed',
        ]);

        // Hash password before storing
        $data = $request->all();
        $data['password'] = Hash::make($data['password']);

        $this->userService->createUser($data);

        return redirect()->route('home')->with('success', 'User created successfully!');
    }

    
    // public function store(Request $request)
    // {
    //     try {
    //         $request->validate([
    //             'firstName' => 'required|string|max:100',
    //             'lastName'  => 'required|string|max:100',
    //             'gender'    => 'required|in:male,female,other',
    //             'email'     => 'required|email|unique:users',
    //             'userName'  => 'required|string|unique:users|max:50',
    //             'password'  => 'required|min:6|confirmed',
    //         ]);

    //         $this->userService->createUser($request->all());

    //         return redirect()->route('users.home')
    //                          ->with('success', 'User created successfully!');

    //     } catch (\Illuminate\Validation\ValidationException $e) {
    //         return redirect()->back()->withErrors($e->errors())->withInput();

    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', $e->getMessage())->withInput();
    //     }
    // }

   
    public function edit($id)
    {
        try {
            $user = $this->userService->getUserById($id);
            return view('users.edit-user', compact('user'));

        } catch (\Exception $e) {
            return redirect()->route('users.home')->with('error', $e->getMessage());
        }
    }

  
    public function update(Request $request, $id)
    {
        // dd($request->all());
        try {
            $request->validate([
                'firstName' => 'required|string|max:100',
                'lastName'  => 'required|string|max:100',
                'gender'    => 'required|in:male,female,other',
                // 'email'     => 'required|email|unique:users,email,' . $id,
                // 'userName'  => 'required|string|max:50|unique:users,username,' . $id,
                // 'password'  => 'nullable|min:6|confirmed',
                ]);
                $user = $this->userService->getUserById($id);
                $this->userService->updateUser($user->id, $request->all());
            return redirect()->route('users.list')
                             ->with('success', 'User updated successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete(int $id)
    {
        try {
            $this->userService->deleteUser($id);
            return redirect()->route('users.list')
                             ->with('success', 'User deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->route('users.list')->with('error', $e->getMessage());
        }
    }

    // public function Signup(Request $request){
   
    //     $request->validate([
    //         'firstName' => 'required|string|max:255',
    //         'lastName' => 'required|string|max:255',
    //         'email' => 'required|email|unique:user_table_Description,email',
    //         'userName' => 'required|string|max:255|unique:user_table_Description,userName',
    //         'password' => 'required|string|min:6',
    //     ]);

        
    //     $user = new User();
    //     $user->firstName = $request->input('firstName');
    //     $user->lastName = $request->input('lastName');
    //     $user->email = $request->input('email');
    //     $user->gender = $request->input('gender'); 
    //     $user->userName = $request->input('userName');
    //     $user->password = bcrypt($request->input('password'));
    //     $user->save();

    //     return redirect('/login')->with('success', 'Registration successful! Please log in.');
    // }

    public function Login(Request $request){
        $email = $request->input('email');
        $password = $request->input('password');

        $user = User::where('email', $email)->first();

        if ($user && password_verify($password, $user->password)) {
            return view('home');
        } else {
            return redirect('/login')->with('error', 'Invalid email or password.');
        }
    }
}

// class UserController extends Controller
// {
//     protected UserService $userService;

//     public function __construct(UserService $userService)
//     {
//         $this->userService = $userService;
//     }

//     // List users
//     public function index()
//     {
//         $users = $this->userService->getAllUsers();
//         return view('users.index', compact('users'));
//     }

//     // Show create form
//     public function create()
//     {
//         return view('users.create-user');
//     }

//     // Store user
//     public function store(Request $request)
//     {
//         $request->validate([
//             'firstName' => 'required|string|max:100',
//             'lastName'  => 'required|string|max:100',
//             'gender'    => 'required|in:male,female,other',
//             'email'     => 'required|email|unique:user_table_Description,email',
//             'userName'  => 'required|string|max:50|unique:user_table_Description,userName',
//             'password'  => 'required|min:6|confirmed',
//         ]);

//         // Hash password before storing
//         $data = $request->all();
//         $data['password'] = Hash::make($data['password']);

//         $this->userService->createUser($data);

//         return redirect()->route('users.home')->with('success', 'User created successfully!');
//     }

//     // Delete user
//     public function delete($id)
//     {
//         $user = $this->userService->getUserById($id);
//         $this->userService->deleteUser($user);

//         return redirect()->route('users.home')->with('success', 'User deleted successfully!');
//     }
// }
