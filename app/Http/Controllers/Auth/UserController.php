<?php

namespace App\Http\Controllers\Auth;

use App\Experience;
use App\Http\Controllers\Controller;
use App\Project;
use App\ProjectBox;
use App\Team;
use App\User;
use App\UserSkill;
use App\Wishlist;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Dashboard statistics for frontend dashboard cards
    public function dashboardStats()
    {
        return response()->json([
            'total_users' => \App\User::count(),
            'pending_accounts' => \App\User::where('status', 'INACTIVE')->count(),
            'admins' => \App\User::where('role', 'Admin')->count(),
            'students' => \App\User::where('role', 'Student')->count(),
            'lecturers' => \App\User::where('role', 'Lecturer')->count(),
            'projects' => \App\Project::count(),
        ]);
    }

    public function uploadCertificate(Request $request)
    {
        $userAuth = $request->user();

        $this->validate($request, [
            'certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($userAuth && $request->hasFile('certificate')) {
            $file = $request->file('certificate');
            $extension = $file->extension();
            $fileName = $this->generateRandomString(25) . '.' . $extension;
            $destinationPath = storage_path('app/public/documents/certificates');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0775, true);
            }
            $file->move($destinationPath, $fileName);

            // delete old if exists
            if ($userAuth->certificate_url) {
                $oldPath = storage_path('app/public/documents/certificates/' . $userAuth->certificate_url);
                if (file_exists($oldPath)) unlink($oldPath);
            }

            $userAuth->certificate_url = $fileName;
            $userAuth->save();

            return response()->json([
                'message' => 'Certificate uploaded successfully',
                'certificate' => '/storage/documents/certificates/' . $fileName
            ]);
        }

        return response()->json(['message' => 'No file uploaded'], 422);
    }

    // Show user details for editing
    public function show($id)
    {
        $user = \App\User::with(['skills', 'experiences'])->findOrFail($id);
        return response()->json(['user' => $user->toArray()]);
    }

    public function list()
    {
        $users = \App\User::select('id', 'first_name', 'last_name', 'email', 'role', 'tagname', 'photo_url', 'status', 'created_at')->get();
        // Append computed name/full_name
        $users->each(function ($user) {
            $user->name = $user->first_name . ' ' . $user->last_name;
            $user->full_name = $user->first_name . ' ' . $user->last_name;
        });
        return response()->json(['users' => $users]);
    }

    // Super admin: update user status
    public function updateStatus(Request $request, $id)
    {
        if ($request->user()->role !== 'super admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $user = \App\User::findOrFail($id);
        $status = $request->input('status');
        if (!in_array($status, ['ACTIVE', 'INACTIVE', 'SUSPENDED', 'REJECTED'])) {
            return response()->json(['message' => 'Invalid status'], 422);
        }
        $user->status = $status;
        $user->save();
        return response()->json(['message' => 'Status updated', 'user' => $user]);
    }

    // Delete a user by ID
    public function destroy($id)
    {
        $user = \App\User::findOrFail($id);
        $user->delete();
        return response()->json(['message' => 'User deleted successfully.']);
    }

    public function current(Request $request){
        $user = $request->user();

        if ($user->role === 'Student') {
            $projects = ProjectBox::with('project.user:id,tagname,first_name,last_name,photo_url,email')->where('user_id', $user->id)->where('status', 'Finished')->latest()->get();
            $wishlists = Wishlist::with('project.user:id,tagname,first_name,last_name,photo_url,email')->where('user_id', $user->id)->where('status', true)->latest()->get();
            $user = User::with(['skills', 'experiences', 'leaderboards'])->withCount(['new_notifications'])->findOrFail($user->id);

            return response()->json(
                [
                    'user' => $user,
                    'projects' => $projects,
                    'wishlists' => $wishlists,
                ]
            );
        } else {
            $projects = Project::with('user:id,tagname,first_name,last_name,photo_url,email')->where('user_id', $user->id)->latest()->get();
            $user = User::with(['skills', 'experiences'])->withCount(['new_notifications'])->findOrFail($user->id);

            return response()->json(
                [
                    'user' => $user,
                    'projects' => $projects,
                    'wishlists' => null
                ]
            );
        }
    }

    public function uploadAvatar(Request $request)
    {
        $userAuth = $request->user();

        $this->validate($request, [
            'file' => 'required|image|mimes:jpeg,png,jpg|max:516',
        ]);

        if ($userAuth && $request->hasFile('file')) {
            $image = $request->file('file');
            $extension = $image->extension();
            $imgName = $this->generateRandomString(25) . '.' . $extension;
            $destinationPath = storage_path('app/public/images/avatar');
            $image->move($destinationPath, $imgName);

            if ($userAuth->photo_url) {
                $path = storage_path() . '/app/public/images/avatar/' . $userAuth->photo_url;
                if (file_exists($path)) unlink($path);
            }

            $userAuth->photo_url = $imgName;
            $userAuth->save();

            return response()->json([
                'message' => 'Photo has been Changed',
                'avatar' => '/storage/images/avatar/' . $imgName
            ]);
        }
    }

    // Super admin can upload avatar for any user
    public function uploadAvatarForUser(Request $request, $id)
    {
        // Only allow super admin
        if ($request->user()->role !== 'super admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $user = \App\User::findOrFail($id);

        $this->validate($request, [
            'file' => 'required|image|mimes:jpeg,png,jpg|max:516',
        ]);

        if ($request->hasFile('file')) {
            $image = $request->file('file');
            $extension = $image->extension();
            $imgName = $this->generateRandomString(25) . '.' . $extension;
            $destinationPath = storage_path('app/public/images/avatar');
            $image->move($destinationPath, $imgName);

            if ($user->photo_url) {
                $path = storage_path() . '/app/public/images/avatar/' . $user->photo_url;
                if (file_exists($path)) unlink($path);
            }

            $user->photo_url = $imgName;
            $user->save();

            return response()->json([
                'message' => 'Photo has been Changed',
                'avatar' => '/storage/images/avatar/' . $imgName
            ]);
        }
        return response()->json(['message' => 'No file uploaded'], 422);
    }


    public function deleteAvatar(Request $request)
    {
        $userAuth = $request->user();

            if ($userAuth->photo_url) {
                $path = storage_path() . '/app/public/images/avatar/' . $userAuth->photo_url;
                if (file_exists($path)) unlink($path);
            }

            $userAuth->photo_url = null;
            $userAuth->save();

        return response()->json([
            'message' => 'Avatar has been deleted',
            'avatar' => $userAuth->avatar
        ]);
    }

    public function saveProfile1(Request $request)
    {
        $userAuth = $request->user();
        $newUserData = $request->post('user');

        $this->validate($request, [
            '*.tagname' => "unique:users,tagname,{$userAuth->id}",
        ],[
            '*.tagname.unique' => 'The tagname already been taken.'
        ]);

        // Basic info
        $userAuth->first_name = $newUserData['first_name'] ?? $userAuth->first_name;
        $userAuth->last_name = $newUserData['last_name'] ?? $userAuth->last_name;
        $userAuth->tagname = $newUserData['tagname'] ?? $userAuth->tagname;

        // New student fields
        $userAuth->dob = $newUserData['dob'] ?? $userAuth->dob;
        $userAuth->gender = $newUserData['gender'] ?? $userAuth->gender;
        $userAuth->mobile = $newUserData['mobile'] ?? $userAuth->mobile;
        $userAuth->email = $newUserData['email'] ?? $userAuth->email;
        $userAuth->barangay = $newUserData['barangay'] ?? $userAuth->barangay;
        $userAuth->street = $newUserData['street'] ?? $userAuth->street;
        $userAuth->city = $newUserData['city'] ?? $userAuth->city;
        $userAuth->province = $newUserData['province'] ?? $userAuth->province;

        $userAuth->school_name = $newUserData['school_name'] ?? $userAuth->school_name;
        $userAuth->student_number = $newUserData['student_number'] ?? $userAuth->student_number;
        $userAuth->year_level = $newUserData['year_level'] ?? $userAuth->year_level;
        $userAuth->course = $newUserData['course'] ?? $userAuth->course;
        $userAuth->school_address = $newUserData['school_address'] ?? $userAuth->school_address;

        // Socials (newer set used in NewcomerPage1)
        $userAuth->facebook = $newUserData['facebook'] ?? $userAuth->facebook;
        $userAuth->gmail = $newUserData['gmail'] ?? $userAuth->gmail;
        $userAuth->instagram = $newUserData['instagram'] ?? $userAuth->instagram;
        $userAuth->twitter = $newUserData['twitter'] ?? $userAuth->twitter;

        $userAuth->save();

        $user = User::with(['skills', 'experiences'])->findOrFail($userAuth->id);

        return response()->json([
            'message' => 'Profile has been updated',
            'user' => $user
        ]);
    }

    public function saveProfileForUser(Request $request, $id)
    {
        // Allow super admin and admin
        if (!in_array($request->user()->role, ['super admin', 'Lecturer'])) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $user = \App\User::findOrFail($id);
        $newUserData = $request->post('user');
        // (Add validation here as needed)
        // Basic info
        $user->first_name = $newUserData['first_name'] ?? $user->first_name;
        $user->last_name = $newUserData['last_name'] ?? $user->last_name;
        $user->tagname = $newUserData['tagname'] ?? $user->tagname;
        $user->identity_number = $newUserData['identity_number'] ?? $user->identity_number;

        // New student fields
        $user->dob = $newUserData['dob'] ?? $user->dob;
        $user->gender = $newUserData['gender'] ?? $user->gender;
        $user->mobile = $newUserData['mobile'] ?? $user->mobile;
        $user->email = $newUserData['email'] ?? $user->email;
        $user->barangay = $newUserData['barangay'] ?? $user->barangay;
        $user->street = $newUserData['street'] ?? $user->street;
        $user->city = $newUserData['city'] ?? $user->city;
        $user->province = $newUserData['province'] ?? $user->province;

        $user->school_name = $newUserData['school_name'] ?? $user->school_name;
        $user->student_number = $newUserData['student_number'] ?? $user->student_number;
        $user->year_level = $newUserData['year_level'] ?? $user->year_level;
        $user->course = $newUserData['course'] ?? $user->course;
        $user->school_address = $newUserData['school_address'] ?? $user->school_address;

        // Socials (newer set used in forms)
        $user->facebook = $newUserData['facebook'] ?? $user->facebook;
        $user->gmail = $newUserData['gmail'] ?? $user->gmail;
        $user->instagram = $newUserData['instagram'] ?? $user->instagram;
        $user->twitter = $newUserData['twitter'] ?? $user->twitter;
        $user->save();
        $user->refresh();
        return response()->json([
            'message' => 'Profile has been updated',
            'user' => $user
        ]);
    }

    public function saveProfile2(Request $request)
    {
        $userAuth = $request->user();
        $newUserData = $request->post('user');
        // Normalize boolean coming from frontend (could be true/false or "true"/"false")
        if (isset($newUserData['is_open_hired'])) {
            $normalized = filter_var($newUserData['is_open_hired'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            $newUserData['is_open_hired'] = $normalized === null ? false : $normalized;
        }

        $userAuth->expertise = $newUserData['expertise'];
        $userAuth->is_open_hired = $newUserData['is_open_hired'];
        $userAuth->save();

        $skills = $newUserData['skills'] ?? [];
        $experiences = $newUserData['experiences'] ?? [];

        for ($i = 0; $i < count($skills); $i++) {
            $skills[$i]['user_id'] = $userAuth->id;
        }

        for ($i = 0; $i < count($experiences); $i++) {
            // Accept ISO8601 or any Carbon-parseable date strings
            $experiences[$i]['start_date'] = Carbon::parse($experiences[$i]['start_date']);
            $experiences[$i]['end_date'] = Carbon::parse($experiences[$i]['end_date']);
            $experiences[$i]['user_id'] = $userAuth->id;
        }

        UserSkill::where('user_id', $userAuth->id)->delete();
        UserSkill::insert($skills);

        Experience::where('user_id', $userAuth->id)->delete();
        Experience::insert($experiences);

        $user = User::with(['skills', 'experiences'])->findOrFail($userAuth->id);

        return response()->json([
            'message' => 'Profile has been updated',
            'user' => $user
        ]);
    }

    public function uploadCV(Request $request)
    {
        $userAuth = $request->user();

        $this->validate($request, [
            'file' => 'required|mimetypes:application/pdf|max:1024',
        ]);

        if ($userAuth && $request->hasFile('file')) {
            $image = $request->file('file');
            $extension = $image->extension();
            $imgName = $this->generateRandomString(25) . '.' . $extension;
            $destinationPath = storage_path('app/public/images/cv');
            $image->move($destinationPath, $imgName);

            if ($userAuth->cv_url) {
                $path = storage_path() . '/app/public/images/cv/' . $userAuth->cv_url;
                if (file_exists($path)) unlink($path);
            }

            $userAuth->cv_url = $imgName;
            $userAuth->save();

            return response()->json([
                'message' => 'CV has been Changed',
                'cv' => $userAuth->cv_url
                ]);
        }
    }

    public function deleteCV(Request $request)
    {
        $userAuth = $request->user();

            if ($userAuth->cv_url) {
                $path = storage_path() . '/app/public/images/cv/' . $userAuth->cv_url;
                if (file_exists($path)) unlink($path);
            }

            $userAuth->cv_url = null;
            $userAuth->save();

        return response()->json([
            'message' => 'CV has been deleted',
            'cv' => $userAuth->cv_url
        ]);
    }

    private function generateRandomString($length = 10)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}
