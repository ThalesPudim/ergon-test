<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Conta fixa para testar as regras de autor durante o desenvolvimento
        $me = User::factory()->create([
            'name' => 'Thales',
            'email' => 'thales@teste.com',        
        ]);

        $users = User::factory(8)->create();

        // recycle() reaproveita os usuários existentes como autores,
        // em vez de criar um novo usuário por publicação.
        Post::factory(15)->recycle($users)->create();
        Post::factory(3)->closed()->recycle($users)->create();

        Post::factory(2)->create(['user_id' => $me->id]);
    }

}
