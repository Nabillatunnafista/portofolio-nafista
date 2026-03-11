<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class PortfolioController extends Controller
{
    private function profileData(): array
    {
        return [
            'name'      => 'Nabillatun Nafista',
            'nickname'  => 'Nafista',
            'title'     => 'D3 Teknik Informatika',
            'location'  => 'Jawa Timur, Indonesia',
            'instagram' => 'https://www.instagram.com/_nnnfta/',
            'github'    => 'https://github.com/Nabillatunnafista',
            'email'     => 'nbla nfst@email.com',
            'photo'     => 'images/fista1.jpg',
        ];
    }

    public function home()
    {
        $profile = $this->profileData();
        return view('home', compact('profile'));
    }

    public function about()
    {
        $profile = $this->profileData();
        return view('about', compact('profile'));
    }

    public function contact()
    {
        $profile = $this->profileData();
        return view('contact', compact('profile'));
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|min:10',
        ]);

        // Simpan ke database
        Contact::create($validated);

        return redirect()->route('contact')
            ->with('success', 'Pesan berhasil dikirim! Terima kasih, ' . $validated['name'] . '.');
    }
}