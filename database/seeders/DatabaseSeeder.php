<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        DB::table('users')->insert([
            ['username'=>'samir','phone'=>'677302478','email'=>'Samir@gmail.com','usertype'=>'student','field'=>'DAI','password'=>bcrypt('1234')],
            ['username'=>'sihame','phone'=>'123456788','email'=>'siham.ennif31@gmail.com','usertype'=>'student','field'=>'ESA','password'=>bcrypt('1234')],
            ['username'=>'admin','phone'=>'677302478','email'=>'admin@gmail.com','usertype'=>'admin','field'=>null,'password'=>bcrypt('1234')],
            ['username'=>'yassine','phone'=>'677302434','email'=>'teacher@gmail.com','usertype'=>'teacher','field'=>null,'password'=>bcrypt('1234')],
            ['username'=>'wissal','phone'=>'123456789','email'=>'wissal@gmail.com','usertype'=>'student','field'=>'ESA','password'=>bcrypt('1234')],
            ['username'=>'mohssine','phone'=>null,'email'=>'mohssin@gmail.com','usertype'=>'teacher','field'=>null,'password'=>bcrypt('1234')],
            ['username'=>'ihsan','phone'=>'684953214','email'=>'ennifihsne@gmail.com','usertype'=>'student','field'=>'DAI','password'=>bcrypt('123456')],
            ['username'=>'salma','phone'=>'756432318','email'=>'salma@gmail.com','usertype'=>'student','field'=>'EII','password'=>bcrypt('1234')],
            ['username'=>'ahmed','phone'=>null,'email'=>'ahmed@gmail.com','usertype'=>'teacher','field'=>null,'password'=>bcrypt('1234')],
        ]);

        // Teachers
        DB::table('teachers')->insert([
            ['name'=>'yassine','description'=>'Very good teacher','image'=>'assets/image/teacher1.png','user_id'=>4],
            ['name'=>'mohssine','description'=>'A full-stack developer','image'=>'assets/image/teacher3.png','user_id'=>6],
            ['name'=>'Ahmed','description'=>'a very qualified teacher','image'=>'assets/image/teacher2.png','user_id'=>null],
        ]);

        // Courses
        DB::table('courses')->insert([
            ['name'=>'android','teacher_name'=>'Mr.yassin','field'=>'DAI','description'=>'Une intro de developpement mobile','file'=>'course_files/JAVA Android 2. YASBEN V1.pdf'],
            ['name'=>'php poo','teacher_name'=>'Mrs.Orfane','field'=>'DAI','description'=>'Tp 2 POO','file'=>'course_files/TP2 POO.pdf'],
            ['name'=>'gestion de projet','teacher_name'=>'Mrs.Hajar','field'=>'DAI','description'=>'methodes de gestion de projet','file'=>'course_files/Cours Gestion de projets.pdf'],
            ['name'=>'java exception','teacher_name'=>'yassine','field'=>'DAI','description'=>'comment gerer les erreur de compilation','file'=>'course_files/JAVA Android 1 YASBEN V1.pdf'],
            ['name'=>'physique','teacher_name'=>'mohssine','field'=>'EII','description'=>'la mecanique (chute libre)','file'=>'course_files/Sujet PFE.docx'],
            ['name'=>'pgsql gestion des exceptions','teacher_name'=>'ahmed','field'=>'DAI','description'=>'explain the exception and manipulate them','file'=>'course_files/PLpgSQL.pdf'],
        ]);

        // Assignments
        DB::table('assignments')->insert([
            ['title'=>'TD gestion de projet','description'=>'diagramme de Gaint et reseau de PERT','file_path'=>'uploaded_files/TD-gestion de projets.pdf','course_id'=>3,'teacher_name'=>'yassine','due_date'=>'2025-01-12'],
            ['title'=>'TD maintenance','description'=>'les types de maintenance','file_path'=>'uploaded_files/ADO.doc','course_id'=>5,'teacher_name'=>'mohssine','due_date'=>'2025-01-17'],
            ['title'=>'maintenace','description'=>'this tp need to be handled ASAP','file_path'=>'uploaded_files/TP2 POO.pdf','course_id'=>5,'teacher_name'=>'mohssine','due_date'=>'2026-01-18'],
            ['title'=>'pgsql triggers and function','description'=>'respect the deadline','file_path'=>'uploaded_files/TP-Triggers.pdf','course_id'=>6,'teacher_name'=>'ahmed','due_date'=>'2026-02-24'],
        ]);

        // Admissions
        DB::table('admissions')->insert([
            ['name'=>'imane','email'=>'imane.ennif@gmail.com','phone'=>'733257890','field'=>'EII','message'=>'it\'s the twin'],
            ['name'=>'hamza','email'=>'ennifihsne@gmail.com','phone'=>'2147483647','field'=>'DAI','message'=>'this is me'],
        ]);
    }
}