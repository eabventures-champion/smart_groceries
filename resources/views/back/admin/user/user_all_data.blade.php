@extends('back.admin.master')
@section('content')
@php
   $canSendBulkEmail = Auth::check() && Auth::user()->canSendBulkClientEmails();
   $bulkEmailReport = $canSendBulkEmail ? session('bulk_email_last_report') : null;
   $autoOpenBulkReport = $canSendBulkEmail && session('bulk_email_report_auto_open', false);
@endphp
<div class="page-content">
   <!--breadcrumb-->
   <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
      <div class="breadcrumb-title pe-3">All Active Users <span class="badge bg-success ms-2" style="font-size: 13px;">{{ count($users) }}</span></div>
      <div class="ms-auto">
         <div class="btn-group gap-2">
            @if($canSendBulkEmail)
               @if(!empty($bulkEmailReport))
                  <button type="button" id="openBulkReportBtn" class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#bulkEmailReportModal">
                     <i class="bx bx-bar-chart-alt-2 me-1"></i> Last Email Report
                     <span class="badge bg-success ms-1">{{ $bulkEmailReport['sent_count'] ?? 0 }}/{{ $bulkEmailReport['total'] ?? 0 }}</span>
                  </button>
               @endif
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
                           @if($canSendBulkEmail)
                           <button type="button" class="btn btn-sm btn-dark quick-email-client-btn" data-client-id="{{ $item->id }}" title="Email this client">
                              <i class="bx bx-envelope"></i>
                           </button>
                           @endif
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
   <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <form id="bulkEmailForm" class="modal-content" action="{{ route('admin.clients.bulk_email') }}" method="POST" enctype="multipart/form-data">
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

               <div id="selectiveClientPicker" class="mb-3 p-3 rounded border bg-light" style="display: none;">
                  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                     <span class="fw-semibold small text-dark">Select Specific Clients</span>
                     <div class="d-flex gap-1">
                        <button type="button" id="selectVisibleModalClients" class="btn btn-xs btn-outline-success py-0 px-2" style="font-size: 12px;">Select Visible</button>
                        <button type="button" id="clearAllModalClients" class="btn btn-xs btn-outline-secondary py-0 px-2" style="font-size: 12px;">Clear All</button>
                     </div>
                  </div>
                  <input type="text" id="selectiveClientSearch" class="form-control form-control-sm mb-2" placeholder="Search client by name or email...">
                  <div id="selectiveClientChecklist" class="bg-white border rounded p-2" style="max-height: 190px; overflow-y: auto;">
                     @foreach($users as $clientOption)
                        <label class="d-flex align-items-center justify-content-between py-1 px-2 rounded selective-client-row" style="cursor: pointer;">
                           <span class="d-flex align-items-center gap-2">
                              <input type="checkbox" class="form-check-input mt-0 modal-client-checkbox" value="{{ $clientOption->id }}">
                              <span class="small fw-semibold text-dark">{{ $clientOption->name }}</span>
                              <span class="small text-muted">({{ $clientOption->email }})</span>
                           </span>
                           @if(!empty($clientOption->status_identity))
                              <span class="badge bg-light text-secondary border" style="font-size: 10px;">{{ ucfirst($clientOption->status_identity) }}</span>
                           @endif
                        </label>
                     @endforeach
                  </div>
               </div>

               <div class="mb-3">
                  <label for="bulkEmailSubject" class="form-label fw-semibold">Email Subject</label>
                  <input type="text" name="subject" id="bulkEmailSubject" class="form-control" maxlength="200" value="{{ old('subject') }}" placeholder="e.g. Weekend Grocery Restock & Delivery Update" required>
               </div>

               <div class="mb-3">
                  <label for="bulkEmailMessage" class="form-label fw-semibold">Message</label>
                  <textarea name="message" id="bulkEmailMessage" class="form-control" rows="4" placeholder="Write your message here... Use {name} to personalize with each client's name." required>{{ old('message') }}</textarea>
                  <div class="form-text">Tip: Include <code>{name}</code> anywhere in the message to automatically insert the client's name.</div>
               </div>

               <div class="mb-3">
                  <label for="bulkEmailImage" class="form-label fw-semibold">Attach Image <span class="text-muted fw-normal">(Optional &mdash; embedded neatly in email)</span></label>
                  <input type="file" name="attachment_image" id="bulkEmailImage" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                  <div class="form-text">JPG, PNG, WEBP, or GIF up to 4 MB.</div>
                  <div id="bulkImagePreviewWrap" class="mt-2 p-2 border rounded bg-light" style="display: none;">
                     <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small fw-semibold text-muted">Image Preview</span>
                        <button type="button" id="removeBulkImageBtn" class="btn btn-sm btn-outline-danger py-0 px-2">Remove</button>
                     </div>
                     <img id="bulkImagePreviewImg" src="" alt="Preview" style="max-height: 160px; max-width: 100%; border-radius: 8px; display: block;">
                  </div>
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

@if(!empty($bulkEmailReport))
@php
   $allReportRows = array_merge($bulkEmailReport['failed'] ?? [], $bulkEmailReport['delivered'] ?? []);
   $reportTotal = (int) ($bulkEmailReport['total'] ?? 0);
   $reportSent = (int) ($bulkEmailReport['sent_count'] ?? 0);
   $reportFailed = (int) ($bulkEmailReport['failed_count'] ?? 0);
   $reportRate = (float) ($bulkEmailReport['success_rate'] ?? 0);
@endphp
<div class="modal fade" id="bulkEmailReportModal" tabindex="-1" aria-labelledby="bulkEmailReportModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content">
         <div class="modal-header" style="background: linear-gradient(135deg, #270d0d 0%, #3d1515 100%); color: #ffffff;">
            <div>
               <h5 class="modal-title text-white mb-1" id="bulkEmailReportModalLabel">
                  <i class="bx bx-bar-chart-alt-2 me-1"></i> Bulk Email Delivery Statistics Report
               </h5>
               <div class="small" style="color: #e2e8f0;">
                  Subject: <strong>{{ $bulkEmailReport['subject'] ?? 'N/A' }}</strong> &middot;
                  Scope: <strong>{{ ucfirst((string) ($bulkEmailReport['scope'] ?? 'all')) }}</strong> &middot;
                  Sent by: <strong>{{ $bulkEmailReport['sent_by'] ?? 'Admin' }}</strong> on {{ $bulkEmailReport['sent_at'] ?? '' }}
               </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="row g-3 mb-3">
               <div class="col-6 col-md-3">
                  <div class="card border h-100 mb-0">
                     <div class="card-body py-3">
                        <div class="text-muted small fw-semibold text-uppercase">Total Targeted</div>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ $reportTotal }}</div>
                     </div>
                  </div>
               </div>
               <div class="col-6 col-md-3">
                  <div class="card border border-success h-100 mb-0" style="background-color: #f0fdf4;">
                     <div class="card-body py-3">
                        <div class="text-success small fw-semibold text-uppercase">Received (Sent)</div>
                        <div class="fs-3 fw-bold text-success mt-1">{{ $reportSent }}</div>
                     </div>
                  </div>
               </div>
               <div class="col-6 col-md-3">
                  <div class="card border border-danger h-100 mb-0" style="background-color: #fef2f2;">
                     <div class="card-body py-3">
                        <div class="text-danger small fw-semibold text-uppercase">Not Received (Failed)</div>
                        <div class="fs-3 fw-bold text-danger mt-1">{{ $reportFailed }}</div>
                     </div>
                  </div>
               </div>
               <div class="col-6 col-md-3">
                  <div class="card border h-100 mb-0">
                     <div class="card-body py-3">
                        <div class="text-muted small fw-semibold text-uppercase">Delivery Rate</div>
                        <div class="fs-3 fw-bold text-primary mt-1">{{ number_format($reportRate, 1) }}%</div>
                     </div>
                  </div>
               </div>
            </div>

            <div class="progress mb-4" style="height: 10px;">
               <div class="progress-bar bg-success" role="progressbar" style="width: {{ $reportRate }}%;" aria-valuenow="{{ $reportRate }}" aria-valuemin="0" aria-valuemax="100"></div>
               @if($reportTotal > 0 && $reportFailed > 0)
                  <div class="progress-bar bg-danger" role="progressbar" style="width: {{ round(($reportFailed / $reportTotal) * 100, 1) }}%;"></div>
               @endif
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
               <div class="btn-group" role="group" aria-label="Filter delivery status">
                  <button type="button" class="btn btn-sm btn-dark bulk-report-filter active" data-filter="all">
                     All ({{ $reportTotal }})
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-success bulk-report-filter" data-filter="sent">
                     Received ({{ $reportSent }})
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-danger bulk-report-filter" data-filter="failed">
                     Not Received ({{ $reportFailed }})
                  </button>
               </div>
               <div style="min-width: 240px;">
                  <input type="text" id="bulkReportSearch" class="form-control form-control-sm" placeholder="Search client name or email...">
               </div>
            </div>

            <div class="table-responsive">
               <table class="table table-striped table-bordered align-middle mb-0">
                  <thead class="table-light">
                     <tr>
                        <th style="width: 50px;">#</th>
                        <th>Client Name</th>
                        <th>Email</th>
                        <th style="width: 140px;">Status</th>
                        <th>Details</th>
                     </tr>
                  </thead>
                  <tbody id="bulkReportTableBody">
                     @forelse($allReportRows as $index => $row)
                        <tr class="bulk-report-row" data-status="{{ $row['status'] }}">
                           <td>{{ $index + 1 }}</td>
                           <td class="fw-semibold">{{ $row['name'] }}</td>
                           <td>{{ $row['email'] }}</td>
                           <td>
                              @if($row['status'] === 'sent')
                                 <span class="badge bg-success">Received</span>
                              @else
                                 <span class="badge bg-danger">Not Received</span>
                              @endif
                           </td>
                           <td class="small {{ $row['status'] === 'failed' ? 'text-danger' : 'text-muted' }}">
                              {{ $row['status'] === 'sent' ? 'Accepted by mail server' : ($row['error'] ?: 'Delivery failed') }}
                           </td>
                        </tr>
                     @empty
                        <tr>
                           <td colspan="5" class="text-center text-muted">No recipients recorded.</td>
                        </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>
         </div>
         <div class="modal-footer justify-content-between">
            <form id="clearBulkReportForm" action="{{ route('admin.clients.bulk_email.clear_report') }}" method="POST" class="m-0">
               @csrf
               <button type="submit" class="btn btn-outline-danger">
                  <i class="bx bx-trash me-1"></i> Clear Report
               </button>
            </form>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>
@endif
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
   var selectiveClientPicker = document.getElementById('selectiveClientPicker');
   var selectiveClientSearch = document.getElementById('selectiveClientSearch');
   var selectVisibleModalClients = document.getElementById('selectVisibleModalClients');
   var clearAllModalClients = document.getElementById('clearAllModalClients');
   var bulkEmailImage = document.getElementById('bulkEmailImage');
   var bulkImagePreviewWrap = document.getElementById('bulkImagePreviewWrap');
   var bulkImagePreviewImg = document.getElementById('bulkImagePreviewImg');
   var removeBulkImageBtn = document.getElementById('removeBulkImageBtn');

   function toggleSelectivePicker() {
      if (!selectiveClientPicker || !bulkRecipientScope) {
         return;
      }
      selectiveClientPicker.style.display = bulkRecipientScope.value === 'selected' ? 'block' : 'none';
   }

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

      document.querySelectorAll('.modal-client-checkbox').forEach(function(cb) {
         cb.checked = selectedClientIds.has(cb.value);
      });

      if (selectAllClients) {
         selectAllClients.checked = visibleCheckboxes.length > 0 && checkedVisible === visibleCheckboxes.length;
      }
      toggleSelectivePicker();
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
      if (e.target && (e.target.classList.contains('client-select-checkbox') || e.target.classList.contains('modal-client-checkbox'))) {
         if (e.target.checked) {
            selectedClientIds.add(e.target.value);
         } else {
            selectedClientIds.delete(e.target.value);
         }
         syncSelectionUI();
      }
   });

   if (bulkRecipientScope) {
      bulkRecipientScope.addEventListener('change', toggleSelectivePicker);
   }

   if (selectiveClientSearch) {
      selectiveClientSearch.addEventListener('input', function() {
         var term = selectiveClientSearch.value.trim().toLowerCase();
         document.querySelectorAll('.selective-client-row').forEach(function(row) {
            var match = term === '' || row.textContent.toLowerCase().indexOf(term) !== -1;
            row.style.setProperty('display', match ? 'flex' : 'none', 'important');
         });
      });
   }

   if (selectVisibleModalClients) {
      selectVisibleModalClients.addEventListener('click', function() {
         document.querySelectorAll('.selective-client-row').forEach(function(row) {
            if (row.style.display !== 'none') {
               var cb = row.querySelector('.modal-client-checkbox');
               if (cb) {
                  selectedClientIds.add(cb.value);
               }
            }
         });
         syncSelectionUI();
      });
   }

   if (clearAllModalClients) {
      clearAllModalClients.addEventListener('click', function() {
         selectedClientIds.clear();
         syncSelectionUI();
      });
   }

   document.addEventListener('click', function(e) {
      var btn = e.target.closest ? e.target.closest('.quick-email-client-btn') : null;
      if (!btn) {
         return;
      }
      var clientId = btn.dataset.clientId;
      if (clientId) {
         selectedClientIds.clear();
         selectedClientIds.add(clientId);
         if (bulkRecipientScope) {
            bulkRecipientScope.value = 'selected';
         }
         syncSelectionUI();
         if (bulkEmailModal && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(bulkEmailModal).show();
         }
      }
   });

   if (bulkEmailImage) {
      bulkEmailImage.addEventListener('change', function() {
         var file = this.files && this.files[0];
         if (!file) {
            if (bulkImagePreviewWrap) {
               bulkImagePreviewWrap.style.display = 'none';
            }
            return;
         }
         var reader = new FileReader();
         reader.onload = function(evt) {
            if (bulkImagePreviewImg) {
               bulkImagePreviewImg.src = evt.target.result;
            }
            if (bulkImagePreviewWrap) {
               bulkImagePreviewWrap.style.display = 'block';
            }
         };
         reader.readAsDataURL(file);
      });
   }

   if (removeBulkImageBtn) {
      removeBulkImageBtn.addEventListener('click', function() {
         if (bulkEmailImage) {
            bulkEmailImage.value = '';
         }
         if (bulkImagePreviewImg) {
            bulkImagePreviewImg.src = '';
         }
         if (bulkImagePreviewWrap) {
            bulkImagePreviewWrap.style.display = 'none';
         }
      });
   }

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

   var reportModalEl = document.getElementById('bulkEmailReportModal');
   var bulkReportSearch = document.getElementById('bulkReportSearch');
   var reportFilterButtons = document.querySelectorAll('.bulk-report-filter');
   var activeReportFilter = 'all';

   function applyBulkReportFilters() {
      var term = bulkReportSearch ? bulkReportSearch.value.trim().toLowerCase() : '';
      document.querySelectorAll('.bulk-report-row').forEach(function(row) {
         var status = row.dataset.status || '';
         var matchesStatus = activeReportFilter === 'all' || status === activeReportFilter;
         var matchesText = term === '' || row.textContent.toLowerCase().indexOf(term) !== -1;
         row.style.display = (matchesStatus && matchesText) ? '' : 'none';
      });
   }

   reportFilterButtons.forEach(function(btn) {
      btn.addEventListener('click', function() {
         activeReportFilter = this.dataset.filter || 'all';
         reportFilterButtons.forEach(function(b) {
            b.classList.remove('active', 'btn-dark', 'btn-success', 'btn-danger');
            if (b.dataset.filter === 'all') {
               b.classList.add('btn-outline-dark');
            } else if (b.dataset.filter === 'sent') {
               b.classList.add('btn-outline-success');
            } else {
               b.classList.add('btn-outline-danger');
            }
         });
         this.classList.add('active');
         this.classList.remove('btn-outline-dark', 'btn-outline-success', 'btn-outline-danger');
         if (activeReportFilter === 'all') {
            this.classList.add('btn-dark');
         } else if (activeReportFilter === 'sent') {
            this.classList.add('btn-success');
         } else {
            this.classList.add('btn-danger');
         }
         applyBulkReportFilters();
      });
   });

   if (bulkReportSearch) {
      bulkReportSearch.addEventListener('input', applyBulkReportFilters);
   }

   var clearBulkReportForm = document.getElementById('clearBulkReportForm');
   if (clearBulkReportForm) {
      clearBulkReportForm.addEventListener('submit', function(e) {
         e.preventDefault();
         Swal.fire({
            title: 'Clear Delivery Report?',
            text: 'This will remove the saved bulk email delivery statistics report.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Clear Report',
            cancelButtonText: 'Cancel'
         }).then(function(result) {
            if (result.isConfirmed) {
               clearBulkReportForm.submit();
            }
         });
      });
   }

   @if($autoOpenBulkReport)
   if (reportModalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
      bootstrap.Modal.getOrCreateInstance(reportModalEl).show();
   }
   @endif
   @endif
});
</script>
@endsection
