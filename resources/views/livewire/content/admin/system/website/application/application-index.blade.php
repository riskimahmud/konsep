<div class="card-body box-profile">
    <form wire:submit.prevent="update">
        <div class="form-group" wire:ignore>
            <label>Color</label>
            <select wire:model="color" name="color"
                class="form-control form-control-sm select2 select2-{{ ApplicationHelper::color() }} @error('color') is-invalid @enderror" data-dropdown-css-class="select2-{{ ApplicationHelper::color() }}" style="width: 100%;" required>
                <option value="primary">Primary</option>
                <option value="secondary">Secondary</option>
                <option value="info">Info</option>
                <option value="success">Success</option>
                <option value="danger">Danger</option>
                <option value="indigo">Indigo</option>
                <option value="purple">Purple</option>
                <option value="pink">Pink</option>
                <option value="navy">Navy</option>
                <option value="lightblue">Lightblue</option>
                <option value="teal">Teal</option>
                <option value="cyan">Cyan</option>
                <option value="dark">Dark</option>
                <option value="gray-dark">Gray dark</option>
                <option value="gray">Gray</option>
                <option value="light">Light</option>
                <option value="warning">Warning</option>
                <option value="white">White</option>
                <option value="orange">Orange</option>
            </select>
            @error('color')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <div class="form-group">
            <label>Language</label>
            <div class="custom-control custom-radio @error('language') is-invalid @enderror">
                <input class="custom-control-input custom-control-input-{{ ApplicationHelper::color() }}" type="radio" id="language1"
                    name="language" {{ $language == 'id' ? "checked" : "" }} value="id" wire:model="language">
                <label for="language1" class="custom-control-label">Indonesia (id)</label>
            </div>
            <div class="custom-control custom-radio @error('language') is-invalid @enderror">
                <input class="custom-control-input custom-control-input-{{ ApplicationHelper::color() }}" type="radio" id="language2"
                    name="language" {{ $language == 'en' ? "checked" : "" }} value="en" wire:model="language">
                <label for="language2" class="custom-control-label">English (en)</label>
            </div>
            @error('language')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <div class="form-group">
            <label>Dark Mode</label>
            <div class="custom-control custom-radio @error('dark_mode') is-invalid @enderror">
                <input class="custom-control-input custom-control-input-{{ ApplicationHelper::color() }}" type="radio" id="darkMode1"
                    name="dark_mode" {{ $dark_mode ? "checked" : "" }} value="1" wire:model="dark_mode">
                <label for="darkMode1" class="custom-control-label">Active</label>
            </div>
            <div class="custom-control custom-radio @error('dark_mode') is-invalid @enderror">
                <input class="custom-control-input custom-control-input-{{ ApplicationHelper::color() }}" type="radio" id="darkMode2"
                    name="dark_mode" {{ !$dark_mode ? "checked" : "" }} value="0" wire:model="dark_mode">
                <label for="darkMode2" class="custom-control-label">Non Active</label>
            </div>
            @error('dark_mode')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <button type="submit" class="btn bg-{{ ApplicationHelper::color() }} btn-sm">Submit</button>
    </form>
</div>

<!-- Select2 Change-->
@push('javascripts')
<script>
    $(document).ready(function() {
        $('.select2').select2();
        $('.select2').on('change', function (e) {
            // var data = $('.select2').select2("val");
            @this.set('color', e.target.value);
        });
    });
</script>
@endpush
