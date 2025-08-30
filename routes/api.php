<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */

Route::group(['middleware' => 'auth:api'], function () {
    Route::delete('project/{id}/delete', 'Project\ProjectController@destroy');
    Route::get('project/explore', 'Project\ProjectController@explore');
    Route::apiResource('posts', 'PostController');
    Route::get('dashboard/stats', 'Auth\UserController@dashboardStats');
    Route::get('dashboard/activity', 'Admin\DashboardController@activity');
    Route::get('dashboard/notifications', 'Admin\DashboardController@notifications');
    Route::post('users/{id}/status', 'Auth\UserController@updateStatus');
    Route::get('users', 'Auth\UserController@list');
    Route::delete('users/{id}', 'Auth\UserController@destroy');
    Route::post('admin/create', 'AdminController@create');
    Route::post('logout', 'Auth\LoginController@logout');

    Route::get('user', 'Auth\UserController@current');

    Route::post('user/avatar', 'Auth\UserController@uploadAvatar');
    Route::post('user/avatar/{id}', 'Auth\UserController@uploadAvatarForUser');
    Route::delete('user/avatar', 'Auth\UserController@deleteAvatar');
    Route::post('user/cv', 'Auth\UserController@uploadCV');
    Route::delete('user/cv', 'Auth\UserController@deleteCV');
    Route::post('user/certificate', 'Auth\\UserController@uploadCertificate');

    Route::patch('settings/password', 'Settings\PasswordController@update');

    Route::post('user/saveprofile/1', 'Auth\UserController@saveProfile1');
    Route::post('user/saveprofile/2', 'Auth\UserController@saveProfile2');
    Route::post('user/saveprofile/{id}', 'Auth\UserController@saveProfileForUser');
    Route::get('users/{id}', 'Auth\UserController@show');

    Route::post('project/{project:project_url}/apply/individual', 'Project\ApplyController@applyAsIndividual');
    Route::post('project/{project:project_url}/apply/team', 'Project\ApplyController@applyAsTeam');

    Route::post('project/{project:project_url}/wishlist', 'Project\ProjectStudentController@addToWishlist');

    Route::post('project/{project:project_url}/save', 'Project\ProjectLecturerController@updateProject');
    Route::post('project/post', 'Project\ProjectLecturerController@postProject');
    Route::post('project/thumbnail', 'Project\ProjectLecturerController@uploadTempThumbnail');
    Route::delete('project/thumbnail', 'Project\ProjectLecturerController@deleteTempThumbnail');
    Route::post('project/{project:project_url}/thumbnail', 'Project\ProjectLecturerController@uploadThumbnail');
    Route::delete('project/{project:project_url}/thumbnail', 'Project\ProjectLecturerController@deleteThumbnail');
    Route::post('user/{user:tagname}/invite/project', 'Project\ProjectLecturerController@inviteToProject');

    Route::get('project/{project:project_url}/review', 'ProjectBox\ReviewController@show');
    Route::post('project/{project:project_url}/review', 'ProjectBox\ReviewController@postReview');

    Route::get('inbox', 'Inbox\InboxController@index');
    Route::post('inbox/invitation/team', 'Inbox\InboxStudentController@acceptTeamInvitation');
    Route::post('inbox/invitation/project', 'Inbox\InboxStudentController@acceptProjectInvitation');

    Route::get('projectbox', 'ProjectBox\ProjectBoxController@index');
    Route::post('projectbox/confirmation', 'ProjectBox\ProjectBoxStudentController@confirmProject');

    Route::post('projectbox/start', 'ProjectBox\ProjectBoxLecturerController@startProject');
    Route::post('projectbox/cancelProjectInvitation', 'ProjectBox\ProjectBoxLecturerController@cancelProjectInvitation');
    Route::post('projectbox/{project:project_url}/publish', 'ProjectBox\ProjectBoxLecturerController@publishProject');
    Route::post('projectbox/{project:project_url}/cancel', 'ProjectBox\ProjectBoxLecturerController@cancelProject');
    Route::post('projectbox/{project:project_url}/terminate', 'ProjectBox\ProjectBoxLecturerController@terminateProject');
    Route::post('projectbox/{project:project_url}/endapplication', 'ProjectBox\ProjectBoxLecturerController@endApplication');

    Route::get('project/{project:project_url}/shortlist', 'ProjectBox\ShortlistController@index');
    Route::post('project/{project:project_url}/shortlist', 'ProjectBox\ShortlistController@proceedShortlist');

    Route::get('party', 'PartyController@index');
    Route::post('party/kick', 'PartyController@kickPartyMember');
    Route::post('user/{user:tagname}/invite/team', 'PartyController@inviteToParty');

    Route::post('user/{user:tagname}/message', 'MessageController@index');
    Route::post('user/{user:tagname}/message/send', 'MessageController@sendMessage');

});

Route::group(['middleware' => 'guest:api'], function () {
    Route::post('login', 'Auth\LoginController@login');
    Route::post('register', 'Auth\RegisterController@register');

    Route::post('password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail');
    Route::post('password/reset', 'Auth\ResetPasswordController@reset');

    // Allow both GET (from email link) and POST (from SPA) for verification
    Route::get('email/verify/{user}', 'Auth\VerificationController@verify')->name('verification.verify');
    Route::post('email/verify/{user}', 'Auth\VerificationController@verify');
    Route::post('email/resend', 'Auth\VerificationController@resend');
});

Route::group([], function () {
    Route::get('home', 'HomeController@index');

    Route::get('user/{user:tagname}', 'ProfileController@getUser');

    Route::get('projects', 'Project\ProjectController@explore');
    Route::get('projects/search/', 'Project\ProjectController@search');
    Route::get('project/{project:project_url}', 'Project\ProjectController@show');
    Route::get('project/{project:project_url}/similar', 'Project\ProjectController@similarProjects');

    Route::get('leaderboards', 'LeaderboardController@index');
});
