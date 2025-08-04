<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreLoginRequest;
use App\Interfaces\AuthRepositoryInterface;
use Illuminate\Support\Facades\Auth; // Tambahkan use Auth
use Illuminate\Support\Facades\Log; // Tambahkan baris ini


class LoginController extends Controller
{

    private AuthRepositoryInterface $authRepository;
    public function __construct(AuthRepositoryInterface $authRepository)
    {
      $this->authRepository = $authRepository;
    }
    public function index()
    {
       return view('pages.auth.login');
    }

    public function store (StoreLoginRequest $request)
    {
       $credentials = $request->validated();

       Log::info('Credentials: ' . json_encode($credentials)); // Tambahkan log

       if ($this->authRepository->login($credentials)){

        Log::info('Authentication successful'); // Tambahkan log
        Log::info('Auth::check(): ' . Auth::check()); // Tambahkan log

        if(Auth::check() && Auth::user()->hasRole('admin')){ //Tambahkan Auth::check()
          return redirect()->route('admin.dashboard');
        }
         // Arahkan pengguna ke halaman lain jika bukan admin
         //return redirect()->route('home');
         
         
         Log::info('Redirecting non-admin user to home');
         return redirect()->route('home');

        }


       Log::info('Authentication failed'); // Tambahkan log
       

       return redirect()->route('login')->withErrors([
         'email'=>'Email atau password salah'
       ]);
    }
    public function logout()
    {
      $this->authRepository->logout();
      return redirect()->route('login');
    }
}
