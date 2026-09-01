@extends('front.master')
@section('content')
@section('title')
 Account Details
@endsection
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<div class="page-content pt-50 pb-50 account-mobile-padding" style="font-family: 'Inter', sans-serif; background: #f8fafb;">
   <div class="container">
      <div class="row">
         <div class="col-lg-12 m-auto">
            <div class="row">
               @include('front.user.dashboard_sidebar_menu')
               <div class="col-md-9">
                  <div class="premium-account-card">
                     <!-- Card Header -->
                     <div class="account-card-header">
                        <div class="account-header-icon">
                           <i class="fi-rs-user"></i>
                        </div>
                        <div>
                           <h3 class="account-card-title">Account Details</h3>
                           <p class="account-card-subtitle">Manage your personal information and profile settings</p>
                        </div>
                     </div>

                     <!-- Avatar Section -->
                     <div class="account-avatar-section">
                        <div class="account-avatar-group">
                           <div class="account-avatar-wrap">
                              <img id="showImage" src="{{ (!empty($userData->photo)) ? url('front/assets/imgs/users/'.$userData->photo) : url('front/assets/imgs/users/no_image.jpg') }}" alt="User">
                              <label for="image" class="account-avatar-edit" title="Change photo">
                                 <i class="fi-rs-camera"></i>
                              </label>
                           </div>
                           <div class="account-avatar-info">
                              <h5 class="account-avatar-name">{{ $userData->name }}</h5>
                              <span class="account-avatar-email">{{ $userData->email }}</span>
                               @if($userData->status_identity === 'partner')
                               <div style="display: flex; flex-wrap: wrap; gap: 6px; align-items: center; margin-top: 6px;">
                                  <span class="account-member-badge" style="background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%); color: #fff; border: none; font-weight: 700; padding: 5px 14px; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);">
                                     <i class="fa-solid fa-handshake" style="margin-right: 4px;"></i> Verified Partner Institution
                                  </span>
                                  @if(!empty($userData->institution))
                                  <span class="account-member-badge" style="background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; font-weight: 700; padding: 5px 12px;">
                                     <i class="fa-solid fa-building-columns" style="margin-right: 4px;"></i> {{ $userData->institution }}
                                  </span>
                                  @endif
                               </div>
                               @else
                               <span class="account-member-badge">
                                  <i class="fi-rs-check-circle" style="margin-right: 4px;"></i> Verified Member
                               </span>
                               @endif
                           </div>
                        </div>
                     </div>

                     <!-- Form -->
                     <form method="post" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="account-form-body">
                           <h6 class="account-section-label">Personal Information</h6>
                           <div class="row">
                              <div class="form-group col-md-6">
                                 <label class="account-label">Username <span class="account-required">*</span></label>
                                 <div class="account-input-wrap">
                                    <span class="account-input-icon"><i class="fi-rs-at"></i></span>
                                    <input required class="account-input" name="username" type="text" value="{{ $userData->username }}" placeholder="Enter username" />
                                 </div>
                              </div>
                              <div class="form-group col-md-6">
                                 <label class="account-label">Full Name <span class="account-required">*</span></label>
                                 <div class="account-input-wrap">
                                    <span class="account-input-icon"><i class="fi-rs-user"></i></span>
                                    <input required class="account-input" name="name" type="text" value="{{ $userData->name }}" placeholder="Enter full name" />
                                 </div>
                              </div>
                           </div>

                           <h6 class="account-section-label" style="margin-top: 10px;">Contact Information</h6>
                           <div class="row">
                              <div class="form-group col-md-6">
                                 <label class="account-label">Email Address <span class="account-required">*</span></label>
                                 <div class="account-input-wrap">
                                    <span class="account-input-icon"><i class="fi-rs-envelope"></i></span>
                                    <input required class="account-input" name="email" type="email" value="{{ $userData->email }}" placeholder="Enter email" />
                                 </div>
                              </div>
                               <div class="form-group col-md-6">
                                  <label class="account-label">Phone Number <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi-rs-phone-call"></i></span>
                                     <input required class="account-input" id="account_phone" name="phone" type="text" value="{{ $userData->phone }}" placeholder="e.g. 0243036092" pattern="[0-9]{10}" maxlength="10" minlength="10" inputmode="numeric" title="Phone number must be exactly 10 digits (e.g. 0243036092)" />
                                  </div>
                                  <div id="account_phone_feedback" style="display: none; color: #d9534f; font-size: 12px; margin-top: 5px; font-weight: 500;">
                                     This phone number is already registered by another user.
                                  </div>
                               </div>
                           </div>

                            @if($userData->status_identity === 'student')
                            <div class="row">
                               <div class="form-group col-md-6">
                                  <label class="account-label">Institution <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi fi-rs-graduation-cap"></i></span>
                                     <select name="institution" id="account_institution" class="account-input" style="padding-left: 45px !important;" required>
                                        <option value="" disabled>-- Select Institution --</option>
                                        @foreach($institutions as $inst)
                                           <option value="{{ $inst->district_name }}" data-id="{{ $inst->id }}" {{ $userData->institution == $inst->district_name ? 'selected' : '' }}>
                                              {{ $inst->district_name }}
                                           </option>
                                        @endforeach
                                     </select>
                                  </div>
                               </div>
                               <div class="form-group col-md-6">
                                  <label class="account-label">Resident Type <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi fi-rs-marker"></i></span>
                                     <select name="resident_type" id="account_resident_type" class="account-input" style="padding-left: 45px !important;" required>
                                        <option value="" disabled>-- Select Resident Type --</option>
                                        <option value="resident" {{ $userData->resident_type == 'resident' ? 'selected' : '' }}>Resident</option>
                                        <option value="non-resident" {{ $userData->resident_type == 'non-resident' ? 'selected' : '' }}>Non-Resident</option>
                                     </select>
                                  </div>
                               </div>
                            </div>

                            <div class="row" id="hall_residence_row">
                               <!-- Hall Select (Resident) -->
                               <div class="form-group col-md-12" id="hall-select-wrapper">
                                  <label class="account-label">Hall <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi fi-rs-marker"></i></span>
                                     <select name="hall" id="account_hall" class="account-input" style="padding-left: 45px !important;">
                                        @if(count($halls) > 0)
                                           <option value="" disabled {{ empty($userData->hall) ? 'selected' : '' }}>-- Select Hall --</option>
                                           @foreach($halls as $hall)
                                              <option value="{{ $hall->city }}" {{ ($userData->resident_type == 'resident' && $userData->hall == $hall->city) ? 'selected' : '' }}>
                                                 {{ $hall->city }}
                                              </option>
                                           @endforeach
                                        @else
                                           <option value="" disabled selected>No halls available for this institution</option>
                                        @endif
                                     </select>
                                  </div>
                               </div>
                               <!-- Residence Select (Non-Resident) -->
                               <div class="form-group col-md-12" id="residence-select-wrapper" style="display: none;">
                                  <label class="account-label">Name of Residence <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi fi-rs-home"></i></span>
                                     <select name="residence_name" id="account_residence_name" class="account-input" style="padding-left: 45px !important;">
                                        @if(count($residences) > 0)
                                           <option value="" disabled {{ empty($userData->hall) ? 'selected' : '' }}>-- Select Residence --</option>
                                           @foreach($residences as $res)
                                              <option value="{{ $res->city }}" {{ ($userData->resident_type == 'non-resident' && $userData->hall == $res->city) ? 'selected' : '' }}>
                                                 {{ $res->city }}
                                              </option>
                                           @endforeach
                                        @else
                                           <option value="" disabled selected>No residences available for this institution</option>
                                        @endif
                                     </select>
                                  </div>
                               </div>
                            </div>
                            @endif

                            @if($userData->status_identity === 'non-student')
                            <div class="row">
                               <div class="form-group col-md-6">
                                  <label class="account-label">Institution <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi fi-rs-graduation-cap"></i></span>
                                     <select name="institution" id="account_non_student_institution" class="account-input" style="padding-left: 45px !important;" required>
                                        <option value="" disabled>-- Select Institution --</option>
                                        @foreach($institutions as $inst)
                                           <option value="{{ $inst->district_name }}" data-id="{{ $inst->id }}" {{ $userData->institution == $inst->district_name ? 'selected' : '' }}>
                                              {{ $inst->district_name }}
                                           </option>
                                        @endforeach
                                     </select>
                                  </div>
                               </div>
                               <div class="form-group col-md-6">
                                  <label class="account-label">Location (Non-Student) <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi fi-rs-marker"></i></span>
                                     <select name="location" id="account_location" class="account-input" style="padding-left: 45px !important;" required>
                                        @if(isset($locations) && count($locations) > 0)
                                           <option value="" disabled {{ empty($userData->location ?? $userData->hall) ? 'selected' : '' }}>-- Select Location --</option>
                                           @foreach($locations as $loc)
                                              <option value="{{ $loc->location_name }}" {{ ($userData->location ?? $userData->hall) == $loc->location_name ? 'selected' : '' }}>
                                                 {{ $loc->location_name }}
                                              </option>
                                           @endforeach
                                        @else
                                           <option value="" disabled selected>No locations available for this institution</option>
                                        @endif
                                     </select>
                                  </div>
                               </div>
                            </div>
                            @endif

                            @if($userData->status_identity === 'partner')
                            <div class="row">
                               <div class="form-group col-md-6">
                                  <label class="account-label">Partner Institution <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi fi-rs-graduation-cap"></i></span>
                                     <select name="institution" id="account_partner_institution" class="account-input" style="padding-left: 45px !important;" required>
                                        <option value="" disabled>-- Select Institution --</option>
                                        @foreach($institutions as $inst)
                                           <option value="{{ $inst->district_name }}" data-id="{{ $inst->id }}" {{ $userData->institution == $inst->district_name ? 'selected' : '' }}>
                                              {{ $inst->district_name }}
                                           </option>
                                        @endforeach
                                     </select>
                                  </div>
                               </div>
                               <div class="form-group col-md-6">
                                  <label class="account-label">Location Type <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi fi-rs-marker"></i></span>
                                     <select name="resident_type" id="account_partner_resident_type" class="account-input" style="padding-left: 45px !important;" required>
                                        <option value="" disabled {{ empty($userData->resident_type) ? 'selected' : '' }}>-- Select Location Type --</option>
                                        <option value="resident" {{ $userData->resident_type == 'resident' ? 'selected' : '' }}>Resident (On-Campus Hall)</option>
                                        <option value="non-resident" {{ $userData->resident_type == 'non-resident' ? 'selected' : '' }}>Non-Resident (Off-Campus / Hostel / Residence)</option>
                                        <option value="location" {{ $userData->resident_type == 'location' ? 'selected' : '' }}>Location for Non-Students</option>
                                     </select>
                                  </div>
                               </div>
                               <!-- Hall Select (Resident) -->
                               <div class="form-group col-md-12" id="partner-hall-select-wrapper" style="display: none;">
                                  <label class="account-label">Residence Hall <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi fi-rs-building"></i></span>
                                     <select name="hall" id="account_partner_hall" class="account-input" style="padding-left: 45px !important;">
                                        @if(count($halls) > 0)
                                           <option value="" disabled {{ empty($userData->hall) ? 'selected' : '' }}>-- Select Hall --</option>
                                           @foreach($halls as $hall)
                                              <option value="{{ $hall->city }}" {{ ($userData->resident_type == 'resident' && $userData->hall == $hall->city) ? 'selected' : '' }}>
                                                 {{ $hall->city }}
                                              </option>
                                           @endforeach
                                        @else
                                           <option value="" disabled selected>No halls available for this institution</option>
                                        @endif
                                     </select>
                                  </div>
                               </div>
                               <!-- Residence Select (Non-Resident) -->
                               <div class="form-group col-md-12" id="partner-residence-select-wrapper" style="display: none;">
                                  <label class="account-label">Name of Residence <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi fi-rs-home"></i></span>
                                     <select name="residence_name" id="account_partner_residence_name" class="account-input" style="padding-left: 45px !important;">
                                        @if(count($residences) > 0)
                                           <option value="" disabled {{ empty($userData->hall) ? 'selected' : '' }}>-- Select Residence --</option>
                                           @foreach($residences as $res)
                                              <option value="{{ $res->city }}" {{ ($userData->resident_type == 'non-resident' && $userData->hall == $res->city) ? 'selected' : '' }}>
                                                 {{ $res->city }}
                                              </option>
                                           @endforeach
                                        @else
                                           <option value="" disabled selected>No residences available for this institution</option>
                                        @endif
                                     </select>
                                  </div>
                               </div>
                               <!-- Location Select (Non-Student Location) -->
                               <div class="form-group col-md-12" id="partner-location-select-wrapper" style="display: none;">
                                  <label class="account-label">Location (Non-Student) <span class="account-required">*</span></label>
                                  <div class="account-input-wrap">
                                     <span class="account-input-icon"><i class="fi fi-rs-marker"></i></span>
                                     <select name="location" id="account_partner_location" class="account-input" style="padding-left: 45px !important;">
                                        @if(isset($locations) && count($locations) > 0)
                                           <option value="" disabled {{ empty($userData->location ?? $userData->hall) ? 'selected' : '' }}>-- Select Location --</option>
                                           @foreach($locations as $loc)
                                              <option value="{{ $loc->location_name }}" {{ ($userData->location ?? $userData->hall) == $loc->location_name ? 'selected' : '' }}>
                                                 {{ $loc->location_name }}
                                              </option>
                                           @endforeach
                                        @else
                                           <option value="" disabled selected>No locations available for this institution</option>
                                        @endif
                                     </select>
                                  </div>
                               </div>
                            </div>
                            @endif

                             @if(empty($userData->institution))
                             <div class="row">
                                <div class="form-group col-md-12">
                                   <label class="account-label">Address <span class="text-muted" style="font-weight: normal; font-size: 11px;">(Optional)</span></label>
                                   <div class="account-input-wrap">
                                      <span class="account-input-icon"><i class="fi-rs-marker"></i></span>
                                      <input class="account-input" name="address" type="text" value="{{ $userData->address }}" placeholder="Enter your address" />
                                   </div>
                                </div>
                             </div>
                             @else
                             <input type="hidden" name="address" value="N/A">
                             @endif

                           <!-- Hidden file input -->
                           <input class="d-none" name="photo" type="file" id="image" accept="image/*" />

                           <!-- Save Button -->
                           <div class="account-actions">
                              <button type="submit" class="account-save-btn">
                                 <i class="fi-rs-check" style="margin-right: 6px;"></i> Save Changes
                              </button>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<style>
   /* ===== Premium Account Card ===== */
   .premium-account-card {
      background: #ffffff;
      border-radius: 20px;
      border: 1px solid #f1f2f4;
      box-shadow: 0 10px 40px rgba(0,0,0,0.03);
      overflow: hidden;
   }

   /* Card Header */
   .account-card-header {
      display: flex;
      align-items: center;
      padding: 28px 32px;
      border-bottom: 1px solid #f1f2f4;
      background: linear-gradient(135deg, #fafffe 0%, #f8fbfa 100%);
   }
   .account-header-icon {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      background: rgba(59, 183, 126, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #3bb77e;
      font-size: 20px;
      margin-right: 18px;
      flex-shrink: 0;
   }
   .account-card-title {
      font-family: 'Outfit', sans-serif;
      font-weight: 800;
      font-size: 22px;
      color: #253D4E;
      margin: 0 0 3px;
   }
   .account-card-subtitle {
      font-size: 13px;
      color: #9ca3af;
      margin: 0;
      font-weight: 400;
   }

   /* Avatar Section */
   .account-avatar-section {
      padding: 28px 32px;
      border-bottom: 1px solid #f1f2f4;
   }
   .account-avatar-group {
      display: flex;
      align-items: center;
      gap: 20px;
   }
   .account-avatar-wrap {
      position: relative;
      flex-shrink: 0;
   }
   .account-avatar-wrap img {
      width: 88px;
      height: 88px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #f1f2f4;
      transition: border-color 0.3s ease;
   }
   .account-avatar-wrap:hover img {
      border-color: #3bb77e;
   }
   .account-avatar-edit {
      position: absolute;
      bottom: 2px;
      right: 2px;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: #3bb77e;
      color: #fff;
      border: 2.5px solid #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      cursor: pointer;
      transition: transform 0.2s ease, background 0.2s ease;
      box-shadow: 0 2px 8px rgba(59, 183, 126, 0.3);
   }
   .account-avatar-edit:hover {
      transform: scale(1.1);
      background: #2fa56d;
   }
   .account-avatar-name {
      font-family: 'Outfit', sans-serif;
      font-weight: 700;
      font-size: 18px;
      color: #253D4E;
      margin: 0 0 2px;
   }
   .account-avatar-email {
      font-size: 13px;
      color: #9ca3af;
      display: block;
      margin-bottom: 8px;
   }
   .account-member-badge {
      display: inline-flex;
      align-items: center;
      background: #f0fdf4;
      color: #16a34a;
      font-size: 12px;
      font-weight: 600;
      padding: 4px 12px;
      border-radius: 20px;
      border: 1px solid #bbf7d0;
   }

   /* Form Body */
   .account-form-body {
      padding: 28px 32px 32px;
   }
   .account-section-label {
      font-family: 'Outfit', sans-serif;
      font-weight: 700;
      font-size: 14px;
      color: #253D4E;
      margin: 0 0 18px;
      padding-bottom: 10px;
      border-bottom: 1px solid #f1f2f4;
      text-transform: uppercase;
      letter-spacing: 0.5px;
   }
   .account-label {
      font-size: 13px;
      font-weight: 600;
      color: #475569;
      margin-bottom: 6px;
      display: block;
   }
   .account-required {
      color: #ef4444;
   }
   .account-input-wrap {
      position: relative;
      margin-bottom: 8px;
   }
   .account-input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #94a3b8;
      font-size: 15px;
      display: flex;
      align-items: center;
      pointer-events: none;
      z-index: 1;
   }
   .account-input {
      width: 100%;
      padding: 12px 14px 12px 45px !important;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      font-size: 14px;
      color: #253D4E;
      font-family: 'Inter', sans-serif;
      font-weight: 500;
      background: #fafbfc;
      transition: all 0.25s ease;
      outline: none;
   }
   .account-input:hover {
      border-color: #d1d5db;
      background: #fff;
   }
   .account-input:focus {
      border-color: #3bb77e;
      background: #fff;
      box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.1);
   }
   .account-input::placeholder {
      color: #cbd5e1;
      font-weight: 400;
   }

   /* Actions */
   .account-actions {
      margin-top: 24px;
      padding-top: 20px;
      border-top: 1px solid #f1f2f4;
   }
   .account-save-btn {
      background: #3bb77e;
      color: #fff;
      border: none;
      padding: 14px 36px;
      font-family: 'Outfit', sans-serif;
      font-weight: 700;
      font-size: 15px;
      border-radius: 30px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      transition: all 0.3s ease;
      box-shadow: 0 6px 20px rgba(59, 183, 126, 0.25);
   }
   .account-save-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(59, 183, 126, 0.35);
   }
   .account-save-btn:active {
      transform: translateY(0);
   }

   /* Mobile adjustments */
   @media (max-width: 768px) {
      .account-card-header,
      .account-avatar-section,
      .account-form-body {
         padding: 20px;
      }
      .account-avatar-group {
         flex-direction: column;
         text-align: center;
      }
      .account-card-title {
         font-size: 18px;
      }
   }
</style>

<script type="text/javascript">
   $(document).ready(function(){
       $('#image').change(function(e){
           var reader = new FileReader();
           reader.onload = function(e){
               $('#showImage').attr('src', e.target.result);
           }
           reader.readAsDataURL(e.target.files['0']);
       });

         $('select[name="institution"]').on('change', function() {
             var district_id = $(this).find(':selected').data('id');
             if (district_id) {
                 if ($('#account_hall, #account_partner_hall').length) {
                     $.ajax({
                         url: "{{ url('/hall-get/ajax') }}/" + district_id + "?type=resident",
                         type: "GET",
                         dataType: "json",
                         success: function(data) {
                             var hallSelect = $('#account_hall, #account_partner_hall');
                             if (data.length > 0) {
                                 hallSelect.html('<option value="" disabled selected>-- Select Hall --</option>');
                                 $.each(data, function(key, value) {
                                     hallSelect.append('<option value="' + value.city + '">' + value.city + '</option>');
                                 });
                             } else {
                                 hallSelect.html('<option value="" disabled selected>No halls available for this institution</option>');
                             }
                         },
                         error: function() {
                             $('#account_hall, #account_partner_hall').html('<option value="" disabled selected>No halls available for this institution</option>');
                         }
                     });
                 }

                 if ($('#account_residence_name, #account_partner_residence_name').length) {
                     $.ajax({
                         url: "{{ url('/hall-get/ajax') }}/" + district_id + "?type=non-resident",
                         type: "GET",
                         dataType: "json",
                         success: function(data) {
                             var resSelect = $('#account_residence_name, #account_partner_residence_name');
                             if (data.length > 0) {
                                 resSelect.html('<option value="" disabled selected>-- Select Residence --</option>');
                                 $.each(data, function(key, value) {
                                     resSelect.append('<option value="' + value.city + '">' + value.city + '</option>');
                                 });
                             } else {
                                 resSelect.html('<option value="" disabled selected>No residences available for this institution</option>');
                             }
                         },
                         error: function() {
                             $('#account_residence_name, #account_partner_residence_name').html('<option value="" disabled selected>No residences available for this institution</option>');
                         }
                     });
                 }

                 if ($('#account_location, #account_partner_location').length) {
                     $.ajax({
                         url: "{{ url('/location-get/ajax') }}/" + district_id,
                         type: "GET",
                         dataType: "json",
                         success: function(data) {
                             var locSelect = $('#account_location, #account_partner_location');
                             if (data && data.length > 0) {
                                 locSelect.html('<option value="" disabled selected>-- Select Location --</option>');
                                 $.each(data, function(key, value) {
                                     locSelect.append('<option value="' + value.location_name + '">' + value.location_name + '</option>');
                                 });
                             } else {
                                 locSelect.html('<option value="" disabled selected>No locations available for this institution</option>');
                             }
                         },
                         error: function() {
                             $('#account_location, #account_partner_location').html('<option value="" disabled selected>No locations available for this institution</option>');
                         }
                     });
                 }
             } else {
                 if ($('#account_hall, #account_partner_hall').length) {
                     $('#account_hall, #account_partner_hall').html('<option value="" disabled selected>-- Select Hall --</option>');
                 }
                 if ($('#account_residence_name, #account_partner_residence_name').length) {
                     $('#account_residence_name, #account_partner_residence_name').html('<option value="" disabled selected>-- Select Residence --</option>');
                 }
                 if ($('#account_location, #account_partner_location').length) {
                     $('#account_location, #account_partner_location').html('<option value="" disabled selected>-- Select Location --</option>');
                 }
             }
         });

          function toggleResidentFields() {
              var residentType = $('#account_resident_type').val();
              if (residentType === 'resident') {
                  $('#hall-select-wrapper').show();
                  $('#account_hall').prop('disabled', false).prop('required', true);
                  $('#residence-select-wrapper').hide();
                  $('#account_residence_name').prop('disabled', true).prop('required', false);
              } else if (residentType === 'non-resident') {
                  $('#hall-select-wrapper').hide();
                  $('#account_hall').prop('disabled', true).prop('required', false);
                  $('#residence-select-wrapper').show();
                  $('#account_residence_name').prop('disabled', false).prop('required', true);
              } else {
                  $('#hall-select-wrapper').hide();
                  $('#account_hall').prop('disabled', true).prop('required', false);
                  $('#residence-select-wrapper').hide();
                  $('#account_residence_name').prop('disabled', true).prop('required', false);
              }
          }

          $('#account_resident_type').on('change', toggleResidentFields);
          toggleResidentFields();

          function togglePartnerFields() {
              var residentType = $('#account_partner_resident_type').val();
              if (residentType === 'resident') {
                  $('#partner-hall-select-wrapper').show();
                  $('#account_partner_hall').prop('disabled', false).prop('required', true);
                  $('#partner-residence-select-wrapper').hide();
                  $('#account_partner_residence_name').prop('disabled', true).prop('required', false);
                  $('#partner-location-select-wrapper').hide();
                  $('#account_partner_location').prop('disabled', true).prop('required', false);
              } else if (residentType === 'non-resident') {
                  $('#partner-hall-select-wrapper').hide();
                  $('#account_partner_hall').prop('disabled', true).prop('required', false);
                  $('#partner-residence-select-wrapper').show();
                  $('#account_partner_residence_name').prop('disabled', false).prop('required', true);
                  $('#partner-location-select-wrapper').hide();
                  $('#account_partner_location').prop('disabled', true).prop('required', false);
              } else if (residentType === 'location') {
                  $('#partner-hall-select-wrapper').hide();
                  $('#account_partner_hall').prop('disabled', true).prop('required', false);
                  $('#partner-residence-select-wrapper').hide();
                  $('#account_partner_residence_name').prop('disabled', true).prop('required', false);
                  $('#partner-location-select-wrapper').show();
                  $('#account_partner_location').prop('disabled', false).prop('required', true);
              } else {
                  $('#partner-hall-select-wrapper, #partner-residence-select-wrapper, #partner-location-select-wrapper').hide();
                  $('#account_partner_hall, #account_partner_residence_name, #account_partner_location').prop('disabled', true).prop('required', false);
              }
          }

          $('#account_partner_resident_type').on('change', togglePartnerFields);
          togglePartnerFields();

        var phoneInput = $('#account_phone');
       var feedback = $('#account_phone_feedback');
       var submitBtn = $('.account-save-btn');

       function checkPhoneUnique() {
           var phoneVal = phoneInput.val().trim();
           if (phoneVal.length > 0) {
               if (!/^\d{10}$/.test(phoneVal)) {
                   phoneInput.css('border-color', '#d9534f');
                   feedback.text('Phone number must be exactly 10 digits (e.g. 0243036092).').show();
                   submitBtn.prop('disabled', true);
                   return;
               }
               $.ajax({
                   url: "{{ url('/check-phone-unique') }}",
                   data: { phone: phoneVal },
                   dataType: 'json',
                   success: function(data) {
                       if (data.unique) {
                           phoneInput.css('border-color', '');
                           feedback.hide();
                           submitBtn.prop('disabled', false);
                       } else {
                           phoneInput.css('border-color', '#d9534f');
                           feedback.text('This phone number is already registered by another user.').show();
                           submitBtn.prop('disabled', true);
                       }
                   }
               });
           } else {
               phoneInput.css('border-color', '');
               feedback.hide();
               submitBtn.prop('disabled', false);
           }
       }

       phoneInput.on('input change', checkPhoneUnique);
   });
</script>
@endsection
