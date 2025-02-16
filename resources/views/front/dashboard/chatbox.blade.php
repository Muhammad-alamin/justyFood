@extends('front.dashboard.layouts.master')

@section('content')
    <div class="body-content">
        <div class="decoration blur-2"></div>
        <div class="decoration blur-3"></div>
        <div class="container-xxl">
            <div class="chat-container m-0 overflow-hidden position-relative rounded-4 row">
                <div class="chat-list__sidebar p-0">
                    <!-- ... (Your sidebar content - search, tabs, etc.) ... -->
                </div>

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
                                <p>Seems people are shy to start the chat. Break the ice send the first message.</p>
                            </div>
                        </div><!-- App empty page -->
                    </div>

                    <div class="tab-pane show active" id="list-item1" role="tabpanel"
                        aria-labelledby="list-item1-tab">
                        <div class="chat-header d-flex align-items-center">
                            <button type="button" class="btn chat-sidebar-collapse d-block d-xl-none">
                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="currentColor"
                                    class="bi bi-grid" viewBox="0 0 16 16">
                                    <path
                                        d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5zM2.5 2a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5zm6.5.5A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5zM1 10.5A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5zm6.5.5A1.5 1.5 0 0 1 10.5 9h3A1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5z" />
                                </svg>
                            </button>
                            <!-- chat list sidebar collapse button -->
                            <div class="meta-info data">
                                <h5><a href="#">{{ $targetUser->name }}</a></h5>
                                <span>Last seen {{ $targetUser->active_status ? 'Online' : \Carbon\Carbon::parse($targetUser->updated_at)->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="messenger-dialog row m-0">
                            <div class="messenger-dialog__area p-0">
                                <div class="conversation-search">
                                    <div class="d-flex">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Recipient's username"
                                                aria-label="Recipient's username" aria-describedby="button-addon2">
                                            <button class="btn btn-outline-secondary close-search" type="button"
                                                id="button-addon2">Cancel</button>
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
                                                                                <i class="fas fa-file"></i> Download File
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
                                                    <img src="{{ asset('front/dashboard/assets/dist/img/message.png') }}"
                                                        alt="" height="150" class="mb-3">
                                                    <p class="mb-0">This chat is empty.<br> Be the first one to start it.</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <!--/.tab content-->
                                <!-- File Name Display (Placed Above chat-area-bottom) -->
                                <div class="chat-area-container">
                                    <div id="file-display-area" class="d-flex align-items-center" style="display: none !important;">
                                        <span id="file-name-display"></span>
                                        <button type="button" id="remove-file" class="remove-file-btn">X</button>
                                    </div>
                                    <div class="chat-area-bottom d-flex align-items-center">
                                        <form class="position-relative w-100" id="send-message-form" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="to_id" value="{{ $id }}">
                                            <textarea class="form-control" name="message" id="message-text" placeholder="Type a message here..." rows="1"></textarea>

                                            <label>
                                                <input type="file" name="file" id="attachment-file" value="">
                                                <span class="align-items-center attach btn btn-primary d-flex justify-content-center ms-3 p-0 rounded-circle text-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-paperclip" viewBox="0 0 16 16">
                                                        <path d="M4.5 3a2.5 2.5 0 0 1 5 0v9a1.5 1.5 0 0 1-3 0V5a.5.5 0 0 1 1 0v7a.5.5 0 0 0 1 0V3a1.5 1.5 0 1 0-3 0v9a2.5 2.5 0 0 0 5 0V5a.5.5 0 0 1 1 0v7a3.5 3.5 0 1 1-7 0z"/>
                                                    </svg>
                                                </span>
                                            </label>

                                            <button type="submit" class="align-items-center btn d-flex end-0 justify-content-center p-0 position-absolute send top-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-send" viewBox="0 0 16 16">
                                                    <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="chat-overlay"></div>
                    </div><!--/.chat container-->
                </div>
            </div>
        </div>
    </div>

<style>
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

</style>

<script>
    $(document).ready(function() {
        const fileInput = $('#attachment-file');
        let fileDisplayArea = $('#file-display-area');
        const fileNameDisplay = $('#file-name-display');
        const removeFileButton = $('#remove-file');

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
            fileInput.val('');                 // Clear file input value
            fileNameDisplay.text('');          // Clear file name display
            fileDisplayArea.hide();            // Hide the file display area
            removeFileButton.hide();           // Hide the remove button
        }

        // Handle form submission
        $('#send-message-form').on('submit', function(e) {
            e.preventDefault();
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
                        $('.message-content-scroll .position-relative').append(response.message);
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
            $('.message-content-scroll .position-relative').append(data.message);
            $('.message-content-scroll').scrollTop($('.message-content-scroll')[0].scrollHeight);
        });
    });
</script>


@endsection
