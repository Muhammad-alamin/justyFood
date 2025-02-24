@extends('front.dashboard.layouts.master')

@section('content')
    <div class="body-content">
        <div class="decoration blur-2"></div>
        <div class="decoration blur-3"></div>
        <div class="container-xxl">
            <div class="chat-container m-0 overflow-hidden position-relative rounded-4 row">
                <div class="chat-list__sidebar p-0">
                    <div class="chat-list__search position-relative">
                        <form class="form-inline position-relative" id="searchForm">
                            <input type="text" class="form-control messenger-search" placeholder="Personen, Gruppen und Nachrichten" id="searchInput">
                            <button type="button" class="btn btn-link loop" id="searchButton">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                                </svg>
                            </button>
                        </form>
                    </div><!--/.chat list search-->
                    <ul class="chat-list__sidebar-tabs nav nav-tabs border-0" id="sidebarTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="chat-tab" data-bs-toggle="tab" href="#chat" role="tab" aria-controls="chat" aria-selected="true">
                                <div class="position-relative">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-chat-square-text" viewBox="0 0 16 16">
                                        <path d="M14 1a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1h-2.5a2 2 0 0 0-1.6.8L8 14.333 6.1 11.8a2 2 0 0 0-1.6-.8H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2.5a1 1 0 0 1 .8.4l1.9 2.533a1 1 0 0 0 1.6 0l1.9-2.533a1 1 0 0 1 .8-.4H14a2 2 0 0 0 2-2V2a2 2 2 0 0 0-2-2z" />
                                        <path d="M3 3.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5M3 6a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9A.5.5 0 0 1 3 6m0 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
                                    </svg>
                                    {{-- <div class="counts">5</div> --}}
                                </div><span class="d-block fs-11 fw-semibold text-truncate">Chats</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="phone-tab" data-bs-toggle="tab" href="#phone" role="tab" aria-controls="phone" aria-selected="true">
                                <div class="position-relative">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-people" viewBox="0 0 16 16">
                                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022ZM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4" />
                                    </svg>
                                </div><span class="d-block fs-11 fw-semibold text-truncate">Online Benutzer</span>
                            </a>
                        </li>
                        <!-- Notifications Tab -->
                        <li class="nav-item">
                            <a class="nav-link" id="notifications-tab" data-bs-toggle="tab" href="#notifications" role="tab" aria-controls="notifications" aria-selected="false">
                                <div class="position-relative">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-bell" viewBox="0 0 16 16">
                                        <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6" />
                                    </svg>
                                    @if($unreadNotificationsCount > 0)
                                        <div class="counts">{{ $unreadNotificationsCount }}</div>
                                    @endif
                                </div>
                                <span class="d-block fs-11 fw-semibold text-truncate">Benachrichtigungen</span>
                            </a>
                        </li>
                    </ul><!--/.chat list sidebar tabs-->
                    <div class="tab-content" id="sidebarTabContent">
                        <div class="tab-pane fade show active" id="chat" role="tabpanel" aria-labelledby="chat-tab">
                            <div class="chat-list__in position-relative">
                                <h2>Letzte Chats</h2>
                                <div class="nav chat-list" role="tablist" id="contactList">
                                    @foreach($contacts as $contact)
                                    <a class="item-list item-list__chat d-flex align-items-start unseen @if($targetUser && $contact['user']->id == $targetUser->id) active @endif"
                                       id="list-item{{ $contact['user']->id }}-tab"
                                       href="{{ route('user', $contact['user']->id) }}"  {{--  REMOVED data-bs-toggle="tab"  data-bs-target --}}
                                       role="tab" aria-controls="list-item{{ $contact['user']->id }}"
                                       aria-selected="{{ $targetUser && $contact['user']->id == $targetUser->id ? 'true' : 'false' }}">
                                        <div class="avatar">
                                            <img src="{{ asset('storage/users-avatar/' . $contact['user']->avatar) }}" alt="avatar">
                                            <div class="status online"></div>
                                            {{-- @if($contact['unread_count'] > 0)
                                                <div class="new bg-yellow"><span>{{ $contact['unread_count'] }}</span></div>
                                            @endif --}}
                                        </div>
                                        <div class="info-text">
                                            <h5>{{ $contact['user']->name }}</h5>
                                            <span>{{ $contact['last_message_time'] }}</span>
                                            <p>
                                                @if($contact['last_message'])
                                                    {{ Str::limit($contact['last_message'], 30) }}
                                                @elseif($contact['last_message_attachment'])
                                                    Anhang: {{ Str::limit($contact['last_message_attachment'], 30) }}
                                                @else
                                                    Noch keine Nachrichten
                                                @endif
                                            </p>
                                        </div>
                                    </a><!--/.chat list item-->
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="phone" role="tabpanel" aria-labelledby="phone-tab">
                            <div class="chat-list__in position-relative">
                                <h2>Online Benutzer</h2>
                                <div class="online-visitor">
                                    @foreach($onlineUsers as $user)
                                        <a href="{{ route('user', $user->id) }}" class="visitor-history"
                                           data-bs-toggle="popover" data-trigger="hover" data-placement="right"
                                           title="Benutzerinfo"
                                           data-content="<div class='chat-user__info chat-user__info-popover user-info d-flex align-items-center'>
                                                            <div class='avatar'>
                                                                <img src='{{ asset('storage/users-avatar/' . $user->avatar) }}' alt='avatar'>
                                                                <div class='status online'></div>
                                                            </div>
                                                            <div class='info-text'>
                                                                <table class='table m-0'>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td class='user-info-first'>Name</td>
                                                                            <td class='text-muted'>{{ $user->name }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class='user-info-first'>ID</td>
                                                                            <td class='text-muted'>{{ $user->id }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class='user-info-first'>E-mail</td>
                                                                            <td class='text-muted'>{{ $user->email }}</td>
                                                                        </tr>
                                                                        {{-- You can add more user details here --}}
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>">
                                            <div><span class="visitor-id">{{ $user->name }}</span></div>
                                        </a><!--/.visitor history-->
                                    @endforeach
                                    @if(count($onlineUsers) == 0)
                                        <p class="message-hint center-el"><span>Im Moment sind keine Benutzer online.</span></p>
                                    @endif
                                </div><!--/.online visitor-->
                            </div>
                        </div>
                        <script>
                            $(function () {
                              $('[data-bs-toggle="popover"]').popover({
                                html: true // Enable HTML content for popovers
                              })
                            })
                          </script>
                        <!-- Notifications Tab Content -->
                        <div class="tab-pane fade" id="notifications" role="tabpanel" aria-labelledby="notifications-tab">
                            <div class="chat-list__in position-relative">
                                <h2>Benachrichtigungen</h2>
                                <div class="nav notification-list">
                                    @if(count($unreadNotifications) > 0)
                                        @foreach($unreadNotifications as $notification)
                                            <a class="item-list item-list__contact d-flex align-items-center" href="{{ route('user', $notification->data['sender_id']) }}">  <!-- Assuming your route is named 'user' and requires the sender's ID -->
                                                <div class="avatar">
                                                    <img src="{{ asset('storage/users-avatar/' . $notification->data['sender_avatar']) }}" alt="avatar">  <!--  Use sender's avatar from the notification data -->
                                                </div>
                                                <div class="info-text">
                                                    <h5>{{ $notification->data['sender_name'] }} hat dir eine neue Nachricht geschickt.</h5>  <!-- Use sender's name from the notification data -->
                                                    <p>{{ $notification->created_at->format('F d, Y H:i') }}</p>  <!-- Format the notification timestamp -->
                                                </div>
                                            </a><!--/.chat list item-->
                                        @endforeach
                                    @else
                                        <p class="message-hint center-el"><span>Keine neuen Benachrichtigungen.</span></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!--/.chat list sidebar-->

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <script>
                    $(document).ready(function() {
                        $('#searchButton').on('click', function(e) {
                            e.preventDefault();
                            let searchText = $('#searchInput').val();

                            if (searchText) {
                                $.ajax({
                                    url: "{{ route('chatify.search') }}", // Your search route
                                    type: "GET",
                                    data: {
                                        input: searchText
                                    },
                                    success: function(response) {
                                        // Update the contact list with the search results
                                        $('#contactList').html(response.records);
                                        // Hide or show elements based on search results

                                        // Clear contacts list if there are no records
                                        if (response.total < 1) {
                                            $('#contactList').html('<p class="message-hint center-el"><span>Nichts anzuzeigen.</span></p>');
                                        }
                                        //Hide the default contactlist div
                                        //$('.nav chat-list').hide();
                                        // Show the search results
                                        //$('.search-records').show();

                                    },
                                    error: function(xhr, status, error) {
                                        console.error("AJAX error:", error);
                                        // Optionally display an error message to the user
                                        $('#contactList').html('<p class="message-hint center-el"><span>Suche fehlgeschlagen. Bitte versuche es erneut.</span></p>');
                                    }
                                });
                            } else {
                                // If the search input is empty, restore the original contact list
                                $.ajax({
                                    url: "{{ route('chatify.search') }}", // Your search route
                                    type: "GET",
                                    data: {
                                        input: searchText
                                    },
                                    success: function(response) {
                                        // Update the contact list with the search results
                                        $('#contactList').html(response.records);
                                        // Hide or show elements based on search results

                                        // Clear contacts list if there are no records
                                        if (response.total < 1) {
                                            $('#contactList').html('<p class="message-hint center-el"><span>Nichts anzuzeigen.</span></p>');
                                        }
                                        //Hide the default contactlist div
                                        //$('.nav chat-list').hide();
                                        // Show the search results
                                        //$('.search-records').show();

                                    },
                                    error: function(xhr, status, error) {
                                        console.error("AJAX error:", error);
                                        // Optionally display an error message to the user
                                        $('#contactList').html('<p class="message-hint center-el"><span>Suche fehlgeschlagen. Bitte versuche es erneut.</span></p>');
                                    }
                                });

                            }
                        });

                        //Trigger search when pressing Enter key
                        $('#searchInput').keypress(function(e) {
                            if (e.which == 13) { // 13 is the Enter key's keycode
                                $('#searchButton').click();
                                return false; //Prevent the default form submission
                            }
                        });
                    });
                </script>

                <div class="tab-content chat-panel p-0">
                    <div class="tab-pane fade" id="list-item-empty" role="tabpanel">
                        <div class="message-content app-empty-page empty">
                            <div class="no-messages">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-chat-left-quote" viewBox="0 0 16 16">
                                    <path
                                        d="M14 1a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H4.414A2 2 0 0 0 3 11.586l-2 2V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v12.793a.5.5 0 0 0 .854.353l2.853-2.853A1 1 0 0 1 4.414 12H14a2 2 0 0 0 2-2V2a2 2 2 0 0 0-2-2z" />
                                    <path
                                        d="M7.066 4.76A1.665 1.665 0 0 0 4 5.668a1.667 1.667 0 0 0 2.561 1.406c-.131.389-.375.804-.777 1.22a.417.417 0 1 0 .6.58c1.486-1.54 1.293-3.214.682-4.112zm4 0A1.665 1.665 0 0 0 8 5.668a1.667 1.667 0 0 0 2.561 1.406c-.131.389-.375.804-.777 1.22a.417.417 0 1 0 .6.58c1.486-1.54 1.293-3.214.682-4.112z" />
                                </svg>
                                <p>Scheinbar sind die Leute schüchtern, um den Chat zu starten. Brechen Sie das Eis und senden Sie die erste Nachricht.</p>
                            </div>
                        </div><!-- App empty page -->
                    </div>

                    <div class="tab-pane show active" id="list-item1" role="tabpanel"
                        aria-labelledby="list-item1-tab">
                        <div class="chat-header d-flex align-items-center">
                            <button type="button" class="btn chat-sidebar-collapse d-block d-xl-none">
                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="currentColor" class="bi bi-grid" viewBox="0 0 16 16">
                                    <path d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5zM2.5 2a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5zm6.5.5A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5zM1 10.5A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5zm6.5.5A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5z"></path>
                                </svg>
                            </button>
                            <!-- chat list sidebar collapse button -->
                            <div class="meta-info data">
                                <h5><a href="#">{{ $targetUser->name }}</a></h5>
                                <span>Zuletzt gesehen {{ $targetUser->active_status ? 'Online' : \Carbon\Carbon::parse($targetUser->updated_at)->diffForHumans() }}</span>
                            </div>
                            <button class="btn d-block d-lg-none chat-settings-collapse" title="Einstellungen">
                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="currentColor" class="bi bi-sliders" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M11.5 2a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M9.05 3a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0V3zM4.5 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M2.05 8a2.5 2.5 0 0 1 4.9 0H16v1H6.95a2.5 2.5 0 0 1-4.9 0H0V8zm9.45 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3m-2.45 1a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0v-1z"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="messenger-dialog row m-0">
                            <div class="messenger-dialog__area p-0">
                                <div class="conversation-search">
                                    <div class="d-flex">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Benutzername des Empfängers"
                                                aria-label="Recipient's username" aria-describedby="button-addon2">
                                            <button class="btn btn-outline-secondary close-search" type="button"
                                                id="button-addon2">Abbrechen</button>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.conversation search -->
                                <div class="message-content message-content-scroll bg-text-green">
                                    <div class="position-relative">
                                        @php
                                            $previousDate = null;
                                        @endphp

                                        @if (count($messages) > 0)
                                            @foreach ($messages as $message)
                                                @if ($message['type'] === 'date_separator')
                                                    @if ($previousDate !== $message['date'])
                                                        <div class="date">
                                                            <hr><span>{{ $message['formatted_date'] }}</span>
                                                            <hr>
                                                        </div>
                                                        @php
                                                            $previousDate = $message['date'];
                                                        @endphp
                                                    @endif
                                                @elseif ($message['type'] === 'message')
                                                    <div class="message @if ($message['from_id'] == Auth::user()->id) me @endif">
                                                        @if ($message['from_id'] != Auth::user()->id)
                                                            <img class="avatar"
                                                                src="{{ asset('storage/users-avatar/' . $message['sender_avatar']) }}"
                                                                data-bs-toggle="tooltip" data-placement="top" title=""
                                                                alt="avatar" data-original-title="Keith">
                                                        @endif
                                                        <div class="text-main">
                                                            <span class="time-ago">{{ $message['formatted_time'] }}</span>
                                                            <div class="text-group @if ($message['from_id'] == Auth::user()->id) me @endif">
                                                                <div class="text @if ($message['from_id'] == Auth::user()->id) me @endif">
                                                                    <p>{!! nl2br(e($message['body'])) !!}</p>
                                                                    @if ($message['attachment'])
                                                                        @php
                                                                            $attachmentData = json_decode($message['attachment']);
                                                                        @endphp

                                                                        @if ($attachmentData && property_exists($attachmentData, 'new_name') && in_array(strtolower(pathinfo($attachmentData->new_name, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif']))
                                                                            <img src="{{ asset('storage/attachments/' . $attachmentData->new_name) }}"
                                                                                alt="Image Attachment"
                                                                                style="max-width: 200px; max-height: 200px;">
                                                                        @elseif ($attachmentData && property_exists($attachmentData, 'new_name'))
                                                                            <a href="{{ route(config('chatify.attachments.download_route_name'), ['fileName' => $attachmentData->new_name]) }}">
                                                                                <i class="fas fa-file"></i> Datei herunterladen
                                                                            </a>
                                                                        @endif
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div><!--/.message-->
                                                @endif
                                            @endforeach
                                        @else
                                            <div class="align-items-center d-flex empty justify-content-center p-0 position-relative">
                                                <div class="no-messages">
                                                    <img src="{{ asset('front/dashboard/assets/dist/img/message.png') }}" alt="" height="150" class="mb-3">
                                                    <p class="mb-0">Dieser Chat ist leer.<br> Seien Sie der Erste, der ihn startet.</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <!--/.tab content-->
                                <!-- File Name Display (Placed Above chat-area-bottom) -->
                                <div class="chat-area-container">
                                    <div id="file-display-area" class="d-flex align-items-center" style="display: none !important;">
                                        <span id="file-name-display" style="color: green !important;"></span>
                                        <button type="button" id="remove-file" class="remove-file-btn">X</button>
                                    </div>
                                    <div class="chat-area-bottom d-flex align-items-center">
                                        <form class="position-relative w-100" id="send-message-form" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="to_id" value="{{ $id }}">
                                            <textarea class="form-control" name="message" id="message-text" placeholder="Schreibe hier eine Nachricht..." rows="1"></textarea>

                                            <label>
                                                <input type="file" name="file" id="attachment-file" value="">
                                                <span class="align-items-center attach btn btn-primary d-flex justify-content-center ms-3 p-0 rounded-circle text-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-paperclip" viewBox="0 0 16 16">
                                                        <path d="M4.5 3a2.5 2.5 0 0 1 5 0v9a1.5 1.5 0 0 1-3 0V5a.5.5 0 0 1 1 0v7a.5.5 0 0 0 1 0V3a1.5 1.5 0 1 0-3 0v9a2.5 2.5 0 0 0 5 0V5a.5.5 0 0 1 1 0v7a3.5 3.5 0 1 1-7 0z"/>
                                                    </svg>
                                                </span>
                                            </label>

                                            <button type="submit" class="align-items-center btn d-flex end-0 justify-content-center p-0 position-absolute send top-0" style="border: none !important;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-send" viewBox="0 0 16 16">
                                                    <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="chat-list__sidebar--right">
                                <div class="chat-user__info d-flex align-items-center">
                                    <div class="avatar">
                                        <img src="{{ asset('storage/users-avatar/' . $targetUser->avatar) }}" alt="avatar">
                                        <div class="status {{ $targetUser->active_status ? 'online' : 'offline' }}"></div>
                                    </div>
                                    <div class="info-text">
                                        <h5 class="m-0">{{ $targetUser->name }}</h5>
                                        <p class="writing">{{ $targetUser->active_status ? $targetUser->name . ' ist online' : 'Zuletzt gesehen ' . \Carbon\Carbon::parse($targetUser->updated_at)->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="chatting_indicate card-body" style="display: none !important;">
                                    <h5>Konversation mit Auto-Bot oder manuell</h5>
                                    <p>Jeder in dieser Konversation wird dies sehen.</p>
                                    <div class="d-flex align-items-center">
                                        <label class="toggler toggler--is-active" id="autobot">Auto-Bot</label>
                                        <div class="toggle">
                                            <input type="checkbox" id="switcher" class="check">
                                            <b class="toggle-switch"></b>
                                        </div>
                                        <label class="toggler" id="manual">Manuell</label>
                                    </div>
                                </div>
                                <div id="accordion" class="accordion">
                                    <div class="">
                                        <div class="accordion-header" id="headingThree">
                                            <h5 class="card-header__title mb-0">
                                                <a href="javascript:void(0)" class="collapsed" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="currentColor" class="bi bi-person-check" viewBox="0 0 16 16">
                                                        <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514ZM11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                                                        <path d="M8.256 14a4.474 4.474 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10c.26 0 .507.009.74.025.226-.341.496-.65.804-.918C9.077 9.038 8.564 9 8 9c-5 0-6 3-6 4s1 1 1 1z" />
                                                    </svg>
                                                    Benutzerdetails
                                                </a>
                                            </h5>
                                        </div>
                                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="user-info">
                                                    <div class="table-responsive">
                                                        <table class="table border">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="user-info-first">Name</td>
                                                                    <td>{{ $targetUser->name }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="user-info-first">Land</td>
                                                                    <td>{{ $targetUser->country }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="user-info-first">E-mail</td>
                                                                    <td>{{ $targetUser->email }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="user-info-first">Adresse</td>
                                                                    <td>{{ $targetUser->address }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="user-info-first">Handy</td>
                                                                    <td>{{ $targetUser->mobile }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><!--/.chat list sidebar right-->
                        </div>
                    </div><!--/.chat container-->
                </div>
                <div class="chat-overlay"></div>
            </div>
        </div>
    </div>

    <style>
        /* General Message Styles */
        .message {
            display: flex;
            margin-bottom: 10px;
            align-items: flex-start;
        }

        .message .avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .message .text-main {
            flex-grow: 1;
        }

        .message .text-group {
            border-radius: 10px;
            padding: 8px 12px;
            display: inline-block;
            word-break: break-word;
        }

        .message .time-ago {
            font-size: 0.8em;
            color: #888;
            margin-right: 5px;
        }

        .message.me {
            justify-content: flex-end;
        }

        /* Chat Area Container Styles */
        .chat-area-container {
            position: relative;
        }

        #file-display-area {
            position: absolute;
            top: -40px;
            left: 0;
            width: 100%;
            background: transparent;
            border-radius: 5px;
            display: none;
            z-index: 1;
            box-sizing: border-box;
            min-height: 0;
            padding: 0;
            border: 0;
            margin: 0;
            height: 40px;
        }

        #file-name-display {
            font-size: 14px;
            color: #333;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 80%;
        }

        .remove-file-btn {
            background: red;
            color: white;
            border: none;
            padding: 2px 6px;
            cursor: pointer;
            border-radius: 3px;
            font-size: 12px;
            margin-left: 5px;
        }

        /* Chat Area Bottom Styles */
        .chat-area-bottom {
            display: flex;
            align-items: center;
        }

        .chat-area-bottom form {
            display: flex;
            flex-grow: 1;
            position: relative;
        }

        .chat-area-bottom textarea {
            flex-grow: 1;
            margin-right: 30px;
            resize: none;
        }

        .chat-area-bottom button[type="submit"] {
            position: relative;
            margin-right: 50px;
            border: none !important; /* Overrides potentially conflicting styles */
            background: none; /* Make the button background transparent by default */
            padding: 0;
            cursor: pointer;

        }

           /* Button hover effect to make sure people understand where to click */
        .chat-area-bottom button[type="submit"]:hover {
            opacity: 0.8;
        }


        .chat-area-bottom label {
            margin-bottom: 0;
        }

        .chat-area-bottom input[type="file"] {
            display: none;
        }

        .chat-area-bottom .attach {
            cursor: pointer;
        }

        /* Message Content Scroll Styles */
        .message-content-scroll {
            overflow-y: auto;
            display: flex;
            flex-direction: column-reverse;
        }

         /* Date separator styles */
         .date {
            text-align: center;
            margin: 20px 0;
            color: #777;
            font-size: 0.8em;
        }

        .date hr {
            border: none;
            border-top: 1px solid #ccc;
            width: 30%;
            display: inline-block;
            margin: 0 10px;
            vertical-align: middle;
        }

        .date span {
            padding: 0 10px;
        }

        /* Mobile-specific styles (Target screens smaller than 768px) */
        @media (max-width: 768px) {
            .align-items-center.d-flex.empty.justify-content-center.p-0.position-relative {
                display: flex !important; /* Ensure it's a flex container */
                flex-direction: column; /* Stack items vertically */
                align-items: center !important; /* Center items horizontally */
                justify-content: center !important; /* Center items vertically */
                text-align: center; /* Ensure text is centered within its container */
                min-height: 300px; /* Ensure some minimum height for mobile */
                margin-bottom: 20px; /*  */
                padding: 20px; /* optional - some spacing between content and border */
            }

            .no-messages {
                /* Ensure the content itself is also centered */
                text-align: center;
            }

            .no-messages img {
                /* Optional - Limit image width for mobile */
                max-width: 80%;
                height: auto;
            }
        }
    </style>

<script>
    $(document).ready(function() {
    const fileInput = $('#attachment-file');
    let fileDisplayArea = $('#file-display-area');
    const fileNameDisplay = $('#file-name-display');
    const removeFileButton = $('#remove-file');
    const sendMessageButton = $('.chat-area-bottom button[type="submit"]');
    const messageTextarea = $('#message-text');

    // Function to disable/enable the send button based on input
    function updateSendButtonState() {
        if (messageTextarea.val().trim() === '' && fileInput.val() === '') {
            sendMessageButton.prop('disabled', true);
            sendMessageButton.css('opacity', 0.5);
            sendMessageButton.css('cursor', 'not-allowed');
        } else {
            sendMessageButton.prop('disabled', false);
            sendMessageButton.css('opacity', 1);
            sendMessageButton.css('cursor', 'pointer');
        }
    }

    // Initial state on page load
    updateSendButtonState();

    // Check state on textarea input
    messageTextarea.on('input', function() {
        updateSendButtonState();
    });

    // Check state on file input change
    fileInput.on('change', function() {
        updateSendButtonState();
    });

    // Clear file input value before opening the file dialog
    fileInput.on('click', function() {
        fileInput.val('');
    });

    // Handle file selection
    fileInput.on('change', function(e) {
        const file = e.target.files[0];

        if (file) {
            // Update file name display and show the file display area
            fileNameDisplay.text(file.name);
            fileDisplayArea.show();
            removeFileButton.show();
        } else {
            clearFileDisplay();
        }
    });

    // Handle file removal
    removeFileButton.on('click', function() {
        clearFileDisplay();
    });

    // Clear file display area
    function clearFileDisplay() {
        fileInput.val('');
        fileNameDisplay.text('');
        fileDisplayArea.hide();
        removeFileButton.hide();
        updateSendButtonState();
    }

    // Handle form submission
    $('#send-message-form').on('submit', function(e) {
        e.preventDefault();
        updateSendButtonState();
        if(sendMessageButton.prop('disabled')) return;

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('send.message') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.status === '200') {
                    if ($('.message-content-scroll .empty').length) {
                        $('.message-content-scroll .empty').remove();
                    }
                    // Append the message constructed with the array of message
                        let messageHtml = `
                            <div class="message ${response.message_array.from_id == {{ Auth::user()->id }} ? 'me' : ''}">
                                ${response.message_array.from_id != {{ Auth::user()->id }} ? `<img class="avatar" src="${response.message_array.sender_avatar}" data-bs-toggle="tooltip" data-placement="top" title="" alt="avatar" data-original-title="Keith">` : ''}
                                <div class="text-main">
                                    <span class="time-ago">${response.message_array.formatted_time}</span>
                                    <div class="text-group ${response.message_array.from_id == {{ Auth::user()->id }} ? 'me' : ''}">
                                        <div class="text ${response.message_array.from_id == {{ Auth::user()->id }} ? 'me' : ''}">
                                            <p>${response.message_array.body}</p>
                                            ${response.message_array.attachment ? (function() {
                                                let attachmentData = JSON.parse(response.message_array.attachment);
                                                if (attachmentData && attachmentData.new_name && ['jpg', 'jpeg', 'png', 'gif'].includes(attachmentData.new_name.split('.').pop().toLowerCase())) {
                                                    return `<img src="${attachmentData.url}" alt="Image Attachment" style="max-width: 200px; max-height: 200px;">`;
                                                } else if (attachmentData && attachmentData.new_name) {
                                                    return `<a href="/chatify/download/${attachmentData.new_name}"><i class="fas fa-file"></i> Datei herunterladen</a>`;
                                                }
                                                return '';
                                            })() : ''}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    $('.message-content-scroll .position-relative').append(messageHtml);
                    $('#send-message-form')[0].reset();
                    clearFileDisplay();
                    $('.message-content-scroll').scrollTop($('.message-content-scroll')[0].scrollHeight);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", error);
            }
        });
    });

    // Pusher setup
    var pusher = new Pusher('e97a95b293c9d374717b', { cluster: 'ap1' });
    var channel = pusher.subscribe('private-chatify.{{ $id }}');
    channel.bind('messaging', function(data) {
        if ($('.message-content-scroll .empty').length) {
            $('.message-content-scroll .empty').remove();
        }

        // Construct the HTML for the new message using the received data
        let messageHtml = `
            <div class="message ${data.message_array.from_id == {{ Auth::user()->id }} ? 'me' : ''}">
                ${data.message_array.from_id != {{ Auth::user()->id }} ? `<img class="avatar" src="${data.message_array.sender_avatar}" data-bs-toggle="tooltip" data-placement="top" title="" alt="avatar" data-original-title="Keith">` : ''}
                <div class="text-main">
                    <span class="time-ago">${data.message_array.formatted_time}</span>
                    <div class="text-group ${data.message_array.from_id == {{ Auth::user()->id }} ? 'me' : ''}">
                        <div class="text ${data.message_array.from_id == {{ Auth::user()->id }} ? 'me' : ''}">
                            <p>${data.message_array.body}</p>
                            ${data.message_array.attachment ? (function() {
                                let attachmentData = JSON.parse(data.message_array.attachment);
                                if (attachmentData && attachmentData.new_name && ['jpg', 'jpeg', 'png', 'gif'].includes(attachmentData.new_name.split('.').pop().toLowerCase())) {
                                    return `<img src="${attachmentData.url}" alt="Image Attachment" style="max-width: 200px; max-height: 200px;">`;
                                } else if (attachmentData && attachmentData.new_name) {
                                    return `<a href="/chatify/download/${attachmentData.new_name}"><i class="fas fa-file"></i> Datei herunterladen</a>`;
                                }
                                return '';
                            })() : ''}
                        </div>
                    </div>
                </div>
            </div>
        `;

        $('.message-content-scroll .position-relative').append(messageHtml);
        $('.message-content-scroll').scrollTop($('.message-content-scroll')[0].scrollHeight);
    });

    //The rest of your document.ready() code
});
</script>


<script>
    $(document).ready(function() {
  $('#notifications-tab').on('shown.bs.tab', function (e) { // Use 'shown.bs.tab'

    // Make an AJAX request to mark all notifications as read
    $.ajax({
      url: "{{ route('notifications.markAllRead') }}", // The route to your controller method
      type: "POST",
      data: {
        _token: "{{ csrf_token() }}" // Include the CSRF token for security
      },
      success: function (response) {
        if (response.status === 'success') {
          // Update the notification count to 0 on the page
          $('.counts').remove(); // Remove the count badge

          // You might also want to refresh the notification list to remove already seen ones:
          // $('#notifications').load(location.href + ' #notifications > *'); // Reload just the content of the notification tab
        } else {
          console.error('Failed to mark notifications as read.');
        }
      },
      error: function (xhr, status, error) {
        console.error("AJAX error:", error);
      }
    });
  });
});
</script>

@endsection
