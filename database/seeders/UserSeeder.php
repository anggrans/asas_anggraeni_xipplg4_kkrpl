<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    
    public function run(): void
    {
User::create([
'name' => 'Aplikasi web profil & informasi jueusan;
&#39;email&#39; =&gt; &#39;admin@example.com&#39;,
&#39;password&#39; =&gt; Hash::make(&#39;password123&#39;),
]);
    }
}
