<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use App\Models\Brand;
use App\Models\OlfactoryCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerfumeController extends Controller
{
    public function index(Request $request)
    {
        $query = Perfume::with(['brand', 'category', 'reviews']);

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->has('brand') && $request->brand != 'all') {
            $query->where('brand_id', $request->brand);
        }
        if ($request->has('category') && $request->category != 'all') {
            $query->where('olfactory_category_id', $request->category);
        }

        return view('catalog.index', [
            'perfumes' => $query->get(),
            'brands' => Brand::all(),
            'categories' => OlfactoryCategory::all()
        ]);
    }

    public function show(Perfume $perfume)
    {
        $perfume->load(['brand', 'category', 'reviews.user']);
        $userReview = Auth::check() ? $perfume->reviews()->where('user_id', Auth::id())->first() : null;
        return view('catalog.show', compact('perfume', 'userReview'));
    }

    // --- LOGIN ---
    public function showLogin() { return view('auth.login'); }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('catalog.index');
        }

        return back()->withErrors(['email' => 'El correo o la contraseña son incorrectos.'])->withInput();
    }

    // --- REGISTRO ---
    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        $request->validate([
            'nickname' => 'required|string|max:255|unique:users,nickname',
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'nickname' => $request->nickname,
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect()->route('catalog.index');
    }

    // --- LOGOUT ---
    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('catalog.index');
    }
}