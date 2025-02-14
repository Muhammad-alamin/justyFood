<!-- Contacts List Item -->
<div class="item-list item-list__chat" data-contact="{{ $user->id }}">
    <div class="avatar av-m"
         style="background-image: url('{{ Chatify::getUserWithAvatar($user)->avatar }}');">
    </div>
    <div class="info-text">
        <h5 data-id="{{ $user->id }}" data-type="user">
            {{ Str::limit($user->name, 12) }}
        </h5>
        <span class="contact-item-time" data-time="{{ $lastMessage->created_at }}">
            {{ $lastMessage->timeAgo }}
        </span>
        {!! $unseenCounter > 0 ? "<b>{$unseenCounter}</b>" : '' !!}
    </div>
</div>
