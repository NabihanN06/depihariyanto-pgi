<?php

namespace App\Http\Controllers;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman Link in Bio.
     */
    public function index()
    {
        $profile = [
            'name'     => 'DEPI HARIYANTO',
            'company'  => 'PUBLIC GOLD',
            'position' => 'Business Owner',
            'code'     => 'PG02142666',
            'photo'    => 'assets/dephar.png',
        ];

        $links = [
            [
                'label' => 'My Public Gold',
                'url'   => 'https://mypublicgold.com/id/depihariyanto',
                'icon'  => 'app',
            ],
            [
                'label' => 'Instagram',
                'url'   => 'https://www.instagram.com/depi.publicgold?igsh=MXZzY3BndGRkMHp6NQ==',
                'icon'  => 'instagram',
            ],
            [
                'label' => 'Registrasi Usia 18th Ke Atas',
                'url'   => 'https://publicgold.co.id/index.php?route=account%2Fregister&intro_pgcode=PG02142666&is_dealer=1',
                'icon'  => 'register-plus',
            ],
            [
                'label' => 'TikTok',
                'url'   => 'https://www.tiktok.com/@depi.publicgold?_r=1&_t=ZS-98hVjit1li9',
                'icon'  => 'tiktok',
            ],
            [
                'label' => 'Registrasi Usia 18th Ke Bawah',
                'url'   => 'https://publicgold.co.id/index.php?route=account%2Fregister&form_type=ja&intro_pgcode=PG02142666&is_dealer=1',
                'icon'  => 'register-minus',
            ],
            [
                'label' => 'Facebook',
                'url'   => 'https://www.facebook.com/share/1ECqQNF3JL/',
                'icon'  => 'facebook',
            ],
            [
                'label' => 'Hubungi Saya',
                'url'   => 'https://wa.me/628115035699',
                'icon'  => 'whatsapp',
            ],
        ];

        return view('profile', compact('profile', 'links'));
    }
}
