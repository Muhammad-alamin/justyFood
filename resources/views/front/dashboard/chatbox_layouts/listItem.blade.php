@if($get == 'users' && !!$lastMessage)
    <a class="item-list item-list__chat d-flex align-items-start unseen" id="list-item-{{ $user->id }}-tab" data-bs-toggle="tab" href="#list-item-{{ $user->id }}" role="tab" aria-controls="list-item-{{ $user->id }}" aria-selected="true" data-contact="{{ $user->id }}">
        <div class="avatar">
            <img src="{{ Chatify::getUserWithAvatar($user)->avatar }}" alt="avatar">
            <div class="status online"></div>
            @if($unseenCounter > 0)
             <div class="new bg-pink"><span>{{ $unseenCounter }}</span></div>
            @endif
        </div>
        <div class="info-text">
            <h5>{{ $user->name }}</h5>
            <span>{{ $lastMessage->timeAgo }}</span>
            <p>
             {!!
                $lastMessage->from_id == Auth::user()->id
                ? '<span class="lastMessageIndicator">You:</span>'
                : ''
            !!}
             @if($lastMessage->attachment == null)
                {{ $lastMessageBody }}
            @else
                <span class="fas fa-file"></span> Attachment
            @endif
            </p>
        </div>
    </a><!--/.chat list item-->
@endif

@if($get == 'contacts')
    <a class="item-list item-list__contact d-flex align-items-center" data-contact="{{ $user->id }}">
        <div class="avatar">
            <img src="{{ Chatify::getUserWithAvatar($user)->avatar }}" alt="avatar">
            <div class="status online"></div>
        </div>
        <div class="info-text">
            <h5>{{ $user->name }}</h5>
            <p>Some Location</p>  <!-- Replace with actual location if available -->
        </div>
        <div class="person-add">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-person-check-fill" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L12.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z" />
                <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
            </svg>
        </div>
    </a><!--/.chat list item-->
@endif
