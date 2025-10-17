<div class="card-body box-profile">
    <div class="text-center">
            <img class="profile-user-img img-circle" width="100" height="100"
                src="{{ $photo ? $photo->temporaryUrl() : ($this->photo_url == '-' ? asset('/storage/website/alfaicon.svg') : asset('/storage/' . $this->photo_url)) }}"
                alt="{{ $this->name }}">
    </div>

    <h3 class="profile-username text-center">{{ $this->name }}</h3>
    <p class="text-muted text-center">{{ $this->about }}</p>

    <form wire:submit.prevent="save" enctype="multipart/form-data">
        <div class="row text-center">
            <div class="col-12 col-md-12 col-sm-12">
                <button type="submit" class="btn btn-xs bg-{{ ApplicationHelper::color() }}">
                    <i class="fas fa-camera"></i> Upload
                </button>
                <input type="file" wire:model="photo" accept="image/png, image/gif, image/jpeg">
            </div>
            @error('photo') <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
        <hr>
    </form>

    <form wire:submit.prevent="update">
        <div class="form-group">
            <label>Name</label>
            <input type="text" wire:model="name"
                class="form-control form-control-sm @error('name') is-invalid @enderror" placeholder="Insert Name"
                required>
            @error('name')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" wire:model="address"
                class="form-control form-control-sm @error('address') is-invalid @enderror" placeholder="Insert Address"
                required>
            @error('address')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="number" wire:model="phone_number"
                class="form-control form-control-sm @error('phone_number') is-invalid @enderror"
                placeholder="Insert Phone Number" required>
            @error('phone_number')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" wire:model="email"
                class="form-control form-control-sm @error('email') is-invalid @enderror"
                placeholder="Insert E-Mail Address" required>
            @error('email')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <div class="form-group">
            <label>About</label>
            <input type="text" wire:model="about"
                class="form-control form-control-sm @error('about') is-invalid @enderror" placeholder="Insert About"
                required>
            @error('about')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <div class="form-group">
            <label>Version</label>
            <input type="text" wire:model="version"
                class="form-control form-control-sm @error('version') is-invalid @enderror" placeholder="Insert Version"
                required>
            @error('version')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <button type="submit" class="btn bg-{{ ApplicationHelper::color() }} btn-sm">Submit</button>
    </form>
</div>
