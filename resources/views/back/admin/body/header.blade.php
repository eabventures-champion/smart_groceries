<header>
   <div class="topbar d-flex align-items-center">
      <nav class="navbar navbar-expand">
         <div class="mobile-toggle-menu"><i class='bx bx-menu'></i>
         </div>
         {{-- <div class="search-bar flex-grow-1">
            <div class="position-relative search-bar-box">
               <input type="text" class="form-control search-control" placeholder="Type to search..."> <span class="position-absolute top-50 search-show translate-middle-y"><i class='bx bx-search'></i></span>
               <span class="position-absolute top-50 search-close translate-middle-y"><i class='bx bx-x'></i></span>
            </div>
         </div> --}}
         <div class="top-menu ms-auto">
            <ul class="navbar-nav align-items-center">
               <li class="nav-item mobile-search-icon d-none">
                  <a class="nav-link" href="#">	<i class='bx bx-search'></i>
                  </a>
               </li>
               {{-- <li class="nav-item dropdown dropdown-large">
                  <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">	<i class='bx bx-category'></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end">
                     <div class="row row-cols-3 g-3 p-3">
                        <div class="col text-center">
                           <div class="app-box mx-auto bg-gradient-cosmic text-white"><i class='bx bx-group'></i>
                           </div>
                           <div class="app-title">Teams</div>
                        </div>
                        <div class="col text-center">
                           <div class="app-box mx-auto bg-gradient-burning text-white"><i class='bx bx-atom'></i>
                           </div>
                           <div class="app-title">Projects</div>
                        </div>
                        <div class="col text-center">
                           <div class="app-box mx-auto bg-gradient-lush text-white"><i class='bx bx-shield'></i>
                           </div>
                           <div class="app-title">Tasks</div>
                        </div>
                        <div class="col text-center">
                           <div class="app-box mx-auto bg-gradient-kyoto text-dark"><i class='bx bx-notification'></i>
                           </div>
                           <div class="app-title">Feeds</div>
                        </div>
                        <div class="col text-center">
                           <div class="app-box mx-auto bg-gradient-blues text-dark"><i class='bx bx-file'></i>
                           </div>
                           <div class="app-title">Files</div>
                        </div>
                        <div class="col text-center">
                           <div class="app-box mx-auto bg-gradient-moonlit text-white"><i class='bx bx-filter-alt'></i>
                           </div>
                           <div class="app-title">Alerts</div>
                        </div>
                     </div>
                  </div>
               </li> --}}
               @php
                  $ncount = Auth::user()->unreadNotifications()->count();
                  $pending_item_requests_count = \App\Models\ItemRequest::where('status', 'submitted')->count();
               @endphp
               @if($pending_item_requests_count > 0)
               <style>
                  @keyframes alarm-bell-swing {
                      0% { transform: rotate(0deg); }
                      15% { transform: rotate(22deg); }
                      30% { transform: rotate(-22deg); }
                      45% { transform: rotate(16deg); }
                      60% { transform: rotate(-16deg); }
                      75% { transform: rotate(0deg); }
                      100% { transform: rotate(0deg); }
                  }
                  .header-alarm-bell {
                      display: inline-block;
                      animation: alarm-bell-swing 1.2s infinite ease-in-out;
                      color: #dc2626 !important;
                  }
               </style>
               @endif
               <li class="nav-item dropdown dropdown-large">
                  <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"> 
                     <span class="alert-count @if($pending_item_requests_count > 0) bg-danger @endif" id="notification-count">
                     {{ $ncount }}
                     </span><i class='bx bx-bell @if($pending_item_requests_count > 0) header-alarm-bell @endif'></i>
                  </a>

                  @php
                   $user = Auth::user();
                  @endphp

                  <div class="dropdown-menu dropdown-menu-end">
                     <a href="javascript:;">
                        <div class="msg-header">
                           <p class="msg-header-title">Notifications</p>
                        </div>
                     </a>
                     @if($pending_item_requests_count > 0)
                     <a href="{{ route('admin.lifestyle.requests') }}" style="text-decoration: none;">
                        <div style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); color: #ffffff; padding: 10px 16px; font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #f87171;">
                           <span>🚨 <strong>{{ $pending_item_requests_count }}</strong> New Custom Item {{ Str::plural('Request', $pending_item_requests_count) }} (SG Panel)</span>
                           <span class="badge bg-white text-danger fw-bold" style="font-size: 11px;">View →</span>
                        </div>
                     </a>
                     @endif
                     <div class="header-notifications-list">
                       
                        @php
                        $user = Auth::user();
                        @endphp

                        @forelse($user->notifications as $notification)
                        @php
                           $isUnread = is_null($notification->read_at);
                           $isTestimonial = isset($notification->data['testimonial_id']);
                           $targetUrl = 'javascript:;';
                           if ($isTestimonial) {
                              $targetUrl = route('admin.testimonials.index', ['status' => 'pending']);
                           } elseif (isset($notification->data['complaint_id'])) {
                              $targetUrl = route('admin.complaints');
                           } elseif (isset($notification->data['order_id'])) {
                              $targetUrl = url('admin/order/details/'.$notification->data['order_id']);
                           } elseif (isset($notification->data['review_id'])) {
                              $targetUrl = route('pending.review');
                           } elseif (isset($notification->data['item_request_id'])) {
                              $targetUrl = route('admin.lifestyle.requests');
                           } elseif (isset($notification->data['booking_id'])) {
                              $targetUrl = route('admin.lifestyle.bookings');
                           }
                        @endphp
                        <a class="dropdown-item" id="notification-item-{{ $notification->id }}" href="javascript:;" onclick="markNotificationRead('{{ $notification->id }}', '{{ $targetUrl }}')" style="background-color: {{ $isUnread ? '#edfbf4' : '#ffffff' }} !important; border-bottom: 1px solid #f1f2f4; padding: 12px 16px;">
                           <div class="d-flex align-items-start gap-2">
                              <div class="notify {{ $isUnread ? ($isTestimonial ? 'bg-light-warning text-warning' : 'bg-light-success text-success') : 'bg-light-secondary text-secondary' }}" style="width: 32px; height: 32px; line-height: 32px; font-size: 16px; margin-right: 0; flex-shrink: 0; margin-top: 2px;">
                                 <i class="bx {{ $isUnread ? ($isTestimonial ? 'bx-star' : 'bx-bell') : 'bx-envelope-open' }}"></i>
                              </div>
                              <div class="flex-grow-1" style="min-width: 0;">
                                 <h6 class="msg-name {{ $isUnread ? 'fw-bold text-dark' : 'text-secondary' }}" style="font-size: 13px; line-height: 1.2; margin-bottom: 3px; display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                    <span>{{ $isTestimonial ? ($isUnread ? 'New Student Feedback' : 'Student Feedback') : ($isUnread ? 'New Notification' : 'Notification') }}</span>
                                    <span class="msg-time text-muted fw-normal" style="font-size: 10px; margin-left: 8px; flex-shrink: 0;">
                                       {{ Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                    </span>
                                 </h6>
                                 <p class="msg-info" style="font-size: 12px; line-height: 1.4; color: {{ $isUnread ? '#212529' : '#6c757d' }}; white-space: normal !important; word-wrap: break-word !important; overflow: visible !important; text-overflow: clip !important; margin-bottom: 0;">
                                    {{ $notification->data['message'] }}
                                 </p>
                              </div>
                              @if($isUnread)
                              <div class="unread-dot" style="width: 8px; height: 8px; background-color: #3bb77e; border-radius: 50%; margin-top: 14px; flex-shrink: 0;"></div>
                              @endif
                           </div>
                        </a>
                        @empty
                        <div class="text-center py-4 text-muted">
                           <i class="bx bx-bell-off" style="font-size: 24px; color: #a0aec0;"></i>
                           <p class="mb-0 mt-1" style="font-size: 12px;">No notifications found</p>
                        </div>
                        @endforelse
                    </div>
                    <a href="{{ route('admin.delete.notifications') }}">
                       <div class="text-center msg-footer">Clear All Notifications</div>
                    </a>
                 </div>
               </li>
               <li class="nav-item dropdown dropdown-large d-none">
                  <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"> <span class="alert-count">8</span>
                  <i class='bx bx-comment'></i>
                  </a>

                  <div class="dropdown-menu dropdown-menu-end">
                     <a href="javascript:;">
                        <div class="msg-header">
                           <p class="msg-header-title">Messages</p>
                           <p class="msg-header-clear ms-auto">Marks all as read</p>
                        </div>
                     </a>
                     <div class="header-message-list">
                        <a class="dropdown-item" href="javascript:;">
                           <div class="d-flex align-items-center">
                              <div class="user-online">
                                 <img src="{{ asset('back/assets/images/avatars/avatar-1.png') }}" class="msg-avatar" alt="user avatar">
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="msg-name">Daisy Anderson <span class="msg-time float-end">5 sec
                                    ago</span>
                                 </h6>
                                 <p class="msg-info">The standard chunk of lorem</p>
                              </div>
                           </div>
                        </a>
                        <a class="dropdown-item" href="javascript:;">
                           <div class="d-flex align-items-center">
                              <div class="user-online">
                                 <img src="{{ asset('back/assets/images/avatars/avatar-2.png') }}" class="msg-avatar" alt="user avatar">
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="msg-name">Althea Cabardo <span class="msg-time float-end">14
                                    sec ago</span>
                                 </h6>
                                 <p class="msg-info">Many desktop publishing packages</p>
                              </div>
                           </div>
                        </a>
                        <a class="dropdown-item" href="javascript:;">
                           <div class="d-flex align-items-center">
                              <div class="user-online">
                                 <img src="{{ asset('back/assets/images/avatars/avatar-3.png') }}" class="msg-avatar" alt="user avatar">
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="msg-name">Oscar Garner <span class="msg-time float-end">8 min
                                    ago</span>
                                 </h6>
                                 <p class="msg-info">Various versions have evolved over</p>
                              </div>
                           </div>
                        </a>
                        <a class="dropdown-item" href="javascript:;">
                           <div class="d-flex align-items-center">
                              <div class="user-online">
                                 <img src="{{ asset('back/assets/images/avatars/avatar-4.png') }}" class="msg-avatar" alt="user avatar">
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="msg-name">Katherine Pechon <span class="msg-time float-end">15
                                    min ago</span>
                                 </h6>
                                 <p class="msg-info">Making this the first true generator</p>
                              </div>
                           </div>
                        </a>
                        <a class="dropdown-item" href="javascript:;">
                           <div class="d-flex align-items-center">
                              <div class="user-online">
                                 <img src="{{ asset('back/assets/images/avatars/avatar-5.png') }}" class="msg-avatar" alt="user avatar">
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="msg-name">Amelia Doe <span class="msg-time float-end">22 min
                                    ago</span>
                                 </h6>
                                 <p class="msg-info">Duis aute irure dolor in reprehenderit</p>
                              </div>
                           </div>
                        </a>
                        <a class="dropdown-item" href="javascript:;">
                           <div class="d-flex align-items-center">
                              <div class="user-online">
                                 <img src="{{ asset('back/assets/images/avatars/avatar-6.png') }}" class="msg-avatar" alt="user avatar">
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="msg-name">Cristina Jhons <span class="msg-time float-end">2 hrs
                                    ago</span>
                                 </h6>
                                 <p class="msg-info">The passage is attributed to an unknown</p>
                              </div>
                           </div>
                        </a>
                        <a class="dropdown-item" href="javascript:;">
                           <div class="d-flex align-items-center">
                              <div class="user-online">
                                 <img src="{{ asset('back/assets/images/avatars/avatar-7.png') }}" class="msg-avatar" alt="user avatar">
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="msg-name">James Caviness <span class="msg-time float-end">4 hrs
                                    ago</span>
                                 </h6>
                                 <p class="msg-info">The point of using Lorem</p>
                              </div>
                           </div>
                        </a>
                        <a class="dropdown-item" href="javascript:;">
                           <div class="d-flex align-items-center">
                              <div class="user-online">
                                 <img src="{{ asset('back/assets/images/avatars/avatar-8.png') }}" class="msg-avatar" alt="user avatar">
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="msg-name">Peter Costanzo <span class="msg-time float-end">6 hrs
                                    ago</span>
                                 </h6>
                                 <p class="msg-info">It was popularised in the 1960s</p>
                              </div>
                           </div>
                        </a>
                        <a class="dropdown-item" href="javascript:;">
                           <div class="d-flex align-items-center">
                              <div class="user-online">
                                 <img src="{{ asset('back/assets/images/avatars/avatar-9.png') }}" class="msg-avatar" alt="user avatar">
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="msg-name">David Buckley <span class="msg-time float-end">2 hrs
                                    ago</span>
                                 </h6>
                                 <p class="msg-info">Various versions have evolved over</p>
                              </div>
                           </div>
                        </a>
                        <a class="dropdown-item" href="javascript:;">
                           <div class="d-flex align-items-center">
                              <div class="user-online">
                                 <img src="{{ asset('back/assets/images/avatars/avatar-10.png') }}" class="msg-avatar" alt="user avatar">
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="msg-name">Thomas Wheeler <span class="msg-time float-end">2 days
                                    ago</span>
                                 </h6>
                                 <p class="msg-info">If you are going to use a passage</p>
                              </div>
                           </div>
                        </a>
                        <a class="dropdown-item" href="javascript:;">
                           <div class="d-flex align-items-center">
                              <div class="user-online">
                                 <img src="{{ asset('back/assets/images/avatars/avatar-11.png') }}" class="msg-avatar" alt="user avatar">
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="msg-name">Johnny Seitz <span class="msg-time float-end">5 days
                                    ago</span>
                                 </h6>
                                 <p class="msg-info">All the Lorem Ipsum generators</p>
                              </div>
                           </div>
                        </a>
                     </div>
                     <a href="javascript:;">
                        <div class="text-center msg-footer">View All Messages</div>
                     </a>
                  </div>
               </li>
            </ul>
         </div>
         @php
           $id = Auth::user()->id;
           $profile = App\Models\User::find($id);             
         @endphp
         <div class="user-box dropdown">
            <a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="{{ (!empty($profile->photo)) ? url('back/assets/images/admin/'.$profile->photo) : url('back/assets/images/admin/no_image.jpg') }}" class="user-img" alt="user avatar">
               <div class="user-info ps-3">
                  <p class="user-name mb-0">{{ Auth::user()->name }}</p>
                  <p class="designattion mb-0">{{ Auth::user()->username }}</p>
               </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
               @if(Auth::user()->role === 'expert')
                  <li><a class="dropdown-item" href="{{ route('expert.dashboard') }}"><i class="bx bx-user"></i><span>Profile</span></a>
                  </li>
               @else
                  <li><a class="dropdown-item" href="{{ route('admin.profile') }}"><i class="bx bx-user"></i><span>Profile</span></a>
                  </li>
                  <li><a class="dropdown-item" href="{{ route('admin.change.password') }}"><i class="bx bx-cog"></i><span>Change Password</span></a>
                  </li>
               @endif
               {{-- <li><a class="dropdown-item" href="javascript:;"><i class='bx bx-home-circle'></i><span>Dashboard</span></a></li> --}}
               {{-- <li><a class="dropdown-item" href="javascript:;"><i class='bx bx-dollar-circle'></i><span>Earnings</span></a></li> --}}
               {{-- <li><a class="dropdown-item" href="javascript:;"><i class='bx bx-download'></i><span>Downloads</span></a></li> --}}
               <li>
                  <div class="dropdown-divider mb-0"></div>
               </li>
               <li><a class="dropdown-item" href="{{ Auth::user()->role === 'expert' ? route('expert.logout') : route('admin.logout') }}"><i class='bx bx-log-out-circle'></i><span>Logout</span></a>
               </li>
            </ul>
         </div>
      </nav>
   </div>
</header>

<script>
   function markNotificationRead(notificationId, targetUrl){
       fetch('/admin/mark-notification-as-read/'+notificationId,{
           method: 'POST',
           headers: {
               'Content-Type' : 'application/json',
               'X-CSRF-TOKEN' : '{{ csrf_token() }}'
           },
           body: JSON.stringify({}),
           keepalive: true
       })
       .then(response => response.json())
       .then(data => {
           if (document.getElementById('notification-count')) {
               document.getElementById('notification-count').textContent = data.count;
           }
           
           if (targetUrl && targetUrl !== 'javascript:;' && targetUrl !== '#') {
               window.location.href = targetUrl;
               return;
           }

           // Dynamically transition the clicked notification item to "read" state instantly in UI
           const item = document.getElementById('notification-item-' + notificationId);
           if (item) {
               // Update background color to white
               item.style.setProperty('background-color', '#ffffff', 'important');
               
               // Update icon styling classes and icon tag itself
               const notify = item.querySelector('.notify');
               if (notify) {
                   notify.classList.remove('bg-light-success', 'text-success');
                   notify.classList.add('bg-light-secondary', 'text-secondary');
                   
                   const icon = notify.querySelector('i');
                   if (icon) {
                       icon.classList.remove('bx-bell');
                       icon.classList.add('bx-envelope-open');
                   }
               }
               
               // Update title text and classes
               const msgName = item.querySelector('.msg-name');
               if (msgName) {
                   msgName.classList.remove('fw-bold', 'text-dark');
                   msgName.classList.add('text-secondary');
                   
                   const titleSpan = msgName.querySelector('span:first-child');
                   if (titleSpan) {
                       titleSpan.textContent = 'Notification';
                   }
               }
               
               // Update message detail text color
               const msgInfo = item.querySelector('.msg-info');
               if (msgInfo) {
                   msgInfo.style.color = '#6c757d';
               }
               
               // Remove unread dot indicator
               const dot = item.querySelector('.unread-dot');
               if (dot) {
                   dot.remove();
               }
           }
       })
       .catch(error => {
           console.log('Error', error);
           if (targetUrl && targetUrl !== 'javascript:;' && targetUrl !== '#') {
               window.location.href = targetUrl;
           }
       });
   }
</script>

