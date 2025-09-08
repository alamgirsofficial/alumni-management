<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserSkill;
use Illuminate\View\View;
use App\Models\AlumniInfo;
use App\Models\UserInterest;
use Illuminate\Http\Request;
use App\Models\UserEducation;
use App\Models\UserExperience;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\ProfileUpdateRequest;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }










    // new code for new update 



    // Profile Complete form দেখাবে
    public function showCompleteForm()
    {
        $user = Auth::user();
        //Check alumni info is already completed
        if (
            $user->alumniInfo &&
            $user->alumniInfo->nid_birth &&
            $user->alumniInfo->passing_year &&
            $user->alumniInfo->batch
        ) {
            return redirect()->route('dashboard');
        }
        return view('backend.component.profile.complete', compact('user'));
    }

    // ফর্ম সাবমিটের মেথড
    public function storeCompleteInfo(Request $request)
    {
        $request->validate([
            'batch'        => 'required|string|max:255',
            'ssc_roll'     => 'nullable|string|max:20',
            'ssc_reg'      => 'nullable|string|max:20',
            'passing_year' => 'required|string|max:4',
            'nid_birth'    => 'required|string|max:20|unique:alumni_infos,nid_birth,' . (Auth::user()->alumniInfo->id ?? 'NULL'),
        ]);

        $user = Auth::user();

        // যদি alumni info না থাকে তাহলে নতুন করে create করবে
        $alumniInfo = $user->alumniInfo ?? new AlumniInfo();
        $alumniInfo->user_id      = $user->id;
        $alumniInfo->batch        = $request->batch;
        $alumniInfo->ssc_roll     = $request->ssc_roll;
        $alumniInfo->ssc_reg      = $request->ssc_reg;
        $alumniInfo->passing_year = $request->passing_year;
        $alumniInfo->nid_birth    = $request->nid_birth;

        // Generate member_id if not exists
        if (!$alumniInfo->member_id) {
            $yearSuffix = substr($request->passing_year, -2); // Get last two digits of passing year
            $alumniInfo->member_id = 'ALU' . $yearSuffix . str_pad($user->id, 4, '0', STR_PAD_LEFT);
        }
        $alumniInfo->save();

        return redirect()->route('dashboard')
            ->with('successToast', 'Alumni Info Update successfully!');
    }











    public function userProfile()
    {
        return view('backend.pages.user-profile');
    }

    public function show()
    {
        $user = auth()->user()->load([
            'profile',
            'contacts',
            'educations',
            'experiences',
            'skills',
            'interests',
            'alumniinfo'
        ]);
        return response()->json($user);
    }


    // for view edit  blade file
    public function  editProfile()
    {
        return view('backend.pages.profile-edit');
    }
    //  for call json Data 
    public function getProfileData()
    {
        try {
            $user = auth()->user()->load([
                'profile',
                'contacts',
                'educations',
                'experiences',
                'skills',
                'interests',
                'alumniinfo'
            ]);
            return response()->json($user);
        } catch (\Exception $e) {
            return response()->json([
                'error' => "Failed to load profile data",
                'message' => $e->getMessage()
            ], 500);
        }
    }






    public function updatePersonal(Request $request)
    {
        try {
            $user = auth()->user();

            // Debug: Log incoming request
            Log::info('Profile update request data:', $request->all());

            // Validate request data
            $validated = $request->validate([
                'users.name' => 'required|string|max:255',
                'users.email' => 'required|email|unique:users,email,' . $user->id,
                'profile.full_name' => 'nullable|string|max:255',
                'profile.father_name' => 'nullable|string|max:255',
                'profile.mother_name' => 'nullable|string|max:255',
                'profile.date_of_birth' => 'nullable|date',
                'profile.gender' => 'nullable|in:Male,Female,Other',
                'profile.blood_group' => 'nullable|string|max:10',
                'profile.marital_status' => 'nullable|in:Single,Married,Divorced,Widowed',
                'profile.bio' => 'nullable|string|max:1000',
                'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'contacts.phone' => 'nullable|string|max:20',
                'contacts.address' => 'nullable|string|max:500',
                'contacts.linkedin'  => 'nullable|url|max:255',
                'contacts.github'    => 'nullable|url|max:255',
                'contacts.facebook'  => 'nullable|url|max:255',
                'contacts.instagram' => 'nullable|url|max:255',
            ]);

            Log::info('Validated data:', $validated);

            // 1. Update User basic info
            if (isset($validated['users']) && !empty($validated['users'])) {
                $userUpdated = $user->update($validated['users']);
                Log::info('User update result:', ['updated' => $userUpdated]);
            }

            // 2. Handle Profile data
            $profileData = $validated['profile'] ?? [];

            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                try {
                    $image = $request->file('profile_image');
                    $imageName = time() . '_' . $user->id . '.' . $image->getClientOriginalExtension();

                    // Delete old image if exists
                    if ($user->profile && $user->profile->profile_image) {
                        $oldImagePath = storage_path('app/public/profiles/' . $user->profile->profile_image);
                        if (file_exists($oldImagePath)) unlink($oldImagePath);
                    }

                    // Store new image
                    $image->storeAs('profiles', $imageName, 'public');

                    //save database
                    if ($image) {
                        $profileData['profile_image'] = $imageName;
                        Log::info('Profile image uploaded successfully:', ['filename' => $imageName]);
                    }
                } catch (\Exception $imageError) {
                    Log::error('Image upload error:', ['error' => $imageError->getMessage()]);
                    return redirect()->back()
                        ->with('error', 'Image upload failed: ' . $imageError->getMessage())
                        ->withInput();
                }
            }

            // Update or create profile
            if (!empty($profileData)) {
                $profile = $user->profile()->updateOrCreate(
                    ['user_id' => $user->id],
                    $profileData
                );
                Log::info('Profile updated:', ['profile_id' => $profile->id, 'data' => $profileData]);
            }

            // 3. Handle Contact data
            if (isset($validated['contacts'])) {
                $contact = $user->contacts()->updateOrCreate(
                    ['user_id' => $user->id],
                    $validated['contacts']
                );
                Log::info('Contact updated:', [
                    'contact_id' => $contact->id,
                    'data' => $validated['contacts']
                ]);
            }

            return redirect()->back()->with('success', 'Profile updated successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed:', ['errors' => $e->errors()]);
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            Log::error('Profile update failed:', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Profile update failed: ' . $e->getMessage())
                ->withInput();
        }
    }





    //  Education Update
    public function updateEducation(Request $request)
    {
        $request->validate([
            'educations' => 'nullable|array',
            'educations.*.degree' => 'nullable|string',
            'educations.*.institution' => 'nullable|string',
            'educations.*.passing_year' => 'nullable|string',
            'educations.*.result' => 'nullable|string',
        ]);
        try {
            //Log::info('Education Update Request:', $request->all());
            $user = Auth::user();

            // delete old data and insert new data
            UserEducation::where('user_id', $user->id)->delete();

            if ($request->has('educations')) {
                foreach ($request->educations as $edu) {
                    if (!empty($edu['degree']) || !empty($edu['institution'])) {
                        UserEducation::create([
                            'user_id'       => $user->id,
                            'degree'        => $edu['degree'] ?? null,
                            'institution'   => $edu['institution'] ?? null,
                            'passing_year'  => $edu['passing_year'] ?? null,
                            'result'        => $edu['result'] ?? null,
                        ]);
                    }
                }
            }
            //Log::info('Education Update Successful');
            return response()->json([
                'status' => 'success',
                'message' => 'Education info updated successfully!'
            ]);
        } catch (\Exception $e) {
            // Log::error('Education Update Failed:', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 'error',
                'message' => 'Education update failed: ' . $e->getMessage()
            ], 500);
        }
    }


    // ✅ Professional Update
    public function updateProfessional(Request $request)
    {
        $request->validate([
            'experiences' => 'nullable|array',
            'experiences.*.company' => 'nullable|string|max:255',
            'experiences.*.designation' => 'nullable|string|max:255',
            'experiences.*.start_date' => 'nullable|date',
            'experiences.*.end_date' => 'nullable|date',
            'experiences.*.description' => 'nullable|string',
        ]);
        try {
            //Log::info('Professional Update Request:', $request->all());
            $user = Auth::user();
            // delete old data and insert new data
            UserExperience::where('user_id', $user->id)->delete();

            if ($request->has('experiences')) {
                foreach ($request->experiences as $exp) {
                    if (!empty($exp['company']) || !empty($exp['designation'])) {
                        UserExperience::create([
                            'user_id'     => $user->id,
                            'company'     => $exp['company'] ?? null,
                            'designation' => $exp['designation'] ?? null,
                            'start_date'  => $exp['start_date'] ?? null,
                            'end_date'    => $exp['end_date'] ?? null,
                            'description' => $exp['description'] ?? null,
                        ]);
                    }
                }
            }
            //Log::info('Professional Update Successful');
            return response()->json([
                'status' => 'success',
                'message' => 'Professional info updated successfully!'
            ]);
        } catch (\Exception $e) {
            // Log::error('Professional Update Failed:', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 'failed',
                'message' => 'Professional update failed: ' . $e->getMessage()
            ], 500);
        }
    }




    // ✅ Interests Update
    public function updateInterests(Request $request)
    {
        try {
            log::info('Interests Update Request:', $request->all());
            $user = Auth::user();

            //validated
            // ✅ Validation
            $request->validate([
                'interests.*.name' => 'required|string|max:255',
            ]);

            //delete old record
            UserInterest::where('user_id', $user->id)->delete();
            //save skills
            if ($request->has('interests')) {
                foreach ($request->interests as $int) {
                    if (!empty($int['name'])) {
                        UserInterest::create([
                            'user_id'       => $user->id,
                            'interest_name' => $int['name'],
                        ]);
                    }
                }
            }
            return response()->json([
                'status' => 'success',
                'message' => 'Interests updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Interests Update Failed:', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 'error',
                'message' => 'Interests update failed: ' . $e->getMessage()
            ], 500);
        }
    }


    // ✅ Skills Update
    public function updateSkills(Request $request)
    {
        try {
            log::info('Skills Update Request:', $request->all());
            $user = Auth::user();

            UserSkill::where('user_id', $user->id)->delete();

            if ($request->has('skills')) {
                foreach ($request->skills as $skill) {
                    if (!empty($skill['name'])) {
                        UserSkill::create([
                            'user_id'    => $user->id,
                            'skill_name' => $skill['name'] ?? null,
                            'level'      => $skill['level'] ?? null,
                        ]);
                    }
                }
            }
            log::info('Skills Update Successful');
            return response()->json([
                'status' => 'success',
                'message' => 'Skills updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Skills Update Failed:', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 'error',
                'message' => 'Skills update failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
