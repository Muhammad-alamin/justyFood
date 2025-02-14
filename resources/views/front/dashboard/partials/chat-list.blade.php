<div class="chat-list__sidebar p-0">
    <div class="chat-list__search position-relative">
        <form class="form-inline position-relative">
            <input type="search" class="form-control" placeholder="People Groups and Messages">
            <button type="button" class="btn btn-link loop">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                </svg>
            </button>
        </form>
        <button class="btn create" data-bs-toggle="modal" data-bs-target="#startnewchat">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708l-1.585-1.585z" />
            </svg>
        </button>
    </div><!--/.chat list search-->
    <ul class="chat-list__sidebar-tabs nav nav-tabs border-0" id="sidebarTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="chat-tab" data-bs-toggle="tab" href="#chat" role="tab" aria-controls="chat" aria-selected="true">
                <div class="position-relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-chat-square-text" viewBox="0 0 16 16">
                        <path d="M14 1a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1h-2.5a2 2 0 0 0-1.6.8L8 14.333 6.1 11.8a2 2 0 0 0-1.6-.8H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2.5a1 1 0 0 1 .8.4l1.9 2.533a1 1 0 0 0 1.6 0l1.9-2.533a1 1 0 0 1 .8-.4H14a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z" />
                        <path d="M3 3.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5M3 6a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9A.5.5 0 0 1 3 6m0 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
                    </svg>
                    <div class="counts">5</div>
                </div><span class="d-block fs-11 fw-semibold text-truncate">Chats</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="contacts-tab" data-bs-toggle="tab" href="#contacts" role="tab" aria-controls="contacts" aria-selected="false">
                <div class="position-relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-person-lines-fill" viewBox="0 0 16 16">
                        <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5 6s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1zm2 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1z" />
                    </svg>
                </div><span class="d-block fs-11 fw-semibold text-truncate">Online User</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="notifications-tab" data-bs-toggle="tab" href="#notifications" role="tab" aria-controls="notifications" aria-selected="false">
                <div class="position-relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-bell" viewBox="0 0 16 16">
                        <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6" />
                    </svg>
                    <div class="counts">3</div>
                </div><span class="d-block fs-11 fw-semibold text-truncate">Notifications</span>
            </a>
        </li>
    </ul><!--/.chat list sidebar tabs-->
    <div class="tab-content" id="sidebarTabContent">
        <div class="tab-pane fade show active" id="chat" role="tabpanel" aria-labelledby="chat-tab">
            <div class="chat-list__in position-relative">
                <h2>Recent Chat</h2>
                <div class="nav chat-list" role="tablist">
                    @if($users->isNotEmpty())
                        @foreach($users as $user)
                            <a class="item-list item-list__chat d-flex align-items-start unseen"
                               id="list-item-{{ $user->id }}-tab"
                               data-user-id="{{ $user->id }}"
                               href="javascript:void(0);"
                               role="tab"
                               aria-controls="list-item-{{ $user->id }}"
                               aria-selected="false">
                                <div class="avatar">
                                    <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('assets/dist/img/avatar/02.jpg') }}" alt="avatar">
                                    <div class="status online"></div>
                                    <div class="new bg-pink"><span>+10</span></div>
                                </div>
                                <div class="info-text">
                                    <h5>{{ $user->name }}</h5>
                                    <span>10:05PM</span>
                                    <p>How can i improve my chances of getting a deposit?</p>
                                </div>
                            </a><!--/.chat list item-->
                        @endforeach
                    @else
                        <p>No users available to chat with.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="contacts" role="tabpanel" aria-labelledby="contacts-tab">
            <div class="chat-list__in position-relative">
                <h2>Contacts</h2>
                <div class="nav contact-list">
                    <!-- Contact list items -->
                    <a class="item-list item-list__contact d-flex align-items-center">
                        <div class="avatar">
                            <img src="assets/dist/img/avatar/01.jpg" alt="avatar">
                            <div class="status online"></div>
                        </div>
                        <div class="info-text">
                            <h5>Ethan Blackwood</h5>
                            <p>Dhaka, Bangladesh</p>
                        </div>
                        <div class="person-add">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-person-check-fill" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M15.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L12.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z" />
                                <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                            </svg>
                        </div>
                    </a><!--/.chat list item-->
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="notifications" role="tabpanel" aria-labelledby="notifications-tab">
            <div class="chat-list__in position-relative">
                <h2>Notifications</h2>
                <div class="nav notification-list">
                    <a class="item-list item-list__contact d-flex align-items-center">
                        <div class="avatar">
                            <img src="assets/dist/img/avatar/04.jpg" alt="avatar">
                        </div>
                        <div class="info-text">
                            <h5>Ethan Blackwood have just sent you a new message.</h5>
                            <p>Thursday at 6:59PM</p>
                        </div>
                    </a><!--/.chat list item-->
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
    // Chat list item click handler
    $('.item-list__chat').on('click', function(e) {
        e.preventDefault(); // Prevent default link behavior
        var userId = $(this).data('user-id');
        var chatPanel = $('.chat-panel'); //select the tab-content area

        // Remove active class from other items and add to the clicked item
        $('.item-list__chat').removeClass('active');
        $(this).addClass('active');

        // Show the selected chat panel
        chatPanel.addClass('show active');

        loadMessages(userId); // Load messages for the selected user
    });

    // Load messages function
    function loadMessages(userId) {
        $.ajax({
            url: '/chat/load-messages', // Define this route in your web.php
            type: 'GET',
            data: {
                user_id: userId
            },
            success: function(data) {
                $('.messenger-dialog__area').html(data); // Replace the content with the loaded messages
            },
            error: function(xhr, status, error) {
                console.error("Error loading messages:", error);
            }
        });
    }

    // Intercept form submission
    $('.chat-area-bottom form').on('submit', function(e) {
        e.preventDefault();
        sendMessage();
    });

    // Send message function
    function sendMessage() {
        var messageText = $('.chat-area-bottom textarea').val();
        var toUserId = $('.item-list__chat.active').data('user-id'); // Get the recipient's user ID
        if (!toUserId) {
            alert('Please select a user to chat with.');
            return;
        }

        $.ajax({
            url: '/chat/send-message', // Define this route in your web.php
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                to_id: toUserId, // Send the recipient's user ID
                body: messageText
            },
            success: function(data) {
                $('.messenger-dialog__area').append(data); // Append the new message to the chat area
                $('.chat-area-bottom textarea').val(''); // Clear the input field
                scrollToBottom(); // Scroll to the bottom of the chat
            },
            error: function(xhr, status, error) {
                console.error("Error sending message:", error);
            }
        });
    }

    // Function to scroll to the bottom of the chat
    function scrollToBottom() {
        $('.message-content-scroll').animate({
            scrollTop: $('.message-content-scroll').get(0).scrollHeight
        }, 500);
    }

    // Initially hide the chat panel and show the empty panel
    var chatPanel = $('.chat-panel');
    var chatList = $('.chat-list__in'); // Fixed selector
    var firstChatItem = chatList.find('.item-list__chat:first'); // Find the first chat item

    if (firstChatItem.length > 0) {
        // If there are chat items, hide the empty panel and select the first chat item
        chatPanel.removeClass('show active');
        firstChatItem.addClass('active'); // Mark the first item as active
        var initialUserId = firstChatItem.data('user-id');
        loadMessages(initialUserId); // Load messages for the first user
        chatPanel.addClass('show active');
    } else {
        // If there are no chat items, show the empty panel
        showEmptyPanel();
    }

    // Function to show the empty panel
    function showEmptyPanel() {
        $('.messenger-dialog__area').html('<div class="no-messages"><img src="{{asset('front/dashboard/assets/dist/img/message.png')}}" alt="" height="150" class="mb-3"><p class="mb-0">Seems people are shy to start the chat.<br> Be the first one to start it.</p></div>'); // Replace with your empty state HTML
    }
});
</script>
