<?php

namespace App\Livewire\Employee;

use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

use Livewire\WithFileUploads;

class MyProfile extends Component
{
    use WithFileUploads;

    public $newProfilePhoto;
    public string $phoneNumber = '';
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPasswordConfirmation = '';

    public function mount()
    {
        if (!auth()->user()->employee) {
            abort(403, 'No employee record is linked to this account. Contact your HR administrator.');
        }

        $employee = auth()->user()->employee;
        $this->phoneNumber = $employee->phone_number ?? '';
    }

    public function rules()
    {
        return [
            'phoneNumber' => 'required|regex:/^03\d{2}-?\d{7}$/',
        ];
    }

    public function updateContactInfo()
    {
        $this->validate();
        
        $employee = auth()->user()->employee;
        $employee->update(['phone_number' => $this->phoneNumber]);
        
        session()->flash('success_contact', 'Contact information updated successfully.');
    }

    public $croppedImage;

    public function saveCroppedImage()
    {
        $this->validate([
            'croppedImage' => 'required|string',
        ]);

        try {
            $image_parts = explode(";base64,", $this->croppedImage);
            $image_base64 = base64_decode($image_parts[1]);
            
            $filename = 'profile-photos/' . uniqid() . '.png';
            \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $image_base64);
            
            $employee = auth()->user()->employee;
            $employee->update(['profile_photo_path' => $filename]);
            
            $this->reset(['croppedImage', 'newProfilePhoto']);
            session()->flash('success_photo', 'Profile photo updated successfully.');
        } catch (\Exception $e) {
            $this->addError('croppedImage', 'Failed to save cropped image.');
        }
    }

    public function changePassword()
    {
        $this->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|min:8|same:newPasswordConfirmation',
        ], [
            'newPassword.same' => 'The new password and confirmation do not match.',
        ]);

        if (!Hash::check($this->currentPassword, auth()->user()->password)) {
            $this->addError('currentPassword', 'Current password is incorrect.');
            return;
        }

        auth()->user()->update(['password' => Hash::make($this->newPassword)]);
        
        $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);
        session()->flash('success_password', 'Password updated successfully.');
    }

    public function render()
    {
        $employeeUser = auth()->user()->employee;
        
        $employee = Employee::with(['department', 'designation', 'salaryComponents.salaryComponent'])
            ->findOrFail($employeeUser->id);

        return view('livewire.employee.my-profile', [
            'employee' => $employee
        ])->layout('layouts.employee', ['title' => 'My Profile']);
    }
}
