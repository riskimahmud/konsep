<div class="card-body box-profile">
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
        <button type="submit" class="btn bg-{{ ApplicationHelper::color() }} btn-sm">Submit</button>
    </form>
</div>
