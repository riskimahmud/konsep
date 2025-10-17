<div class="card-body box-profile">
    <form wire:submit.prevent="update">
        <div class="form-group">
            <label>Password</label>
            <div class="input-group input-group-sm mb-3">
                <input id="myPassword" type="password" class="form-control @error('password') is-invalid @enderror"
                    wire:model="password" required autocomplete="new-password" placeholder="Password">
                <div class="input-group-append">
                    <div class="input-group-text">
                        <span class="fas fa-eye" onclick="myFunctionPassword()" id="myEyePassword"></span>
                    </div>
                </div>
            </div>
            @error('password')
                <span class="invalid-feedback">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <div class="input-group input-group-sm mb-3">
                <input id="myConfirmPassword" type="password" class="form-control"
                    wire:model="confirmpassword" required autocomplete="new-password" placeholder="Confirm Password">
                <div class="input-group-append">
                    <div class="input-group-text">
                        <span class="fas fa-eye" onclick="myFunctionConfirmPassword()" id="myEyeConfirmPassword"></span>
                    </div>
                </div>
        </div>
        <button type="submit" class="btn bg-{{ ApplicationHelper::color() }} btn-sm">Submit</button>
    </form>
</div>
@push('javascripts')
    <script>
        function myFunctionPassword() {
            var x = document.getElementById("myPassword");
            var y = document.getElementById("myEyePassword");
            if (x.type === "password") {
                x.type = "text";
                y.className = "fas fa-eye-slash";
            } else {
                x.type = "password";
                y.className = "fas fa-eye";
            }
        }

        function myFunctionConfirmPassword() {
            var x = document.getElementById("myConfirmPassword");
            var y = document.getElementById("myEyeConfirmPassword");
            if (x.type === "password") {
                x.type = "text";
                y.className = "fas fa-eye-slash";
            } else {
                x.type = "password";
                y.className = "fas fa-eye";
            }
        }

    </script>
@endpush
