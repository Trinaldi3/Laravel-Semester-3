<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    public function index()
    {
        $employee = [
            'employee_name' => 'Tri Naldi Syaputra Siregar',
            'birth_date'    => '2004-07-28',
            'position'      => 'Software Engineer',
            'skills'        => ['PHP', 'Laravel', 'JavaScript', 'MySQL', 'Public Speaking'],
            'join_date'     => '2022-03-01',
            'salary'        => 7500000,
            'career_goal'   => 'Menjadi CEO di perusahaan teknologi global',
            'photo'         => 'https://ui-avatars.com/api/?name=Tri+Naldi+Syaputra&background=4F46E5&color=fff&size=200'
        ];

        $employee['age'] = Carbon::parse($employee['birth_date'])->age;

        $joinDate = Carbon::parse($employee['join_date']);
        $now = Carbon::now();
        $employee['working_duration'] = $joinDate->diffInDays($now);

        $employee['status'] = $employee['working_duration'] < 730
            ? 'Masih pegawai baru, tingkatkan pengalaman kerja!'
            : 'Sudah senior, jadilah teladan bagi rekan kerja!';

        return view('halaman-pegawai', $employee);
    }
}
