{{-- ---------------------- Bildmodalbox ---------------------- --}}
<div id="imageModalBox" class="imageModal">
    <span class="imageModal-close">&times;</span>
    <img class="imageModal-content" id="imageModalBoxSrc">
</div>

{{-- ---------------------- Lösch-Modal ---------------------- --}}
<div class="app-modal" data-name="delete">
    <div class="app-modal-container">
        <div class="app-modal-card" data-name="delete" data-modal='0'>
            <div class="app-modal-header">Sind Sie sicher, dass Sie dies löschen möchten?</div>
            <div class="app-modal-body">Diese Aktion kann nicht rückgängig gemacht werden</div>
            <div class="app-modal-footer">
                <a href="javascript:void(0)" class="app-btn cancel">Abbrechen</a>
                <a href="javascript:void(0)" class="app-btn a-btn-danger delete">Löschen</a>
            </div>
        </div>
    </div>
</div>

{{-- ---------------------- Warnungs-Modal ---------------------- --}}
<div class="app-modal" data-name="alert">
    <div class="app-modal-container">
        <div class="app-modal-card" data-name="alert" data-modal='0'>
            <div class="app-modal-header"></div>
            <div class="app-modal-body"></div>
            <div class="app-modal-footer">
                <a href="javascript:void(0)" class="app-btn cancel">Abbrechen</a>
            </div>
        </div>
    </div>
</div>

{{-- ---------------------- Einstellungs-Modal ---------------------- --}}
<div class="app-modal" data-name="settings">
    <div class="app-modal-container">
        <div class="app-modal-card" data-name="settings" data-modal='0'>
            <form id="update-settings" action="{{ route('avatar.update') }}" enctype="multipart/form-data"
                method="POST">
                @csrf
                {{-- <div class="app-modal-header">Aktualisieren Sie Ihre Profileinstellungen</div> --}}
                <div class="app-modal-body">
                    {{-- Profilavatar aktualisieren --}}
                    <div class="avatar av-l upload-avatar-preview chatify-d-flex"
                        style="background-image: url('{{ Chatify::getUserWithAvatar(Auth::user())->avatar }}');"></div>
                    <p class="upload-avatar-details"></p>
                    <label class="app-btn a-btn-primary update" style="background-color:{{ $messengerColor }}">
                        Neues Hochladen
                        <input class="upload-avatar chatify-d-none" accept="image/*" name="avatar" type="file" />
                    </label>
                    {{-- Dunkel-/Hellmodus --}}
                    <p class="divider"></p>
                    <p class="app-modal-header">Dunkelmodus <span
                            class="
                        {{ Auth::user()->dark_mode > 0 ? 'fas' : 'far' }} fa-moon dark-mode-switch"
                            data-mode="{{ Auth::user()->dark_mode > 0 ? 1 : 0 }}"></span></p>
                    {{-- Messenger-Farbe ändern --}}
                    <p class="divider"></p>
                    {{-- <p class="app-modal-header">Ändern Sie die Farbe von {{ config('chatify.name') }}</p> --}}
                    <div class="update-messengerColor">
                        @foreach (config('chatify.colors') as $color)
                            <span style="background-color: {{ $color }}" data-color="{{ $color }}"
                                class="color-btn"></span>
                            @if (($loop->index + 1) % 5 == 0)
                                <br />
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="app-modal-footer">
                    <a href="javascript:void(0)" class="app-btn cancel">Abbrechen</a>
                    <input type="submit" class="app-btn a-btn-success update" value="Änderungen speichern" />
                </div>
            </form>
        </div>
    </div>
</div>
