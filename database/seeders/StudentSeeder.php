<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Students;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Students::create([
            'name' => 'John Sina', 
            'age' => 18, 
            'gender' => 'Male',
            'class' => 'IDK', 
            'is_students' => false,
        ]);
        Students::create([
            'name' => 'John Sina', 
            'age' => 18, 
            'gender' => 'Male',
            'class' => 'IDK', 
            'is_students' => false,
        ]);
        Students::create([
            'name' => 'John Sina', 
            'age' => 18, 
            'gender' => 'Male',
            'class' => 'IDK', 
            'is_students' => false,
        ]);
        Students::create([
            'name' => 'Sina', 
            'age' => 18, 
            'gender' => 'Male',
            'class' => 'IDK', 
        ]);
        Students::create([
            'name' => 'John', 
            'age' => 18, 
            'gender' => 'Male',
            'class' => 'IDK', 
        ]);
    }
}
