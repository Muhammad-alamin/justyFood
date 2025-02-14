<div class="message @if ($from_id == Auth::user()->id) me @endif">
    @if ($from_id != Auth::user()->id)
        <img class="avatar" src="{{ asset('storage/users-avatar/' . $sender_avatar) }}"
             data-bs-toggle="tooltip" data-placement="top" title="" alt="avatar"
             data-original-title="Keith">
    @endif
    <div class="text-main">
        <span class="time-ago">{{ $formatted_time }}</span>
        <div class="text-group @if ($from_id == Auth::user()->id) me @endif">
            <div class="text @if ($from_id == Auth::user()->id) me @endif">
                <p>{!! nl2br(e($body)) !!}</p>
                @if ($attachment)
                    @php
                        $attachmentData = json_decode($attachment);
                    @endphp

                    @if ($attachmentData && property_exists($attachmentData, 'new_name') && in_array(strtolower(pathinfo($attachmentData->new_name, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif']))
                        <img src="{{ asset('storage/attachments/' . $attachmentData->new_name) }}" alt="Image Attachment" style="max-width: 200px; max-height: 200px;">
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
