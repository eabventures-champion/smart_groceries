@extends('back.admin.master')
@section('content')
@php
   $canSendBulkEmail = Auth::check() && Auth::user()->canSendBulkClientEmails();
@endphp
<div class="page-content">
   <!--breadcrumb-->
   <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
      <div class="breadcrumb-title pe-3">All Active Users <span class="badge bg-success ms-2" style="font-size: 13px;">{{ count($users) }}</span></div>
      <div class="ms-auto">
         <div class="btn-group">
            @if($canSendBulkEmail)
               <button type="button" id="openBulkEmailBtn" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bulkEmailModal" style="background-color: #3bb77e; border-color: #3bb77e;">
                  <i class="bx bx-envelope me-1"></i> Send Bulk Email
                  <span id="bulkSelectedBadge" class="badge bg-light text-dark ms-1" style="display: none;">0</span>
               </button>
            @endif
         </div>
      </div>
   </div>
   <!--end breadcrumb-->
   <hr/>
   <div class="card">
      <div class="card-body">
         <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered" style="width:100%">
               <thead>
                  <tr>
                     @if($canSendBulkEmail)
                        <th style="width: 36px; text-align: center;">
                           <input class="form-check-input" type="checkbox" id="selectAllClients" title="Select visible clients">
                        </th>
                     @endif
                     <th>S/N</th>
                     <th>Name </th>
                     <th>Email </th>
                     <th>Joined </th>
                     <th>Last seen </th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  @foreach($users as $key => $item)
                  @php
                      $instName = !empty($item->institution) ? $item->institution : (($item->status_identity === 'partner' || $item->is_partner) ? $item->name : null);
                  @endphp
                  <tr>
                     @if($canSendBulkEmail)
                        <td style="text-align: center;">
                           <input class="form-check-input client-select-checkbox" type="checkbox" value="{{ $item->id }}">
                        </td>
                     @endif
                     <td> {{ $key+1 }} </td>
                     <td>
                        <a href="{{ route('admin.client.detail', $item->id) }}" style="font-weight: 600; color: #212529; text-decoration: none;" class="hover-primary">
                           {{ $item->name }}
                        </a>
                        <div class="d-flex flex-wrap gap-1 mt-1 align-items-center">
                           @if($item->status_identity === 'partner')
                              <span class="badge bg-primary text-white" style="font-size: 11px; font-weight: 500;">
                                 <i class="fa fa-handshake me-1"></i> Partner
                              </span>
                           @elseif($item->status_identity === 'student')
                              <span class="badge bg-success text-white" style="font-size: 11px; font-weight: 500;">
                                 <i class="fa fa-user-graduate me-1"></i> Student
                              </span>
                           @elseif($item->status_identity === 'non-student')
                              <span class="badge bg-warning text-dark" style="font-size: 11px; font-weight: 500;">
                                 <i class="fa fa-user me-1"></i> Non-Student
                              </span>
                           @endif

                           @if($instName)
                              <span class="badge bg-info text-dark" style="font-size: 11px; font-weight: 500;">
                                 <i class="fa fa-university me-1"></i> {{ $instName }}
                              </span>
                           @endif
                        </div>
                     </td>
                     <td>
                        <div>{{ $item->email }}</div>
                        @if(!empty($item->phone))
                        <span class="badge bg-light text-secondary border mt-1" style="font-weight: 500; font-size: 11px;">{{ $item->phone }}</span>
                        @endif
                     </td>
                     <td>
                        <div>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('M d, Y h:i A') : 'N/A' }}</div>
                        @if($item->created_at)
                        <span class="badge badge-pill bg-success mt-1" style="font-weight: 500; font-size: 11px;">{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</span>
                        @endif
                     </td>
                     <td>
                        @if($item->user_online())
                        <span class="badge badge-pill bg-success">Active Now </span>
                        @else
                        <span class="badge badge-pill bg-danger"> {{ $item->last_seen ? \Carbon\Carbon::parse($item->last_seen)->diffForHumans() : 'Never' }} </span>
                        @endif
                     </td>
                     <td>
                        <div class="d-flex align-items-center gap-1">
                           <a href="{{ route('admin.client.detail', $item->id) }}" class="btn btn-sm btn-primary" style="background-color: #3bb77e; border-color: #3bb77e; color: white;">
                              <i class="fa fa-eye"></i> View Detail
                           </a>
                           {{-- Impersonate Button --}}
                           <a href="{{ route('admin.client.impersonate', $item->id) }}" class="btn btn-sm btn-info text-white" title="Log in as user to view dashboard & debug errors">
                              <i class="fa fa-user-secret"></i> Impersonate
                           </a>
                           {{-- Suspend Button --}}
                           <form action="{{ route('admin.client.suspend', $item->id) }}" method="POST" class="d-inline account-action-form" data-action="suspend" data-username="{{ $item->name }}">
                              @csrf
                              <button type="submit" class="btn btn-sm btn-warning" title="Suspend Account">
                                 <i class="fa fa-pause-circle"></i>
                              </button>
                           </form>
                           {{-- Disable Button --}}
                           <form action="{{ route('admin.client.disable', $item->id) }}" method="POST" class="d-inline account-action-form" data-action="disable" data-username="{{ $item->name }}">
                              @csrf
                              <button type="submit" class="btn btn-sm btn-danger" title="Disable Account">
                                 <i class="fa fa-ban"></i>
                              </button>
                           </form>
                        </div>
                     </td>
                  </tr>
                  @endforeach
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>

@if($canSendBulkEmail)
<div class="modal fade" id="bulkEmailModal" tabindex="-1" aria-labelledby="bulkEmailModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <form id="bulkEmailForm" action="{{ route('admin.clients.bulk_email') }}" method="POST">
            @csrf
            <div id="bulkSelectedInputs"></div>
            <div class="modal-header" style="background: linear-gradient(135deg, #270d0d 0%, #3d1515 100%); color: #ffffff;">
               <h5 class="modal-title text-white" id="bulkEmailModalLabel">
                  <i class="bx bx-envelope me-1"></i> Send Bulk Email to Clients
               </h5>
               <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               <div class="mb-3">
                  <label for="bulkRecipientScope" class="form-label fw-semibold">Recipients</label>
                  <select name="recipient_scope" id="bulkRecipientScope" class="form-select" required>
                     <option value="all" {{ old('recipient_scope') === 'all' ? 'selected' : '' }}>All Active Clients ({{ count($users) }})</option>
                     <option value="selected" id="selectedScopeOption" {{ old('recipient_scope') === 'selected' ? 'selected' : '' }}>Selected Clients (0 selected)</option>
                     <option value="student" {{ old('recipient_scope') === 'student' ? 'selected' : '' }}>Students Only</option>
                     <option value="non-student" {{ old('recipient_scope') === 'non-student' ? 'selected' : '' }}>Non-Students Only</option>
                     <option value="partner" {{ old('recipient_scope') === 'partner' ? 'selected' : '' }}>Partners Only</option>
                  </select>
               </div>

               <div class="mb-3">
                  <label for="bulkEmailSubject" class="form-label fw-semibold">Email Subject</label>
                  <input type="text" name="subject" id="bulkEmailSubject" class="form-control" maxlength="200" value="{{ old('subject') }}" placeholder="e.g. Weekend Grocery Restock & Delivery Update" required>
               </div>

               <div class="mb-3">
                  <label for="bulkEmailMessage" class="form-label fw-semibold">Message</label>
                  <textarea name="message" id="bulkEmailMessage" class="form-control" rows="6" placeholder="Write your message here... Use {name} to personalize with each client's name." required>{{ old('message') }}</textarea>
                  <div class="form-text">Tip: Include <code>{name}</code> anywhere in the message to automatically insert the client's name.</div>
               </div>

               <div class="row g-3">
                  <div class="col-md-5">
                     <label for="bulkCtaText" class="form-label fw-semibold">Button Text <span class="text-muted fw-normal">(Optional)</span></label>
                     <input type="text" name="cta_text" id="bulkCtaText" class="form-control" maxlength="80" value="{{ old('cta_text') }}" placeholder="e.g. Shop Now">
                  </div>
                  <div class="col-md-7">
                     <label for="bulkCtaUrl" class="form-label fw-semibold">Button URL <span class="text-muted fw-normal">(Optional)</span></label>
                     <input type="url" name="cta_url" id="bulkCtaUrl" class="form-control" maxlength="500" value="{{ old('cta_url') }}" placeholder="e.g. https://smartgroceries.org/shop">
                  </div>
               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
               <button type="submit" class="btn btn-primary" style="background-color: #3bb77e; border-color: #3bb77e;">
                  <i class="bx bx-send me-1"></i> Send Bulk Email
               </button>
            </div>
         </form>
      </div>
   </div>
</div>
@endif

{{-- SweetAlert Confirmation for Account Actions & Bulk Email --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
   document.querySelectorAll('.account-action-form').forEach(function(form) {
      form.addEventListener('submit', function(e) {
         e.preventDefault();
         var action = this.dataset.action;
         var username = this.dataset.username;
         var formEl = this;

         var config = {
            suspend: {
               title: 'Suspend Account?',
               text: 'Are you sure you want to suspend ' + username + '\'s account? They will be logged out and unable to access the platform.',
               icon: 'warning',
               confirmText: 'Yes, Suspend',
               confirmColor: '#ffc107'
            },
            disable: {
               title: 'Disable Account?',
               text: 'Are you sure you want to disable ' + username + '\'s account? This will permanently deactivate their access.',
               icon: 'error',
               confirmText: 'Yes, Disable',
               confirmColor: '#dc3545'
            }
         };

         var c = config[action];

         Swal.fire({
            title: c.title,
            text: c.text,
            icon: c.icon,
            showCancelButton: true,
            confirmButtonColor: c.confirmColor,
            cancelButtonColor: '#6c757d',
            confirmButtonText: c.confirmText,
            cancelButtonText: 'Cancel'
         }).then(function(result) {
            if (result.isConfirmed) {
               formEl.submit();
            }
         });
      });
   });

   @if($canSendBulkEmail)
   var selectedClientIds = new Set();
   var selectAllClients = document.getElementById('selectAllClients');
   var bulkSelectedBadge = document.getElementById('bulkSelectedBadge');
   var selectedScopeOption = document.getElementById('selectedScopeOption');
   var bulkRecipientScope = document.getElementById('bulkRecipientScope');
   var bulkEmailModal = document.getElementById('bulkEmailModal');
   var bulkEmailForm = document.getElementById('bulkEmailForm');
   var bulkSelectedInputs = document.getElementById('bulkSelectedInputs');

   function syncSelectionUI() {
      var count = selectedClientIds.size;
      if (bulkSelectedBadge) {
         bulkSelectedBadge.textContent = count;
         bulkSelectedBadge.style.display = count > 0 ? 'inline-block' : 'none';
      }
      if (selectedScopeOption) {
         selectedScopeOption.textContent = 'Selected Clients (' + count + ' selected)';
      }

      var visibleCheckboxes = document.querySelectorAll('.client-select-checkbox');
      var checkedVisible = 0;
      visibleCheckboxes.forEach(function(cb) {
         cb.checked = selectedClientIds.has(cb.value);
         if (cb.checked) {
            checkedVisible++;
         }
      });

      if (selectAllClients) {
         selectAllClients.checked = visibleCheckboxes.length > 0 && checkedVisible === visibleCheckboxes.length;
      }
   }

   if (selectAllClients) {
      selectAllClients.addEventListener('change', function() {
         document.querySelectorAll('.client-select-checkbox').forEach(function(cb) {
            if (selectAllClients.checked) {
               selectedClientIds.add(cb.value);
            } else {
               selectedClientIds.delete(cb.value);
            }
         });
         syncSelectionUI();
      });
   }

   document.addEventListener('change', function(e) {
      if (e.target && e.target.classList.contains('client-select-checkbox')) {
         if (e.target.checked) {
            selectedClientIds.add(e.target.value);
         } else {
            selectedClientIds.delete(e.target.value);
         }
         syncSelectionUI();
      }
   });

   if (typeof jQuery !== 'undefined') {
      jQuery('#example').on('draw.dt', function() {
         syncSelectionUI();
      });
   }

   if (bulkEmailModal) {
      bulkEmailModal.addEventListener('show.bs.modal', function() {
         if (bulkRecipientScope && selectedClientIds.size > 0) {
            bulkRecipientScope.value = 'selected';
         }
         syncSelectionUI();
      });
   }

   if (bulkEmailForm) {
      bulkEmailForm.addEventListener('submit', function(e) {
         e.preventDefault();

         var scope = bulkRecipientScope ? bulkRecipientScope.value : 'all';
         if (scope === 'selected' && selectedClientIds.size === 0) {
            Swal.fire('No Clients Selected', 'Please check at least one client in the table or choose another recipient group.', 'info');
            return;
         }

         if (bulkSelectedInputs) {
            bulkSelectedInputs.innerHTML = '';
            selectedClientIds.forEach(function(id) {
               var input = document.createElement('input');
               input.type = 'hidden';
               input.name = 'client_ids[]';
               input.value = id;
               bulkSelectedInputs.appendChild(input);
            });
         }

         var scopeLabel = bulkRecipientScope && bulkRecipientScope.options[bulkRecipientScope.selectedIndex]
            ? bulkRecipientScope.options[bulkRecipientScope.selectedIndex].text
            : 'selected recipients';

         Swal.fire({
            title: 'Send Bulk Email?',
            text: 'You are about to send this email to: ' + scopeLabel + '.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3bb77e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Send Now',
            cancelButtonText: 'Cancel'
         }).then(function(result) {
            if (result.isConfirmed) {
               bulkEmailForm.submit();
            }
         });
      });
   }
   @endif
});
</script>
@endsection
