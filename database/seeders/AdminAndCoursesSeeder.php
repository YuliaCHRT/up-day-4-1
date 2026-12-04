<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;

class AdminAndCoursesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'login'     => 'Admin26',
            'password'  => bcrypt('Demo20'),
            'full_name' => 'Администратор Системы',
            'phone'     => '88005553535',
            'email'     => 'admin@uchus.rf',
            'role'      => 'admin',
        ]);
        Course::create(
            [
                'title' => 'Повышение квалификации IT-специалистов',
                'type' => 'qualification'
            ]);
        Course::create(
            [
                'title' => 'Переподготовка на менеджера проектов',
                'type' => 'retraining'
            ]);
        Course::create([
            'title' => 'Охрана труда на производстве',
            'type' => 'safety'
        ]);
    }
}
