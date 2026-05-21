<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::livewire('/daftar', 'pages::auth.register')->middleware('guest')->name('register');
Route::livewire('/masuk', 'pages::auth.login')->middleware('guest')->name('login');

Route::livewire('/', 'pages::home.home')->middleware('auth')->name('home');

Route::livewire('/profil', 'pages::applicant.profile.profile')->middleware('auth')->name('applicant.profile');
Route::livewire('/profil/edit', 'pages::applicant.profile.profile-edit')->middleware('auth')->name('applicant.profile.edit');
Route::livewire('/lamaranSaya', 'pages::applicant.applied-job.applied-job')->middleware('auth')->name('applicant.appliedJob');
Route::livewire('/assessment/{applicantJobAppliedId}', 'pages::applicant.test.applicant-assessment')->middleware('auth')->name('applicant.assessment');
Route::livewire('/psychotest/{applicantJobAppliedId}', 'pages::applicant.test.applicant-psychotest')->middleware('auth')->name('applicant.psychotest');

Route::livewire('/lowonganKerja', 'pages::job.job')->middleware('auth')->name('job');

Route::livewire('/pelamar', 'pages::recruiter.applicant.applier')->middleware('auth')->name('applier');